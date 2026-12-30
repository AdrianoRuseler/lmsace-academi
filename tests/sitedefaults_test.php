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
 * Tests for the default settings of the Sophia portal.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(sitedefaults::class)]
final class sitedefaults_test extends \advanced_testcase {
    /**
     * A new installation gets every default value and image.
     */
    public function test_installed_values(): void {
        $config = (array) get_config('theme_academi');
        foreach (sitedefaults::get() as $name => $value) {
            $this->assertArrayHasKey($name, $config);
            $this->assertEquals($value, $config[$name], $name);
        }

        $fs = get_file_storage();
        foreach (sitedefaults::IMAGES as $name => $filename) {
            $this->assertSame('/' . $filename, $config[$name]);
            $contextid = \context_system::instance()->id;
            $this->assertTrue($fs->file_exists($contextid, 'theme_academi', $name, 0, '/', $filename), $name);
        }
    }

    /**
     * Images chosen by the administrator are kept.
     */
    public function test_install_images_keeps_existing(): void {
        $this->resetAfterTest();
        set_config('logo', '/custom.png', 'theme_academi');
        sitedefaults::install_images();
        $this->assertSame('/custom.png', get_config('theme_academi', 'logo'));
    }

    /**
     * Every default value that is a language key has its string.
     */
    public function test_language_keys(): void {
        $keys = preg_filter('/^lang:/', '', sitedefaults::get());
        $this->assertArrayHasKey('slide1caption', $keys);
        foreach ($keys as $name => $key) {
            $this->assertTrue(get_string_manager()->string_exists($key, 'theme_academi'), $name);
        }
    }
}
