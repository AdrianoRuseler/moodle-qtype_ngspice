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
 * Tests of numbers, units and the comparison of results.
 *
 * @package    qtype_ngspice
 * @category   test
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_ngspice\runner
 */
final class runner_test extends \advanced_testcase {
    /**
     * Numbers can be written as in SPICE, and with a decimal comma.
     */
    public function test_number(): void {
        $numbers = ['5' => 5.0, '4.7k' => 4700.0, '4,7k' => 4700.0, '10u' => 1e-5, "10\u{00B5}" => 1e-5, '1meg' => 1e6,
            '1M' => 1e-3, '-3.0103' => -3.0103, '1e-3' => 1e-3];
        foreach ($numbers as $text => $number) {
            $this->assertEqualsWithDelta($number, runner::number((string) $text), abs($number) * 1e-9, $text);
        }
        foreach (['', 'abc', '5 V', '1..2'] as $text) {
            $this->assertNull(runner::number($text), $text);
        }
    }

    /**
     * Every part that a teacher can allow has a name, and all of them together fit in the database.
     */
    public function test_parts(): void {
        foreach (runner::PARTS as $type) {
            $this->assertTrue(get_string_manager()->string_exists('part' . strtolower($type), 'filter_ngspice'), $type);
        }
        $this->assertLessThanOrEqual(255, strlen(implode(',', runner::PARTS)));
    }

    /**
     * A tolerance is a percentage or a value.
     */
    public function test_tolerance(): void {
        $this->assertEqualsWithDelta(0.16, runner::tolerance('2%', 8), 1e-12);
        $this->assertEqualsWithDelta(0.16, runner::tolerance('2%', -8), 1e-12);
        $this->assertEqualsWithDelta(0.01, runner::tolerance('10m', 8), 1e-12);
        $this->assertNull(runner::tolerance('some', 8));
    }

    /**
     * Results are shown with their unit.
     */
    public function test_units(): void {
        $unit = fn($signal, $measure, $analysis) =>
            runner::unit((object) ['signal' => $signal, 'measure' => $measure, 'analysis' => $analysis]);
        $this->assertSame('V', $unit('v(out)', 'at', '.op'));
        $this->assertSame('A', $unit('i(V1)', 'max', '.tran 1u 1m'));
        $this->assertSame('dB', $unit('db(v(out))', 'at', '.ac dec 10 1 1k'));
        $this->assertSame('Hz', $unit('db(v(out))', 'cross', '.ac dec 10 1 1k'));
        $this->assertSame('s', $unit('v(out)', 'cross', '.tran 1u 1m'));
        $this->assertSame('3.3 mA', runner::format(0.0033, 'A'));
        $this->assertSame('159.2 Hz', runner::format(159.155, 'Hz'));
        $this->assertSame('-3.01 dB', runner::format(-3.0103, 'dB'));
    }

    /**
     * Grades with an answer that was written down here.
     *
     * @param array|null $answer Null when the service does not answer
     * @return \stdClass|null
     */
    private function evaluate(?array $answer): ?\stdClass {
        $this->resetAfterTest();
        set_config('runnerurl', $answer === null ? '' : 'http://runner.example', 'qtype_ngspice');
        if ($answer !== null) {
            \curl::mock_response(json_encode($answer));
        }
        $check = ['name' => 'Output', 'measure' => 'at', 'signal' => 'v(out)', 'at' => '', 'expected' => '8',
            'tolerance' => '2%', 'weight' => 3, 'change' => '', 'analysis' => '.op'];
        $question = (object) ['startdrawing' => '', 'lockstart' => 0, 'allowedparts' => '',
            'checks' => json_encode([$check, ['weight' => 1, 'expected' => '4', 'change' => 'V1=6'] + $check])];
        // Every answer needs a drawing of its own, because results are kept.
        return runner::evaluate($question, 'part R R1 9 6 0 1k ' . json_encode($answer));
    }

    /**
     * The grade is the share of the weights of the checks that pass.
     */
    public function test_grade_follows_the_weights(): void {
        $cases = [[8, 4, 1.0], [8.1, 5, 0.75], [9, 4, 0.25], [9, 5, 0.0]];
        foreach ($cases as [$first, $second, $fraction]) {
            $result = $this->evaluate(['problems' => [], 'checks' => [['value' => $first], ['value' => $second]]]);
            $this->assertEqualsWithDelta($fraction, $result->fraction, 1e-9, "$first V, $second V");
        }
    }

    /**
     * A problem in the circuit gives no marks, and a text that explains it.
     */
    public function test_problems_are_explained(): void {
        $result = $this->evaluate(['problems' => [['openpin', 'R1'], ['notallowed', 'V2']]]);
        $this->assertSame(0.0, $result->fraction);
        $this->assertSame('R1 has a pin that is not connected.', $result->problems[0]);
        $this->assertStringContainsString('V2', $result->problems[1]);
        $result = $this->evaluate(['problems' => [], 'checks' => [['error' => 'nosignal'], ['value' => 4]]]);
        $this->assertEqualsWithDelta(0.25, $result->fraction, 1e-9);
        $this->assertStringContainsString('v(out)', $result->checks[0]->message);
    }

    /**
     * Without an answer in time there is no grade, so that nobody loses marks.
     */
    public function test_no_grade_without_the_service(): void {
        $this->assertNull($this->evaluate(null));
        $this->assertNull($this->evaluate(['problems' => [['timeout', '']]]));
        $this->assertNull($this->evaluate(['something' => 'else']));
    }
}
