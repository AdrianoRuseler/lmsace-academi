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
 * Admin settings configuration for site statistics section.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Site statistics.
$temp = new admin_settingpage('theme_academi_sitestats', get_string('sitestatsheading', 'theme_academi'));

// Enable or disable option for the site statistics block.
$name = 'theme_academi/sitestatsstatus';
$title = get_string('status', 'theme_academi');
$description = get_string('statusdesc', 'theme_academi');
$default = NO;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$temp->add($setting);

// Show the statistics on the login page.
$name = 'theme_academi/sitestatslogin';
$title = get_string('sitestatslogin', 'theme_academi');
$description = get_string('sitestatslogin_desc', 'theme_academi');
$default = NO;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$temp->add($setting);

// Site statistics block title.
$name = 'theme_academi/sitestatstitle';
$title = get_string('title', 'theme_academi');
$description = get_string('titledesc', 'theme_academi');
$default = 'lang:sitestatsdefault';
$setting = new admin_setting_configtext($name, $title, $description, $default);
$temp->add($setting);

// Site statistics block description.
$name = 'theme_academi/sitestatsdesc';
$title = get_string('description', 'theme_academi');
$description = get_string('description_desc', 'theme_academi');
$default = '';
$setting = new admin_setting_configtextarea($name, $title, $description, $default);
$temp->add($setting);

// Statistics to show.
$name = 'theme_academi/sitestatsitems';
$title = get_string('sitestatsitems', 'theme_academi');
$description = get_string('sitestatsitems_desc', 'theme_academi');
$default = ['users' => 1, 'courses' => 1, 'activities' => 1];
$choices = \theme_academi\sitestats::get_options();
$setting = new admin_setting_configmulticheckbox($name, $title, $description, $default, $choices);
$temp->add($setting);

// Course statistics heading.
$name = 'theme_academi_coursestatsheading';
$heading = get_string('coursestatsheading', 'theme_academi');
$information = '';
$setting = new admin_setting_heading($name, $heading, $information);
$temp->add($setting);

// Statistics to show over the course cards.
$name = 'theme_academi/coursestatsitems';
$title = get_string('coursestatsitems', 'theme_academi');
$description = get_string('coursestatsitems_desc', 'theme_academi', \theme_academi\coursestats::MAX);
$default = ['students' => 1, 'completions' => 1, 'activities' => 1, 'resources' => 1];
$choices = \theme_academi\coursestats::get_options();
$setting = new \theme_academi\admin_setting_limitedcheckboxes(
    $name,
    $title,
    $description,
    $default,
    $choices,
    \theme_academi\coursestats::MAX
);
$temp->add($setting);

// Opacity of the background of the course statistics.
$name = 'theme_academi/coursestatsopacity';
$title = get_string('coursestatsopacity', 'theme_academi');
$description = get_string('coursestatsopacity_desc', 'theme_academi');
$default = 90;
$choices = [];
foreach (range(0, 100, 10) as $percent) {
    $choices[$percent] = get_string('percents', 'moodle', $percent);
}
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$temp->add($setting);
$settings->add($temp);
