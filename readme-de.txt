=== DarkAdmin - Dark Mode for Adminpanel ===
Contributors: alexanderwagnerdev
Tags: dark mode, admin, dashboard, ui, accessibility
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 0.8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ein einfaches, schlankes Dark-Mode-Plugin für das WordPress Admin-Dashboard mit vollständiger Farbanpassung und Auto-Dark-Mode-Unterstützung.

== Beschreibung ==
DarkAdmin verwandelt das WordPress-Admin-Dashboard in eine angenehme, augenfreundliche dunkle Oberfläche. Das Plugin basiert vollständig auf CSS und ist dadurch schnell und nicht intrusiv. Alle Farben werden über CSS-Custom-Properties gesteuert und sind über eine dedizierte Einstellungsseite vollständig anpassbar -- ohne Code-Änderungen. Eine optionale Auto-Dark-Mode-Funktion nutzt JavaScript, um Drittanbieter-Plugin-Bereiche dynamisch abzudecken, die vom eingebauten Stylesheet nicht erfasst werden.

Funktionen:
* Ein-Klick aktivieren/deaktivieren
* Leichtgewichtiges CSS-basiertes Admin-Theme
* Funktioniert auf allen Admin-Seiten
* Individuelle Farbanpassung über den WordPress Color Picker
* Unterstützung für eigenes Custom CSS mit eingebauten CSS-Variablen
* Token-basiertes Design-System für Hintergründe, Texte, Rahmen, Buttons und Statusfarben
* Auto Dark Mode: Verdunkelt automatisch helle Plugin-Hintergründe, die vom Stylesheet nicht abgedeckt werden
* Preset-Themes: Modern (WP 7.0, Standard) und Classic (WP 6.x) Farbpaletten
* Plugins: optionale Dark-Mode-Stile für Yoast SEO, Wordfence, UpdraftPlus, WP-Optimize, Contact Form 7, Complianz, Newsletter, Duplicator, Spectra, WPBakery Page Builder, Elementor, Polylang, Fluent Forms, JetEngine, WP Rocket, Site Kit by Google und WordPress AI & Connectors
* Benutzerspezifische Dark-Mode-Zugriffskontrolle (Einschließen / Ausschließen) mit Empty-State-UI wenn keine Nicht-Admin-Benutzer vorhanden sind
* Ausgeschlossene Seiten: Admin-Seiten angeben, auf denen Dark Mode nicht angewendet werden soll
* Dunkler Block-Editor (optional, WordPress 7.1+): dunkle Oberfläche im Block-Editor für Beiträge und Seiten; der Bearbeitungsbereich wird dunkel, wenn „Theme-Stile verwenden“ deaktiviert ist, oder immer mit „Theme-Design im Editor abdunkeln“
* Dunkler Website-Editor (optional): dunkle Oberfläche im Website-Editor, die Vorschau behält das Theme-Design
* Dunkle Login-Seite (optional): dunkle wp-login.php in der aktiven Farbpalette
* Ausgeschlossene Plugins: Dark Mode für alle Admin-Seiten ausgewählter Plugins abschalten

== Installation ==
1. Lade den Plugin-Ordner nach `/wp-content/plugins/darkadmin-dark-mode-for-adminpanel/` hoch (oder installiere über "Plugins").
2. Aktiviere das Plugin in WordPress unter "Plugins".
3. Gehe zu Einstellungen -> DarkAdmin und aktiviere es.

== Häufige Fragen ==
= Betrifft das das Frontend? =
Nein. Es lädt nur CSS im wp-admin.

= Wo sind die Einstellungen? =
Einstellungen -> DarkAdmin

= Kann ich die Farben anpassen? =
Ja. Das Plugin enthält mehrere Farbwähler für das komplette Admin-Theme und unterstützt zusätzlich eigenes Custom CSS.

= Wer kann das eigene CSS bearbeiten? =
Benutzer, die auf Einstellungen > DarkAdmin zugreifen können und die WordPress-Fähigkeit edit_css besitzen. Auf Multisite ist das normalerweise auf Super-Administratoren beschränkt. Andere Administratoren können die übrigen DarkAdmin-Einstellungen weiterhin ändern, ohne das gespeicherte CSS zu überschreiben.

= Was ist der Auto Dark Mode? =
Ein optionaler zweiter Schalter, der JavaScript verwendet, um helle Hintergründe und dunklen Text von Drittanbieter-Plugins, die vom eingebauten Stylesheet nicht abgedeckt werden, dynamisch anzupassen. Erfordert, dass Dark Mode aktiv ist.

= Funktioniert es im Block-Editor? =
Ja, ab WordPress 7.1, wenn „Dunkler Block-Editor“ unter Einstellungen -> DarkAdmin aktiviert ist. Die Editor-Oberfläche wird sofort dunkel. Hat dein Theme eigene Editor-Stile, zeigt der Bearbeitungsbereich weiterhin das Design deines Themes als Vorschau, bis du im Editor „Theme-Stile verwenden“ deaktivierst (Optionen > Einstellungen > Erscheinungsbild); dann wird er ebenfalls dunkel. Hat dein Theme keine Editor-Stile, ist der Bearbeitungsbereich auch bei aktiviertem „Theme-Stile verwenden“ dunkel. Wer einen dunklen Bearbeitungsbereich bei aktivierten Theme-Stilen möchte, schaltet zusätzlich „Theme-Design im Editor abdunkeln“ ein. Für den Website-Editor (Design > Editor) gibt es die eigene Einstellung „Dunkler Website-Editor“; die Vorschau deines Website-Designs wird dabei nie umgefärbt.

= Kann ich den Dark Mode für ein bestimmtes Plugin abschalten? =
Ja. Unter Einstellungen -> DarkAdmin -> Erweitert -> „Ausgeschlossene Plugins“ das Plugin anhaken. DarkAdmin findet alle Admin-Seiten dieses Plugins selbst, auch Unterseiten, die Erweiterungen in dessen Menü ablegen (z. B. MainWP und seine Extensions), sodass du nicht jede admin.php?page=...-URL einzeln eintragen musst.

= Kann auch die Login-Seite dunkel sein? =
Ja, mit „Dunkle Login-Seite“ unter Einstellungen -> DarkAdmin. Das gilt für alle, die wp-login.php aufrufen.

== Screenshots ==
1. Settings Page - Standard (Dark Mode deaktiviert)
2. Settings Page - Dark Mode aktiv
3. Dashboard - Standard (Dark Mode deaktiviert)
4. Dashboard - Dark Mode aktiv
5. Settings Page - Farbanpassung und Layout-Optionen
6. Settings Page - Plugins-Bereich mit optionalen Dark-Mode-Stilen für installierte Plugins
7. Settings Page - Classic-Preset
8. Beitragsliste - Dark Mode aktiv
9. Plugin-Liste - Dark Mode aktiv
10. Kommentare - Dark Mode aktiv
11. Benutzer - Dark Mode aktiv
12. Complianz - Dashboard
13. Complianz - Wizard
14. Complianz - Einstellungen
15. WooCommerce - Startseite
16. Yoast SEO - Site-Funktionen
17. Newsletter - Abonnement-Einstellungen
18. Duplicator - Backups
19. Block-Editor - Dark Mode aktiv („Theme-Stile verwenden“ aus)
20. Block-Editor - Ausgewählter Block mit Block-Toolbar und Einstellungs-Seitenleiste
21. Block-Editor - Block-Auswahl
22. Einstellungsseite - Dunkler Block-Editor, Dunkler Website-Editor und Dunkle Login-Seite
23. Website-Editor - Dark Mode aktiv
24. Login-Seite - Dunkle Login-Seite aktiv
25. Einstellungsseite - Ausgeschlossene Plugins

== Changelog ==
= 0.8.0 =
* Neu: Dark-Mode-Stile für Site Kit by Google: Dashboard, Einstellungen, Funktionen („Add Features“), Einrichtung und Startseite; werden nur auf Site-Kit-Seiten geladen
* Fix: Wordfence-Optionstitel, Beschreibungen, Schalter, Auswahlwerte und Checkboxen waren dunkel auf dunkel (zum Beispiel Firewall > Brute-Force-Schutz)
* Fix: Wordfence-Scan-Fortschrittsleiste, Scan-Ergebnisse, Wordfence-Care-Zeile, Aktivitätsprotokoll, Security-News-Widget und die Login-Security-Seiten (Tabs, Buttons, Links, Hinweise) waren hell oder schwer lesbar
* Fix: Die Seiten des WordPress-AI-Plugins 1.6 Workspace, Werkzeuge > Abilities Explorer und Werkzeuge > MCP Access waren hell; das Kolben-Icon in den AI-Seitenköpfen war schwarz auf dunklem Kopf
* Fix: Die Admin-Menü-Icons von WordPress 7.2 (Inline-SVG) folgen beim Hovern, Öffnen und als aktueller Eintrag wieder der Farbe „Text auf Primär“; das Icon eines ausgewählten Menü-Elternpunkts wird nicht mehr abgedunkelt
* Geändert: Getestet bis WordPress 7.2

= 0.7.1 =
* Fix: Die aktive Preset-Kachel ist eine deaktivierte Statusanzeige und lädt die Preset-Standardwerte nicht mehr neu, wodurch alle eigenen Farb- und Layoutwerte ohne Nachfrage zurückgesetzt wurden
* Fix: Der Paletten-Export schreibt für einen geleerten Farbwähler die wirksame Farbe, sodass eine exportierte Palette wieder importiert werden kann; eine importierte Palette wird außerdem zum Standard des Farbwählers für den „Standard“-Button
* Fix: Einträge in „Ausgeschlossene Seiten“ mit dateiähnlichem Slug (admin.php?page=my-plugin/admin.php) treffen ihre Admin-Seite jetzt
* Fix: Ein abgeschalteter Plugin-Stil bleibt abgeschaltet, solange das Plugin inaktiv ist, sodass die Dark-Mode-Stile beim Reaktivieren nicht zurückkehren
* Fix: Die Karten der Benutzer-Zugriffskontrolle und der Button „Palette importieren“ zeigen Tastaturfokus, das Dateifeld ist in der Tab-Reihenfolge, und das Import-Ergebnis wird von Screenreadern angesagt
* Fix: Auto Dark Mode übermalt nicht mehr die Einstellungs-Schalter und die Preset-Vorschau
* Fix: Die 0.3.0-Migration setzt ihre Markierung erst, wenn die Preset-Zeile gespeichert ist, sodass ein fehlgeschlagenes Schreiben erneut versucht wird, statt still die moderne Palette zu behalten
* Fix: Der Menü- und Seitentitel von DarkAdmin wird maskiert, sodass eine Übersetzung mit Markup kein HTML ins Admin-Menü einschleusen kann
* Wartung: Der Einstellungen-Link auf der Plugin-Seite maskiert seine übersetzte Beschriftung
* Wartung: Der Markdown-Workflow legt seine npm-Werkzeuge auf exakte Versionen fest und installiert sie mit --ignore-scripts; der Sprach-Workflow prüft jede erzeugte Katalogdatei

= 0.7.0 =
* Neu: Dark-Mode-Stile für WPBakery Page Builder: Backend-Editor, Panels „Element hinzufügen“, „Element bearbeiten“, Vorlagen, Seiteneinstellungen und eigenes CSS & JS, Toolbar des Frontend-Editors, Grid Builder und Einstellungsseiten
* Neu: Dark-Mode-Stile für die Elementor-Adminseiten (Startseite, Einstellungen, Werkzeuge, Systeminfo, Rollenverwaltung, Vorlagen, Formulareinsendungen und mehr). Der Elementor-Editor behält seine eigene UI-Theme-Einstellung.
* Neu: Dark-Mode-Stile für Polylang: Sprachen, Übersetzungen und Einstellungen, Sprach- und Flaggenauswahl, Übersetzungsfelder für Begriffe
* Neu: Dark-Mode-Stile für Fluent Forms: Formularliste, Formular-Editor, Formulareinstellungen, Einträge, Berichte, globale Einstellungen, Werkzeuge und Integrationen, inklusive dunklem Textfeld für Bestätigungen und E-Mails
* Neu: Dark-Mode-Stile für die JetEngine-Seiten und das Crocoblock-Dashboard
* Neu: Dark-Mode-Stile für Einstellungen > WP Rocket
* Fix: Die Feldbeschriftungen beim Hinzufügen von Kategorien und Schlagwörtern waren unlesbar, und nicht angehakte Checkboxen und Radiobuttons blieben weiß
* Fix: „Ausgeschlossene Plugins“ behält einen gespeicherten Ausschluss, wenn das Plugin vorübergehend inaktiv ist
* Fix: Die Erkennung von Plugin-Seiten ordnet Seiten nicht mehr dem falschen Plugin zu, wenn Plugins Ordner teilen oder verschachteln
* Entwickler: Neuer Filter darkadmin_plugin_is_installed, um die Plugin-Erkennung für die Plugin-Stile zu überschreiben

= 0.6.0 =
* Neu: Einstellung „Dunkler Website-Editor“ (standardmäßig aus): dunkle Oberfläche im Website-Editor (Navigation, Listen für Seiten, Templates und Vorlagen, Stile-Panel, Editor-Oberfläche). Die Vorschau des Website-Designs behält die Farben des Themes.
* Neu: Einstellung „Dunkle Login-Seite“ (standardmäßig aus): dunkle wp-login.php in der aktiven Farbpalette, mit weißem WordPress-Logo statt des Standard-Logos
* Neu: „Ausgeschlossene Plugins“ (Einstellungen > DarkAdmin > Erweitert): Dark Mode für alle Admin-Seiten ausgewählter Plugins abschalten, auch für versteckte Seiten und Unterseiten von Add-ons im Menü des Plugins
* Fix: Die gewählte Farbe des WordPress-Farbwählers scheint nicht mehr um die Beschriftung „Farbe auswählen“ durch und bleibt beim Hover im Farbfeld
* Fix: Der geöffnete Farbwähler erscheint wieder unter seinem Button statt abgeschnitten daneben
* Fix: Das Farbfeld des Farbwählers auf der Einstellungsseite zeigt die gewählte Farbe vollständig
* Fix: Das Layout-Feld für Schatten akzeptiert gültiges CSS wie calc() und lehnt Werte ab, die das Inline-Stylesheet beschädigen könnten
* Fix: Benutzer, die immer Dark Mode bekommen (manage_options, Super-Admins), werden nicht mehr in der Benutzerauswahl aufgelistet
* Fix: Paletten-Importe lehnen JSON ohne bekannte Farbe ab, statt einen erfolgreichen Import zu melden
* Fix: Die dunkle Login-Seite ersetzt nur das Standard-WordPress-Logo, nie eigene Logos
* Fix: Das Textfeld für eigenes CSS und die Liste der ausgeschlossenen Plugins sind für Screenreader beschriftet
* Wartung: GitHub Actions auf Commit-SHAs festgelegt; neuer Workflow, um WordPress.org-Assets ohne Release zu aktualisieren
* Wartung: Alle Screenshots unter WordPress 7.1 neu aufgenommen, dazu neue Screenshots von Website-Editor, Login-Seite und den ausgeschlossenen Plugins

= 0.5.0 =
* Neu: Einstellung „Dunkler Block-Editor“ (standardmäßig aus): dunkle Oberfläche im Block-Editor für Beiträge und Seiten (Kopfleiste, Seitenleisten, Block-Auswahl, Listenansicht, Block-Toolbar, Menüs, Dialoge, Veröffentlichen-Panel). Der Bearbeitungsbereich wird dunkel, wenn „Theme-Stile verwenden“ deaktiviert ist oder das Theme keine Editor-Stile hat. Der Website-Editor bleibt ausgeschlossen. Erfordert WordPress 7.1 oder neuer.
* Neu: Einstellung „Theme-Design im Editor abdunkeln“ (standardmäßig aus): der Bearbeitungsbereich wird auch bei aktivierten „Theme-Stilen verwenden“ dunkel
* Geändert: Ungenutzte Gutenberg-Regeln aus den Haupt-Stylesheets entfernt, durch die der Block-Editor das komplette Admin-Stylesheet in den Bearbeitungsbereich kopiert hat
* Fix: Die Berechtigung für eigenes CSS wird bei jedem Speichern über options.php geprüft
* Fix: Plugin-Stil-Einstellungen behalten ihr aktuelles Format, wenn eine alte Migration erneut läuft
* Fix: Die Dark-Klasse der Einstellungsseite wird nur gesetzt, wenn das Dark-Stylesheet geladen ist
* Fix: Die Schalter auf der Einstellungsseite haben einen zugänglichen Text für Screenreader
* Fix: Der Breadcrumb-Link im Block-Editor ist im Dark Mode lesbar
* Entwickler: Neuer Filter darkadmin_block_editor_supported, um die WordPress-Versionsprüfung zu überschreiben
* Wartung: Der Workflow „Plugin Check Trunk“ übergibt wp-version: trunk und doppelt den stabilen Plugin-Check nicht mehr

= 0.4.1 =
* Neu: Dark Mode für Design > Schriftarten (font-library.php, WordPress 7.0+): Bibliothek, Hochladen, Google-Fonts-Installation, Schrift-Karten, Fußleiste und lesbare Schriftvorschauen
* Neu: darkadmin-wpds.css mit gemeinsamen Dark-Stilen für WordPress-Design-System-Seiten (Schriftarten, Konnektoren, AI-Plugin-Seiten), lädt automatisch
* Geändert: Eigenes CSS können nur noch Benutzer bearbeiten, die Einstellungen > DarkAdmin öffnen dürfen und die Berechtigung edit_css haben; andere Speichervorgänge behalten das gespeicherte CSS
* Fix: Einstellungen > Konnektoren und Einstellungen > AI waren unter WordPress 7.1 hell
* Fix: Seiten Über, Danksagungen, Freiheiten, Datenschutz und Mitmachen, gestreifte Listenzeilen und der Fußbereich der klassischen Veröffentlichen-Box
* Fix: Aktualisierte Dark-Stile für Spectra, Newsletter, Yoast SEO, Wordfence, Duplicator, UpdraftPlus, WP-Optimize (inkl. neuem Einrichtungsassistenten) und Complianz
* Fix: Robustere Options-Lesevorgänge, Bereinigung des eigenen CSS bei der Ausgabe, nicht-skalare Einträge in der Benutzerliste und Farbwähler-Standardwerte nach Preset-Wechsel
* Fix: Deinstallation entfernt auch die Hinweis-Transients und auf Multisite die Optionen jeder Site
* Wartung: „Tested up to“ steht nur noch in readme.txt; Release-ZIP schließt build/ und release-notes.md aus

= 0.4.0 =
* Neu: Dark-Mode-Stile für Complianz, Newsletter, Duplicator und Spectra unter Einstellungen > DarkAdmin > Plugins; werden automatisch aktiv, wenn das Plugin läuft
* Neu: 14 neue Screenshots (Presets, Plugins, Beiträge, Kommentare, Benutzer, Complianz, WooCommerce, Yoast SEO, Newsletter, Duplicator)
* Fix: Yoast SEO — heller Suchbutton, aktiver Menüpunkt und Promo-Karte in der modernen Admin-Oberfläche
* Kompatibilität: Für WordPress 7.1 aktualisiert; Dark-Mode-Stile für aktuelle WordPress-Komponenten wie Modals, Popovers, Cards, Notices, Menüs, Eingabefelder und native Dialoge ergänzt
* Kompatibilität: Dark Mode deckt jetzt auch den Classic Editor auf post.php und post-new.php ab; Block-Editor-Instanzen und der Site Editor bleiben bewusst ausgeschlossen
* Wartung: Composer-PHP-Anforderung an das bereits bestehende Plugin-Minimum PHP 8.0 angeglichen
* Übersetzungsdateien für die neuen Plugin-Stil-Beschreibungen aktualisiert

= 0.3.2 =
* Fix: WordPress AI & Connectors — Seitenkopf (admin-ui Page) mit lesbarem Kontrast im Dark Mode; Styles laden nach wp-components

= 0.3.1 =
* Neu: Dark-Mode-Stile für WordPress AI & Connectors (Konnektoren, AI-Einstellungen, Connector-Freigaben, Request-Logs)
* Neu: wordpress-ai.css mit WPDS-Token-Remapping; lädt automatisch auf passenden Admin-Seiten bei aktivem Dark Mode
* Neu: Plugin-Registry-Eintrag WordPress AI & Connectors unter Einstellungen > DarkAdmin > Plugins
* Übersetzungsdateien für 0.3.1-Strings aktualisiert

= 0.3.0 =
* Neu: Plugins-Einstellungsbereich mit optionalen Dark-Mode-Stilen für Yoast SEO, Wordfence, UpdraftPlus, WP-Optimize und Contact Form 7
* Neu: Plugin-spezifisches CSS in assets/css/plugins/ (nutzt deine --adm-*-Farbvariablen)
* Modern-Preset ist jetzt Standard für Neuinstallationen (WP-7.0-Design)
* „Default“-Preset in „Classic“ umbenannt (WP-6.x-Dark-Theme)
* Bestehende Installationen behalten nach dem Update das Classic-Preset
* Preset-Reset-Buttons umbenannt in „Preset-Layout wiederherstellen“ / „Preset-Farben wiederherstellen“
* Erfolgsmeldung nach dem Speichern nutzt einen Transient pro Benutzer statt $_GET-Parameter
* JavaScript-UI-Texte ausschließlich über darkadminI18n (keine englischen Fallback-Strings)
* Übersetzungsdateien für alle 0.3.0-Strings aktualisiert
* Fix: Dark-Mode- und Auto-Dark-Mode-Toggles lassen sich zuverlässig deaktivieren
* Fix: Live-Farbvorschau nutzt korrekte CSS-Variablennamen
* Fix: Farb-/Layout-Sanitization respektiert das aktive Preset
* Classic-Preset: Sidebar-Farbwähler wirken nun über `--adm-sidebar-*`-Tokens
* Modern-Preset: fehlende Thickbox-Modal- und Plugin-Install-Tab-Stile ergänzt
* Getestet bis WordPress 7.0

= 0.2.2 =
* Footer-Farbe im Plugin-Details-Dialog korrigiert

= 0.2.1 =
* Mindestanforderung für WordPress-Version von 6.7 auf 6.3 gesenkt
* Dark-Mode-Stile für Thickbox-Modal (Plugin-Details-Dialog): Hintergrund, Text, Links, Buttons und Schließen-Button vollständig über `--adm-*`-Variablen gestylt
* Theme-Overlay-Header-Navigationsbuttons (`.theme-overlay .theme-header .left` / `.right` / `.close`) korrigiert: Hintergrund, Farbe und `border: none` mit `--adm-*`-Variablen in beiden Dateien `darkadmin-dark.css` und `darkadmin-wp-modern.css` angewendet
* Styling des `#contextual-help-back`-Buttons korrigiert: Hintergrund, Rahmen und Farbe verwenden nun `--adm-*`-Tokens in beiden CSS-Presets
* Fix: Doppelte `darkadmin_get_preset_fallbacks()`-Definition und inline Fallback-Hilfsfunktionen in `defaults.php` und `enqueue.php` zu einzelnen kanonischen Hilfsfunktionen zusammengeführt
* Fix: Ungenutzte `$presets`-Variable im `admin_enqueue_scripts`-Callback in `enqueue.php` entfernt
* Fix: Falsch platzierten `<!-- .adm-preset-layout -->`-HTML-Kommentar in `settings-page.php` korrigiert (war am inneren Preview-Panel-`</div>` statt am äußeren `.adm-preset-layout`-`</div>`)
* Fix: `translators:`-Kommentar aus `sprintf()` herausgelöst und direkt auf die Zeile vor `__()` verschoben, damit PHPCS `WordPress.WP.I18n.MissingTranslatorsComment` ihn korrekt erkennt (`settings-page.php`)

= 0.2.0 =
* Mindest-WordPress-Version auf 6.7 angehoben
* Mindest-PHP-Version auf 8.0 angehoben (bereits erforderlich durch Verwendung von str_starts_with, str_contains und Named Arguments)
* Defer-Ladestrategie für darkadmin-settings-js und darkadmin-auto-darken via strategy-Argument (eingeführt in WordPress 6.3) hinzugefügt
* Fix: Inline-echo '<script>' in settings-page.php durch wp_add_inline_script() ersetzt
* Fix: Anonyme Arrow-Function-Sanitize-Callbacks in register_setting() durch benannte Funktionen darkadmin_sanitize_bool(), darkadmin_sanitize_user_ids() und darkadmin_sanitize_preset() ersetzt
* Fix: Strikten Boolean-Check (true === $value) statt losem Cast in darkadmin_sanitize_bool() verwendet
* Fix: Direkten $_POST-Zugriff in darkadmin_sanitize_colors() und darkadmin_sanitize_layout() entfernt; Preset-Wert wird nun aus dem $input-Array gelesen
* Fix: shadow_md-Wert-Validierung gegen sicheres CSS-Pattern in darkadmin_sanitize_layout() hinzugefügt
* Fix: Spätes Escaping via wp_strip_all_tags() zu beiden wp_add_inline_style()-Aufrufen für $vars und $custom hinzugefügt
* Fix: Generische JS-Objektnamen admData und admI18n in enqueue.php und settings.js zu darkadminData und darkadminI18n umbenannt
* i18n-String "Copied!" in enqueue.php via wp_localize_script (darkadminI18n.copied) hinzugefügt
* Fix: Hardcodierten 'Copied!'-String in settings.js initVarCopy() durch darkadminI18n.copied ersetzt für vollständige Übersetzbarkeit
* Fix: innerHTML in initVarCopy() durch textContent ersetzt (verhindert potenzielles XSS)
* Alle Sprachdateien aktualisiert (.pot, de_AT, de_DE, en_US): Copied! / Kopiert!-Übersetzung hinzugefügt, Version auf 0.1.3 angehoben, Zeitstempel aktualisiert
* Fix: Fehlendes @package DarkAdmin Tag im Datei-Kommentar von darkadmin.php ergänzt
* Fix: add_filter()- und add_action()-Aufrufe in darkadmin.php auf WPCS-konforme Multi-line-Syntax umgestellt (öffnende Klammer letzte Sache auf der Zeile, jedes Argument auf eigener Zeile, schließende Klammer auf eigener Zeile)
* Fix: Gleichheitszeichen-Ausrichtung für $has_users in settings-page.php korrigiert (7 Leerzeichen erwartet)
* Fix: Schließendes PHP-Tag nicht auf eigener Zeile in settings-page.php behoben ($prev-Zuweisung)
* Fix: Öffnendes PHP-Tag nicht auf eigener Zeile in settings-page.php behoben ($current_color-Block)
* Fix: Short-Ternary ?: durch explizites isset()-Check und vollständiges Ternary für $current_color in settings-page.php ersetzt
* Fix: Falsche Einrückung in settings-page.php korrigiert (10 Tabs erwartet, 9 gefunden)
* Fix: Yoda-Bedingungen für alle Vergleiche in settings-page.php korrigiert
* Fix: Inline-Kontrollstruktur durch Block mit geschweiften Klammern in settings-page.php ersetzt
* Fix: $_GET['page'] durch get_current_screen() in enqueue.php ersetzt (kein direkter Superglobal-Zugriff)
* Fix: current_user_can()-Berechtigungsprüfung am Anfang von darkadmin_settings_page() in settings-page.php hinzugefügt
* Fix: Fehlende darkadmin_layout-Option-Bereinigung in uninstall.php ergänzt
* Fix: Korrekte UTF-8-Umlaute in readme-de.txt (ASCII-Ersetzungen durch korrekte Zeichen ersetzt)
* Fix: Escaptes HTML-Entity-Häkchen durch direktes UTF-8-Zeichen im Preset-Button (settings-page.php) ersetzt

= 0.1.2 =
* Neue Sidebar-Farbgruppe hinzugefügt mit drei neuen Tokens: Sidebar-Hintergrund (--adm-sidebar-bg), Sidebar aktives Element (--adm-sidebar-active) und Sidebar-Text (--adm-sidebar-text)
* Sidebar-Token-Übersetzungen in alle Sprachdateien eingetragen (de_AT, de_DE, en_US, .pot, .l10n.php)
* Layout-Token-System hinzugefügt (Spacing, Radius, Shadow) mit per-Preset-Defaults und Settings-UI
* Layout-Tokens über Presets vereinheitlicht, Layout-JS-Handler hinzugefügt, alle Sprachdateien aktualisiert
* .adm-layout-grid CSS hinzugefügt: 4-Spalten-Grid mit responsiven Breakpoints und Dark-Mode-Overrides
* Darstellung der Color-Picker-Swatches in der Einstellungsseite verbessert
* Fix: translators-Kommentar und phpcs:ignore in settings-page.php korrekt gesetzt
* Fix: &amp; HTML-Entity durch direktes UTF-8-Ampersand in i18n-Strings ersetzt (settings-page.php)
* Fix: PHP \u2713-Escape durch direktes UTF-8-Häkchen in Admin-Notice-Strings ersetzt
* Fix: &#10003; HTML-Entity durch direktes UTF-8-Häkchen im Preset-Button-PHP und allen .po-Dateien ersetzt
* Fix: ASCII-escaped Umlaute durch korrekte UTF-8-Zeichen in allen Sprachdateien ersetzt, fehlende msgids ergänzt (Häkchen Active, Em-Dash in Admin-Notice)
* darkadmin-dark.css und darkadmin-wp-modern.css aktualisiert

= 0.1.1 =
* Behoben: uninstall.php korrigiert -- alle Optionsnamen vom falschen adm_-Prefix auf den korrekten darkadmin_-Prefix geändert, damit Optionen beim Deinstallieren sauber entfernt werden

= 0.1.0 =
* Unterstützung für ausgeschlossene Seiten in den Einstellungen hinzugefügt
* Benutzerzugriffskontrolle hinzugefügt (Benutzer ein-/ausschließen)
* Voreingestellte Designs hinzugefügt (Standard und Modern)
* Kritische JavaScript-Fehler in der Voreinstellungs- und Zurücksetzungsfunktion behoben
* Fehlende schließende geschweifte Klammer in initPaletteIO() importFile-Block in settings.js behoben
* XSS-Sicherheitslücke in printf-Ausgabe (settings-page.php) behoben
* Unicode-Escapes in Sprachdateien behoben: \uXXXX-Sequenzen durch direkte UTF-8-Zeichen ersetzt
* admI18n JS-Lokalisierung via wp_localize_script für übersetzte UI-Strings hinzugefügt
* Redundantes wp-color-picker Script-Enqueue entfernt
* .l10n.php Sprach-Cache-Dateien für alle Locales (de_AT, de_DE, en_US) mit ABSPATH-Schutz hinzugefügt
* Hexadezimalvalidierung für JSON-Palettenimporte hinzugefügt
* Dokumentation für neue Funktionen aktualisiert

= 0.0.10 =
* Themes-Bereich erweitert: Dark-Styling für .theme-browser .theme .theme-name, .theme-overlay .theme-actions, .theme-overlay .theme-tags, .theme-overlay .theme-header .theme-title, .theme-overlay .theme-author, .theme-overlay .theme-version und .theme-overlay .theme-rating .star-rating .star
* Theme-Editor / Template-Side-Bereich hinzugefügt: Dark-Styling für #templateside > ul, .importer-title und .color-option.selected / .color-option:hover
* .cm-error-Hintergrund-Deckkraft von .15 auf .05 reduziert für subtileres Fehler-Highlighting in CodeMirror
* Alle Änderungen in darkadmin-dark.css und darkadmin-wp-modern.css umgesetzt
* Ungültige Steuerzeichen in allen Sprachdateien (de_AT, de_DE, en_US, .pot) behoben: \uXXXX-Unicode-Escapes durch direkte UTF-8-Zeichen ersetzt
* Benutzerzugriff: Einschließen- und Ausschließen-Optionen werden nun ausgegraut und nicht klickbar, wenn keine Nicht-Administrator-Benutzer vorhanden sind
* Benutzerzugriff: Einfachen Text-Fallback durch gestalteten Empty-State-Block ersetzt
* i18n: fehlenden String in .pot, de_AT, de_DE und en_US Sprachdateien ergänzt

= 0.0.9 =
* Preset-Themes hinzugefügt: Wechsel zwischen Default (klassisches WP 6.x Dark) und Modern (WP 7.0 Tiefblau, Glassmorphism)
* Jedes Preset hat eine eigene CSS-Datei, die dynamisch geladen wird
* adm_preset-Option mit Live-Preset-Wechsel auf der Einstellungsseite hinzugefügt
* Benutzerspezifischer Dark Mode: Admins sehen immer Dark Mode, Nicht-Admin-Benutzer können einzeln aktiviert werden
* Live-Farbvorschau: Farbwähler-Änderungen aktualisieren CSS-Variablen sofort ohne Speichern
* Export / Import der Farbpalette als JSON-Datei
* Eigener CSS-Sanitizer -- erhält gültiges CSS, entfernt gefährliche HTML/PHP-Tags
* CSS-Cache-Busting auf Basis des md5-Hashes der aktuellen Farbwerte
* Plugin in modulare Includes aufgeteilt: defaults.php, user-settings.php, enqueue.php, settings-page.php
* uninstall.php hinzugefügt -- entfernt alle Optionen beim Deinstallieren
* Farbwähler nach Kategorien gruppiert (Hintergründe, Flächen, Rahmen, Text, Links, Brand, CodeMirror)
* Farb-Tokens von 23 auf 34 erweitert

= 0.0.8 =
* Unsichtbaren Text in .widefat-Tabellen behoben

= 0.0.7 =
* Version in den darkadmin-dark.css Header-Kommentar eingefügt

= 0.0.6 =
* Text Domain aktualisiert auf darkadmin-dark-mode-for-adminpanel
* Plugin URI aktualisiert
* Alle Sprachdateien auf neue Text Domain aktualisiert

= 0.0.5 =
* Plugin umbenannt zu DarkAdmin - Dark Mode for Adminpanel
* Hauptdatei umbenannt zu darkadmin.php
* CSS-Datei umbenannt zu darkadmin-dark.css
* Text-Domain aktualisiert
* Einstellungen-Menü-Slug aktualisiert

= 0.0.4 =
* Auto Dark Mode hinzugefügt
* Auto Dark Mode verwendet einen MutationObserver für AJAX-geladene Inhalte
* Farbfeld-Anzeige des Color Pickers korrigiert
* Alle Übersetzungsdateien aktualisiert

= 0.0.3 =
* Komplettes CSS-Refactoring mit token-basiertem Design-System
* Neue anpassbare Farbvariablen hinzugefügt
* Anzahl der Farb-Tokens von 9 auf 13 erhöht
* Diverse Styling-Fixes

= 0.0.2 =
* Einstellungsseite komplett neu gestaltet
* Individuelle Farbanpassung über den WordPress Color Picker
* Custom-CSS-Editor hinzugefügt
* Alle Dark-Mode-Farben basieren nun auf CSS-Custom-Properties

= 0.0.1 =
* Erste Development-Version.
