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
 * Settings of the grading service.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext(
        'qtype_ngspice/runnerurl',
        new lang_string('runnerurl', 'qtype_ngspice'),
        new lang_string('runnerurl_desc', 'qtype_ngspice'),
        '',
        PARAM_URL
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'qtype_ngspice/runnersecret',
        new lang_string('runnersecret', 'qtype_ngspice'),
        new lang_string('runnersecret_desc', 'qtype_ngspice'),
        ''
    ));
    $settings->add(new admin_setting_heading(
        'qtype_ngspice/state',
        new lang_string('runnerstate', 'qtype_ngspice'),
        \qtype_ngspice\runner::state()
    ));
}
