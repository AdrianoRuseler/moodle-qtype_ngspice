<?php
// This program is free software: you can redistribute it and/or modify it under the terms of the
// GNU General Public License as published by the Free Software Foundation, version 3 or later.
// It is distributed WITHOUT ANY WARRANTY. See <https://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

/**
 * Restore of circuit questions.
 *
 * @package qtype_ngspice
 */
class restore_qtype_ngspice_plugin extends restore_qtype_plugin {
    /**
     * Paths of the question options.
     *
     * @return restore_path_element[]
     */
    protected function define_question_plugin_structure() {
        return [new restore_path_element('ngspice', $this->get_pathfor('/ngspice'))];
    }

    /**
     * Restores the options of a question that did not exist on this site.
     *
     * @param array $data
     */
    public function process_ngspice($data) {
        global $DB;
        $data = (object) $data;
        $oldid = $data->id;
        if ($this->get_mappingid('question_created', $this->get_old_parentid('question'))) {
            $data->questionid = $this->get_new_parentid('question');
            $this->set_mapping('qtype_ngspice_options', $oldid, $DB->insert_record('qtype_ngspice_options', $data));
        }
    }
}
