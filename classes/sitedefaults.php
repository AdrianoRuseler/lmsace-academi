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
 * Default settings of the Sophia portal.
 *
 * @package   theme_academi
 * @copyright 2015 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_academi;

/**
 * Default settings and images of the Sophia portal, used in place of the ones of the original theme.
 *
 * They only apply to settings without a saved value, such as in a new installation.
 */
class sitedefaults {
    /** @var string[] File setting (and file area) => image in pix/home. */
    public const IMAGES = [
        'logo' => 'logo.png',
        'favicon' => 'favicon.png',
        'slide1image' => 'slide1.jpg',
        'slide2image' => 'slide2.jpg',
        'slide3image' => 'slide3.jpg',
        'slide4image' => 'slide4.jpg',
        'slide5image' => 'slide5.jpg',
        'slide6image' => 'slide6.jpg',
        'slide7image' => 'slide7.jpg',
        'slide8image' => 'slide8.jpg',
        'mspotmedia' => 'mspotmedia.webp',
        'footerbgimg' => 'footerbg.jpg',
    ];

    /**
     * Use the defaults of the portal in the theme settings.
     *
     * @param \admin_settingpage[] $pages settings pages of the theme.
     */
    public static function apply(array $pages): void {
        $defaults = self::get();
        foreach ($pages as $page) {
            foreach ($page->settings as $setting) {
                if ($setting->plugin === 'theme_academi' && isset($defaults[$setting->name])) {
                    $setting->defaultsetting = $defaults[$setting->name];
                }
            }
        }
    }

    /**
     * Store the images of the portal and select them in the file settings that are still empty.
     */
    public static function install_images(): void {
        global $CFG;

        $fs = get_file_storage();
        $contextid = \context_system::instance()->id;
        foreach (self::IMAGES as $setting => $filename) {
            if (get_config('theme_academi', $setting) || !$fs->is_area_empty($contextid, 'theme_academi', $setting, 0)) {
                continue;
            }
            $fs->create_file_from_pathname([
                'contextid' => $contextid,
                'component' => 'theme_academi',
                'filearea' => $setting,
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $filename,
                'userid' => get_admin()->id,
            ], $CFG->dirroot . '/theme/academi/pix/home/' . $filename);
            set_config($setting, '/' . $filename, 'theme_academi');
        }
    }

    /**
     * Default values.
     *
     * @return string[] setting name => default value.
     */
    public static function get(): array {
        return [
            // General.
            'primarycolor' => '#22386f',
            'secondarycolor' => '#f0c10c',
            'themestyleheader' => '0',
            'pagesize' => 'container',
            // Home page slider.
            'slideinterval' => '4000',
            'numberofslides' => '8',
            'slide1contentstatus' => '0',
            'slide1caption' => 'lang:slide_newcourses',
            'slide1desc' => '',
            'slide1btntext' => 'lang:slide_allcourses',
            'slide1btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide1btntarget' => '0',
            'slide1contFullwidth' => '',
            'slide1contentPosition' => 'center',
            'slide2contentstatus' => '0',
            'slide2caption' => 'lang:slide_newcourses',
            'slide2desc' => 'lang:slide_exactsciences',
            'slide2btntext' => 'lang:slide_allcourses',
            'slide2btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide2contFullwidth' => '',
            'slide2contentPosition' => 'center',
            'slide3caption' => 'lang:slide_newcourses',
            'slide3desc' => 'lang:slide_languagesarts',
            'slide3btntext' => 'lang:slide_allcourses',
            'slide3btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide3contFullwidth' => '45',
            'slide3contentPosition' => 'center',
            'slide4caption' => 'Portal Sophia',
            'slide4desc' => 'lang:slide_portal',
            'slide4btntext' => 'lang:slide_history',
            'slide4btnurl' => 'https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1733',
            'slide4contFullwidth' => '45',
            'slide5caption' => '',
            'slide5desc' => 'lang:slide_anytime',
            'slide5btntext' => 'lang:slide_utfprsite',
            'slide5btnurl' => 'https://www.utfpr.edu.br/',
            'slide6caption' => 'lang:slide_offer',
            'slide6desc' => '',
            'slide6btntext' => 'lang:slide_offerhow',
            'slide6btnurl' => 'https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1734',
            'slide6contFullwidth' => '45',
            'slide6contentPosition' => 'centerLeft',
            'slide7status' => '0',
            'slide7contentstatus' => '0',
            'slide7caption' => 'lang:slide_newcourses',
            'slide7desc' => 'lang:slide_exactsciences',
            'slide7btntext' => 'lang:slide_allcourses',
            'slide7btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide7btntarget' => '0',
            'slide7contFullwidth' => '',
            'slide7contentPosition' => 'topLeft',
            'slide8status' => '0',
            'slide8contentstatus' => '0',
            'slide8caption' => 'lang:slide_newcourses',
            'slide8desc' => 'lang:slide_education',
            'slide8btntext' => 'lang:slide_allcourses',
            'slide8btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide8btntarget' => '0',
            'slide8contFullwidth' => '',
            'slide8contentPosition' => 'topLeft',
            // Promoted courses.
            'promotedtitle' => 'lang:promotedtitledefault',
            'promotedcoursedesc' => '',
            // Site features.
            'sitefblockstatus' => '1',
            'sitefeaturetitle' => '',
            'sitefeaturedesc' => '',
            'numberofsitefeature' => '3',
            'sitefblock1title' => 'lang:feature_team',
            'sitefblock1content' => 'lang:feature_teamdesc',
            'sitefblock1icon' => 'star',
            'sitefblock2title' => 'lang:feature_free',
            'sitefblock2content' => 'lang:feature_freedesc',
            'sitefblock3title' => 'lang:feature_certificate',
            'sitefblock3content' => 'lang:feature_certificatedesc',
            'sitefblock3icon' => 'id-card-o',
            'sitefblock1url' => '',
            'sitefblock2url' => '',
            'sitefblock3url' => '',
            // Marketing spot.
            'mspotstatus' => '1',
            'mspottitle' => 'lang:mspot_offer',
            'mspotdesc' => '',
            'mspotcontent' => 'lang:mspot_offerdesc',
            // Site statistics.
            'sitestatsstatus' => '1',
            // Jumbotron.
            'jumbotronstatus' => '1',
            'jumbotrontitle' => '',
            'jumbotrondesc' => 'lang:jumbotron_coted',
            'jumbotronbtntext' => 'lang:jumbotron_cotedbtn',
            'jumbotronbtnlink' => 'https://utfpr.curitiba.br/coted/',
            // Footer.
            'copyright_footer' => 'lang:copyright_default',
            'footnote' => 'lang:footer_about',
            'footerbtitle2' => 'lang:footer_quicklinks',
            'infolink' => 'Portal UTFPR | http://portal.utfpr.edu.br/institucional' . "\n" .
                'Portal COTED | https://utfpr.curitiba.br/coted' . "\n" .
                'lang:link_terms | https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1735' . "\n" .
                'lang:link_privacy | https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1742' . "\n" .
                'lang:link_certificate | https://sophia.ct.utfpr.edu.br/mod/customcert/verify_certificate.php',
            'address' => 'Av. Sete de Setembro, 3165 - Rebouças CEP 80230-901 - Curitiba - PR - Brasil',
            'emailid' => 'portalsophia-ct@utfpr.edu.br',
            'phoneno' => '+55 (41) 3310-4545',
            'numofsocialmedia' => '2',
            'socialmedia1_icon' => 'youtube',
            'socialmedia1_url' => 'https://www.youtube.com/channel/UCFeP57KSr13ppV9rDUZl1oQ',
            'socialmedia1_iconcolor' => '#C3DDFD',
            'socialmedia2_icon' => 'instagram',
            'socialmedia2_url' => 'https://www.instagram.com/coted.ct/',
            'socialmedia2_iconcolor' => '#C3DDFD',
        ];
    }
}
