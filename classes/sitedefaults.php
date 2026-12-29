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
            'customcss' => file_get_contents(__DIR__ . '/../style/sitedefaults.css'),
            // General.
            'primarycolor' => '#22386f',
            'secondarycolor' => '#f0c10c',
            'themestyleheader' => '0',
            'pagesize' => 'container',
            // Home page slider.
            'slideinterval' => '4000',
            'numberofslides' => '8',
            'slide1contentstatus' => '0',
            'slide1caption' => 'Novos cursos',
            'slide1desc' => '',
            'slide1btntext' => 'Ver todos os cursos',
            'slide1btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide1btntarget' => '0',
            'slide1contFullwidth' => '',
            'slide1contentPosition' => 'center',
            'slide2contentstatus' => '0',
            'slide2caption' => 'Novos cursos',
            'slide2desc' => 'Confira os lançamentos do eixos de Ciências Exatas: Computação Desplugada na Matemática, ' .
                'Programação Visual para Professores de Matemática e Teste de Software',
            'slide2btntext' => 'Ver todos os cursos',
            'slide2btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide2contFullwidth' => '',
            'slide2contentPosition' => 'center',
            'slide3caption' => 'Novos cursos',
            'slide3desc' => 'Confira os lançamentos dos eixos de Linguística, Artes e Saúde: Estratégias de Comunicação com ' .
                'Pessoas Surdas, Animação 2D e Doenças Neurodegenerativas',
            'slide3btntext' => 'Ver todos os cursos',
            'slide3btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide3contFullwidth' => '45',
            'slide3contentPosition' => 'center',
            'slide4caption' => 'Portal Sophia',
            'slide4desc' => 'Cursos online, livres e gratuitos promovidos pela UTFPR-CT (Universidade Tecnológica Federal do ' .
                'Paraná - Campus Curitiba)',
            'slide4btntext' => 'Conheça nossa história',
            'slide4btnurl' => 'https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1733',
            'slide4contFullwidth' => '45',
            'slide5caption' => '',
            'slide5desc' => 'Aprenda a qualquer momento e em qualquer lugar com certificação UTFPR',
            'slide5btntext' => 'Portal da UTFPR',
            'slide5btnurl' => 'https://www.utfpr.edu.br/',
            'slide6caption' => 'Gostaria de ofertar um curso pelo SOPHIA?',
            'slide6desc' => '',
            'slide6btntext' => 'Saiba como',
            'slide6btnurl' => 'https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1734',
            'slide6contFullwidth' => '45',
            'slide6contentPosition' => 'centerLeft',
            'slide7status' => '0',
            'slide7contentstatus' => '0',
            'slide7caption' => 'Novos Cursos',
            'slide7desc' => 'Confira os lançamentos do eixos de Ciências Exatas: Computação Desplugada na Matemática, ' .
                'Programação Visual para Professores de Matemática e Teste de Software',
            'slide7btntext' => 'Ver todos os Cursos',
            'slide7btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide7btntarget' => '0',
            'slide7contFullwidth' => '',
            'slide7contentPosition' => 'topLeft',
            'slide8status' => '0',
            'slide8contentstatus' => '0',
            'slide8caption' => 'Novos Cursos',
            'slide8desc' => 'Confira os lançamentos dos eixos de Educação e Tecnologia: Tutoria Online, Educação Especial e ' .
                'Processos Inclusivos e ' . "\n" .
                'Construção de Robôs com Arduino',
            'slide8btntext' => 'ver todos os cursos',
            'slide8btnurl' => 'https://sophia.ct.utfpr.edu.br/course/',
            'slide8btntarget' => '0',
            'slide8contFullwidth' => '',
            'slide8contentPosition' => 'topLeft',
            // Promoted courses.
            'promotedtitle' => 'Cursos em Destaque',
            'promotedcoursedesc' => '',
            // Site features.
            'sitefblockstatus' => '1',
            'sitefeaturetitle' => '',
            'sitefeaturedesc' => '',
            'numberofsitefeature' => '3',
            'sitefblock1title' => 'EQUIPE DE ESPECIALISTAS',
            'sitefblock1content' => 'Os conteúdos são de autoria dos professores da UTFPR-CT. Os materiais ' .
                'didáticos e as atividades ' .
                'são desenvolvidos para proporcionar ao estudante a experiência de construção do próprio ' .
                'conhecimento',
            'sitefblock1icon' => 'star',
            'sitefblock2title' => 'CONTEÚDO ONLINE E GRATUITO',
            'sitefblock2content' => 'O Sophia nasceu com o propósito de ampliar o acesso à educação de qualidade, ao produzir e ' .
                'disponibilizar conteúdo para profissionais e estudantes por meio de cursos online gratuitos em ' .
                'diversas áreas do conhecimento',
            'sitefblock3title' => 'VERIFICAÇÃO DO CERTIFICADO',
            'sitefblock3content' => 'Todos os nossos cursos têm certificado emitido pela Universidade Tecnológica ' .
                'Federal do Paraná. ' .
                'Para verificar a autenticidade de um certificado basta acessar o menu "Verificar Certificado" ' .
                'no rodapé da página.',
            'sitefblock3icon' => 'id-card-o',
            'sitefblock1url' => '',
            'sitefblock2url' => '',
            'sitefblock3url' => '',
            // Marketing spot.
            'mspotstatus' => '1',
            'mspottitle' => 'Gostaria de ofertar um curso pelo SOPHIA?',
            'mspotdesc' => '',
            'mspotcontent' => '<p dir="ltr" style="text-align: center;">Os cursos são desenvolvidos ou Coordenados por ' .
                'professores da UTFPR e a submissão poderá ser por meio de editais específicos para o portal ' .
                'publicados pela Diretoria de Graduação e Educação Profissional DIRGRAD-CT, por meio de projetos ' .
                'de extensão, produtos educacionais produzidos em pesquisas de Mestrado e Doutorado de programas ' .
                'da UTFPR ou parceiros.</p>' . "\n" .
                '<p dir="ltr" style="text-align: center;"><strong><a href="mailto:COTED-CT@UTFPR.EDU.BR" ' .
                'target="_blank" rel="noopener">Para mais informações, entre em contato com a equipe do ' .
                'Portal</a></strong></p>',
            // Site statistics.
            'sitestatsstatus' => '1',
            // Jumbotron.
            'jumbotronstatus' => '1',
            'jumbotrontitle' => '',
            'jumbotrondesc' => 'A COTED-CT constitui uma unidade de apoio ao ensino, pesquisa e extensão, à comunidade interna ' .
                'e externa mediante parcerias em projetos com as secretarias de educação estadual e municipal e ' .
                'outras instituições da sociedade civil, na área de utilização das Tecnologias de Informação e ' .
                'de Comunicação na Educação.',
            'jumbotronbtntext' => 'Conheça a COTED',
            'jumbotronbtnlink' => 'https://utfpr.curitiba.br/coted/',
            // Footer.
            'copyright_footer' => 'Copyright © 2017 - Desenvolvido por <a href="http://lmsace.com">LMSACE.com</a>. ' .
                'Distribuído por ' .
                '<a href="https://moodle.org">Moodle</a>',
            'footnote' => '<p>O Portal Sophia é uma plataforma de Curso Online Aberto e Massivo (MOOC) que oferece cursos ' .
                'de curta e média duração gratuitos, como alternativa de formação ao desenvolvimento rápido de ' .
                'competências para o trabalho.</p>',
            'footerbtitle2' => 'ACESSO RÁPIDO',
            'infolink' => 'Portal UTFPR | http://portal.utfpr.edu.br/institucional' . "\n" .
                'Portal COTED | https://utfpr.curitiba.br/coted' . "\n" .
                'Termos de uso | https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1735' . "\n" .
                'Política de Privacidade | https://sophia.ct.utfpr.edu.br/mod/page/view.php?id=1742' . "\n" .
                'Verificar Certificado | https://sophia.ct.utfpr.edu.br/mod/customcert/verify_certificate.php',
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
