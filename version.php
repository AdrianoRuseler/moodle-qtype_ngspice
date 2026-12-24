<?php
// This program is free software: you can redistribute it and/or modify it under the terms of the
// GNU General Public License as published by the Free Software Foundation, version 3 or later.
// It is distributed WITHOUT ANY WARRANTY. See <https://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

$plugin->component    = 'qtype_ngspice';
$plugin->version      = 2026122302;
$plugin->requires     = 2024100700; // Moodle 4.5.
$plugin->maturity     = MATURITY_ALPHA;
$plugin->release      = '0.1.2';
$plugin->dependencies = ['filter_ngspice' => 2026122306];
