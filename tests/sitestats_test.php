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
 * Tests for the front page site statistics.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(sitestats::class)]
final class sitestats_test extends \advanced_testcase {
    /**
     * Every available statistic has a name and can be counted.
     */
    public function test_all_options_can_be_counted(): void {
        $this->resetAfterTest();
        $options = sitestats::get_options();
        $this->assertArrayHasKey('users', $options);
        foreach ($options as $key => $name) {
            $this->assertNotEmpty($name);
            $this->assertGreaterThanOrEqual(0, sitestats::get_value($key), $key);
        }
        $this->assertCount(count($options), sitestats::export(array_keys($options)));
    }

    /**
     * Hidden content, deleted users and the guest are not counted.
     */
    public function test_counts(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();

        $course = $generator->create_course();
        $hidden = $generator->create_course(['visible' => 0]);
        $generator->create_module('assign', ['course' => $course->id]);
        $generator->create_module('assign', ['course' => $course->id], ['visible' => 0]);
        $generator->create_module('assign', ['course' => $hidden->id]);
        $generator->create_module('page', ['course' => $course->id]);
        $generator->create_module('qbank', ['course' => $course->id]);

        $student = $generator->create_and_enrol($course, 'student');
        $generator->enrol_user($student->id, $hidden->id, 'student');
        $generator->create_and_enrol($course, 'editingteacher');
        delete_user($generator->create_user());

        // The admin, the student and the teacher.
        $this->assertSame(3, sitestats::get_value('users'));
        $this->assertSame(1, sitestats::get_value('students'));
        $this->assertSame(1, sitestats::get_value('teachers'));
        $this->assertSame(3, sitestats::get_value('enrolments'));
        $this->assertSame(1, sitestats::get_value('courses'));
        $this->assertSame(1, sitestats::get_value('activities'));
        $this->assertSame(1, sitestats::get_value('resources'));
        $this->assertSame(2, sitestats::get_value('modules'));
        $this->assertSame(1, sitestats::get_value('assignments'));
    }

    /**
     * Only the known statistics are exported, in the display order.
     */
    public function test_export(): void {
        $this->resetAfterTest();
        $items = sitestats::export(['courses', 'unknown', 'users']);
        $this->assertSame(['users', 'courses'], array_column($items, 'key'));
        $this->assertSame([], sitestats::export(['']));
    }

    /**
     * The login panel shows the site statistics in place of the default ones about Moodle.
     */
    public function test_login_panel(): void {
        global $OUTPUT;
        $this->resetAfterTest();
        $context = [
            'showdefaultloginpanel' => true,
            'hasloginstats' => true,
            'loginstatstitle' => 'Site numbers',
            'loginstats' => sitestats::export(['users', 'courses']),
        ];
        $tagline = get_string('loginpaneltagline');

        $html = $OUTPUT->render_from_template('theme_academi/core/login_panel', $context);
        $this->assertSame(2, substr_count($html, 'class="login-site-stat"'));
        $this->assertStringNotContainsString($tagline, $html);

        $context['hasloginstats'] = false;
        $html = $OUTPUT->render_from_template('theme_academi/core/login_panel', $context);
        $this->assertStringNotContainsString('login-site-stat', $html);
        $this->assertStringContainsString($tagline, $html);
    }

    /**
     * Big numbers have a thousands separator.
     */
    public function test_format_number(): void {
        $this->assertSame('6924', sitestats::format_number(6924));
        $this->assertSame('12,345', sitestats::format_number(12345));
    }
}
