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
 * Upgrade steps.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the theme.
 *
 * @param int $oldversion version of the installed theme.
 * @return bool
 */
function xmldb_theme_academi_upgrade($oldversion) {
    if ($oldversion < 2026101712) {
        // The default custom CSS is now in scss/sophia.scss. Remove the saved copy, unless it was edited.
        $customcss = (string) get_config('theme_academi', 'customcss');
        if (md5(trim(str_replace("\r\n", "\n", $customcss))) === '44ef1bf2dcf155fbf837c9e5b9ab3fd7') {
            set_config('customcss', '', 'theme_academi');
        }
        upgrade_plugin_savepoint(true, 2026101712, 'theme', 'academi');
    }

    if ($oldversion < 2026101722) {
        // The default title was only in Portuguese. Use the one with translations, unless it was edited.
        if (trim((string) get_config('theme_academi', 'promotedtitle')) === 'Cursos em Destaque') {
            set_config('promotedtitle', 'lang:promotedtitledefault', 'theme_academi');
        }
        upgrade_plugin_savepoint(true, 2026101722, 'theme', 'academi');
    }

    return true;
}
