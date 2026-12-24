<?php
// This program is free software: you can redistribute it and/or modify it under the terms of the
// GNU General Public License as published by the Free Software Foundation, version 3 or later.
// It is distributed WITHOUT ANY WARRANTY. See <https://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

/**
 * Backup of circuit questions.
 *
 * @package qtype_ngspice
 */
class backup_qtype_ngspice_plugin extends backup_qtype_plugin {
    /**
     * Structure of the question options.
     *
     * @return backup_plugin_element
     */
    protected function define_question_plugin_structure() {
        $plugin = $this->get_plugin_element(null, '../../qtype', 'ngspice');
        $wrapper = new backup_nested_element($this->get_recommended_name());
        $plugin->add_child($wrapper);
        $options = new backup_nested_element('ngspice', ['id'],
            ['startdrawing', 'solution', 'checks', 'allowedparts', 'lockstart', 'canrun']);
        $wrapper->add_child($options);
        $options->set_source_table('qtype_ngspice_options', ['questionid' => backup::VAR_PARENTID]);
        return $plugin;
    }
}
