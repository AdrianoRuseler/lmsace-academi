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
 * Course statistics shown over the course cards of the front page.
 *
 * @package   theme_academi
 * @copyright 2026 Adriano Ruseler
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_academi;

/**
 * Counts the statistics of the courses, for several courses at once.
 */
class coursestats {
    /** @var int Statistics that fit over a card: 3 rows of 2. */
    public const MAX = 6;

    /** @var string[][] Statistic key => [Font Awesome icon name, language key], in display order. */
    protected const STATS = [
        // Names, which take a whole row.
        'fullname' => ['', 'coursestats_fullname'],
        'shortname' => ['', 'coursestats_shortname'],
        // Participants.
        'enrolled' => ['users', 'coursestats_enrolled'],
        'students' => ['user-graduate', 'sitestats_students'],
        'teachers' => ['chalkboard-user', 'sitestats_teachers'],
        'newenrolments' => ['user-plus', 'coursestats_newenrolments'],
        'activeusers' => ['user-check', 'coursestats_activeusers'],
        'groups' => ['user-group', 'sitestats_groups'],
        // Completion.
        'completions' => ['graduation-cap', 'coursestats_completions'],
        'completionrate' => ['chart-pie', 'coursestats_completionrate'],
        'badges' => ['award', 'sitestats_badges'],
        // Content.
        'sections' => ['layer-group', 'coursestats_sections'],
        'activities' => ['pencil', 'sitestats_activities'],
        'resources' => ['file-lines', 'sitestats_resources'],
        'modules' => ['shapes', 'sitestats_modules'],
        'assignments' => ['file-pen', 'sitestats_assignments'],
        'quizzes' => ['list-check', 'sitestats_quizzes'],
        'forums' => ['comments', 'sitestats_forums'],
        'posts' => ['message', 'sitestats_posts'],
        // Dates.
        'startdate' => ['calendar-day', 'coursestats_startdate'],
        'enddate' => ['calendar-check', 'coursestats_enddate'],
    ];

    /** @var string[] Keys of the names. */
    protected const NAMES = ['fullname', 'shortname'];

    /** @var string[] Statistic key => activity module that must be installed. */
    protected const REQUIREDMODULES = [
        'assignments' => 'assign',
        'quizzes' => 'quiz',
        'forums' => 'forum',
        'posts' => 'forum',
    ];

    /** @var string Active enrolments, with the tables ue, e and u. */
    protected const ENROLMENTS = '{user_enrolments} ue
        JOIN {enrol} e ON e.id = ue.enrolid AND e.status = 0
        JOIN {user} u ON u.id = ue.userid AND u.deleted = 0';

    /**
     * Names of the statistics available on this site, in display order.
     *
     * @return string[] statistic key => name.
     */
    public static function get_options(): array {
        $installed = \core_component::get_plugin_list('mod');
        $options = [];
        foreach (self::STATS as $key => [, $string]) {
            $module = self::REQUIREDMODULES[$key] ?? null;
            if ($module === null || isset($installed[$module])) {
                $options[$key] = get_string($string, 'theme_academi');
            }
        }
        return $options;
    }

    /**
     * Template data of the statistics selected in the theme settings.
     *
     * @param int[] $courseids
     * @return array[][] course id => same format as {@see self::export()}.
     */
    public static function export_selected(array $courseids): array {
        return self::export($courseids, explode(',', (string) get_config('theme_academi', 'coursestatsitems')));
    }

    /**
     * Template data of the given statistics, up to the ones that fit over a card.
     *
     * @param int[] $courseids
     * @param string[] $keys statistics to show. Unknown or unavailable ones are ignored.
     * @return array[][] course id => list of items with key, icon, label, value and isname.
     */
    public static function export(array $courseids, array $keys): array {
        $options = array_slice(array_intersect_key(self::get_options(), array_flip($keys)), 0, self::MAX, true);
        $items = array_fill_keys($courseids, []);
        foreach ($options as $key => $label) {
            $isname = in_array($key, self::NAMES, true);
            $values = $isname ? self::get_names($key, $courseids) : self::get_values($key, $courseids);
            foreach ($values as $courseid => $value) {
                $value = $isname ? $value : self::format_value($key, $value);
                if ($value !== '') {
                    $items[$courseid][] = [
                        'key' => $key,
                        'icon' => self::STATS[$key][0],
                        'label' => $label,
                        'value' => $value,
                        'isname' => $isname,
                    ];
                }
            }
        }
        return $items;
    }

    /**
     * Names of the courses. The template escapes them.
     *
     * @param string $key fullname or shortname.
     * @param int[] $courseids
     * @return string[] course id => name.
     */
    protected static function get_names(string $key, array $courseids): array {
        global $DB;
        $names = $DB->get_records_list('course', 'id', $courseids, '', 'id, fullname, shortname');
        return array_map(fn($course) => format_string(
            $course->$key,
            true,
            ['context' => \context_course::instance($course->id), 'escape' => false]
        ), $names);
    }

    /**
     * Values of a statistic, cached for a few minutes.
     *
     * @param string $key statistic key.
     * @param int[] $courseids
     * @return int[] course id => value.
     */
    public static function get_values(string $key, array $courseids): array {
        $cache = \cache::make('theme_academi', 'coursestats');
        $values = [];
        $missing = [];
        foreach ($courseids as $courseid) {
            $value = $cache->get("{$key}_{$courseid}");
            if ($value === false) {
                $missing[] = $courseid;
            }
            $values[$courseid] = (int) $value;
        }
        if ($missing) {
            $counts = self::count($key, $missing);
            foreach ($missing as $courseid) {
                $values[$courseid] = (int) ($counts[$courseid] ?? 0);
                $cache->set("{$key}_{$courseid}", $values[$courseid]);
            }
        }
        return $values;
    }

    /**
     * Format a value for display in the current language.
     *
     * @param string $key statistic key.
     * @param int $value
     * @return string empty for a date that is not set.
     */
    protected static function format_value(string $key, int $value): string {
        return match ($key) {
            'startdate', 'enddate' => $value ? userdate($value, get_string('strftimedatefullshort', 'langconfig'), 99, false) : '',
            'completionrate' => get_string('percents', 'moodle', $value),
            default => sitestats::format_number($value),
        };
    }

    /**
     * Count a statistic of several courses in the database.
     *
     * @param string $key statistic key.
     * @param int[] $courseids
     * @return array course id => value. Courses without anything to count may be missing.
     */
    protected static function count(string $key, array $courseids): array {
        global $DB;

        [$insql, $params] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'course');
        $enrolments = self::ENROLMENTS;
        $since = ['since' => time() - 30 * DAYSECS];

        switch ($key) {
            case 'enrolled':
                // A user enrolled by two methods counts once.
                $sql = "SELECT e.courseid, COUNT(DISTINCT u.id)
                          FROM $enrolments
                         WHERE ue.status = 0 AND e.courseid $insql
                      GROUP BY e.courseid";
                break;
            case 'newenrolments':
                $params += $since;
                $sql = "SELECT e.courseid, COUNT(DISTINCT u.id)
                          FROM $enrolments
                         WHERE ue.status = 0 AND ue.timecreated > :since AND e.courseid $insql
                      GROUP BY e.courseid";
                break;
            case 'activeusers':
                $params += $since;
                $sql = "SELECT e.courseid, COUNT(DISTINCT u.id)
                          FROM $enrolments
                          JOIN {user_lastaccess} la ON la.userid = u.id AND la.courseid = e.courseid
                         WHERE ue.status = 0 AND la.timeaccess > :since AND e.courseid $insql
                      GROUP BY e.courseid";
                break;
            case 'students':
                return self::count_by_archetype(['student'], $insql, $params);
            case 'teachers':
                return self::count_by_archetype(['teacher', 'editingteacher'], $insql, $params);
            case 'groups':
                $sql = "SELECT courseid, COUNT(1) FROM {groups} WHERE courseid $insql GROUP BY courseid";
                break;
            case 'completions':
                $sql = "SELECT cc.course, COUNT(DISTINCT cc.userid)
                          FROM {course_completions} cc
                          JOIN {user} u ON u.id = cc.userid AND u.deleted = 0
                         WHERE cc.timecompleted IS NOT NULL AND cc.course $insql
                      GROUP BY cc.course";
                break;
            case 'completionrate':
                // Only the current students, so that it is never over 100%.
                $students = self::count_by_archetype(['student'], $insql, $params);
                $completed = self::count_by_archetype(
                    ['student'],
                    $insql,
                    $params,
                    'JOIN {course_completions} cc ON cc.course = ctx.instanceid AND cc.userid = u.id
                        AND cc.timecompleted IS NOT NULL'
                );
                return array_map(
                    fn($courseid) => (int) floor(100 * ($completed[$courseid] ?? 0) / $students[$courseid]),
                    array_combine(array_keys($students), array_keys($students))
                );
            case 'badges':
                // Active badges: 1 is active and 3 is active and locked, see badgeslib.php.
                $sql = "SELECT courseid, COUNT(1) FROM {badge} WHERE status IN (1, 3) AND courseid $insql GROUP BY courseid";
                break;
            case 'sections':
                // Without the general section and the subsections.
                $sql = "SELECT course, COUNT(1)
                          FROM {course_sections}
                         WHERE section > 0 AND visible = 1 AND component IS NULL AND course $insql
                      GROUP BY course";
                break;
            case 'activities':
                return self::count_modules(fn($name) => !sitestats::is_resource($name), $insql, $params);
            case 'resources':
                return self::count_modules(fn($name) => sitestats::is_resource($name), $insql, $params);
            case 'modules':
                return self::count_modules(fn($name) => true, $insql, $params);
            case 'assignments':
                return self::count_modules(fn($name) => $name === 'assign', $insql, $params);
            case 'quizzes':
                return self::count_modules(fn($name) => $name === 'quiz', $insql, $params);
            case 'forums':
                return self::count_modules(fn($name) => $name === 'forum', $insql, $params);
            case 'posts':
                $sql = "SELECT d.course, COUNT(1)
                          FROM {forum_posts} p
                          JOIN {forum_discussions} d ON d.id = p.discussion
                         WHERE p.deleted = 0 AND d.course $insql
                      GROUP BY d.course";
                break;
            case 'startdate':
            case 'enddate':
                return $DB->get_records_select_menu('course', "id $insql", $params, '', "id, $key");
            default:
                throw new \coding_exception('Unknown course statistic: ' . $key);
        }
        return $DB->get_records_sql_menu($sql, $params);
    }

    /**
     * Count the different users with a role of the given archetypes in each course.
     *
     * @param string[] $archetypes role archetypes.
     * @param string $insql SQL condition of the course ids.
     * @param array $params parameters of the condition.
     * @param string $join extra SQL join.
     * @return array course id => number of users.
     */
    protected static function count_by_archetype(array $archetypes, string $insql, array $params, string $join = ''): array {
        global $DB;
        [$rolesql, $roleparams] = $DB->get_in_or_equal($archetypes, SQL_PARAMS_NAMED, 'archetype');
        return $DB->get_records_sql_menu(
            "SELECT ctx.instanceid, COUNT(DISTINCT u.id)
               FROM {role_assignments} ra
               JOIN {role} r ON r.id = ra.roleid
               JOIN {context} ctx ON ctx.id = ra.contextid
               JOIN {user} u ON u.id = ra.userid AND u.deleted = 0
               $join
              WHERE ctx.contextlevel = :contextlevel AND r.archetype $rolesql AND ctx.instanceid $insql
           GROUP BY ctx.instanceid",
            ['contextlevel' => CONTEXT_COURSE] + $roleparams + $params
        );
    }

    /**
     * Count the visible activities and resources of each course.
     *
     * @param callable $filter receives a module name and returns whether to count it.
     * @param string $insql SQL condition of the course ids.
     * @param array $params parameters of the condition.
     * @return array course id => number of activities.
     */
    protected static function count_modules(callable $filter, string $insql, array $params): array {
        global $DB;
        $ids = sitestats::get_module_ids($filter);
        if (!$ids) {
            return [];
        }
        [$modulesql, $moduleparams] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED, 'module');
        return $DB->get_records_sql_menu(
            "SELECT course, COUNT(1)
               FROM {course_modules}
              WHERE visible = 1 AND deletioninprogress = 0 AND module $modulesql AND course $insql
           GROUP BY course",
            $moduleparams + $params
        );
    }
}
