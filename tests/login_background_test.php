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
 * Tests for the background image of the login page.
 *
 * @package    theme_academi
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_academi_get_extra_scss')]
final class login_background_test extends \advanced_testcase {
    /**
     * The uploaded image is used and, without one, the image of Boost.
     */
    public function test_login_background(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/boost/lib.php');
        require_once($CFG->dirroot . '/theme/academi/lib.php');
        $this->resetAfterTest();

        $label = get_string('aigeneratedimage', 'theme_boost');

        set_config('loginbackgroundimage', '', 'theme_boost');
        $scss = theme_academi_get_extra_scss(\theme_config::load('academi'));
        $this->assertMatchesRegularExpression('~background-image: url\(\'[^\']*login_background~', $scss);
        $this->assertStringContainsString($label, $scss);
        $this->assertStringNotContainsString('content: none', $scss);

        set_config('loginbackgroundimage', '/library.jpg', 'theme_boost');
        $scss = theme_academi_get_extra_scss(\theme_config::load('academi'));
        $this->assertMatchesRegularExpression('~background-image: url\(\'[^\']*library\.jpg~', $scss);
        $this->assertStringNotContainsString($label, $scss);
        $this->assertStringContainsString('content: none', $scss);
    }
}
