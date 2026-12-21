# DarkAdmin - Dark Mode for Adminpanel

[![WordPress](https://img.shields.io/badge/WordPress-6.3%2B-blue)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-GPLv2%2B-green)](https://www.gnu.org/licenses/gpl-2.0.html)
[![Version](https://img.shields.io/badge/Version-0.8.0-orange)](https://github.com/AlexanderWagnerDev/wp-darkadmin-plugin)

<img src="DarkAdmin-Logo.png" alt="DarkAdmin-Logo" width="250px"/>

A simple, lightweight Dark Mode plugin for the WordPress Admin Dashboard with full color
customization and Auto Dark Mode support.

---

## Features

- One-click enable/disable
- Lightweight CSS-based admin theme
- Works across all admin pages
- Individual color customization via WordPress Color Picker
- Custom CSS support using built-in CSS variables
- Token-based design system for backgrounds, text, borders, buttons and states
- Auto Dark Mode: automatically darkens bright plugin backgrounds not covered by the stylesheet
- Preset Themes: Modern (WP 7.0, default) and Classic (WP 6.x) color palettes
- **Plugins**: optional dedicated dark styles for Yoast SEO, Wordfence, UpdraftPlus, WP-Optimize,
  Contact Form 7, Complianz, Newsletter, Duplicator, Spectra, WPBakery Page Builder, Elementor,
  Polylang, Fluent Forms, JetEngine, WP Rocket, Site Kit by Google, and WordPress AI & Connectors
- Per-user Dark Mode access control (Include / Exclude) with empty-state UI when no non-admin users
  exist
- Excluded Pages: specify admin pages where dark mode should not be applied
- Dark Block Editor (optional, WordPress 7.1+): dark post/page block editor interface; the editing
  canvas turns dark when "Use theme styles" is turned off, or always with "Darken Theme Design in
  the Editor"
- Dark Site Editor (optional): dark site editor interface, while the site preview keeps the theme
  design
- Dark Login Page (optional): dark `wp-login.php` in the active palette
- Excluded Plugins: turn dark mode off for every admin page of selected plugins

---

## Installation

1. Upload the plugin folder to `/wp-content/plugins/darkadmin-dark-mode-for-adminpanel/`
2. Activate through **Plugins** in WordPress
3. Go to **Settings > DarkAdmin** and enable it

---

## Screenshots

| Settings - Dark Mode off          | Settings - Dark Mode on           |
| --------------------------------- | --------------------------------- |
| ![Screenshot 1](screenshot-1.png) | ![Screenshot 2](screenshot-2.png) |

| Dashboard - Dark Mode off         | Dashboard - Dark Mode on          |
| --------------------------------- | --------------------------------- |
| ![Screenshot 3](screenshot-3.png) | ![Screenshot 4](screenshot-4.png) |

| Color customization               | Plugins section                   |
| --------------------------------- | --------------------------------- |
| ![Screenshot 5](screenshot-5.png) | ![Screenshot 6](screenshot-6.png) |

| Classic preset                    | Posts list                        |
| --------------------------------- | --------------------------------- |
| ![Screenshot 7](screenshot-7.png) | ![Screenshot 8](screenshot-8.png) |

| Plugins list                      | Comments                            |
| --------------------------------- | ----------------------------------- |
| ![Screenshot 9](screenshot-9.png) | ![Screenshot 10](screenshot-10.png) |

| Users                               | Complianz dashboard                 |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 11](screenshot-11.png) | ![Screenshot 12](screenshot-12.png) |

| Complianz wizard                    | Complianz settings                  |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 13](screenshot-13.png) | ![Screenshot 14](screenshot-14.png) |

| WooCommerce                         | Yoast SEO                           |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 15](screenshot-15.png) | ![Screenshot 16](screenshot-16.png) |

| Newsletter                          | Duplicator                          |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 17](screenshot-17.png) | ![Screenshot 18](screenshot-18.png) |

| Block Editor                        | Block Editor - selected block       |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 19](screenshot-19.png) | ![Screenshot 20](screenshot-20.png) |

| Block Editor - inserter             | Settings - editor and login options |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 21](screenshot-21.png) | ![Screenshot 22](screenshot-22.png) |

| Site Editor                         | Login page                          |
| ----------------------------------- | ----------------------------------- |
| ![Screenshot 23](screenshot-23.png) | ![Screenshot 24](screenshot-24.png) |

| Settings - Excluded Plugins         |
| ----------------------------------- |
| ![Screenshot 25](screenshot-25.png) |

---

## Changelog

## [0.8.0] - 2026-12-21

### Added

- Dark styles for Site Kit by Google: dashboard, settings, features ("Add Features"), setup and
  splash screens; loaded only on Site Kit screens

### Fixed

- Wordfence option titles, descriptions, switches, select values and checkboxes were dark on dark
  (for example Firewall > Brute Force Protection)
- Wordfence scan stage bar, scan results, Wordfence Care row, activity log, Security News widget and
  the Login Security pages (tabs, buttons, links, notices) were light or hard to read
- The WordPress AI plugin 1.6 screens Workspace, Tools > Abilities Explorer and Tools > MCP Access
  were light; the flask icon in the AI page headers was black on the dark header
- WordPress 7.2 admin menu icons (inline SVG) follow the "Text on Primary" color again when hovered,
  open or current; the icon of a selected menu parent is no longer dimmed

### Changed

- Tested up to WordPress 7.2

## [0.7.1] - 2026-11-21

### Fixed

- The active preset tile is a disabled status indicator and no longer reloads the preset defaults,
  which reset every custom color and layout value without a confirmation
- The palette export writes the effective color for a cleared picker, so an exported palette can be
  imported again; an imported palette also becomes the picker default for the Default button
- Excluded Pages entries with a file-style slug (`admin.php?page=my-plugin/admin.php`) now match
  their admin page
- A plugin style that was switched off stays off while the plugin is inactive, so reactivating the
  plugin no longer brings its dark styles back
- The User Access cards and the Import Palette button show keyboard focus, the file input is in the
  tab order, and the import result is announced by screen readers
- Auto Dark Mode no longer repaints the settings toggles and the preset preview
- The 0.3.0 migration only records its marker after the preset row is stored, so a failed write is
  retried instead of silently keeping the modern palette
- The DarkAdmin menu and page titles are escaped, so a translated label containing markup cannot
  inject HTML into the admin menu

### Maintenance

- The Settings link on the Plugins screen escapes its translated label
- The Markdown workflow pins its npm tools to exact versions and installs them with
  `--ignore-scripts`; the language workflow validates every generated catalog file

## [0.7.0] - 2026-11-14

### Added

- Dark styles for **WPBakery Page Builder**: backend editor, Add Element, Edit Element, Templates,
  Page Settings and Custom CSS & JS panels, frontend editor toolbar, Grid Builder and settings
  screens
- Dark styles for **Elementor** admin screens (Home, Settings, Tools, System Info, Role Manager,
  Templates, Submissions and more). The Elementor editor keeps its own UI theme setting
- Dark styles for **Polylang**: Languages, Translations and Settings screens, language and flag
  pickers, term translation fields
- Dark styles for **Fluent Forms**: forms list, form editor, form settings, entries, reports, global
  settings, tools and integrations, including a dark editing area for confirmation messages and
  email bodies
- Dark styles for **JetEngine** screens and the Crocoblock dashboard
- Dark styles for **Settings > WP Rocket**
- Dark styles for **Site Kit by Google** (dashboard, settings, features, setup and splash screens)

### Fixed

- Field labels on the Add Category / Add Tag forms were unreadable, and unchecked checkboxes and
  radio buttons stayed white
- Excluded Plugins keeps a stored exclusion when the plugin is temporarily inactive
- Plugin page detection no longer attributes pages to the wrong plugin when plugins share or nest
  folders

### Developers

- New `darkadmin_plugin_is_installed` filter to override the plugin detection for the plugin styles

## [0.6.0] - 2026-11-13

### Added

- **Dark Site Editor** setting (off by default): dark site editor interface (navigation, Pages,
  Templates and Patterns lists, Styles panel, editor interface). The preview of your site design
  keeps the theme colors
- **Dark Login Page** setting (off by default): dark `wp-login.php` using the active palette, with
  the white WordPress logo instead of the default logo
- **Excluded Plugins** (Settings > DarkAdmin > Advanced): turn dark mode off for all admin pages of
  selected plugins, including hidden pages and add-on subpages in the plugin's menu

### Fixed

- The picked color of the WordPress color picker no longer shows through around the "Select Color"
  label and stays in the swatch on hover
- The opened color picker appears below its button again instead of being cut off next to it
- The color picker swatch on the settings page shows the full picked color
- The layout shadow field accepts valid CSS such as `calc()` and rejects values that could break the
  inline stylesheet
- Users who always get dark mode (`manage_options`, super admins) are no longer listed in the User
  Access picker
- Palette imports reject JSON without a known color instead of reporting a successful import
- The dark login page only replaces the default WordPress logo, never custom logos
- Custom CSS textarea and Excluded Plugins list are labeled for screen readers

### Maintenance

- GitHub Actions pinned to commit SHAs
- New workflow to update WordPress.org assets without a release
- All screenshots retaken on WordPress 7.1, plus new screenshots of the site editor, the login page
  and the Excluded Plugins setting

## [0.5.0] - 2026-11-07

### Added

- **Dark Block Editor** setting (off by default): dark post/page block editor interface (header,
  sidebars, inserter, list view, block toolbar, menus, modals, publish panel). The editing area
  turns dark when "Use theme styles" is turned off or the theme has no editor styles. The site
  editor stays excluded. Requires WordPress 7.1 or later
- **Darken Theme Design in the Editor** setting (off by default): the editing area also turns dark
  while "Use theme styles" is on
- `darkadmin_block_editor_supported` filter to override the WordPress version check

### Changed

- Removed unused Gutenberg rules from the main stylesheets, which made the block editor copy the
  whole admin stylesheet into the editor canvas

### Fixed

- Custom CSS capability is enforced on every `options.php` save route
- Plugin-style settings keep their current format when an old migration is retried
- The dark settings body class is only added when the dark stylesheet is loaded
- Settings toggle switches have accessible text for screen readers
- Block editor breadcrumb root link is readable in dark mode

### Maintenance

- The Plugin Check Trunk workflow passes `wp-version: trunk` and no longer duplicates the stable
  Plugin Check run

## [0.4.1] - 2026-11-07

### Added

- Dark mode for Appearance > Fonts (`font-library.php`, WordPress 7.0+): library, upload and Google
  Fonts install tabs, font cards, footer bar and readable font previews
- `darkadmin-wpds.css` with shared dark styles for WordPress Design System screens (Fonts,
  Connectors, AI plugin screens), loaded automatically

### Changed

- Custom CSS is editable only by users who can access Settings > DarkAdmin and have the `edit_css`
  capability; other settings saves keep the stored CSS

### Fixed

- Settings > Connectors and Settings > AI were light on WordPress 7.1
- About, Credits, Freedoms, Privacy and Get Involved screens, striped list rows and the classic
  Publish box footer
- Updated dark styles for Spectra, Newsletter, Yoast SEO, Wordfence, Duplicator, UpdraftPlus,
  WP-Optimize (incl. the new onboarding wizard) and Complianz
- Hardened option reads, Custom CSS sanitizing on output, non-scalar allowed-user entries and color
  picker defaults after switching presets
- Uninstall also removes settings notice transients and per-site options on multisite

### Maintenance

- `Tested up to` is declared only in `readme.txt`; the release ZIP excludes `build/` and
  `release-notes.md`

## [0.4.0] - 2026-10-06

### Added

- Dark styles for Complianz, Newsletter, Duplicator and Spectra, listed in Settings > DarkAdmin >
  Plugins and enabled automatically when the plugin is active
- 14 new screenshots (presets, plugins, posts, comments, users, Complianz, WooCommerce, Yoast SEO,
  Newsletter, Duplicator)

### Fixed

- Yoast SEO: light search button, active sidebar item and promo card in the modern admin UI

### Compatibility

- Updated for WordPress 7.1 with dark styling for current WordPress components, including modals,
  popovers, cards, notices, menus, inputs, and native dialogs.
- Dark mode now covers the Classic Editor on `post.php` and `post-new.php`; block-editor instances
  and the Site Editor remain intentionally excluded.

### Maintenance

- Composer PHP requirement now matches the plugin's existing PHP 8.0 minimum.
- PHPUnit CI matrix now runs on PHP 8.0 to 8.5 (PHP 7.4 removed).
- Updated translation files for the new plugin style descriptions.

## [0.3.2] - 2026-06-23

### Fixed

- WordPress AI & Connectors: page header (admin-ui Page) readable in dark mode; styles load after
  `wp-components`

## [0.3.1] - 2026-06-23

### Added

- Dark mode styles for **WordPress AI & Connectors**: Connectors screen, AI plugin settings,
  Connector Approvals, and AI Request Logs
- `wordpress-ai.css` with WPDS token remapping; auto-loads on matching admin screens when dark mode
  is active
- Plugin registry entry **WordPress AI & Connectors** in Settings > DarkAdmin > Plugins

### Changed

- Translation files updated for 0.3.1 strings

## [0.3.0] - 2026-06-16

### Added

- **Plugins** settings section: enable dedicated dark styles per third-party plugin
- Plugin-specific stylesheets in `assets/css/plugins/` for Yoast SEO, Wordfence, UpdraftPlus,
  WP-Optimize, and Contact Form 7
- Plugin registry (`includes/plugins.php`) and `darkadmin_plugins` option

### Changed

- Modern preset is now the default for new installations (WP 7.0 design language)
- Renamed "Default" preset to "Classic" (WP 6.x dark theme)
- Existing installations keep the Classic preset after upgrade
- Preset reset buttons renamed to "Restore Preset Layout" / "Restore Preset Colors"
- Settings saved notice uses a per-user transient instead of `$_GET['settings-updated']`
- JavaScript UI strings load exclusively via `darkadminI18n` (no English fallbacks in `settings.js`)
- Translation files updated for all 0.3.0 strings
- Tested up to WordPress 7.0

### Fixed

- Dark Mode and Auto Dark Mode toggles can now be turned off reliably
- Live color preview uses correct CSS variable names
- Color/layout sanitization respects the active preset
- Classic preset: sidebar color pickers now apply via `--adm-sidebar-*` tokens
- Modern preset: added missing Thickbox modal and plugin-install-tab styles

## [0.2.1] - 2026-03-28

### Changed

- Lowered minimum WordPress version requirement from 6.7 to 6.3

### Added

- Dark mode styles for Thickbox modal (plugin details dialog): background, text, links, buttons and
  close button fully themed via `--adm-*` variables

### Fixed

- Fixed theme overlay header navigation buttons (`.theme-overlay .theme-header .left` / `.right` /
  `.close`): applied background, color and `border: none` using `--adm-*` variables in both
  `darkadmin-dark.css` and `darkadmin-wp-modern.css`
- Fixed `#contextual-help-back` button styling: background, border and color now use `--adm-*`
  tokens in both CSS presets

### 0.2.0

- Raised minimum WordPress version to 6.7
- Raised minimum PHP version requirement to 8.0 (already required by existing use of
  `str_starts_with`, `str_contains` and named arguments)
- Added defer loading strategy to `darkadmin-settings-js` and `darkadmin-auto-darken` via the
  `strategy` argument introduced in WordPress 6.3
- Fixed: replaced inline `echo '<script>'` in `settings-page.php` with `wp_add_inline_script()`
- Fixed: replaced anonymous arrow function sanitize callbacks in `register_setting()` with named
  functions `darkadmin_sanitize_bool()`, `darkadmin_sanitize_user_ids()` and
  `darkadmin_sanitize_preset()`
- Fixed: used strict boolean check (`true === $value`) instead of loose cast in
  `darkadmin_sanitize_bool()`
- Fixed: removed direct `$_POST` access in `darkadmin_sanitize_colors()` and
  `darkadmin_sanitize_layout()`; preset value now read from `$input` array
- Fixed: added `shadow_md` value validation against a safe CSS pattern in
  `darkadmin_sanitize_layout()`
- Fixed: added late escaping via `wp_strip_all_tags()` to both `wp_add_inline_style()` calls for
  `$vars` and `$custom`
- Fixed: renamed generic JS object names `admData` and `admI18n` to `darkadminData` and
  `darkadminI18n` in `enqueue.php` and `settings.js`
- Added i18n string `"Copied!"` to `enqueue.php` via `wp_localize_script` (`darkadminI18n.copied`)
- Fixed: replaced hardcoded `'Copied!'` string in `settings.js` `initVarCopy()` with
  `darkadminI18n.copied` for full translateability
- Fixed: replaced `innerHTML` with `textContent` in `initVarCopy()` to prevent potential XSS
- Updated all language files (`.pot`, `de_AT`, `de_DE`, `en_US`): added `Copied!` / `Kopiert!`
  translation, bumped version to 0.1.3, updated timestamps
- Fixed: added missing `@package DarkAdmin` tag to `darkadmin.php` file comment
- Fixed: `add_filter()` and `add_action()` calls in `darkadmin.php` now comply with WPCS multi-line
  function call rules (opening parenthesis last on line, one argument per line, closing parenthesis
  on its own line)
- Fixed: equals sign alignment for `$has_users` in `settings-page.php` (7 spaces expected)
- Fixed: closing PHP tag not on its own line in `settings-page.php` (`$prev` assignment block)
- Fixed: opening PHP tag not on its own line in `settings-page.php` (`$current_color` block)
- Fixed: replaced short ternary `?:` with explicit `isset()` check and full ternary for
  `$current_color` in `settings-page.php`
- Fixed: incorrect indentation in `settings-page.php` (10 tabs expected, 9 found)
- Fixed: Yoda conditions for all comparisons in `settings-page.php`
- Fixed: replaced inline control structure with braced block in `settings-page.php`
- Fixed: replaced `$_GET['page']` with `get_current_screen()` in `enqueue.php` to avoid direct
  superglobal access
- Fixed: added `current_user_can()` capability check at the top of `darkadmin_settings_page()` in
  `settings-page.php`
- Fixed: added missing `darkadmin_layout` option cleanup in `uninstall.php`
- Fixed: proper UTF-8 umlauts in `readme-de.txt` (replaced ASCII substitutions with correct
  characters)
- Fixed: replaced escaped HTML entity checkmark with literal UTF-8 character in preset button
  (`settings-page.php`)

### 0.1.2

- Added dedicated Sidebar color group with three new tokens: Sidebar Background
  (`--adm-sidebar-bg`), Sidebar Active Item (`--adm-sidebar-active`), Sidebar Text
  (`--adm-sidebar-text`)
- Added sidebar token translations to all language files (`de_AT`, `de_DE`, `en_US`, `.pot`,
  `.l10n.php`)
- Added layout token system (spacing, radius, shadow) with per-preset defaults and settings UI
- Unified layout tokens across presets, added layout JS handlers, updated all language files
- Added `.adm-layout-grid` CSS: 4-column grid with responsive breakpoints and dark mode overrides
- Improved color picker swatch display in settings page
- Fixed `translators` comment and `phpcs:ignore` placement in `settings-page.php`
- Fixed: replaced `&amp;` HTML entity with literal UTF-8 ampersand in i18n strings
  (`settings-page.php`)
- Fixed: replaced PHP `\u2713` escape with literal UTF-8 checkmark character in admin notice strings
- Fixed: replaced `&#10003;` HTML entity with literal UTF-8 checkmark in preset button PHP and all
  `.po` files
- Fixed: replaced ASCII-escaped umlauts with proper UTF-8 characters in all language files, added
  missing msgids (checkmark "Active", em-dash in admin notice)
- Updated `darkadmin-dark.css` and `darkadmin-wp-modern.css`

### 0.1.1

- Fixed `uninstall.php`: corrected all option names from wrong `adm_` prefix to `darkadmin_` prefix
  so options are properly removed on plugin deletion

### 0.1.0

- Added support for excluded pages in settings
- Added user access control (include/exclude users)
- Added preset themes (default and modern)
- Fixed critical JS bugs in preset and reset functionality
- Fixed missing closing brace in `initPaletteIO()` importFile block in `settings.js`
- Fixed XSS vulnerability in `printf` output (`settings-page.php`)
- Fixed Unicode escapes in language files: replaced `\uXXXX` sequences with literal UTF-8 characters
- Added `admI18n` JS localization via `wp_localize_script` for translated UI strings
- Removed redundant `wp-color-picker` script enqueue
- Added `.l10n.php` language cache files for all locales (`de_AT`, `de_DE`, `en_US`) with ABSPATH
  protection
- Added hex validation for JSON palette imports
- Updated documentation for new features

### 0.0.10

- Extended Themes section: added dark styling for `.theme-browser .theme .theme-name`,
  `.theme-overlay .theme-actions`, `.theme-overlay .theme-tags`,
  `.theme-overlay .theme-header .theme-title`, `.theme-overlay .theme-author`,
  `.theme-overlay .theme-version` and `.theme-overlay .theme-rating .star-rating .star`
- Added Theme Editor / Template Side section: dark styling for `#templateside > ul`,
  `.importer-title` and `.color-option.selected` / `.color-option:hover`
- Reduced `.cm-error` background opacity from `.15` to `.05` for a more subtle error highlight in
  CodeMirror
- All changes applied to both `darkadmin-dark.css` and `darkadmin-wp-modern.css`
- Fixed invalid control sequences in all language files (`de_AT`, `de_DE`, `en_US`, `.pot`):
  replaced `\uXXXX` Unicode escapes with literal UTF-8 characters to resolve `msgfmt` compilation
  errors
- User Access: Include and Exclude options are now greyed out and non-clickable when no
  non-administrator users exist
- User Access: replaced plain text fallback with a styled empty-state block
- i18n: added missing "No non-administrator users found" string to all language files

### 0.0.9

- Added Preset Themes: Default (WP 6.x classic dark) and Modern (WP 7.0 deep blue)
- Each preset ships with its own CSS file loaded dynamically based on the active preset
- Added `adm_preset` option with live preset switching
- Added per-user Dark Mode with User Access card
- Added live color preview (instant CSS variable updates without saving)
- Added Export / Import palette as JSON
- Added custom CSS sanitizer (`adm_sanitize_custom_css`)
- Added CSS cache-busting based on `md5` hash of current color values
- Refactored plugin into modular includes
- Added `uninstall.php` for clean removal
- Color pickers grouped by category
- Expanded color tokens from 23 to 34

### 0.0.8

- Fixed invisible text in `.widefat` tables

### 0.0.7

- Added version to `darkadmin-dark.css` header comment

### 0.0.6

- Updated Text Domain to `darkadmin-dark-mode-for-adminpanel`
- Updated Plugin URI to wordpress.org
- Updated all language files to new text domain

### 0.0.5

- Rebranded from "WP Admin Dark Mode" to "DarkAdmin - Dark Mode for Adminpanel"
- Renamed main files, CSS files, text domain and menu slug
- Updated all language files

### 0.0.4

- Added Auto Dark Mode with WCAG luminance calculations
- Auto Dark Mode uses `MutationObserver` for AJAX-loaded content
- Fixed color picker swatch visibility
- Updated all translation files

### 0.0.3

- Full CSS overhaul with token-based design system
- Added new color variables
- Increased color tokens from 9 to 13
- Various styling fixes and layout improvements

### 0.0.2

- Redesigned settings page with card-based layout
- Added individual color customization via WordPress Color Picker
- Added Custom CSS editor
- All colors now driven by CSS custom properties

### 0.0.1

- Initial development release.

---

## License

[GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)

---

---

# DarkAdmin - Dark Mode für das Adminpanel

Ein einfaches, schlankes Dark-Mode-Plugin für das WordPress Admin-Dashboard mit vollständiger
Farbanpassung und Auto-Dark-Mode-Unterstützung.

---

## Funktionen

- Ein-Klick aktivieren/deaktivieren
- Leichtgewichtiges CSS-basiertes Admin-Theme
- Funktioniert auf allen Admin-Seiten
- Individuelle Farbanpassung über den WordPress Color Picker
- Unterstützung für eigenes Custom CSS mit eingebauten CSS-Variablen
- Token-basiertes Design-System für Hintergründe, Texte, Rahmen, Buttons und Statusfarben
- Auto Dark Mode: Verdunkelt automatisch helle Plugin-Hintergründe, die vom Stylesheet nicht
  abgedeckt werden
- Preset-Themes: Modern (WP 7.0, Standard) und Classic (WP 6.x) Farbpaletten
- **Plugins**: optionale Dark-Mode-Stile für Yoast SEO, Wordfence, UpdraftPlus, WP-Optimize, Contact
  Form 7, Complianz, Newsletter, Duplicator, Spectra, WPBakery Page Builder, Elementor, Polylang,
  Fluent Forms, JetEngine, WP Rocket, Site Kit by Google und WordPress AI & Connectors
- Benutzerspezifische Dark-Mode-Zugriffskontrolle (Einschließen / Ausschließen) mit Empty-State-UI
  wenn keine Nicht-Admin-Benutzer vorhanden sind
- Ausgeschlossene Seiten: Admin-Seiten angeben, auf denen Dark Mode nicht angewendet werden soll
- Dunkler Block-Editor (optional, WordPress 7.1+): dunkle Oberfläche im Block-Editor für Beiträge
  und Seiten
- Dunkler Website-Editor (optional): dunkle Oberfläche im Website-Editor, die Vorschau behält das
  Theme-Design
- Dunkle Login-Seite (optional): dunkle `wp-login.php` in der aktiven Farbpalette
- Ausgeschlossene Plugins: Dark Mode für alle Admin-Seiten ausgewählter Plugins abschalten

---

## Installation

1. Lade den Plugin-Ordner nach `/wp-content/plugins/darkadmin-dark-mode-for-adminpanel/` hoch
2. Aktiviere das Plugin in WordPress unter **Plugins**
3. Gehe zu **Einstellungen > DarkAdmin** und aktiviere es

---

## Changelog

## 0.8.0

### Hinzugefügt

- Dark-Mode-Stile für Site Kit by Google: Dashboard, Einstellungen, Funktionen („Add Features“),
  Einrichtung und Startseite; werden nur auf Site-Kit-Seiten geladen

### Behoben

- Wordfence-Optionstitel, Beschreibungen, Schalter, Auswahlwerte und Checkboxen waren dunkel auf
  dunkel (zum Beispiel Firewall > Brute-Force-Schutz)
- Wordfence-Scan-Fortschrittsleiste, Scan-Ergebnisse, Wordfence-Care-Zeile, Aktivitätsprotokoll,
  Security-News-Widget und die Login-Security-Seiten (Tabs, Buttons, Links, Hinweise) waren hell
  oder schwer lesbar
- Die Seiten des WordPress-AI-Plugins 1.6 Workspace, Werkzeuge > Abilities Explorer und Werkzeuge >
  MCP Access waren hell; das Kolben-Icon in den AI-Seitenköpfen war schwarz auf dunklem Kopf
- Die Admin-Menü-Icons von WordPress 7.2 (Inline-SVG) folgen beim Hovern, Öffnen und als aktueller
  Eintrag wieder der Farbe „Text auf Primär“; das Icon eines ausgewählten Menü-Elternpunkts wird
  nicht mehr abgedunkelt

### Geändert

- Getestet bis WordPress 7.2

## 0.7.1

### Behoben

- Die aktive Preset-Kachel ist eine deaktivierte Statusanzeige und lädt die Preset-Standardwerte
  nicht mehr neu, wodurch alle eigenen Farb- und Layoutwerte ohne Nachfrage zurückgesetzt wurden
- Der Paletten-Export schreibt für einen geleerten Farbwähler die wirksame Farbe, sodass eine
  exportierte Palette wieder importiert werden kann; eine importierte Palette wird außerdem zum
  Standard des Farbwählers für den „Standard“-Button
- Einträge in „Ausgeschlossene Seiten“ mit dateiähnlichem Slug
  (`admin.php?page=my-plugin/admin.php`) treffen ihre Admin-Seite jetzt
- Ein abgeschalteter Plugin-Stil bleibt abgeschaltet, solange das Plugin inaktiv ist, sodass die
  Dark-Mode-Stile beim Reaktivieren nicht zurückkehren
- Die Karten der Benutzer-Zugriffskontrolle und der Button „Palette importieren“ zeigen
  Tastaturfokus, das Dateifeld ist in der Tab-Reihenfolge, und das Import-Ergebnis wird von
  Screenreadern angesagt
- Auto Dark Mode übermalt nicht mehr die Einstellungs-Schalter und die Preset-Vorschau
- Die 0.3.0-Migration setzt ihre Markierung erst, wenn die Preset-Zeile gespeichert ist, sodass ein
  fehlgeschlagenes Schreiben erneut versucht wird, statt still die moderne Palette zu behalten
- Der Menü- und Seitentitel von DarkAdmin wird maskiert, sodass eine Übersetzung mit Markup kein
  HTML ins Admin-Menü einschleusen kann

### Wartung

- Der Einstellungen-Link auf der Plugin-Seite maskiert seine übersetzte Beschriftung
- Der Markdown-Workflow legt seine npm-Werkzeuge auf exakte Versionen fest und installiert sie mit
  `--ignore-scripts`; der Sprach-Workflow prüft jede erzeugte Katalogdatei

## 0.7.0

### Hinzugefügt

- Dark-Mode-Stile für **WPBakery Page Builder**: Backend-Editor, Panels „Element hinzufügen“,
  „Element bearbeiten“, Vorlagen, Seiteneinstellungen und eigenes CSS & JS, Toolbar des
  Frontend-Editors, Grid Builder und Einstellungsseiten
- Dark-Mode-Stile für die **Elementor**-Adminseiten (Startseite, Einstellungen, Werkzeuge,
  Systeminfo, Rollenverwaltung, Vorlagen, Formulareinsendungen und mehr). Der Elementor-Editor
  behält seine eigene UI-Theme-Einstellung
- Dark-Mode-Stile für **Polylang**: Sprachen, Übersetzungen und Einstellungen, Sprach- und
  Flaggenauswahl, Übersetzungsfelder für Begriffe
- Dark-Mode-Stile für **Fluent Forms**: Formularliste, Formular-Editor, Formulareinstellungen,
  Einträge, Berichte, globale Einstellungen, Werkzeuge und Integrationen, inklusive dunklem Textfeld
  für Bestätigungen und E-Mails
- Dark-Mode-Stile für die **JetEngine**-Seiten und das Crocoblock-Dashboard
- Dark-Mode-Stile für **Einstellungen > WP Rocket**
- Dark-Mode-Stile für **Site Kit by Google** (Dashboard, Einstellungen, Funktionen, Einrichtung und Startseite)

### Behoben

- Die Feldbeschriftungen beim Hinzufügen von Kategorien und Schlagwörtern waren unlesbar, und nicht
  angehakte Checkboxen und Radiobuttons blieben weiß
- „Ausgeschlossene Plugins“ behält einen gespeicherten Ausschluss, wenn das Plugin vorübergehend
  inaktiv ist
- Die Erkennung von Plugin-Seiten ordnet Seiten nicht mehr dem falschen Plugin zu, wenn Plugins
  Ordner teilen oder verschachteln

### Entwickler

- Neuer Filter `darkadmin_plugin_is_installed`, um die Plugin-Erkennung für die Plugin-Stile zu
  überschreiben

## 0.6.0

### Hinzugefügt

- Einstellung **Dunkler Website-Editor** (standardmäßig aus): dunkle Oberfläche im Website-Editor
  (Navigation, Listen für Seiten, Templates und Vorlagen, Stile-Panel, Editor-Oberfläche). Die
  Vorschau des Website-Designs behält die Farben des Themes
- Einstellung **Dunkle Login-Seite** (standardmäßig aus): dunkle `wp-login.php` in der aktiven
  Farbpalette, mit weißem WordPress-Logo statt des Standard-Logos
- **Ausgeschlossene Plugins** (Einstellungen > DarkAdmin > Erweitert): Dark Mode für alle
  Admin-Seiten ausgewählter Plugins abschalten, auch für versteckte Seiten und Unterseiten von
  Add-ons im Menü des Plugins

### Behoben

- Die gewählte Farbe des WordPress-Farbwählers scheint nicht mehr um die Beschriftung „Farbe
  auswählen“ durch und bleibt beim Hover im Farbfeld
- Der geöffnete Farbwähler erscheint wieder unter seinem Button statt abgeschnitten daneben
- Das Farbfeld des Farbwählers auf der Einstellungsseite zeigt die gewählte Farbe vollständig
- Das Layout-Feld für Schatten akzeptiert gültiges CSS wie `calc()` und lehnt Werte ab, die das
  Inline-Stylesheet beschädigen könnten
- Benutzer, die immer Dark Mode bekommen (`manage_options`, Super-Admins), werden nicht mehr in der
  Benutzerauswahl aufgelistet
- Paletten-Importe lehnen JSON ohne bekannte Farbe ab, statt einen erfolgreichen Import zu melden
- Die dunkle Login-Seite ersetzt nur das Standard-WordPress-Logo, nie eigene Logos
- Das Textfeld für eigenes CSS und die Liste der ausgeschlossenen Plugins sind für Screenreader
  beschriftet

### Wartung

- GitHub Actions auf Commit-SHAs festgelegt
- Neuer Workflow, um WordPress.org-Assets ohne Release zu aktualisieren
- Alle Screenshots unter WordPress 7.1 neu aufgenommen, dazu neue Screenshots von Website-Editor,
  Login-Seite und den ausgeschlossenen Plugins

## 0.5.0

### Hinzugefügt

- Einstellung **Dunkler Block-Editor** (standardmäßig aus): dunkle Oberfläche im Block-Editor für
  Beiträge und Seiten (Kopfleiste, Seitenleisten, Block-Auswahl, Listenansicht, Block-Toolbar,
  Menüs, Dialoge, Veröffentlichen-Panel). Der Bearbeitungsbereich wird dunkel, wenn „Theme-Stile
  verwenden“ deaktiviert ist oder das Theme keine Editor-Stile hat. Der Website-Editor bleibt
  ausgeschlossen. Erfordert WordPress 7.1 oder neuer
- Einstellung **Theme-Design im Editor abdunkeln** (standardmäßig aus): der Bearbeitungsbereich wird
  auch bei aktivierten „Theme-Stilen verwenden“ dunkel
- Filter `darkadmin_block_editor_supported`, um die WordPress-Versionsprüfung zu überschreiben

### Geändert

- Ungenutzte Gutenberg-Regeln aus den Haupt-Stylesheets entfernt, durch die der Block-Editor das
  komplette Admin-Stylesheet in den Bearbeitungsbereich kopiert hat

### Behoben

- Die Berechtigung für eigenes CSS wird bei jedem Speichern über `options.php` geprüft
- Plugin-Stil-Einstellungen behalten ihr aktuelles Format, wenn eine alte Migration erneut läuft
- Die Dark-Klasse der Einstellungsseite wird nur gesetzt, wenn das Dark-Stylesheet geladen ist
- Die Schalter auf der Einstellungsseite haben einen zugänglichen Text für Screenreader
- Der Breadcrumb-Link im Block-Editor ist im Dark Mode lesbar

### Wartung

- Der Workflow „Plugin Check Trunk“ übergibt `wp-version: trunk` und doppelt den stabilen
  Plugin-Check nicht mehr

## 0.4.1

### Hinzugefügt

- Dark Mode für Design > Schriftarten (`font-library.php`, WordPress 7.0+): Bibliothek, Hochladen,
  Google-Fonts-Installation, Schrift-Karten, Fußleiste und lesbare Schriftvorschauen
- `darkadmin-wpds.css` mit gemeinsamen Dark-Stilen für WordPress-Design-System-Seiten (Schriftarten,
  Konnektoren, AI-Plugin-Seiten), lädt automatisch

### Geändert

- Eigenes CSS können nur noch Benutzer bearbeiten, die Einstellungen > DarkAdmin öffnen dürfen und
  die Berechtigung `edit_css` haben; andere Speichervorgänge behalten das gespeicherte CSS

### Behoben

- Einstellungen > Konnektoren und Einstellungen > AI waren unter WordPress 7.1 hell
- Seiten Über, Danksagungen, Freiheiten, Datenschutz und Mitmachen, gestreifte Listenzeilen und der
  Fußbereich der klassischen Veröffentlichen-Box
- Aktualisierte Dark-Stile für Spectra, Newsletter, Yoast SEO, Wordfence, Duplicator, UpdraftPlus,
  WP-Optimize (inkl. neuem Einrichtungsassistenten) und Complianz
- Robustere Options-Lesevorgänge, Bereinigung des eigenen CSS bei der Ausgabe, nicht-skalare
  Einträge in der Benutzerliste und Farbwähler-Standardwerte nach Preset-Wechsel
- Deinstallation entfernt auch die Hinweis-Transients und auf Multisite die Optionen jeder Site

### Wartung

- `Tested up to` steht nur noch in `readme.txt`; das Release-ZIP schließt `build/` und
  `release-notes.md` aus

## 0.4.0

### Hinzugefügt

- Dark-Mode-Stile für Complianz, Newsletter, Duplicator und Spectra unter Einstellungen >
  DarkAdmin > Plugins; werden automatisch aktiv, wenn das Plugin läuft
- 14 neue Screenshots (Presets, Plugins, Beiträge, Kommentare, Benutzer, Complianz, WooCommerce,
  Yoast SEO, Newsletter, Duplicator)

### Behoben

- Yoast SEO: heller Suchbutton, aktiver Menüpunkt und Promo-Karte in der modernen Admin-Oberfläche

### Kompatibilität

- Für WordPress 7.1 aktualisiert; Dark-Mode-Stile für aktuelle WordPress-Komponenten wie Modals,
  Popovers, Cards, Notices, Menüs, Eingabefelder und native Dialoge ergänzt.
- Dark Mode deckt jetzt auch den Classic Editor auf `post.php` und `post-new.php` ab;
  Block-Editor-Instanzen und der Site Editor bleiben bewusst ausgeschlossen.

### Wartung

- Composer-PHP-Anforderung an das bereits bestehende Plugin-Minimum PHP 8.0 angeglichen.
- PHPUnit-CI-Matrix läuft jetzt auf PHP 8.0 bis 8.5 (PHP 7.4 entfernt).
- Übersetzungsdateien für die neuen Plugin-Stil-Beschreibungen aktualisiert.

## 0.3.2

### Behoben

- WordPress AI & Connectors: Seitenkopf (admin-ui Page) im Dark Mode lesbar; Styles laden nach
  `wp-components`

## 0.3.1

### Hinzugefügt

- Dark-Mode-Stile für **WordPress AI & Connectors**: Konnektoren, AI-Einstellungen,
  Connector-Freigaben und Request-Logs
- `wordpress-ai.css` mit WPDS-Token-Remapping; lädt automatisch auf passenden Admin-Seiten bei
  aktivem Dark Mode
- Plugin-Registry-Eintrag **WordPress AI & Connectors** unter Einstellungen > DarkAdmin > Plugins

### Geändert

- Übersetzungsdateien für 0.3.1-Strings aktualisiert

## 0.3.0

### Hinzugefügt

- **Plugins**-Einstellungsbereich: dedizierte Dark-Mode-Stile pro Drittanbieter-Plugin
- Plugin-spezifische Stylesheets in `assets/css/plugins/` für Yoast SEO, Wordfence, UpdraftPlus,
  WP-Optimize und Contact Form 7
- Plugin-Registry (`includes/plugins.php`) und `darkadmin_plugins`-Option

### Geändert

- Modern-Preset ist jetzt Standard für Neuinstallationen (WP-7.0-Design)
- „Default“-Preset in „Classic“ umbenannt (WP-6.x-Dark-Theme)
- Bestehende Installationen behalten nach dem Update das Classic-Preset
- Preset-Reset-Buttons umbenannt in „Preset-Layout wiederherstellen“ / „Preset-Farben
  wiederherstellen“
- Erfolgsmeldung nach dem Speichern nutzt einen Transient pro Benutzer statt
  `$_GET['settings-updated']`
- JavaScript-UI-Texte ausschließlich über `darkadminI18n` (keine englischen Fallback-Strings in
  `settings.js`)
- Übersetzungsdateien für alle 0.3.0-Strings aktualisiert
- Getestet bis WordPress 7.0

### Behoben

- Dark-Mode- und Auto-Dark-Mode-Toggles lassen sich zuverlässig deaktivieren
- Live-Farbvorschau nutzt korrekte CSS-Variablennamen
- Farb-/Layout-Sanitization respektiert das aktive Preset
- Classic-Preset: Sidebar-Farbwähler wirken nun über `--adm-sidebar-*`-Tokens
- Modern-Preset: fehlende Thickbox-Modal- und Plugin-Install-Tab-Stile ergänzt

## 0.2.1

### Geändert

- Mindestanforderung für WordPress-Version von 6.7 auf 6.3 gesenkt

### Hinzugefügt

- Dark-Mode-Stile für Thickbox-Modal (Plugin-Details-Dialog): Hintergrund, Text, Links, Buttons und
  Schließen-Button vollständig über `--adm-*`-Variablen gestylt

### Behoben

- Theme-Overlay-Header-Navigationsbuttons (`.theme-overlay .theme-header .left` / `.right` /
  `.close`) korrigiert: Hintergrund, Farbe und `border: none` mit `--adm-*`-Variablen in beiden
  Dateien `darkadmin-dark.css` und `darkadmin-wp-modern.css` angewendet
- Styling des `#contextual-help-back`-Buttons korrigiert: Hintergrund, Rahmen und Farbe verwenden
  nun `--adm-*`-Tokens in beiden CSS-Presets

### 0.2.0

- Mindest-WordPress-Version auf 6.7 angehoben
- Mindest-PHP-Version auf 8.0 angehoben (bereits erforderlich durch Verwendung von
  `str_starts_with`, `str_contains` und Named Arguments)
- Defer-Ladestrategie für `darkadmin-settings-js` und `darkadmin-auto-darken` via
  `strategy`-Argument (eingeführt in WordPress 6.3) hinzugefügt
- Fix: Inline-`echo '<script>'` in `settings-page.php` durch `wp_add_inline_script()` ersetzt
- Fix: Anonyme Arrow-Function-Sanitize-Callbacks in `register_setting()` durch benannte Funktionen
  `darkadmin_sanitize_bool()`, `darkadmin_sanitize_user_ids()` und `darkadmin_sanitize_preset()`
  ersetzt
- Fix: Strikten Boolean-Check (`true === $value`) statt losem Cast in `darkadmin_sanitize_bool()`
  verwendet
- Fix: Direkten `$_POST`-Zugriff in `darkadmin_sanitize_colors()` und `darkadmin_sanitize_layout()`
  entfernt; Preset-Wert wird nun aus dem `$input`-Array gelesen
- Fix: `shadow_md`-Wert-Validierung gegen sicheres CSS-Pattern in `darkadmin_sanitize_layout()`
  hinzugefügt
- Fix: Spätes Escaping via `wp_strip_all_tags()` zu beiden `wp_add_inline_style()`-Aufrufen für
  `$vars` und `$custom` hinzugefügt
- Fix: Generische JS-Objektnamen `admData` und `admI18n` in `enqueue.php` und `settings.js` zu
  `darkadminData` und `darkadminI18n` umbenannt
- i18n-String `"Copied!"` in `enqueue.php` via `wp_localize_script` (`darkadminI18n.copied`)
  hinzugefügt
- Fix: Hardcodierten `'Copied!'`-String in `settings.js` `initVarCopy()` durch
  `darkadminI18n.copied` ersetzt für vollständige Übersetzbarkeit
- Fix: `innerHTML` in `initVarCopy()` durch `textContent` ersetzt (verhindert potenzielles XSS)
- Alle Sprachdateien aktualisiert (`.pot`, `de_AT`, `de_DE`, `en_US`): `Copied!` /
  `Kopiert!`-Übersetzung hinzugefügt, Version auf 0.1.3 angehoben, Zeitstempel aktualisiert
- Fix: Fehlendes `@package DarkAdmin` Tag im Datei-Kommentar von `darkadmin.php` ergänzt
- Fix: `add_filter()`- und `add_action()`-Aufrufe in `darkadmin.php` auf WPCS-konforme
  Multi-line-Syntax umgestellt (öffnende Klammer letzte Sache auf der Zeile, jedes Argument auf
  eigener Zeile, schließende Klammer auf eigener Zeile)
- Fix: Gleichheitszeichen-Ausrichtung für `$has_users` in `settings-page.php` korrigiert (7
  Leerzeichen erwartet)
- Fix: Schließendes PHP-Tag nicht auf eigener Zeile in `settings-page.php` behoben
  (`$prev`-Zuweisung)
- Fix: Öffnendes PHP-Tag nicht auf eigener Zeile in `settings-page.php` behoben
  (`$current_color`-Block)
- Fix: Short-Ternary `?:` durch explizites `isset()`-Check und vollständiges Ternary für
  `$current_color` in `settings-page.php` ersetzt
- Fix: Falsche Einrückung in `settings-page.php` korrigiert (10 Tabs erwartet, 9 gefunden)
- Fix: Yoda-Bedingungen für alle Vergleiche in `settings-page.php` korrigiert
- Fix: Inline-Kontrollstruktur durch Block mit geschweiften Klammern in `settings-page.php` ersetzt
- Fix: `$_GET['page']` durch `get_current_screen()` in `enqueue.php` ersetzt (kein direkter
  Superglobal-Zugriff)
- Fix: `current_user_can()`-Berechtigungsprüfung am Anfang von `darkadmin_settings_page()` in
  `settings-page.php` hinzugefügt
- Fix: Fehlende `darkadmin_layout`-Option-Bereinigung in `uninstall.php` ergänzt
- Fix: Korrekte UTF-8-Umlaute in `readme-de.txt` (ASCII-Ersetzungen durch korrekte Zeichen ersetzt)
- Fix: Escaptes HTML-Entity-Häkchen durch direktes UTF-8-Zeichen im Preset-Button
  (`settings-page.php`) ersetzt

### 0.1.2

- Neue Sidebar-Farbgruppe hinzugefügt mit drei neuen Tokens: Sidebar-Hintergrund
  (`--adm-sidebar-bg`), Sidebar aktives Element (`--adm-sidebar-active`) und Sidebar-Text
  (`--adm-sidebar-text`)
- Sidebar-Token-Übersetzungen in alle Sprachdateien eingetragen (`de_AT`, `de_DE`, `en_US`, `.pot`,
  `.l10n.php`)
- Layout-Token-System hinzugefügt (Spacing, Radius, Shadow) mit per-Preset-Defaults und Settings-UI
- Layout-Tokens über Presets vereinheitlicht, Layout-JS-Handler hinzugefügt, alle Sprachdateien
  aktualisiert
- `.adm-layout-grid` CSS hinzugefügt: 4-Spalten-Grid mit responsiven Breakpoints und
  Dark-Mode-Overrides
- Darstellung der Color-Picker-Swatches in der Einstellungsseite verbessert
- Fix: `translators`-Kommentar und `phpcs:ignore` in `settings-page.php` korrekt gesetzt
- Fix: `&amp;` HTML-Entity durch direktes UTF-8-Ampersand in i18n-Strings ersetzt
  (`settings-page.php`)
- Fix: PHP `\u2713`-Escape durch direktes UTF-8-Häkchen in Admin-Notice-Strings ersetzt
- Fix: `&#10003;` HTML-Entity durch direktes UTF-8-Häkchen im Preset-Button-PHP und allen
  `.po`-Dateien ersetzt
- Fix: ASCII-escaped Umlaute durch korrekte UTF-8-Zeichen in allen Sprachdateien ersetzt, fehlende
  msgids ergänzt
- `darkadmin-dark.css` und `darkadmin-wp-modern.css` aktualisiert

### 0.1.1

- Behoben: `uninstall.php` korrigiert -- alle Optionsnamen vom falschen `adm_`-Prefix auf den
  korrekten `darkadmin_`-Prefix geändert

### 0.1.0

- Unterstützung für ausgeschlossene Seiten in den Einstellungen hinzugefügt
- Benutzerzugriffskontrolle hinzugefügt (Benutzer ein-/ausschließen)
- Voreingestellte Designs hinzugefügt (Standard und Modern)
- Kritische JavaScript-Fehler behoben
- Fehlende schließende geschweifte Klammer in `initPaletteIO()` behoben
- XSS-Sicherheitslücke in `printf`-Ausgabe behoben
- Unicode-Escapes in Sprachdateien behoben
- `admI18n` JS-Lokalisierung via `wp_localize_script` hinzugefügt
- Redundantes `wp-color-picker` Script-Enqueue entfernt
- `.l10n.php` Sprach-Cache-Dateien hinzugefügt
- Hexadezimalvalidierung für JSON-Palettenimporte hinzugefügt

### 0.0.10

- Themes-Bereich erweitert mit Dark-Styling für Theme-Browser und Theme-Editor-Elemente
- `.cm-error`-Hintergrund-Deckkraft von `.15` auf `.05` reduziert
- Ungültige Steuerzeichen in allen Sprachdateien behoben
- Benutzerzugriff: Einschließen- und Ausschließen-Optionen werden ausgegraut wenn keine
  Nicht-Administrator-Benutzer vorhanden sind
- Benutzerzugriff: Einfachen Text-Fallback durch gestalteten Empty-State-Block ersetzt
- i18n: fehlenden String in allen Sprachdateien ergänzt

### 0.0.9

- Preset-Themes hinzugefügt (Default und Modern)
- Benutzerspezifischer Dark Mode mit User-Access-Karte
- Live-Farbvorschau hinzugefügt
- Export / Import der Farbpalette als JSON-Datei
- CSS-Cache-Busting hinzugefügt
- Plugin in modulare Includes aufgeteilt
- Farb-Tokens von 23 auf 34 erweitert

### 0.0.8

- Unsichtbaren Text in `.widefat`-Tabellen behoben

### 0.0.7

- Version in den `darkadmin-dark.css` Header-Kommentar eingefügt

### 0.0.6

- Text Domain auf `darkadmin-dark-mode-for-adminpanel` aktualisiert
- Alle Sprachdateien aktualisiert

### 0.0.5

- Plugin von "WP Admin Dark Mode" zu "DarkAdmin - Dark Mode for Adminpanel" umbenannt
- Hauptdateien, CSS-Dateien, Text-Domain und Menü-Slug umbenannt

### 0.0.4

- Auto Dark Mode mit WCAG-Luminanzberechnungen hinzugefügt
- Auto Dark Mode verwendet `MutationObserver` für AJAX-geladene Inhalte
- Farbfeld-Anzeige des Color Pickers korrigiert

### 0.0.3

- Komplettes CSS-Refactoring mit token-basiertem Design-System
- Neue anpassbare Farbvariablen hinzugefügt
- Anzahl der Farb-Tokens von 9 auf 13 erhöht

### 0.0.2

- Einstellungsseite komplett neu gestaltet mit Card-Layout
- Individuelle Farbanpassung über den WordPress Color Picker
- Custom-CSS-Editor hinzugefügt
- Alle Dark-Mode-Farben basieren nun auf CSS-Custom-Properties

### 0.0.1

- Erste Development-Version.

---

## Lizenz

[GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)

---

_Entwickelt von [AlexanderWagnerDev](https://alexanderwagnerdev.com)_
