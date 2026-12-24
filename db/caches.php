<?php
// This program is free software: you can redistribute it and/or modify it under the terms of the
// GNU General Public License as published by the Free Software Foundation, version 3 or later.
// It is distributed WITHOUT ANY WARRANTY. See <https://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

$definitions = [
    // Results of gradings, so that a review page does not simulate again.
    'results' => ['mode' => cache_store::MODE_APPLICATION, 'simplekeys' => true, 'simpledata' => true],
];
