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

    if ($oldversion < 2026101723) {
        // The same for the default texts of the slides. The key is the md5 of the old text, with single spaces and in lower case.
        $keys = [
            '6bf72b351c2d1621caf79ef386a97d8f' => 'slide_newcourses',
            'e4cba93e51d523062038332bcaa92a3f' => 'slide_allcourses',
            'e2850870f1ee2d84f725c5d0125c35bb' => 'slide_exactsciences',
            'f74531ba54cfbb246f2baba16b481e15' => 'slide_languagesarts',
            '8a36f99e0767e5fd3cc9e5228d39e6c1' => 'slide_education',
            'a18678ead48e8a9442e93cc23a583494' => 'slide_portal',
            'f24afecc1527bbba11410ec1246d301c' => 'slide_history',
            '8408da2d5944bb544d28583ec90375de' => 'slide_anytime',
            'c4dd0ad744579c05e555a1118f9f07e8' => 'slide_utfprsite',
            '206bbd187652057dcae51d6510244068' => 'slide_offer',
            '3e5499eadab314d5fda1926fb37bf990' => 'slide_offerhow',
        ];
        for ($i = 1; $i <= 8; $i++) {
            foreach (['caption', 'desc', 'btntext'] as $field) {
                $text = trim(preg_replace('/\s+/u', ' ', (string) get_config('theme_academi', "slide$i$field")));
                $hash = md5(\core_text::strtolower($text));
                if (isset($keys[$hash])) {
                    set_config("slide$i$field", 'lang:' . $keys[$hash], 'theme_academi');
                }
            }
        }
        upgrade_plugin_savepoint(true, 2026101723, 'theme', 'academi');
    }

    if ($oldversion < 2026101725) {
        // The same for the default texts of the other blocks: setting => [md5 of the old text, language key].
        $texts = [
            'sitefblock1title' => ['e8f925b607e25493ac0da779bf06ecf1', 'feature_team'],
            'sitefblock1content' => ['56be339fe4bd837637c484a9263169ba', 'feature_teamdesc'],
            'sitefblock2title' => ['e5112f083d82547badd84b3de70d969a', 'feature_free'],
            'sitefblock2content' => ['89f58ea3afe2ba91fba07cb06b474529', 'feature_freedesc'],
            'sitefblock3title' => ['5ec4d5dff15fde5831b2717541647e39', 'feature_certificate'],
            'sitefblock3content' => ['2e5e2d3a404f9d2557f007478c082e9f', 'feature_certificatedesc'],
            'mspottitle' => ['206bbd187652057dcae51d6510244068', 'mspot_offer'],
            'mspotcontent' => ['5eb1ad2b5429b2edba6f9074ac0de18f', 'mspot_offerdesc'],
            'jumbotrondesc' => ['dc8aff3ad28459b540ad861155797ce3', 'jumbotron_coted'],
            'jumbotronbtntext' => ['55290120ef5af0fdd24d87c08a1d85b7', 'jumbotron_cotedbtn'],
            'copyright_footer' => ['1161c7b877cf9a4c84966f0cf0e47ce0', 'copyright_default'],
            'footnote' => ['79c42c9df3e0ad199320b8641845d61c', 'footer_about'],
            'footerbtitle2' => ['78e5d1213c3e4d15aa24ac0bfce34261', 'footer_quicklinks'],
        ];
        foreach ($texts as $name => [$hash, $key]) {
            $text = trim(preg_replace('/\s+/u', ' ', (string) get_config('theme_academi', $name)));
            if (md5(\core_text::strtolower($text)) === $hash) {
                set_config($name, 'lang:' . $key, 'theme_academi');
            }
        }
        // Only the text of the links in the footer, so that their addresses are kept.
        $infolink = (string) get_config('theme_academi', 'infolink');
        $newinfolink = preg_replace(
            ['/^Termos de uso(?=\s*\|)/mu', '/^Política de Privacidade(?=\s*\|)/mu', '/^Verificar Certificado(?=\s*\|)/mu'],
            ['lang:link_terms', 'lang:link_privacy', 'lang:link_certificate'],
            $infolink
        );
        if ($newinfolink !== null && $newinfolink !== $infolink) {
            set_config('infolink', $newinfolink, 'theme_academi');
        }
        upgrade_plugin_savepoint(true, 2026101725, 'theme', 'academi');
    }

    if ($oldversion < 2026101726) {
        // The official language packs translate the keys of the original theme, and they take precedence over the theme.
        // Use keys that only exist here.
        $keys = [
            'promotedtitle' => ['lang:promotedtitledefault', 'lang:promoted_title'],
            'copyright_footer' => ['lang:copyright_default', 'lang:footer_copyright'],
        ];
        foreach ($keys as $name => [$old, $new]) {
            if (trim(strip_tags((string) get_config('theme_academi', $name))) === $old) {
                set_config($name, $new, 'theme_academi');
            }
        }
        upgrade_plugin_savepoint(true, 2026101726, 'theme', 'academi');
    }

    return true;
}
