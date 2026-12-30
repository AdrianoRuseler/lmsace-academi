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
 * Tests for the course images of the front page.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(output\core\course_renderer::class)]
final class course_renderer_test extends \advanced_testcase {
    /**
     * Available courses show their own image, or a generated one if they do not have any.
     */
    public function test_available_coursebox_image(): void {
        global $CFG, $PAGE;
        require_once($CFG->dirroot . '/course/renderer.php');
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $renderer = new output\core\course_renderer($PAGE, RENDERER_TARGET_GENERAL);

        $data = $renderer->available_coursebox(new \coursecat_helper(), new \core_course_list_element($course));
        $this->assertTrue($data['generatedimg']);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $data['imgurl']);

        get_file_storage()->create_file_from_pathname([
            'contextid' => \context_course::instance($course->id)->id,
            'component' => 'course',
            'filearea' => 'overviewfiles',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'course.png',
        ], $CFG->dirroot . '/theme/academi/pix/home/logo.png');
        $data = $renderer->available_coursebox(new \coursecat_helper(), new \core_course_list_element($course));
        $this->assertFalse($data['generatedimg']);
        $this->assertStringEndsWith('/course/overviewfiles/course.png', (string) $data['imgurl']);
    }

    /**
     * Without selected courses, the promoted courses block shows all the visible ones.
     */
    public function test_promoted_courses_empty_setting(): void {
        global $CFG, $PAGE, $SITE;
        require_once($CFG->dirroot . '/course/renderer.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $first = $generator->create_course(['fullname' => 'Course one']);
        $generator->create_course(['fullname' => 'Course two']);
        $generator->create_course(['fullname' => 'Course hidden', 'visible' => 0]);
        $PAGE->set_url('/');
        $PAGE->set_course($SITE);
        $PAGE->force_theme('academi');
        $PAGE->initialise_theme_and_output();
        $renderer = new output\core\course_renderer($PAGE, RENDERER_TARGET_GENERAL);

        // The setting is empty in a new site, because there were no courses when the theme was installed.
        $this->assertSame('', get_config('theme_academi', 'promotedcourses'));
        $html = $renderer->promoted_courses();
        $this->assertStringContainsString('Course one', $html);
        $this->assertStringContainsString('Course two', $html);
        $this->assertStringNotContainsString('Course hidden', $html);
        // Courses without an image show a generated one.
        $this->assertSame(2, substr_count($html, 'class="generated-img"'));
    }

    /**
     * The name on the course cards can be hidden if the course has an image, and it is escaped only once.
     */
    public function test_course_card_name(): void {
        global $CFG, $PAGE, $SITE;
        require_once($CFG->dirroot . '/course/renderer.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course(['fullname' => 'Arts & Health']);
        $this->getDataGenerator()->create_course(['fullname' => 'No image']);
        get_file_storage()->create_file_from_pathname([
            'contextid' => \context_course::instance($course->id)->id,
            'component' => 'course',
            'filearea' => 'overviewfiles',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'course.png',
        ], $CFG->dirroot . '/theme/academi/pix/home/logo.png');
        $PAGE->set_url('/');
        $PAGE->set_course($SITE);
        $PAGE->force_theme('academi');
        $PAGE->initialise_theme_and_output();
        $renderer = new output\core\course_renderer($PAGE, RENDERER_TARGET_GENERAL);

        foreach (['frontpage_available_courses', 'promoted_courses'] as $block) {
            set_config('coursecardname', 1, 'theme_academi');
            $this->assertMatchesRegularExpression('~>\s*Arts &amp; Health\s*</a>~', $renderer->$block());

            set_config('coursecardname', 0, 'theme_academi');
            $html = $renderer->$block();
            $this->assertDoesNotMatchRegularExpression('~>\s*Arts &amp; Health\s*</a>~', $html);
            $this->assertMatchesRegularExpression('~>\s*No image\s*</a>~', $html);
            // The link of the image still has a name.
            $this->assertStringContainsString('alt="Arts &amp; Health"', $html);
        }
    }
}
