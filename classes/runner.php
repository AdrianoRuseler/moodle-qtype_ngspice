<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace qtype_ngspice;

/**
 * Talks to the grading service.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class runner {
    /** @var string[] Kinds of measurement. */
    const MEASURES = ['at', 'max', 'min', 'pp', 'avg', 'rms', 'cross'];

    /** @var string[] Part types that a teacher can allow. Ground, node names and ammeters are always allowed. */
    const PARTS = ['R', 'C', 'L', 'V', 'I', 'D', 'LED', 'ZENER', 'NPN', 'PNP', 'NMOS', 'PMOS', 'OPAMP', 'IC',
        'NMOS4', 'PMOS4', 'NVDMOS', 'PVDMOS', 'NJF', 'PJF', 'NMF', 'PMF', 'SW', 'CSW', 'E', 'G', 'F', 'H', 'B', 'K', 'T', 'LTRA',
        'TXL', 'CPL', 'URC', 'XS', 'TIMER', 'PWM'];

    /**
     * Sends a request.
     *
     * @param string $path
     * @param array|null $data Null for a GET request
     * @return \stdClass|null Null when the service does not answer properly
     */
    protected static function request(string $path, ?array $data): ?\stdClass {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $url = rtrim((string) get_config('qtype_ngspice', 'runnerurl'), '/');
        if ($url === '') {
            return null;
        }
        // The address comes from the administrator and is usually internal, which Moodle blocks for ordinary requests.
        $curl = new \curl(['ignoresecurity' => true]);
        $secret = get_config('qtype_ngspice', 'runnersecret');
        $curl->setHeader(['Authorization: Bearer ' . $secret, 'Content-Type: application/json']);
        $options = ['CURLOPT_CONNECTTIMEOUT' => 5, 'CURLOPT_TIMEOUT' => $data === null ? 5 : 90];
        if ($data !== null) {
            \core_php_time_limit::raise(120);
        }
        $body = $data === null ? $curl->get($url . $path, [], $options) : $curl->post($url . $path, json_encode($data), $options);
        if ($curl->get_errno() || ($curl->get_info()['http_code'] ?? 0) != 200) {
            return null;
        }
        $answer = json_decode($body);
        return is_object($answer) ? $answer : null;
    }

    /**
     * Whether the service answers, for the settings page.
     *
     * @return string HTML
     */
    public static function state(): string {
        global $OUTPUT;
        if ((string) get_config('qtype_ngspice', 'runnerurl') === '') {
            return $OUTPUT->notification(get_string('statenone', 'qtype_ngspice'), 'info', false);
        }
        $answer = self::request('/health', null);
        if (!$answer || empty($answer->ok)) {
            return $OUTPUT->notification(get_string('statedown', 'qtype_ngspice'), 'error', false);
        }
        return empty($answer->authorized) ?
            $OUTPUT->notification(get_string('statesecret', 'qtype_ngspice'), 'error', false) :
            $OUTPUT->notification(get_string('stateok', 'qtype_ngspice'), 'success', false);
    }

    /**
     * Runs the checks on a drawing.
     *
     * @param \stdClass $question With startdrawing, checks (JSON), allowedparts and lockstart
     * @param string $drawing
     * @return \stdClass|null {problems: string[], checks: [{name, value, passed, message, weight}], fraction}; null: not graded
     */
    public static function evaluate($question, string $drawing): ?\stdClass {
        $checks = json_decode($question->checks) ?: [];
        $job = [
            'drawing' => $drawing,
            'start' => (string) $question->startdrawing,
            'lock' => (bool) $question->lockstart,
            'allowed' => array_values(array_filter(explode(',', $question->allowedparts))),
            'checks' => array_map(fn($c) => ['measure' => $c->measure, 'signal' => $c->signal, 'at' => $c->at,
                'change' => $c->change, 'analysis' => $c->analysis], $checks),
        ];
        $cache = \cache::make('qtype_ngspice', 'results');
        $key = sha1(json_encode($job));
        $json = $cache->get($key);
        $answer = $json ? json_decode($json) : self::request('/grade', $job);
        // A run that took too long may be the server's fault: a teacher decides.
        if (!$answer || !isset($answer->problems) || in_array('timeout', array_column($answer->problems, 0))) {
            return null;
        }
        if (!$json) {
            $cache->set($key, json_encode($answer));
        }
        return self::judge($checks, $answer);
    }

    /**
     * Compares the measured values with the expected ones.
     *
     * @param \stdClass[] $checks
     * @param \stdClass $answer
     * @return \stdClass
     */
    protected static function judge(array $checks, \stdClass $answer): \stdClass {
        $result = (object) ['problems' => [], 'checks' => [], 'fraction' => 0.0];
        foreach ($answer->problems as [$key, $name]) {
            $component = in_array($key, ['givenchanged', 'notallowed', 'toolarge']) ? 'qtype_ngspice' : 'filter_ngspice';
            $result->problems[] = str_replace('%', $name, get_string($key, $component));
        }
        $total = $got = 0;
        foreach ($result->problems ? [] : $checks as $i => $check) {
            $measured = $answer->checks[$i] ?? (object) ['error' => 'novalue'];
            $value = $measured->value ?? null;
            $passed = false;
            if ($value !== null && $check->expected !== '') {
                $expected = self::number($check->expected);
                $passed = abs($value - $expected) <= self::tolerance($check->tolerance, $expected) + 1e-12 * abs($expected);
            }
            $weight = (float) $check->weight;
            $total += $weight;
            $got += $passed ? $weight : 0;
            $message = '';
            if ($value === null) {
                $message = get_string('error' . $measured->error, 'qtype_ngspice', s($measured->detail ?? $check->signal));
            }
            $result->checks[] = (object) ['name' => $check->name, 'value' => $value, 'passed' => $passed, 'message' => $message,
                'unit' => self::unit($check), 'expected' => $check->expected, 'tolerance' => $check->tolerance];
        }
        $result->fraction = $total > 0 ? $got / $total : 0.0;
        return $result;
    }

    /**
     * Reads a SPICE number such as 4.7k, 4,7k, 10u or 1meg.
     *
     * @param string $text
     * @return float|null
     */
    public static function number(string $text): ?float {
        $text = str_replace(["\u{00B5}", "\u{03BC}", ','], ['u', 'u', '.'], trim($text));
        if (!preg_match('/^([+-]?(?:\d+\.?\d*|\.\d+)(?:e[+-]?\d+)?)\s*(meg|[tgkmunpf])?$/i', $text, $m)) {
            return null;
        }
        $scale = [
            't' => 1e12, 'g' => 1e9, 'meg' => 1e6, 'k' => 1e3,
            'm' => 1e-3, 'u' => 1e-6, 'n' => 1e-9, 'p' => 1e-12, 'f' => 1e-15,
        ];
        return (float) $m[1] * (isset($m[2]) ? $scale[strtolower($m[2])] : 1);
    }

    /**
     * The allowed distance: "2%" of the expected value, or a value such as 10m.
     *
     * @param string $text
     * @param float $expected
     * @return float|null
     */
    public static function tolerance(string $text, float $expected): ?float {
        $text = trim($text);
        if (substr($text, -1) === '%') {
            $percent = self::number(substr($text, 0, -1));
            return $percent === null ? null : abs($percent / 100 * $expected);
        }
        $value = self::number($text);
        return $value === null ? null : abs($value);
    }

    /**
     * The unit of a check.
     *
     * @param \stdClass $check
     * @return string
     */
    public static function unit(\stdClass $check): string {
        if ($check->measure === 'cross') {
            return preg_match('/^\.ac/i', $check->analysis) ? 'Hz' : (preg_match('/^\.tran/i', $check->analysis) ? 's' : '');
        }
        $signal = strtolower(trim($check->signal));
        if (strpos($signal, 'db') === 0) {
            return 'dB';
        }
        if (strpos($signal, 'phase') === 0) {
            return "\u{00B0}";
        }
        return $signal[0] === 'i' ? 'A' : 'V';
    }

    /**
     * Writes a value with an SI prefix: 0.0033 A becomes 3.3 mA.
     *
     * @param float $value
     * @param string $unit
     * @return string
     */
    public static function format(float $value, string $unit): string {
        $prefixes = [[1e6, 'M'], [1e3, 'k'], [1, ''], [1e-3, 'm'], [1e-6, "\u{00B5}"], [1e-9, 'n'], [1e-12, 'p']];
        [$scale, $prefix] = [1, ''];
        if (!in_array($unit, ['dB', "\u{00B0}"])) {
            foreach ($prefixes as $p) {
                if (abs($value) * (1 + 1e-6) >= $p[0]) {
                    [$scale, $prefix] = $p;
                    break;
                }
            }
        }
        $number = str_replace('.', get_string('decsep', 'langconfig'), (string) (float) sprintf('%.4g', $value / $scale));
        return trim($number . ' ' . $prefix . $unit);
    }
}
