<?php
// This program is free software: you can redistribute it and/or modify it under the terms of the
// GNU General Public License as published by the Free Software Foundation, version 3 or later.
// It is distributed WITHOUT ANY WARRANTY. See <https://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

/**
 * Shows circuit questions.
 *
 * @package qtype_ngspice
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
        return html_writer::div($input . html_writer::div(get_string('loading', 'qtype_ngspice'), '', ['data-region' => 'board']), '',
            ['id' => $id, 'data-options' => json_encode($options)]);
    }

    #[\Override]
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        $question = $qa->get_question();
        $answer = (string) $qa->get_last_qt_var('answer', '');
        $input = html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $qa->get_qt_field_name('answer'), 'value' => $answer]);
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
            return html_writer::tag('p', get_string('notsimulated', 'qtype_ngspice')) . html_writer::alist(array_map('s', $result->problems));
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
            $lines[] = s($check->name) . ': ' . \qtype_ngspice\runner::format((float) \qtype_ngspice\runner::number($check->expected),
                \qtype_ngspice\runner::unit($check)) . " \u{00B1} " . s($check->tolerance);
        }
        return html_writer::tag('p', get_string('onesolution', 'qtype_ngspice')) . html_writer::alist($lines) .
            $this->board(['original' => (string) $question->solution, 'saved' => '', 'readonly' => true, 'norun' => !$question->canrun]);
    }
}
