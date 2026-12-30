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
 * Site statistics shown on the front page.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_academi;

/**
 * Counts the site statistics that can be shown on the front page.
 */
class sitestats {
    /** @var string[] Statistic key => Font Awesome icon name, in display order. */
    protected const ICONS = [
        // Users.
        'users' => 'users',
        'activeusers' => 'user-check',
        'onlineusers' => 'signal',
        'newusers' => 'user-plus',
        'students' => 'user-graduate',
        'teachers' => 'chalkboard-user',
        'countries' => 'earth-americas',
        'cohorts' => 'people-group',
        // Courses.
        'courses' => 'server',
        'categories' => 'folder-tree',
        'enrolments' => 'id-card',
        'coursecompletions' => 'graduation-cap',
        'groups' => 'user-group',
        // Course content.
        'activities' => 'pencil',
        'resources' => 'file-lines',
        'modules' => 'shapes',
        'activitycompletions' => 'square-check',
        // Forum.
        'forums' => 'comments',
        'discussions' => 'comment-dots',
        'posts' => 'message',
        // Assignment.
        'assignments' => 'file-pen',
        'submissions' => 'file-arrow-up',
        // Quiz.
        'quizzes' => 'list-check',
        'quizattempts' => 'stopwatch',
        'questions' => 'circle-question',
        // Others.
        'badges' => 'award',
        'issuedbadges' => 'medal',
        'blogposts' => 'blog',
        'competencies' => 'bullseye',
    ];

    /** @var string[] Statistic key => activity module that must be installed. */
    protected const REQUIREDMODULES = [
        'forums' => 'forum',
        'discussions' => 'forum',
        'posts' => 'forum',
        'assignments' => 'assign',
        'submissions' => 'assign',
        'quizzes' => 'quiz',
        'quizattempts' => 'quiz',
    ];

    /** @var int Numbers from this value on are shown with a thousands separator. */
    protected const SEPARATORFROM = 10000;

    /**
     * Names of the statistics available on this site, in display order.
     *
     * @return string[] statistic key => name.
     */
    public static function get_options(): array {
        $installed = \core_component::get_plugin_list('mod');
        $options = [];
        foreach (array_keys(self::ICONS) as $key) {
            $module = self::REQUIREDMODULES[$key] ?? null;
            if ($module === null || isset($installed[$module])) {
                $options[$key] = get_string('sitestats_' . $key, 'theme_academi');
            }
        }
        return $options;
    }

    /**
     * Template data for the statistics selected in the theme settings.
     *
     * @return array[] same format as {@see self::export()}.
     */
    public static function export_selected(): array {
        return self::export(explode(',', (string) theme_academi_get_setting('sitestatsitems')));
    }

    /**
     * Template data for the given statistics.
     *
     * @param string[] $keys statistics to show. Unknown or unavailable ones are ignored.
     * @return array[] list of items with key, icon, label and value.
     */
    public static function export(array $keys): array {
        $items = [];
        foreach (self::get_options() as $key => $label) {
            if (in_array($key, $keys, true)) {
                $items[] = [
                    'key' => $key,
                    'icon' => self::ICONS[$key],
                    'label' => $label,
                    'value' => self::format_number(self::get_value($key)),
                ];
            }
        }
        return $items;
    }

    /**
     * Value of a statistic, cached for a few minutes.
     *
     * @param string $key statistic key.
     * @return int
     */
    public static function get_value(string $key): int {
        $cache = \cache::make('theme_academi', 'sitestats');
        $value = $cache->get($key);
        if ($value === false) {
            $value = self::count($key);
            $cache->set($key, $value);
        }
        return (int) $value;
    }

    /**
     * Format a number for display in the current language.
     *
     * @param int $number
     * @return string
     */
    public static function format_number(int $number): string {
        if ($number < self::SEPARATORFROM) {
            return (string) $number;
        }
        return number_format($number, 0, '', get_string('thousandssep', 'langconfig'));
    }

    /**
     * Count a statistic in the database.
     *
     * @param string $key statistic key.
     * @return int
     */
    protected static function count(string $key): int {
        global $DB;

        switch ($key) {
            case 'users':
                return self::count_users();
            case 'activeusers':
                return self::count_users('lastaccess > :since', ['since' => time() - 30 * DAYSECS]);
            case 'onlineusers':
                return self::count_users('lastaccess > :since', ['since' => time() - 5 * MINSECS]);
            case 'newusers':
                return self::count_users('timecreated > :since', ['since' => time() - 30 * DAYSECS]);
            case 'students':
                return self::count_users_by_archetype(['student']);
            case 'teachers':
                return self::count_users_by_archetype(['teacher', 'editingteacher']);
            case 'countries':
                return $DB->count_records_sql("SELECT COUNT(DISTINCT country) FROM {user} WHERE deleted = 0 AND country <> ''");
            case 'cohorts':
                return $DB->count_records('cohort', ['visible' => 1]);
            case 'courses':
                return $DB->count_records_select('course', 'id <> :siteid AND visible = 1', ['siteid' => SITEID]);
            case 'categories':
                return $DB->count_records('course_categories', ['visible' => 1]);
            case 'enrolments':
                // A user enrolled in a course by two methods counts once.
                return $DB->count_records_sql(
                    "SELECT COUNT(1)
                       FROM (SELECT DISTINCT ue.userid, e.courseid
                               FROM {user_enrolments} ue
                               JOIN {enrol} e ON e.id = ue.enrolid
                               JOIN {user} u ON u.id = ue.userid
                              WHERE ue.status = 0 AND e.status = 0 AND u.deleted = 0) enrolments"
                );
            case 'coursecompletions':
                return $DB->count_records_select('course_completions', 'timecompleted IS NOT NULL');
            case 'groups':
                return $DB->count_records('groups');
            case 'activities':
                return self::count_modules(fn($name) => !self::is_resource($name));
            case 'resources':
                return self::count_modules(fn($name) => self::is_resource($name));
            case 'modules':
                return self::count_modules(fn($name) => true);
            case 'activitycompletions':
                return $DB->count_records_select('course_modules_completion', 'completionstate > 0');
            case 'forums':
                return self::count_modules(fn($name) => $name === 'forum');
            case 'discussions':
                return $DB->count_records('forum_discussions');
            case 'posts':
                return $DB->count_records('forum_posts', ['deleted' => 0]);
            case 'assignments':
                return self::count_modules(fn($name) => $name === 'assign');
            case 'submissions':
                // A team submission has one record for the team (no user) and others for its members.
                return $DB->count_records_sql(
                    "SELECT COUNT(1)
                       FROM {assign_submission} s
                       JOIN {assign} a ON a.id = s.assignment
                      WHERE s.latest = 1 AND s.status = :status
                            AND ((a.teamsubmission = 0 AND s.userid <> 0) OR (a.teamsubmission <> 0 AND s.userid = 0))",
                    ['status' => 'submitted']
                );
            case 'quizzes':
                return self::count_modules(fn($name) => $name === 'quiz');
            case 'quizattempts':
                return $DB->count_records('quiz_attempts', ['preview' => 0, 'state' => 'finished']);
            case 'questions':
                return $DB->count_records('question_bank_entries');
            case 'badges':
                // Active badges: 1 is active and 3 is active and locked, see badgeslib.php.
                return $DB->count_records_select('badge', 'status IN (1, 3)');
            case 'issuedbadges':
                return $DB->count_records('badge_issued');
            case 'blogposts':
                return $DB->count_records_select(
                    'post',
                    'module = :module AND publishstate <> :draft',
                    ['module' => 'blog', 'draft' => 'draft']
                );
            case 'competencies':
                return $DB->count_records('competency');
            default:
                throw new \coding_exception('Unknown site statistic: ' . $key);
        }
    }

    /**
     * Count the confirmed user accounts, without the guest and deleted ones.
     *
     * @param string $where extra SQL condition.
     * @param array $params parameters of the extra condition.
     * @return int
     */
    protected static function count_users(string $where = '1 = 1', array $params = []): int {
        global $CFG, $DB;
        return $DB->count_records_select(
            'user',
            'deleted = 0 AND confirmed = 1 AND id <> :guestid AND ' . $where,
            ['guestid' => $CFG->siteguest] + $params
        );
    }

    /**
     * Count the different users with a role of the given archetypes in any course.
     *
     * @param string[] $archetypes role archetypes.
     * @return int
     */
    protected static function count_users_by_archetype(array $archetypes): int {
        global $DB;
        [$insql, $params] = $DB->get_in_or_equal($archetypes, SQL_PARAMS_NAMED);
        return $DB->count_records_sql(
            "SELECT COUNT(DISTINCT ra.userid)
               FROM {role_assignments} ra
               JOIN {role} r ON r.id = ra.roleid
               JOIN {context} ctx ON ctx.id = ra.contextid
               JOIN {user} u ON u.id = ra.userid
              WHERE u.deleted = 0 AND ctx.contextlevel = :contextlevel AND r.archetype $insql",
            ['contextlevel' => CONTEXT_COURSE] + $params
        );
    }

    /**
     * Count the visible activities and resources in visible courses.
     *
     * @param callable $filter receives a module name and returns whether to count it.
     * @return int
     */
    protected static function count_modules(callable $filter): int {
        global $DB;

        $ids = self::get_module_ids($filter);
        if (!$ids) {
            return 0;
        }

        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        return $DB->count_records_sql(
            "SELECT COUNT(1)
               FROM {course_modules} cm
               JOIN {course} c ON c.id = cm.course
              WHERE c.id <> :siteid AND c.visible = 1 AND cm.visible = 1 AND cm.deletioninprogress = 0
                    AND cm.module $insql",
            ['siteid' => SITEID] + $params
        );
    }

    /**
     * Ids of the installed modules that users see as course content.
     *
     * @param callable $filter receives a module name and returns whether to include it.
     * @return int[]
     */
    public static function get_module_ids(callable $filter): array {
        global $DB;

        $ids = [];
        foreach ($DB->get_records_menu('modules', ['visible' => 1], '', 'id, name') as $id => $name) {
            // Subsections and question banks are stored as modules, but users do not see them as content.
            $iscontent = $name !== 'subsection' && plugin_supports('mod', $name, FEATURE_CAN_DISPLAY, true);
            if ($iscontent && $filter($name)) {
                $ids[] = $id;
            }
        }
        return $ids;
    }

    /**
     * Whether a module is a resource (file, page, URL...) and not an activity.
     *
     * @param string $name module name.
     * @return bool
     */
    public static function is_resource(string $name): bool {
        return plugin_supports('mod', $name, FEATURE_MOD_ARCHETYPE, MOD_ARCHETYPE_OTHER) === MOD_ARCHETYPE_RESOURCE;
    }
}
