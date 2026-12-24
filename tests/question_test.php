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

use qtype_ngspice_test_helper;
use question_bank;
use question_engine;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/ngspice/tests/helper.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');
require_once($CFG->dirroot . '/course/lib.php');

/**
 * Tests of saving, attempting, moving and grading circuit questions.
 *
 * The tests with the real grading service need the environment variables NGSPICE_RUNNER_URL and NGSPICE_SECRET.
 *
 * @package    qtype_ngspice
 * @category   test
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_ngspice
 * @covers     \qtype_ngspice_question
 */
final class question_test extends \advanced_testcase {
    /** @var \stdClass The quiz whose question bank holds the question. */
    private $quiz;

    /**
     * Makes the divider question in the question bank of a new quiz.
     *
     * @param array $changes Other values for the editing form
     * @return \stdClass
     */
    private function create_divider(array $changes = []): \stdClass {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $this->quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id, 'sumgrades' => 1, 'grade' => 10]);
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category(['contextid' => \context_module::instance($this->quiz->cmid)->id]);
        return $generator->create_question('ngspice', 'divider', ['category' => $category->id] + $changes);
    }

    /**
     * Attempts a question once.
     *
     * @param \stdClass $question
     * @param string $drawing
     * @param string $behaviour
     * @return \question_attempt
     */
    private function attempt(\stdClass $question, string $drawing, string $behaviour = 'deferredfeedback'): \question_attempt {
        $usage = question_engine::make_questions_usage_by_activity('qtype_ngspice', \context_system::instance());
        $usage->set_preferred_behaviour($behaviour);
        $slot = $usage->add_question(question_bank::load_question($question->id), 1);
        $usage->start_question($slot);
        $usage->process_action($slot, ['answer' => $drawing]);
        $usage->finish_all_questions();
        return $usage->get_question_attempt($slot);
    }

    /**
     * Uses the real grading service, or skips the test.
     */
    private function use_service(): void {
        if (!getenv('NGSPICE_RUNNER_URL')) {
            $this->markTestSkipped('NGSPICE_RUNNER_URL is not set.');
        }
        set_config('runnerurl', getenv('NGSPICE_RUNNER_URL'), 'qtype_ngspice');
        set_config('runnersecret', getenv('NGSPICE_SECRET'), 'qtype_ngspice');
    }

    /**
     * The form is saved as a question with two checks.
     */
    public function test_save(): void {
        $question = question_bank::load_question($this->create_divider()->id);
        $checks = json_decode($question->checks);
        $this->assertCount(2, $checks);
        $this->assertSame(['v(out)', 'With a 6 V supply'], array_column($checks, 'name'));
        $this->assertSame(['8', '4'], array_column($checks, 'expected'));
        $this->assertSame('.op', $checks[0]->analysis);
        $this->assertSame('R', $question->allowedparts);
    }

    /**
     * An answer is complete when the student changed something.
     */
    public function test_complete_response(): void {
        $question = question_bank::load_question($this->create_divider()->id);
        $this->assertFalse($question->is_complete_response([]));
        $this->assertFalse($question->is_complete_response(['answer' => '']));
        $this->assertFalse($question->is_complete_response(['answer' => qtype_ngspice_test_helper::START]));
        $solution = qtype_ngspice_test_helper::solution();
        $this->assertTrue($question->is_complete_response(['answer' => $solution]));
        $this->assertTrue($question->is_same_response(['answer' => $solution], ['answer' => str_replace("\n", "\r\n", $solution)]));
        $this->assertSame('V1 12; R1 1k; R2 2k', $question->summarise_response(['answer' => $solution]));
    }

    /**
     * Without the grading service the answer waits for a grade, with every behaviour.
     */
    public function test_needs_grading_without_the_service(): void {
        $question = $this->create_divider();
        set_config('runnerurl', '', 'qtype_ngspice');
        foreach (['deferredfeedback', 'immediatefeedback', 'adaptive', 'interactive'] as $behaviour) {
            $attempt = $this->attempt($question, qtype_ngspice_test_helper::solution(), $behaviour);
            $this->assertSame(\question_state::$needsgrading, $attempt->get_state(), $behaviour);
            $this->assertNull($attempt->get_fraction(), $behaviour);
        }
    }

    /**
     * An export and import keeps everything.
     */
    public function test_xml(): void {
        $question = $this->create_divider();
        $data = question_bank::load_question_data($question->id);
        $format = new \qformat_xml();
        $xml = '<?xml version="1.0" encoding="UTF-8"?><quiz>' . $format->writequestion($data) . '</quiz>';
        $imported = (new \qformat_xml())->readquestions([$xml])[0];
        $this->assertSame('ngspice', $imported->qtype);
        foreach (['startdrawing', 'solution', 'checks', 'allowedparts', 'lockstart', 'canrun'] as $field) {
            $this->assertSame(trim($data->options->$field), trim($imported->$field), $field);
        }
    }

    /**
     * Copying a quiz, which is a backup and a restore, copies the question.
     */
    public function test_backup_and_restore(): void {
        global $DB;
        $question = $this->create_divider();
        quiz_add_quiz_question($question->id, $this->quiz);
        duplicate_module(get_course($this->quiz->course), get_fast_modinfo($this->quiz->course)->get_cm($this->quiz->cmid));
        $fields = 'id, startdrawing, solution, checks, allowedparts';
        $rows = array_values($DB->get_records('qtype_ngspice_options', null, 'id', $fields));
        $this->assertCount(2, $rows);
        unset($rows[0]->id, $rows[1]->id);
        $this->assertEquals($rows[0], $rows[1]);
    }

    /**
     * The real service gives full, part and no marks.
     */
    public function test_real_grades(): void {
        $question = $this->create_divider();
        $this->use_service();
        $solution = qtype_ngspice_test_helper::solution();
        $expected = [
            [$solution, 1.0],
            // Twice the values divide in the same way.
            [str_replace(['0 1k', '1 2k'], ['0 10k', '1 20k'], $solution), 1.0],
            [str_replace('1 2k', '1 4k', $solution), 0.0],
            // A changed source is not the given circuit, even with 8 V at the output.
            [str_replace(['0 12', '1 2k'], ['0 16', '1 1k'], $solution), 0.0],
            [qtype_ngspice_test_helper::START . "\npart R R1 20 6 0 1k", 0.0],
        ];
        foreach ($expected as [$drawing, $fraction]) {
            $this->assertEqualsWithDelta($fraction, $this->attempt($question, $drawing)->get_fraction(), 1e-9, $drawing);
        }
    }

    /**
     * Expected values that the teacher leaves empty come from the solution.
     */
    public function test_expected_values_from_the_solution(): void {
        $this->resetAfterTest();
        $this->use_service();
        $question = $this->create_divider(['checkexpected' => ['', '', '']]);
        $checks = json_decode(question_bank::load_question($question->id)->checks);
        $this->assertSame(['8', '4'], array_column($checks, 'expected'));
    }
}
