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

namespace qtype_ngspice;

/**
 * Tests that the languages have the same strings.
 *
 * @package    qtype_ngspice
 * @category   test
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class lang_test extends \basic_testcase {
    /**
     * Every language has every string, with the same placeholders.
     */
    public function test_language_strings_are_complete(): void {
        $read = function (string $language): array {
            $string = [];
            include(__DIR__ . "/../lang/$language/qtype_ngspice.php");
            ksort($string);
            return $string;
        };
        $english = $read('en');
        $portuguese = $read('pt_br');
        $this->assertSame(array_keys($english), array_keys($portuguese));
        foreach ($english as $key => $text) {
            foreach (['%', '{$a}'] as $mark) {
                $this->assertSame(substr_count($text, $mark), substr_count($portuguese[$key], $mark), $key);
            }
        }
    }
}
