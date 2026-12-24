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

require_once($CFG->dirroot . '/question/type/questionbase.php');

/**
 * A circuit question in an attempt.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_ngspice_question extends question_graded_automatically {
    /** @var string */
    public $startdrawing;
    /** @var string */
    public $solution;
    /** @var string JSON */
    public $checks;
    /** @var string */
    public $allowedparts;
    /** @var int */
    public $lockstart;
    /** @var int */
    public $canrun;

    #[\Override]
    public function make_behaviour(question_attempt $qa, $preferredbehaviour) {
        // Behaviours with several tries have no way to wait for a grade when the service is down, and would take marks off.
        if (in_array($preferredbehaviour, ['adaptive', 'adaptivenopenalty', 'interactive'])) {
            $preferredbehaviour = 'immediatefeedback';
        }
        return parent::make_behaviour($qa, $preferredbehaviour);
    }

    #[\Override]
    public function get_expected_data() {
        return ['answer' => PARAM_RAW];
    }

    #[\Override]
    public function get_correct_response() {
        return ['answer' => $this->solution];
    }

    #[\Override]
    public function is_complete_response(array $response) {
        $answer = self::plain($response['answer'] ?? '');
        return $answer !== '' && $answer !== self::plain($this->startdrawing);
    }

    #[\Override]
    public function get_validation_error(array $response) {
        return $this->is_complete_response($response) ? '' : get_string('pleasedraw', 'qtype_ngspice');
    }

    #[\Override]
    public function is_same_response(array $prevresponse, array $newresponse) {
        return self::plain($prevresponse['answer'] ?? '') === self::plain($newresponse['answer'] ?? '');
    }

    #[\Override]
    public function summarise_response(array $response) {
        if (!$this->is_complete_response($response)) {
            return null;
        }
        preg_match_all('/^part (?!GND|LABEL)\S+ (\S+) \S+ \S+ \S+ ?(.*)$/m', self::plain($response['answer']), $m, PREG_SET_ORDER);
        return implode('; ', array_map(fn($p) => trim($p[1] . ' ' . $p[2]), $m));
    }

    #[\Override]
    public function grade_response(array $response) {
        $result = \qtype_ngspice\runner::evaluate($this, self::plain($response['answer']));
        if ($result === null) {
            // No grade yet: a teacher can regrade the attempt, or grade it by hand.
            return [null, question_state::$needsgrading];
        }
        return [$result->fraction, question_state::graded_state_for_fraction($result->fraction)];
    }

    /**
     * The drawing with one kind of line end.
     *
     * @param string|null $text
     * @return string
     */
    public static function plain($text): string {
        return trim(str_replace(["\r\n", "\r"], "\n", (string) $text));
    }
}
