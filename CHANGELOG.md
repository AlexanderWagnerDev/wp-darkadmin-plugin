# Changelog

All notable changes to DarkAdmin - Dark Mode for Adminpanel are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [Unreleased]

### Fixed

- Newsletter 9.6: the section label (for example "Subscription") and the back arrow in the tab bar
  were black on the dark heading bar.

## [0.8.0] - 2026-12-21

### Added

- Dark styles for Site Kit by Google: dashboard, settings, features ("Add Features"), setup and
  splash screens. They load only on Site Kit screens.

### Fixed

- Wordfence: option titles, descriptions, the "Off" segment of switches, select values and
  checkboxes were dark on dark, for example in Firewall > Brute Force Protection. The scan stage
  bar, scan results, Wordfence Care row, activity log, Security News widget and the Login Security
  pages (tabs, buttons, links, notices) were light or hard to read. The Wordfence and Login Security
  light surfaces, borders and dark text are now mapped to the DarkAdmin colors.

- The WordPress AI plugin 1.6 screens Workspace (`admin.php?page=ai-workspace`), Tools > Abilities
  Explorer and Tools > MCP Access were light. They now load the WPDS and WordPress AI dark styles,
  including the stat cards, provider badges, JSON panels and the DataViews wrappers.
- The flask icon in the WordPress AI page headers was black on the dark header.
- WordPress 7.2 draws the core admin menu icons as inline SVG instead of a Dashicons `::before`
  glyph. The hovered, open and current menu icons now follow the "Text on Primary" color again;
  before, they stayed white when that color was customized.
- The icon of a selected menu parent (for example Posts on the Posts list) is no longer dimmed next
  to its full-brightness label.

### Changed

- Tested up to WordPress 7.2.
- The PHPUnit and PHP compatibility CI matrices also run on PHP 8.6. PHPUnit also runs on WordPress
  7.1 and 7.2-RC3.

## [0.7.1] - 2026-11-21

### Fixed

- The active preset tile is a disabled status indicator. Clicking it reloaded the preset defaults
  and overwrote every custom color and layout value without a confirmation.
- The palette export writes the effective color for a cleared color picker, so an exported palette
  can be imported again; the strict importer rejects empty values. An imported palette also becomes
  the picker default, so the Default button restores the imported color instead of the previous
  preset value.
- Excluded Pages entries with a file-style slug (`admin.php?page=my-plugin/admin.php`) now match
  their admin page. WordPress strips `.php` from the page slug when it builds the page hook, so the
  entry never matched before.
- A plugin style that was switched off stays off while the plugin is inactive. Saving any DarkAdmin
  setting dropped the stored opt-out, so the dark styles returned when the plugin was reactivated.
  Active plugins stay authoritative: checked enables, unchecked disables.
- The User Access cards and the Import Palette button show keyboard focus, and the palette file
  input is part of the tab order. The import result is a native `<output>` element and is announced
  by screen readers.
- Auto Dark Mode no longer repaints the settings toggles and the preset preview, so the checked
  toggle color stays intact.
- The 0.3.0 migration only records its marker after the preset row is stored. A failed write is
  retried on the next request instead of silently keeping the modern palette for a pre-0.3.0
  install.
- The DarkAdmin menu and page titles are escaped before they are registered, so a translated label
  containing markup cannot inject HTML into the admin menu.

### Maintenance

- The Settings link on the Plugins screen escapes its translated label with `esc_html__()`.
- Pinned the npm tools in the Markdown workflow to exact versions and installed them with
  `--ignore-scripts`; a job with write access and a persisted token no longer runs registry install
  scripts.
- The language compilation workflow only adds the ABSPATH guard to the opening PHP tag, so a
  translation containing `<?php` no longer corrupts the catalog, and validates every generated
  `.l10n.php` file with `php -l`.
- New regression tests for the preset state, the palette export and import, the excluded-page slug,
  the plugin opt-out, keyboard focus and the live region.

## [0.7.0] - 2026-11-14

### Added

- WPBakery Page Builder: dark styles for the backend editor (rows, columns, element cards, tabs and
  control bars), the Add Element, Edit Element, Templates, Page Settings and Custom CSS & JS panels,
  the frontend editor toolbar, the Grid Builder and the WPBakery settings screens. The page content
  in the frontend editor and the TinyMCE content area keep the theme design. Listed in Settings >
  DarkAdmin > Plugins and enabled automatically when WPBakery is active.
- Elementor: dark styles for the Elementor admin screens (Home, sidebar navigation, Settings, Tools,
  System Info, Role Manager, Templates, Submissions, MCP, Agent Ready and License). The Elementor
  color tokens are remapped to the DarkAdmin palette, so the styles follow the active preset. The
  Elementor editor keeps its own UI theme setting.
- Polylang: dark styles for the Languages, Translations and Settings screens (including the inline
  module settings), the language and flag pickers, the confirmation dialog and the term translation
  fields. The setup wizard is a standalone page and keeps its own design.
- Fluent Forms: dark styles for the forms list, form editor (canvas, field palette, field settings),
  form settings, entries and entry details, reports, global settings, tools, integrations and
  support screens, including the Element UI dialogs, dropdowns, tables and date pickers. The
  signature field placeholder stays readable. The rich text editors for confirmation messages and
  email bodies get a dark editing area with light text (`assets/js/tinymce-dark.js`, loaded only on
  Fluent Forms screens).
- JetEngine: dark styles for the post type, meta box, taxonomy, relation, options page and query
  builder screens, the listings list and the Crocoblock dashboard (license, settings, workflows),
  covering the shared Crocoblock UI components (panels, tabs, switchers, selects, repeaters,
  popups).
- WP Rocket: dark styles for Settings > WP Rocket (navigation, dashboard, Rocket Insights, content
  delivery, cache, file optimization, media, preload, database, heartbeat, tools, add-ons, help and
  account sections, add-on cards and popins).

### Developers

- New `darkadmin_plugin_is_installed` filter to override the detection of a plugin from the plugin
  style registry (arguments: detected state, plugin style slug).

### Fixed

- Field labels on the Add Category / Add Tag forms (`.form-wrap label`) were dark text on the dark
  background, and unchecked checkboxes and radio buttons kept the white WordPress 7.1 background.
- Excluded Plugins keeps a stored exclusion when the plugin is temporarily inactive or when no other
  plugin is active. The settings form only submits active plugins, so the exclusion was silently
  dropped on the next settings save. Deleted plugins are still removed, and unchecking an active
  plugin still removes its exclusion.
- Plugin page detection maps a file to the plugin that owns the exact file before falling back to
  the folder, and prefers the deepest folder. Two active plugins in one folder, or a plugin nested
  in another plugin's folder, are no longer attributed to the wrong plugin.

## [0.6.0] - 2026-11-13

### Added

- **Dark Site Editor** setting (Settings > DarkAdmin > General, off by default): dark styles for
  `site-editor.php`, including the navigation, the Pages, Templates and Patterns lists, the Styles
  panel and the editor interface (`assets/css/darkadmin-site-editor.css` on top of the block editor
  stylesheet). The canvas keeps the theme design. No WordPress version requirement, because the site
  editor canvas is always an iframe.
- **Dark Login Page** setting (off by default): dark styles for `wp-login.php` (login, lost and
  reset password, registration, admin email confirmation, interim login) using the active palette
  (`assets/css/darkadmin-login.css`). The default WordPress logo switches to its white variant.
- **Excluded Plugins** (Settings > DarkAdmin > Advanced): select active plugins whose admin pages
  never get dark mode. DarkAdmin detects the pages on its own from the page hook callbacks of each
  plugin, including hidden pages and subpages that add-ons place in the plugin's top-level menu (for
  example MainWP extensions), and lists the detected `admin.php?page=...` URLs per plugin.

### Fixed

- The picked color of the WordPress color picker (`.wp-color-result`) no longer shows through around
  the "Select Color" label, for example at its rounded corners or on wider buttons.
- The WordPress color picker keeps the picked color in its swatch while hovered or focused instead
  of painting it gray.
- The opened color picker appears below its button again. Before, it sat next to the button and was
  cut off, and the button row moved down to the middle of the picker.
- The color picker swatch on the settings page shows the full picked color again instead of a gray
  strip.
- The layout shadow field now accepts valid CSS values such as `calc()` expressions and custom
  property names with underscores, while rejecting values that could break out of the inline
  stylesheet, including unterminated comments and unbalanced functions.
- Users with the `manage_options` capability, including custom roles and multisite super admins, are
  no longer listed in the User Access picker because dark mode always applies to them.
- Palette imports reject JSON arrays and objects without a known color token instead of reporting a
  successful import that changed nothing.
- The dark login page swaps only the default WordPress logo for its white variant. Custom logos,
  including custom files named like the core logo, stay untouched.
- The Custom CSS textarea has a label for screen readers, and the Excluded Plugins list is a
  `fieldset` with a legend.

### Maintenance

- GitHub Actions are pinned to commit SHAs.
- New manual `update-assets.yml` workflow (with dry run) syncs screenshots, banners, icons and
  `readme.txt` to WordPress.org without a new release.
- All screenshots retaken on WordPress 7.1, plus new screenshots of the site editor
  (`screenshot-23.png`), the dark login page (`screenshot-24.png`) and the Excluded Plugins setting
  (`screenshot-25.png`).

## [0.5.0] - 2026-11-07

### Added

- **Dark Block Editor** setting (Settings > DarkAdmin > General, off by default): dark styles for
  the block editor on `post.php` / `post-new.php`, including header, sidebars, inserter, list view,
  block toolbar, popovers, menus, modals, preferences and the publish panel
  (`assets/css/darkadmin-block-editor.css`). The editing canvas turns dark when "Use theme styles"
  is turned off in the editor preferences or the theme has no editor styles; otherwise the theme's
  own design stays visible as a WYSIWYG preview. The site editor stays excluded. Requires WordPress
  7.1 or later, where the post editor canvas is always an iframe; on older versions the block editor
  stays excluded, because a canvas without iframe would let the admin styles recolor post content.
- **Darken Theme Design in the Editor** setting (off by default): also darkens the editing canvas
  while "Use theme styles" is on, for users who prefer a dark canvas over the theme's real colors.
- `darkadmin_block_editor_supported` filter to override the WordPress version check.

### Changed

- Removed the unused Gutenberg rules from the main stylesheets. Their `.editor-styles-wrapper`
  selector made the block editor copy the whole admin stylesheet into the editor canvas iframe.

### Fixed

- Enforce the `edit_css` capability for Custom CSS on every core `options.php` save route, including
  a query-string `action` and the legacy All Settings screen.
- Preserve the current `disabled` plugin-style option shape when a stale 0.3.1 migration marker
  triggers a retry, instead of deleting the newer value.
- Do not add the dark settings body class when the dark stylesheet was not enqueued for the current
  page or user.
- Make the block editor breadcrumb root link readable in dark mode.
- Give the settings toggle switches accessible text, so each wrapping toggle label has a name for
  screen readers.

### Maintenance

- Make the Plugin Check Trunk workflow pass `wp-version: trunk` so it no longer duplicates the
  stable Plugin Check run.

## [0.4.1] - 2026-11-07

### Added

- Dark mode for **Appearance > Fonts** (`wp-admin/font-library.php`, WordPress 7.0+): library,
  upload and Google Fonts install tabs, font cards, footer bar and inverted font previews.
- `assets/css/darkadmin-wpds.css`: shared dark styles for all WordPress Design System "Boot" screens
  (Fonts, Connectors and the AI plugin screens), loaded automatically on those screens.

### Changed

- Custom CSS is now editable only by users who can access Settings > DarkAdmin and have the core
  `edit_css` capability. Other settings saves preserve the stored CSS instead of clearing it.

### Fixed

- Settings > Connectors and Settings > AI were rendered light on WordPress 7.1: WPDS color tokens
  are now also remapped on nested ThemeProvider elements, which re-declare a light palette inline.
- Spectra: dark styles for the Force UI dashboard (cards, block grid, icons, toggles, badges, Free
  vs Pro table).
- Newsletter: dark top menu, heading bar, dashboard cards, setup steps, widgets, flow view and
  modals.
- Yoast SEO: dark paper/card layout, form controls, toggles, toasts, settings sidebar group headings
  and the Wincher dashboard widget.
- Wordfence: dark default buttons, dashboard items, Audit Log table, option controls, colorbox modal
  and install overlay.
- Duplicator: dark page chrome, list tables, import box, incremental backup cards, popups and
  select2 fields.
- UpdraftPlus and WP-Optimize: dark navigation tabs, schedule box, dashboard cards, notices and the
  new TeamUpdraft onboarding wizard.
- Complianz: dark locked/overlay states and progress bar track.
- About, Credits, Freedoms, Privacy and Get Involved screens: dark navigation bar and sections
  (previously white gaps and light-on-light text).
- Striped list rows and the classic Publish box footer (also used by Contact Form 7) no longer use a
  light background.
- Hardened option reads so unexpected stored types can no longer break wp-admin or the settings
  screen.
- Custom CSS keeps valid CSS such as inline SVG data URIs while still blocking style-element
  termination.
- Uninstalling the plugin now also removes the per-user settings notice transients and per-site
  options on multisite.
- Custom CSS is sanitized again when it is printed and end-tag removal is join-safe, so stored
  values written outside the Settings API cannot terminate the inline style element.
- The settings page ignores non-scalar entries in `darkadmin_allowed_users` instead of emitting a
  PHP warning.
- Color picker defaults follow the active preset after switching presets, so the picker's Default
  button no longer restores the previous preset's palette.
- The release build excludes `build/` and `release-notes.md` from the plugin ZIP.
- Removed a duplicate `updates:` key from `.github/dependabot.yml` and dropped the stale `dev`
  target so the `main` GitHub Actions update configuration is the only one parsed.
- Kept the `Tested up to` declaration only in `readme.txt`; Plugin Check rejects a duplicate value
  in the main plugin PHP header.

## [0.4.0] - 2026-10-06

### Added

- Dark styles for Complianz (`.cmplz-*`, `#complianz`): dashboard, wizard, settings, modals, data
  tables, loading placeholders and date picker via `assets/css/plugins/complianz.css`.
- Dark styles for Newsletter (jQuery UI tab panels and option tables), Duplicator (notice bar,
  staging rows, logo) and Spectra (active settings navigation item).
- All four are listed in Settings > DarkAdmin > Plugins and enabled automatically when the plugin is
  active.
- New screenshots (settings, presets, plugins, dashboard, posts, comments, users, Complianz,
  WooCommerce, Yoast SEO, Newsletter, Duplicator).

### Fixed

- Yoast SEO: light search button, active sidebar item and promo card in the modern `yst-*` admin UI.

### Compatibility

- Updated plugin metadata for WordPress 7.1 and added dark styling for current WordPress components,
  including modals, popovers, cards, notices, menus, inputs, and native dialogs.
- Dark mode now covers the Classic Editor on `post.php` and `post-new.php`; only block-editor
  instances and the Site Editor remain intentionally excluded.

### Maintenance

- Aligned the Composer PHP requirement with the plugin's existing PHP 8.0 minimum.
- PHPUnit CI matrix now runs on PHP 8.0 to 8.5 (PHP 7.4 removed).
- Updated translation files for the new plugin style descriptions.

## [0.3.2] - 2026-06-23

### Fixed

- WordPress AI & Connectors: page header (`.admin-ui-page`, `.admin-ui-page__header`) no longer
  shows unreadable light-on-light text in dark mode; explicit `--adm-*` overrides and
  `wp-components` stylesheet dependency for correct load order

## [0.3.1] - 2026-06-23

### Added

- Dark mode styles for WordPress AI & Connectors: Connectors screen (`options-connectors.php`), AI
  plugin settings (`page=ai-wp-admin`), Connector Approvals and AI Request Logs (Tools screens)
- `assets/css/plugins/wordpress-ai.css` with WPDS token remapping and AI Request Logs UI overrides;
  loads automatically on matching admin screens when dark mode is active
- Plugin registry entry **WordPress AI & Connectors** in Settings > DarkAdmin > Plugins

### Changed

- Third-party plugin styles load automatically when the plugin is installed (opt-out via Settings >
  Plugins instead of opt-in)
- Translation files (`.pot`, `de_DE`, `de_DE_formal`, `en_US`) updated for 0.3.1 strings

## [0.3.0] - 2026-06-16

### Added

- **Plugins** settings section: enable dedicated dark styles per third-party plugin
- Plugin-specific stylesheets in `assets/css/plugins/` for Yoast SEO, Wordfence, UpdraftPlus,
  WP-Optimize, and Contact Form 7
- Plugin registry (`includes/plugins.php`) and `darkadmin_plugins` option; styles load after the
  main dark theme using `--adm-*` tokens

### Changed

- Modern preset is now the default for new installations (WP 7.0 design language)
- Renamed "Default" preset to "Classic" (WP 6.x dark theme)
- Existing installations keep the Classic preset after upgrade
- Preset reset buttons renamed to "Restore Preset Layout" / "Restore Preset Colors"
- Settings saved notice uses a per-user transient instead of `$_GET['settings-updated']`
- JavaScript UI strings load exclusively via `darkadminI18n` (no English fallbacks in `settings.js`)
- Translation files (`.pot`, `de_DE`, `de_DE_formal`, `en_US`) updated for all 0.3.0 strings
- Tested up to WordPress 7.0

### Fixed

- Dark Mode and Auto Dark Mode toggles can now be turned off reliably
- Live color preview uses correct CSS variable names (`surface1` → `--adm-surface-1`, etc.)
- Color/layout sanitization respects the active preset
- Classic preset: sidebar color pickers now apply via `--adm-sidebar-*` tokens in
  `darkadmin-dark.css`
- Modern preset: added missing Thickbox modal and plugin-install-tab styles (parity with Classic)

## [0.2.2] - 2026-03-28

### Fixed

- Fixed Plugin Details dialog footer color

## [0.2.1] - 2026-03-28

### Changed

- Raised minimum WordPress version requirement to 6.3

### Added

- Dark mode styles for Thickbox modal (plugin details dialog): background, text, links, buttons and
  close button fully themed via `--adm-*` variables

### Fixed

- Fixed theme overlay header navigation buttons (`.theme-overlay .theme-header .left` / `.right` /
  `.close`): applied background, color and `border: none` using `--adm-*` variables in both
  `darkadmin-dark.css` and `darkadmin-wp-modern.css`
- Fixed `#contextual-help-back` button styling: background, border and color now use `--adm-*`
  tokens in both CSS presets
- Consolidated duplicate `darkadmin_get_preset_fallbacks()` definition and inline fallback helper
  functions in `defaults.php` and `enqueue.php` into single canonical helpers
- Removed unused `$presets` variable in `enqueue.php` `admin_enqueue_scripts` callback
- Fixed misplaced `<!-- .adm-preset-layout -->` HTML comment in `settings-page.php` (was on inner
  preview panel `</div>` instead of outer `.adm-preset-layout` `</div>`)
- Moved `translators:` comment outside `sprintf()` and onto the line directly above `__()` so PHPCS
  `WordPress.WP.I18n.MissingTranslatorsComment` detects it correctly (`settings-page.php`)

## [0.2.0] - 2026-03-26

### Changed

- Raised minimum WordPress version requirement to 6.7
- Raised minimum PHP version requirement to 8.0 (already required by existing use of
  `str_starts_with`, `str_contains` and named arguments)
- Added `defer` loading strategy to `darkadmin-settings-js` and `darkadmin-auto-darken` via the
  `strategy` argument introduced in WordPress 6.3

### Fixed

- Replaced inline `echo '<script>'` in `settings-page.php` with `wp_add_inline_script()`
- Replaced anonymous arrow function sanitize callbacks in `register_setting()` with named functions
  `darkadmin_sanitize_bool()`, `darkadmin_sanitize_user_ids()` and `darkadmin_sanitize_preset()`
- Used strict boolean check (`true === $value`) instead of loose cast in `darkadmin_sanitize_bool()`
- Removed direct `$_POST` access in `darkadmin_sanitize_colors()` and `darkadmin_sanitize_layout()`;
  preset value now read from `$input` array
- Added `shadow_md` value validation against a safe CSS pattern in `darkadmin_sanitize_layout()`
- Added late escaping via `wp_strip_all_tags()` to both `wp_add_inline_style()` calls for `$vars`
  and `$custom`
- Renamed generic JS object names `admData` and `admI18n` to `darkadminData` and `darkadminI18n` in
  `enqueue.php` and `settings.js`
- Added i18n string `"Copied!"` to `enqueue.php` via `wp_localize_script` (`darkadminI18n.copied`)
- Replaced hardcoded `'Copied!'` string in `settings.js` `initVarCopy()` with `darkadminI18n.copied`
  for full translateability
- Replaced `innerHTML` with `textContent` in `initVarCopy()` to prevent potential XSS
- Updated all language files (`.pot`, `de_AT`, `de_DE`, `en_US`): added `Copied!` / `Kopiert!`
  translation, bumped version to 0.1.3, updated timestamps
- Added missing `@package DarkAdmin` tag to `darkadmin.php` file comment
- Fixed `add_filter()` and `add_action()` calls in `darkadmin.php` to comply with WPCS multi-line
  function call rules: opening parenthesis is now the last content on the line, each argument on its
  own line, closing parenthesis on its own line
- Fixed equals sign alignment for `$has_users` in `settings-page.php` (7 spaces expected)
- Fixed closing PHP tag not on its own line in `settings-page.php` (`$prev` assignment block)
- Fixed opening PHP tag not on its own line in `settings-page.php` (`$current_color` block)
- Replaced short ternary `?:` with explicit `isset()` check and full ternary for `$current_color` in
  `settings-page.php`
- Fixed incorrect indentation in `settings-page.php` (10 tabs expected, 9 found)
- Fixed Yoda conditions for all comparisons in `settings-page.php`
- Replaced inline control structure with braced block in `settings-page.php`
- Replaced `$_GET['page']` with `get_current_screen()` in `enqueue.php` to avoid direct superglobal
  access
- Added `current_user_can()` capability check at the top of `darkadmin_settings_page()` in
  `settings-page.php`
- Added missing `darkadmin_layout` option cleanup in `uninstall.php`
- Fixed proper UTF-8 umlauts in `readme-de.txt` (replaced ASCII substitutions with correct
  characters)
- Replaced escaped HTML entity checkmark with literal UTF-8 character in preset button
  (`settings-page.php`)

---

## [0.1.2] - 2026

### Added

- Dedicated Sidebar color group with three new tokens: Sidebar Background (`--adm-sidebar-bg`),
  Sidebar Active Item (`--adm-sidebar-active`) and Sidebar Text (`--adm-sidebar-text`)
- Sidebar token translations to all language files (`de_AT`, `de_DE`, `en_US`, `.pot`, `.l10n.php`)
- Layout token system (spacing, radius, shadow) with per-preset defaults and settings UI
- `.adm-layout-grid` CSS: 4-column grid with responsive breakpoints and dark mode overrides

### Changed

- Unified layout tokens across presets, added layout JS handlers, updated all language files
- Improved color picker swatch display in settings page

### Fixed

- Fixed translators comment and `phpcs:ignore` placement in `settings-page.php`
- Replaced `&amp;` HTML entity with literal UTF-8 ampersand in i18n strings (`settings-page.php`)
- Replaced PHP `\u2713` escape with literal UTF-8 checkmark character in admin notice strings
- Replaced `&#10003;` HTML entity with literal UTF-8 checkmark in preset button PHP and all `.po`
  files
- Replaced ASCII-escaped umlauts with proper UTF-8 characters in all language files; added missing
  msgids (checkmark Active, em-dash in admin notice)
- Updated `darkadmin-dark.css` and `darkadmin-wp-modern.css`

---

## [0.1.1] - 2026

### Fixed

- `uninstall.php`: corrected all option names from wrong `adm_` prefix to `darkadmin_` prefix so
  options are properly removed on plugin deletion

---

## [0.1.0] - 2026

### Added

- Support for excluded pages in settings
- User access control (include/exclude users)
- Preset themes (Default and Modern)
- `admI18n` JS localization via `wp_localize_script` for translated UI strings
- Hex validation for JSON palette imports
- `.l10n.php` language cache files for all locales (`de_AT`, `de_DE`, `en_US`) with ABSPATH
  protection

### Fixed

- Critical JS bugs in preset and reset functionality
- Missing closing brace in `initPaletteIO()` importFile block in `settings.js`
- XSS vulnerability in `printf` output (`settings-page.php`)
- Unicode escapes in language files: replaced `\uXXXX` sequences with literal UTF-8 characters
- Removed redundant `wp-color-picker` script enqueue
- Updated documentation for new features

---

## [0.0.10] - 2026

### Added

- Extended Themes section: added dark styling for `.theme-browser .theme .theme-name`,
  `.theme-overlay .theme-actions`, `.theme-overlay .theme-tags`,
  `.theme-overlay .theme-header .theme-title`, `.theme-overlay .theme-author`,
  `.theme-overlay .theme-version` and `.theme-overlay .theme-rating .star-rating .star`
- Theme Editor / Template Side section: dark styling for `#templateside > ul`, `.importer-title` and
  `.color-option.selected` / `.color-option:hover`
- User Access: Include and Exclude options are now greyed out and non-clickable when no
  non-administrator users exist (disabled radio input + CSS `pointer-events: none`)
- User Access: replaced plain text fallback with a styled empty-state block (centered layout, dashed
  border, large icon)
- i18n: added missing string `"No non-administrator users found."` to `.pot`, `de_AT`, `de_DE` and
  `en_US` language files

### Changed

- Reduced `.cm-error` background opacity from `.15` to `.05` for a more subtle error highlight in
  CodeMirror
- All changes applied to both `darkadmin-dark.css` and `darkadmin-wp-modern.css`

### Fixed

- Fixed invalid control sequences in all language files (`de_AT`, `de_DE`, `en_US`, `.pot`):
  replaced `\uXXXX` Unicode escapes with literal UTF-8 characters to resolve `msgfmt` compilation
  errors

---

## [0.0.9] - 2026

### Added

- Preset Themes: choose between Default (WP 6.x classic dark) and Modern (WP 7.0 deep blue,
  glassmorphism-inspired) color palettes
- Each preset ships with its own CSS file (`darkadmin-dark.css` / `darkadmin-modern.css`) loaded
  dynamically based on the active preset
- `adm_preset` option with live preset switching on the settings page
- Per-user Dark Mode: administrators always have dark mode, non-admin users can be individually
  enabled via a new User Access card
- Live color preview: color picker changes update CSS variables instantly without saving
- Export / Import palette as JSON file
- Custom CSS sanitizer (`adm_sanitize_custom_css`) -- preserves valid CSS while stripping dangerous
  HTML/PHP tags
- CSS cache-busting based on `md5` hash of current color values
- Color pickers now grouped by category (Backgrounds, Surfaces, Borders, Text, Links, Brand,
  CodeMirror) on the settings page
- Expanded color tokens from 23 to 34 (new: `bg_bar`, `bg_deep`, `bg_darker`, `table_alt`,
  `plugin_inactive`, `border_hover`, `text_on_primary`, `link_hover`, `primary_hover`,
  `cm_keyword`-`cm_bracket`)

### Changed

- Refactored plugin into modular includes: `defaults.php`, `user-settings.php`, `enqueue.php`,
  `settings-page.php`
- Added `uninstall.php` to clean up all options on plugin removal

---

## [0.0.8] - 2026

### Fixed

- Fixed invisible text in `.widefat` tables (`update-core.php` and similar pages): override WP core
  rule `.widefat ol, .widefat p, .widefat ul { color: #2c3338 }` with dark theme color token

---

## [0.0.7] - 2026

### Changed

- Added version to `darkadmin-dark.css` header comment

---

## [0.0.6] - 2026

### Changed

- Updated Text Domain from `darkadmin` to `darkadmin-dark-mode-for-adminpanel` to match the
  wordpress.org plugin slug
- Updated Plugin URI to `https://wordpress.org/plugins/darkadmin-dark-mode-for-adminpanel/`
- Updated all language files (`.po`, `.pot`) to new text domain

---

## [0.0.5] - 2026

### Changed

- Rebranded plugin from "WP Admin Dark Mode" to "DarkAdmin - Dark Mode for Adminpanel"
- Renamed main plugin file from `wp-admin-dark-mode.php` to `darkadmin.php`
- Renamed CSS file from `wp-admin-dark.css` to `darkadmin-dark.css`
- Updated text domain from `wp-admin-dark-mode` to `darkadmin`
- Updated all language files (`de_AT`, `de_DE`, `en_US`, `.pot`) to new `darkadmin` text domain
- Updated settings menu slug from `wp-admin-dark-mode` to `darkadmin`
- Updated plugin folder reference in readme to `/wp-content/plugins/darkadmin/`

---

## [0.0.4] - 2026

### Added

- Auto Dark Mode option: optional JS-based pass that dynamically darkens bright backgrounds and
  lightens dark text from unknown plugins using WCAG luminance calculations
- Auto Dark Mode uses a `MutationObserver` to also handle AJAX-loaded content
- Updated all translation files (`de_AT`, `de_DE`, `en_US`, `.pot`) with new Auto Dark Mode strings

### Fixed

- Fixed color picker swatch visibility: removed `background-color` from `.wp-color-result` in CSS so
  WP's inline style shows the swatch correctly

---

## [0.0.3] - 2026

### Added

- Full CSS overhaul with a token-based design system for backgrounds, surfaces, borders, text,
  links, buttons and semantic states
- New customizable color variables: `surface1`, `surface2`, `surface3`, `text_soft` and `danger`
- Increased the number of adjustable color tokens from 9 to 13
- Extracted the settings page styles into a dedicated `assets/css/settings.css` file

### Fixed

- Fixed the Add Plugin / page title action button styling so text stays readable in dark mode
- Fixed the WordPress Color Picker button styling by preserving the inline swatch background and
  styling only the text section
- Improved spacing, sizing and proportions to better match native WordPress admin UI defaults
- Improved plugin list styling, row actions, tables, notices, form controls, dashboard elements and
  navigation tabs
- Removed unwanted colored shadows / blue row highlight artifacts in plugin tables

### Changed

- Reworked the settings page layout for cleaner spacing and more consistent component styling

---

## [0.0.2] - 2026

### Added

- Redesigned settings page with card-based layout, page header with status badge and version display
- Individual color customization for 9 dark mode colors via WordPress Color Picker
- "Restore Default Colors" button to reset all colors to the WordPress sidebar palette
- Custom CSS editor field to inject additional styles after the dark mode stylesheet
- All dark mode colors are now driven by CSS custom properties (`--adm-bg`, `--adm-card`, etc.)

### Changed

- Base background color changed to `#1d2327` (native WordPress sidebar color)
- Fully optimized dark mode CSS: Admin Bar, Sidebar, Buttons, Forms, Tables, Notices, Gutenberg,
  Media, Screen Options, Dashboard Widgets
- Settings page itself adapts to dark mode when active

---

## [0.0.1] - 2026

### Added

- Initial development release
