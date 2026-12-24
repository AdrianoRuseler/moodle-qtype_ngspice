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
 * English strings.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcheck'] = 'Add another check';
$string['allowedparts'] = 'Parts students can add';
$string['allowedparts_help'] = 'Ground, node names and ammeters are always available. Leave out sources unless the task needs them: a student could otherwise put a source on the output that gives the right voltage.';
$string['canrun'] = 'Students can run the simulation';
$string['check'] = 'Check';
$string['checkanalysis'] = 'Other analysis';
$string['checkanalysis_help'] = 'Leave empty to use the analysis chosen in your solution. Otherwise a SPICE line, for example .op, .tran 10u 5m, .ac dec 100 1 100k or .dc V1 0 5 0.1. The analysis the student chooses never counts for the grade.';
$string['checkat'] = 'At / level';
$string['checkat_help'] = '* Value at: the time (s), frequency (Hz) or swept value to read at. Empty: the last point. Not used for an operating point.
* Maximum, minimum, peak to peak, average, RMS: ignore everything before this point. Empty: use all.
* Where it crosses: the level to cross.

Numbers can be written as 1m, 4.7k or 10u.';
$string['checkchange'] = 'Change parts first';
$string['checkchange_help'] = 'Tests the circuit with other values, so that an answer that only fits one case does not pass. For example V1=10; R1=2k, or V1=DC 0 AC 1 for a frequency sweep.';
$string['checkexpected'] = 'Expected value';
$string['checkexpected_help'] = 'Leave empty to take the value from your solution. M means milli, as in SPICE: write 1meg for a million.';
$string['checkmeasure'] = 'Measure';
$string['checkname'] = 'Name shown to students';
$string['checkno'] = 'Check {$a}';
$string['checks'] = 'Checks';
$string['checksignal'] = 'Signal';
$string['checksignal_help'] = 'v(out): voltage of the node named "out". v(a,b): voltage between two nodes. i(VA1): current through an ammeter or source. For frequency sweeps also db(v(out)) and phase(v(out)). Put a node name in the starting circuit so that every student has that node.';
$string['checksintro'] = 'Each check measures one value in the student\'s circuit. The grade is the share of the weights of the checks that pass. Checks without a signal are ignored.';
$string['checktolerance'] = 'Tolerance';
$string['checktolerance_help'] = 'A percentage of the expected value, such as 2%, or a value, such as 10m.';
$string['checkweight'] = 'Weight';
$string['circuits'] = 'Circuits';
$string['copystart'] = 'Copy the starting circuit';
$string['erroranalysis'] = 'Use .op, .tran, .ac or .dc with plain numbers.';
$string['errorexpected'] = 'Your solution gives {$a}.';
$string['errornochecks'] = 'Add at least one check.';
$string['errornopart'] = 'There is no part called {$a} in the circuit.';
$string['errornosignal'] = '{$a} is not in the circuit.';
$string['errornosolution'] = 'Draw your solution.';
$string['errornovalue'] = 'No value could be measured.';
$string['errornumber'] = 'Enter a number, for example 5, 4.7k or 10u.';
$string['errorrunner'] = 'The grading service does not answer, so the expected values cannot be taken from your solution. Fill in the expected values, or ask your administrator to check the service.';
$string['errorsignal'] = 'Use v(node), v(a,b), i(source), db(...) or phase(...).';
$string['errorsolution'] = 'Your solution cannot be graded.';
$string['errorweight'] = 'The weight must be above 0.';
$string['givenchanged'] = '% was given in the task and must stay as it was.';
$string['loading'] = 'Loading the circuit...';
$string['lockstart'] = 'Keep the given parts';
$string['lockstart_help'] = 'Students can move the parts of the starting circuit, but not change or delete them.';
$string['measureat'] = 'Value at';
$string['measureavg'] = 'Average';
$string['measurecross'] = 'Where it crosses a level';
$string['measuremax'] = 'Maximum';
$string['measuremin'] = 'Minimum';
$string['measurepp'] = 'Peak to peak';
$string['measurerms'] = 'RMS';
$string['notallowed'] = '% is a part that this task does not allow.';
$string['notgraded'] = 'This circuit has not been graded yet. Your answer is saved, and your teacher can grade it later.';
$string['notsimulated'] = 'The circuit could not be graded:';
$string['onesolution'] = 'One possible solution:';
$string['pleasedraw'] = 'Please complete the circuit.';
$string['pluginname'] = 'Circuit (ngspice)';
$string['pluginname_help'] = 'Students draw a circuit, and the server simulates it with ngspice and checks the results.';
$string['pluginnameadding'] = 'Adding a circuit question';
$string['pluginnameediting'] = 'Editing a circuit question';
$string['pluginnamesummary'] = 'Students draw a circuit. The server simulates it with ngspice and compares voltages and currents with the expected values.';
$string['privacy:metadata'] = 'The circuit question type stores no personal data. Drawings are sent to the grading service of this site without names.';
$string['runnersecret'] = 'Secret of the grading service';
$string['runnersecret_desc'] = 'The same text as NGSPICE_SECRET of the service.';
$string['runnerstate'] = 'State of the grading service';
$string['runnerurl'] = 'Address of the grading service';
$string['runnerurl_desc'] = 'For example http://ngspice-runner:8095. Use an internal address that only Moodle can reach.';
$string['solution'] = 'Your solution';
$string['solution_help'] = 'A circuit that passes all checks. It is tested when you save, and shown to students as the right answer if the quiz allows it. Its analysis is used for grading.';
$string['startdrawing'] = 'Starting circuit';
$string['startdrawing_help'] = 'What students see first. Usually the sources, a ground and the node names that the checks use.';
$string['statedown'] = 'The grading service does not answer at this address.';
$string['statenone'] = 'Set the address and the secret, save, and look here again.';
$string['stateok'] = 'The grading service works.';
$string['statesecret'] = 'The grading service answers, but the secret is not the same.';
$string['toolarge'] = 'The circuit is too large.';
$string['yourvalue'] = 'Your circuit';
