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

use qtype_ngspice\runner;

/**
 * Editing form of circuit questions.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_ngspice_edit_form extends question_edit_form {
    #[\Override]
    protected function definition_inner($mform) {
        global $PAGE;
        $mform->addElement('header', 'circuitheader', get_string('circuits', 'qtype_ngspice'));
        $mform->setExpanded('circuitheader');
        foreach (['startdrawing' => '.op', 'solution' => ''] as $name => $default) {
            $attributes = ['rows' => 6, 'cols' => 60, 'data-copy' => get_string('copystart', 'qtype_ngspice')];
            $mform->addElement('textarea', $name, get_string($name, 'qtype_ngspice'), $attributes);
            $mform->setType($name, PARAM_RAW);
            $mform->setDefault($name, $default);
            $mform->addHelpButton($name, $name, 'qtype_ngspice');
        }
        $parts = [];
        foreach (runner::PARTS as $type) {
            $parts[$type] = get_string('part' . strtolower($type), 'filter_ngspice');
        }
        $attributes = ['multiple' => true, 'size' => 8];
        $mform->addElement('select', 'allowedlist', get_string('allowedparts', 'qtype_ngspice'), $parts, $attributes);
        $mform->setDefault('allowedlist', ['R', 'C', 'L']);
        $mform->addHelpButton('allowedlist', 'allowedparts', 'qtype_ngspice');
        $mform->addElement('selectyesno', 'lockstart', get_string('lockstart', 'qtype_ngspice'));
        $mform->setDefault('lockstart', 1);
        $mform->addHelpButton('lockstart', 'lockstart', 'qtype_ngspice');
        $mform->addElement('selectyesno', 'canrun', get_string('canrun', 'qtype_ngspice'));
        $mform->setDefault('canrun', 1);

        $mform->addElement('header', 'checksheader', get_string('checks', 'qtype_ngspice'));
        $mform->setExpanded('checksheader');
        $mform->addElement('static', 'checksintro', '', get_string('checksintro', 'qtype_ngspice'));
        $measures = [];
        foreach (runner::MEASURES as $measure) {
            $measures[$measure] = get_string('measure' . $measure, 'qtype_ngspice');
        }
        $text = fn($name, $size, $holder = '') => $mform->createElement(
            'text',
            $name,
            get_string($name, 'qtype_ngspice'),
            ['size' => $size, 'placeholder' => $holder]
        );
        $title = html_writer::tag('strong', get_string('checkno', 'qtype_ngspice', '{no}'));
        $elements = [
            $mform->createElement('static', 'checktitle', $title),
            $text('checksignal', 20, 'v(out)'),
            $mform->createElement('select', 'checkmeasure', get_string('checkmeasure', 'qtype_ngspice'), $measures),
            $text('checkat', 10),
            $text('checkexpected', 10),
            $text('checktolerance', 10, '2%'),
            $text('checkweight', 5),
            $text('checkname', 40),
            $text('checkchange', 40, 'V1=10; R1=2k'),
            $text('checkanalysis', 40),
        ];
        $options = [];
        foreach (['signal', 'at', 'expected', 'tolerance', 'name', 'change', 'analysis'] as $name) {
            $options['check' . $name] = ['type' => PARAM_RAW_TRIMMED];
        }
        $options['checkweight'] = ['type' => PARAM_FLOAT, 'default' => 1];
        $options['checktolerance']['default'] = '2%';
        foreach (['signal', 'at', 'expected', 'tolerance', 'change', 'analysis'] as $name) {
            $options['check' . $name]['helpbutton'] = ['check' . $name, 'qtype_ngspice'];
        }
        foreach (['name', 'change', 'analysis'] as $name) {
            $options['check' . $name]['advanced'] = true;
        }
        $count = isset($this->question->options->checks) ? count(json_decode($this->question->options->checks) ?: []) : 0;
        $add = get_string('addcheck', 'qtype_ngspice');
        $this->repeat_elements($elements, max(2, $count), $options, 'nochecks', 'addchecks', 1, $add, true);

        $worker = new moodle_url('/filter/ngspice/vendor/worker.js');
        $PAGE->requires->js_call_amd('qtype_ngspice/board', 'form', [$worker->out(false)]);
    }

    #[\Override]
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        if (isset($question->options->checks)) {
            foreach (['startdrawing', 'solution', 'lockstart', 'canrun'] as $name) {
                $question->$name = $question->options->$name;
            }
            $question->allowedlist = explode(',', $question->options->allowedparts);
            foreach (json_decode($question->options->checks) ?: [] as $i => $check) {
                foreach ($check as $name => $value) {
                    $question->{'check' . $name}[$i] = $value;
                }
            }
        }
        return $question;
    }

    #[\Override]
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (!preg_match('/^part /m', $data['solution'])) {
            $errors['solution'] = get_string('errornosolution', 'qtype_ngspice');
        }
        $checks = qtype_ngspice::checks_from_form($data);
        if (!$checks) {
            $errors['checksignal[0]'] = get_string('errornochecks', 'qtype_ngspice');
        }
        $blank = false;
        foreach ($data['checksignal'] as $i => $signal) {
            if ($signal === '') {
                continue;
            }
            if (!preg_match('/^((db|phase)\(\s*)?(v\(\s*\w+\s*(,\s*\w+\s*)?\)|i\(\s*\w+\s*\))(?(1)\s*\))$/i', $signal)) {
                $errors["checksignal[$i]"] = get_string('errorsignal', 'qtype_ngspice');
            }
            $at = $data['checkat'][$i];
            if ($at !== '' && runner::number($at) === null || $at === '' && $data['checkmeasure'][$i] === 'cross') {
                $errors["checkat[$i]"] = get_string('errornumber', 'qtype_ngspice');
            }
            $expected = $data['checkexpected'][$i];
            $blank = $blank || $expected === '';
            if ($expected !== '' && runner::number($expected) === null) {
                $errors["checkexpected[$i]"] = get_string('errornumber', 'qtype_ngspice');
            }
            if (runner::tolerance($data['checktolerance'][$i] ?: '2%', 1) === null) {
                $errors["checktolerance[$i]"] = get_string('errornumber', 'qtype_ngspice');
            }
            if ($data['checkweight'][$i] <= 0) {
                $errors["checkweight[$i]"] = get_string('errorweight', 'qtype_ngspice');
            }
            $analysis = $data['checkanalysis'][$i];
            if ($analysis !== '' && !preg_match('/^\.(op|tran|ac|dc)\b[\w\s.+-]*$/i', $analysis)) {
                $errors["checkanalysis[$i]"] = get_string('erroranalysis', 'qtype_ngspice');
            }
        }
        if ($errors) {
            return $errors;
        }
        // The solution has to pass its own checks.
        $question = (object) [
            'startdrawing' => $data['startdrawing'],
            'checks' => json_encode($checks),
            'lockstart' => $data['lockstart'],
            'allowedparts' => implode(',', $data['allowedlist'] ?? []),
        ];
        $result = runner::evaluate($question, qtype_ngspice_question::plain($data['solution']));
        if ($result === null) {
            if ($blank) {
                $errors['solution'] = get_string('errorrunner', 'qtype_ngspice');
            }
            return $errors;
        }
        if ($result->problems) {
            $errors['solution'] = get_string('errorsolution', 'qtype_ngspice') . ' ' . s(implode(' ', $result->problems));
            return $errors;
        }
        $rows = array_keys(array_filter($data['checksignal'], fn($signal) => $signal !== ''));
        foreach ($result->checks as $n => $check) {
            if ($check->value === null) {
                $errors["checksignal[{$rows[$n]}]"] = $check->message;
            } else if ($check->expected !== '' && !$check->passed) {
                $errors["checkexpected[{$rows[$n]}]"] = get_string(
                    'errorexpected',
                    'qtype_ngspice',
                    runner::format($check->value, $check->unit)
                );
            }
        }
        return $errors;
    }

    #[\Override]
    public function qtype() {
        return 'ngspice';
    }
}
