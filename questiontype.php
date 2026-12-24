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

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/ngspice/question.php');

/**
 * Circuit question: the student draws a circuit and the server grades it with ngspice.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_ngspice extends question_type {
    #[\Override]
    public function extra_question_fields() {
        return ['qtype_ngspice_options', 'startdrawing', 'solution', 'checks', 'allowedparts', 'lockstart', 'canrun'];
    }

    #[\Override]
    public function save_question_options($question) {
        foreach (['startdrawing', 'solution'] as $name) {
            $question->$name = qtype_ngspice_question::plain($question->$name ?? '');
        }
        // The form sends arrays; an import sends the stored values.
        if (isset($question->checksignal)) {
            $question->checks = json_encode(self::checks_from_form($question));
            $question->allowedparts = implode(',', array_intersect(\qtype_ngspice\runner::PARTS, (array) $question->allowedlist));
            $question->checks = self::fill_expected($question);
        }
        return parent::save_question_options($question);
    }

    /**
     * Collects the checks of the editing form.
     *
     * @param stdClass $data
     * @return array[]
     */
    public static function checks_from_form($data): array {
        $data = (object) $data;
        preg_match_all('/^\s*(\..+?)\s*$/m', (string) $data->solution, $m);
        $analysis = $m[1] ? end($m[1]) : '.op';
        $checks = [];
        foreach ($data->checksignal as $i => $signal) {
            if (trim($signal) === '') {
                continue;
            }
            $measure = $data->checkmeasure[$i];
            $check = ['name' => trim($data->checkname[$i]), 'measure' => $measure, 'signal' => trim($signal),
                'at' => trim($data->checkat[$i]), 'expected' => trim($data->checkexpected[$i]),
                'tolerance' => trim($data->checktolerance[$i]) ?: '2%', 'weight' => (float) $data->checkweight[$i],
                'change' => trim($data->checkchange[$i]), 'analysis' => trim($data->checkanalysis[$i]) ?: $analysis];
            if ($check['name'] === '') {
                $check['name'] = $measure === 'at' && $check['at'] === '' ? $check['signal'] :
                    get_string('measure' . $measure, 'qtype_ngspice') . ' ' . $check['at'] . ': ' . $check['signal'];
                $check['name'] = str_replace(' :', ':', $check['name']);
            }
            $checks[] = $check;
        }
        return $checks;
    }

    /**
     * Sets the expected values left empty to those of the solution.
     *
     * @param stdClass $question
     * @return string JSON
     */
    protected static function fill_expected($question): string {
        $checks = json_decode($question->checks);
        if (in_array('', array_column($checks, 'expected'), true)) {
            $result = \qtype_ngspice\runner::evaluate($question, $question->solution);
            foreach ($checks as $i => $check) {
                if ($check->expected === '' && isset($result->checks[$i]->value)) {
                    $check->expected = (string) (float) sprintf('%.5g', $result->checks[$i]->value);
                }
            }
        }
        return json_encode($checks);
    }

    #[\Override]
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        // The core code expects a list of answers, which this type does not have.
        if (isset($data['#']) && !isset($data['#']['answer'])) {
            $data['#']['answer'] = [];
        }
        return parent::import_from_xml($data, $question, $format, $extra);
    }

    #[\Override]
    public function get_random_guess_score($questiondata) {
        return 0;
    }
}
