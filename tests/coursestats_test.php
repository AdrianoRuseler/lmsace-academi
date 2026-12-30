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
 * Tests for the statistics over the course cards.
 *
 * @package   theme_academi
 * @copyright 2026 Adriano Ruseler
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(coursestats::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(admin_setting_limitedcheckboxes::class)]
final class coursestats_test extends \advanced_testcase {
    /**
     * Every available statistic has a name and can be counted.
     */
    public function test_all_options_can_be_counted(): void {
        $this->resetAfterTest();
        $id = (int) $this->getDataGenerator()->create_course(['startdate' => time(), 'enddate' => time() + DAYSECS])->id;
        foreach (coursestats::get_options() as $key => $name) {
            $this->assertNotEmpty($name);
            $items = coursestats::export([$id], [$key]);
            $this->assertSame([$key], array_column($items[$id], 'key'));
            $this->assertSame($name, $items[$id][0]['label']);
        }
    }

    /**
     * Each course has its own numbers.
     */
    public function test_counts(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();

        $course = $generator->create_course(['numsections' => 3]);
        $other = $generator->create_course(['numsections' => 1]);
        $generator->create_module('assign', ['course' => $course->id]);
        $generator->create_module('assign', ['course' => $course->id], ['visible' => 0]);
        $generator->create_module('page', ['course' => $course->id]);
        $generator->create_module('page', ['course' => $other->id]);

        $student = $generator->create_and_enrol($course, 'student');
        $generator->create_and_enrol($course, 'student');
        $generator->create_and_enrol($course, 'editingteacher');
        delete_user($generator->create_and_enrol($course, 'student'));
        $completion = ['userid' => $student->id, 'course' => $course->id, 'timecompleted' => time()];
        $DB->insert_record('course_completions', (object) $completion);

        $expected = [
            'enrolled' => [3, 0],
            'newenrolments' => [3, 0],
            'activeusers' => [0, 0],
            'students' => [2, 0],
            'teachers' => [1, 0],
            'completions' => [1, 0],
            'completionrate' => [50, 0],
            'sections' => [3, 1],
            'activities' => [1, 0],
            'resources' => [1, 1],
            'modules' => [2, 1],
            'assignments' => [1, 0],
        ];
        foreach ($expected as $key => $values) {
            $this->assertSame($values, array_values(coursestats::get_values($key, [$course->id, $other->id])), $key);
        }
    }

    /**
     * Only the known statistics are exported, in the display order and up to the maximum. Dates that are not set are left out.
     */
    public function test_export(): void {
        $this->resetAfterTest();
        $id = $this->getDataGenerator()->create_course(['startdate' => time(), 'enddate' => 0])->id;
        $keys = fn($selected) => array_column(coursestats::export([$id], $selected)[$id], 'key');

        $this->assertSame(['students', 'sections'], $keys(['sections', 'unknown', 'students']));
        $this->assertSame(['startdate'], $keys(['startdate', 'enddate']));
        $this->assertSame([], $keys(['']));
        $this->assertCount(coursestats::MAX, $keys(array_keys(coursestats::get_options())));
        $this->assertSame([], coursestats::export([], ['students']));
    }

    /**
     * The names come first and are not escaped, because the template does it.
     */
    public function test_names(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course(['fullname' => 'Arts & Health', 'shortname' => 'A&H']);
        $items = coursestats::export([$course->id], ['students', 'shortname', 'fullname'])[$course->id];
        $this->assertSame(['Arts & Health', 'A&H', '0'], array_column($items, 'value'));
        $this->assertSame([true, true, false], array_column($items, 'isname'));
    }

    /**
     * More than the maximum cannot be saved.
     */
    public function test_setting_limit(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $choices = ['a' => 'A', 'b' => 'B', 'c' => 'C'];
        $setting = new admin_setting_limitedcheckboxes('theme_academi/limited', '', '', [], $choices, 2);

        $this->assertSame('', $setting->write_setting(['xxxxx' => 1, 'a' => 1, 'c' => 1]));
        $this->assertNotSame('', $setting->write_setting(['a' => 1, 'b' => 1, 'c' => 1]));
        $this->assertSame('a,c', get_config('theme_academi', 'limited'));
    }
}
