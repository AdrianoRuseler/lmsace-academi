# Academi theme for Moodle: Portal Sophia

[![Moodle Plugin CI](https://github.com/AdrianoRuseler/lmsace-academi/actions/workflows/moodle-ci.yml/badge.svg?branch=MOODLE_503_STABLE)](https://github.com/AdrianoRuseler/lmsace-academi/actions/workflows/moodle-ci.yml)

A responsive Moodle theme based on Boost. This is a fork of [Academi](https://github.com/lmsace/academi), by LMSACE, adapted for [Portal Sophia](https://sophia.ct.utfpr.edu.br), the free online course platform of UTFPR Curitiba.

## What this fork adds

- **Brazilian Portuguese translation** in `lang/pt_br`, with a variant for universities in `lang/pt_br_uni` that uses "disciplina" for course. It needs the `pt_br_uni` language pack, which takes all other strings from `pt_br`.
- **Site statistics**: a front page block with numbers such as users, courses and activities. There are 29 statistics to choose from, and they can also be shown on the login page.
- **Course statistics**: up to 6 items, such as the name, numbers or dates, chosen from 21, shown over a course card when the pointer is on it.
- **Portal Sophia defaults**: a new installation starts with the portal's colours, images and texts. The portal's style is part of the theme, so the **Custom CSS** field starts empty.
- **Generated course images**: in the available and promoted courses, a course without an image shows the same pattern as in the dashboard.
- **Course cards**: the available and promoted courses use the same card, with arrows and page buttons. The course name can be hidden in the **General** tab, with **Show the course name on the cards**. Courses without an image then show it over the generated image.
- **Dashboard cards**: the course overview, in the dashboard and in **My courses**, uses the size of the home page cards.
- **Translated defaults**: the default texts of the home page and the footer follow the language of each user. To change one, write your own text in the setting, or edit the string in **Site administration > Language > Language customisation**.
- **Login background**: upload an image in the **General** tab, with **Login page background image (left side)**. Without one, the image of the Boost theme is used.
- **Automated tests** for Moodle 5.3, PHP 8.4 and MariaDB 11.4.

## Requirements

| | Version |
|---|---|
| Moodle | 5.3 |
| PHP | 8.3 or later (tested with 8.4) |
| Theme release | v5.3 |

Use the `MOODLE_503_STABLE` branch.

## Installation

1. From the Moodle root folder, clone the theme into `public/theme/academi`:

   ```bash
   git clone -b MOODLE_503_STABLE https://github.com/AdrianoRuseler/lmsace-academi.git public/theme/academi
   ```

   If you download the ZIP file instead, rename the extracted folder to `academi`.

2. Log in as an administrator and open **Site administration > Notifications** to finish the installation, or run:

   ```bash
   php admin/cli/upgrade.php
   ```

3. Select Academi in **Site administration > Appearance > Themes**.

### Showing the home page to visitors who are not logged in

New Moodle 5.3 sites send visitors to the login page. This is a Moodle setting, not a theme one. To show the home page to everyone:

1. In **Site administration > Login > Login settings**, turn off **Force users to log in** (`forcelogin`).
2. In **Site administration > Appearance > Navigation**, turn on **Enable Home** (`enablemyhome`).

Or, from the Moodle root folder:

```bash
php admin/cli/cfg.php --name=forcelogin --set=0
php admin/cli/cfg.php --name=enablemyhome --set=1
php admin/cli/purge_caches.php
```

Open the site in a private browser window to check it.

With `forcelogin` off, anyone can see the list of visible courses. Opening a course still needs a login or guest access.

### Showing all courses and the course search on the home page

In **Site administration > Site home > Site home settings**, select these items in this order:

1. **List of courses**: carousel with the available courses
2. **Combo list**: all courses, grouped by category
3. **Course search box**

Do it in both settings: **Site home** is for visitors, and **Site home items when logged in** is for logged-in users. The theme blocks, such as the slider and the site statistics, appear for both.

Or, from the Moodle root folder:

```bash
php admin/cli/cfg.php --name=frontpage --set=6,4,7
php admin/cli/cfg.php --name=frontpageloggedin --set=6,4,7
php admin/cli/cfg.php --name=maxcategorydepth --set=5
php admin/cli/purge_caches.php
```

The categories start collapsed. To show them open, set **Combo list display style** to **Expanded** in the **General** tab of the Academi settings, or run:

```bash
php admin/cli/cfg.php --component=theme_academi --name=comboListboxType --set=0
```

If a course is missing from the list:

- **More than 20 courses in a category**: the list shows the first 20 and a link to the others. Increase `coursesperpage` to show more.
- **Subcategories**: they appear only down to the level set in `maxcategorydepth`. The Moodle default is 2.
- **Hidden courses**: only users with permission, such as administrators, see them.

## Updating

```bash
git -C public/theme/academi pull
php admin/cli/upgrade.php
php admin/cli/purge_caches.php
```

Your saved settings are kept.

### Version numbers

`version.php` follows the Moodle convention:

| Field | Format | Example |
|---|---|---|
| `$plugin->version` | `YYYYMMDDXX`: date, and number of the change on that day, from 00 | `2026123000` |
| `$plugin->release` | Name of the release | `v5.3` |
| `$plugin->requires` | Minimum Moodle version | `2026100500` (Moodle 5.3) |

The number must always go up, and each branch must have its own numbers. Every change that needs an upgrade or new caches increases it.

## Settings

Open **Site administration > Appearance > Themes** and then the Academi settings. Each tab is described in [doc.md](doc.md).

### Site statistics

In the **Site statistics** tab you can:

- turn the front page block on or off;
- show the same numbers on the login page, in place of the default ones about Moodle;
- choose which statistics to show;
- choose up to 6 statistics of each course, shown when the pointer is over its card in the available and promoted courses.

The numbers are updated every 10 minutes and are visible to everyone who can open these pages, even without logging in.

### Portal Sophia defaults

The default values and images are in these files:

| File | Content |
|---|---|
| `classes/sitedefaults.php` | Default value of each setting and list of images |
| `scss/sophia.scss` | Style of the portal, added to the original theme |
| `pix/home/` | Images |

The style applies to every site that uses this theme, and the **Custom CSS** field can override it. The values and images apply only to new installations and to settings that have no saved value. To use this theme for another site, change these files before installing it, or change the settings afterwards.

To go back to the defaults in a site that already has the theme, reinstall it. **This deletes all the current Academi settings and images of the site.**

```bash
php admin/cli/uninstall_plugins.php --plugins=theme_academi --run
# Put the theme files back in public/theme/academi if they were removed.
php admin/cli/upgrade.php
```

## Development

The [Moodle Plugin CI](.github/workflows/moodle-ci.yml) workflow runs on pushes and pull requests to `MOODLE_503_STABLE`. It checks the coding style, templates, SCSS and JavaScript, and runs the PHPUnit tests in `tests/`.

After changing files in `amd/src`, rebuild `amd/build` with Moodle's Grunt.

## Credits and license

- Original theme: [LMSACE Dev Team](https://www.lmsace.com), copyright 2015 onwards. Contact: <info@lmsace.com>
- Fork: [Adriano Ruseler](https://github.com/AdrianoRuseler)

Licensed under the [GNU GPL v3 or later](https://www.gnu.org/licenses/gpl-3.0.html).
