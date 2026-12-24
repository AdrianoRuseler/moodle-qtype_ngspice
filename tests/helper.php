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

/**
 * Circuit questions for tests.
 *
 * @package    qtype_ngspice
 * @category   test
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_ngspice_test_helper extends question_test_helper {
    /** @var string What the student gets: a 12 V source, a ground and an output node. */
    const START = "part V V1 5 8 0 12\npart GND - 5 12 0\npart LABEL - 14 8 0 out\nwire 5 10 5 12 h\n.op";

    /** @var string The resistors that turn it into 8 V. */
    const RESISTORS = "part R R1 9 6 0 1k\npart R R2 14 10 1 2k\nwire 5 6 7 6 h\nwire 11 6 14 8 h\nwire 14 12 5 12 h\n.op";

    #[\Override]
    public function get_test_questions() {
        return ['divider'];
    }

    /**
     * The solution: the starting circuit with both resistors.
     *
     * @return string
     */
    public static function solution(): string {
        return str_replace('.op', self::RESISTORS, self::START);
    }

    /**
     * What the editing form sends for a voltage divider that has to give 8 V.
     *
     * @return stdClass
     */
    public static function get_ngspice_question_form_data_divider() {
        $form = new stdClass();
        $form->name = 'Divider';
        $form->questiontext = ['text' => '<p>Make 8 V at out.</p>', 'format' => FORMAT_HTML];
        $form->generalfeedback = ['text' => '', 'format' => FORMAT_HTML];
        $form->defaultmark = 1;
        $form->penalty = 0;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        $form->startdrawing = self::START;
        $form->solution = self::solution();
        $form->allowedlist = ['R'];
        $form->lockstart = 1;
        $form->canrun = 1;
        $form->checksignal = ['v(out)', 'v(out)', ''];
        $form->checkmeasure = ['at', 'at', 'at'];
        $form->checkat = ['', '', ''];
        $form->checkexpected = ['8', '4', ''];
        $form->checktolerance = ['2%', '2%', ''];
        $form->checkweight = [3, 1, 1];
        $form->checkname = ['', 'With a 6 V supply', ''];
        $form->checkchange = ['', 'V1=6', ''];
        $form->checkanalysis = ['', '', ''];
        return $form;
    }
}
