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
 * Setting with checkboxes and a maximum of selected ones.
 *
 * @package   theme_academi
 * @copyright 2026 Adriano Ruseler
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_academi;

/**
 * Multiple checkboxes, with a maximum of selected ones.
 */
class admin_setting_limitedcheckboxes extends \admin_setting_configmulticheckbox {
    /** @var int Maximum of selected checkboxes. */
    protected int $max;

    /**
     * Constructor.
     *
     * @param string $name unique name, as in theme_academi/name.
     * @param string $visiblename
     * @param string $description
     * @param array|null $defaultsetting selected values => 1.
     * @param array $choices value => label.
     * @param int $max maximum of selected checkboxes.
     */
    public function __construct($name, $visiblename, $description, $defaultsetting, $choices, int $max) {
        $this->max = $max;
        parent::__construct($name, $visiblename, $description, $defaultsetting, $choices);
    }

    /**
     * Save the selected values, unless there are too many.
     *
     * @param array $data value => 1 if it is selected.
     * @return string error message, or an empty string.
     */
    public function write_setting($data) {
        if (is_array($data)) {
            unset($data['xxxxx']);
            if (count(array_filter($data)) > $this->max) {
                return get_string('limitedcheckboxeserror', 'theme_academi', $this->max);
            }
        }
        return parent::write_setting($data);
    }

    /**
     * Output the checkboxes. The browser does not let users select more than the maximum.
     *
     * @param array $data selected values => 1.
     * @param string $query text of the settings search.
     * @return string
     */
    public function output_html($data, $query = '') {
        global $PAGE;
        $PAGE->requires->js_call_amd('theme_academi/limitedcheckboxes', 'init', [$this->get_full_name(), $this->max]);
        return parent::output_html($data, $query);
    }
}
