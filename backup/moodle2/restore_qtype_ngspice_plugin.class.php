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
 * Restore of circuit questions.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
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
