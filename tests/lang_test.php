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

namespace theme_academi;

/**
 * Tests for the language keys in the settings.
 *
 * @package    theme_academi
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_academi_lang')]
final class lang_test extends \advanced_testcase {
    /**
     * A key is replaced with its string, also inside the paragraph of the text editor, and other texts are kept.
     */
    public function test_lang(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/academi/lib.php');

        $expected = get_string('mspot_offerdesc', 'theme_academi');
        $this->assertSame($expected, theme_academi_lang('lang:mspot_offerdesc'));
        $this->assertSame($expected, theme_academi_lang("<p>lang:mspot_offerdesc</p>\n"));

        foreach (['', '<p>My own text</p>', 'lang:not_a_key', 'See lang:mspot_offer'] as $text) {
            $this->assertSame($text, theme_academi_lang($text));
        }
    }
}
