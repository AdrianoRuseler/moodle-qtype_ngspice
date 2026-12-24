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
 * Shows circuit questions.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_ngspice_renderer extends qtype_renderer {
    /**
     * A place for a board, filled by JavaScript.
     *
     * @param array $options For filter_ngspice/viewer mount()
     * @param string $input Hidden field, if the board has one
     * @return string
     */
    protected function board(array $options, string $input = ''): string {
        $id = html_writer::random_id('ngspice');
        $worker = new moodle_url('/filter/ngspice/vendor/worker.js');
        $this->page->requires->js_call_amd('qtype_ngspice/board', 'question', [$id, $worker->out(false)]);
        $board = html_writer::div(get_string('loading', 'qtype_ngspice'), '', ['data-region' => 'board']);
        return html_writer::div($input . $board, '', ['id' => $id, 'data-options' => json_encode($options)]);
    }

    #[\Override]
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        $question = $qa->get_question();
        $answer = (string) $qa->get_last_qt_var('answer', '');
        $field = $qa->get_qt_field_name('answer');
        $input = html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $field, 'value' => $answer]);
        $output = html_writer::div($question->format_questiontext($qa), 'qtext');
        $output .= $this->board([
            'original' => (string) $question->startdrawing,
            'saved' => $answer,
            'lock' => (bool) $question->lockstart,
            'allowed' => array_values(array_filter(explode(',', $question->allowedparts))),
            'readonly' => (bool) $options->readonly,
            'norun' => !$question->canrun,
        ], $options->readonly ? '' : $input);
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error(['answer' => $answer]), 'validationerror');
        }
        return $output;
    }

    #[\Override]
    public function specific_feedback(question_attempt $qa) {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        if (!$question->is_complete_response($response)) {
            return '';
        }
        $result = \qtype_ngspice\runner::evaluate($question, qtype_ngspice_question::plain($response['answer']));
        if ($result === null) {
            return html_writer::div(get_string('notgraded', 'qtype_ngspice'), 'alert alert-warning');
        }
        if ($result->problems) {
            return html_writer::tag('p', get_string('notsimulated', 'qtype_ngspice')) .
                html_writer::alist(array_map('s', $result->problems));
        }
        $table = new html_table();
        $table->attributes['class'] = 'generaltable w-auto';
        $table->head = [get_string('check', 'qtype_ngspice'), get_string('yourvalue', 'qtype_ngspice'), ''];
        foreach ($result->checks as $check) {
            $table->data[] = [s($check->name), $check->value === null ? $check->message :
                \qtype_ngspice\runner::format($check->value, $check->unit), $this->feedback_image($check->passed ? 1 : 0)];
        }
        return html_writer::table($table);
    }

    #[\Override]
    public function correct_response(question_attempt $qa) {
        $question = $qa->get_question();
        $lines = [];
        foreach (json_decode($question->checks) ?: [] as $check) {
            $expected = (float) \qtype_ngspice\runner::number($check->expected);
            $value = \qtype_ngspice\runner::format($expected, \qtype_ngspice\runner::unit($check));
            $lines[] = s($check->name) . ': ' . $value . " \u{00B1} " . s($check->tolerance);
        }
        return html_writer::tag('p', get_string('onesolution', 'qtype_ngspice')) . html_writer::alist($lines) .
            $this->board([
                'original' => (string) $question->solution,
                'saved' => '',
                'readonly' => true,
                'norun' => !$question->canrun,
            ]);
    }
}
