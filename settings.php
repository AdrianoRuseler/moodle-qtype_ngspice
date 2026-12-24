<?php
// This program is free software: you can redistribute it and/or modify it under the terms of the
// GNU General Public License as published by the Free Software Foundation, version 3 or later.
// It is distributed WITHOUT ANY WARRANTY. See <https://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext('qtype_ngspice/runnerurl', new lang_string('runnerurl', 'qtype_ngspice'),
        new lang_string('runnerurl_desc', 'qtype_ngspice'), '', PARAM_URL));
    $settings->add(new admin_setting_configpasswordunmask('qtype_ngspice/runnersecret',
        new lang_string('runnersecret', 'qtype_ngspice'), new lang_string('runnersecret_desc', 'qtype_ngspice'), ''));
    $settings->add(new admin_setting_heading('qtype_ngspice/state', new lang_string('runnerstate', 'qtype_ngspice'),
        \qtype_ngspice\runner::state()));
}
