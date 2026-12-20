<?php
/**
 * Third-party plugin style registry and helpers.
 *
 * @package DarkAdmin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns all built-in plugin style definitions.
 *
 * Each entry:
 *  - label         Human-readable plugin name.
 *  - description   Short note shown on the settings page.
 *  - css           Filename inside assets/css/plugins/.
 *  - is_installed  Callable that returns true when the plugin is installed and active.
 *
 * @return array<string, array{label: string, description: string, css: string, is_installed: callable(): bool}>
 */
function darkadmin_plugin_registry(): array {
	$entry = static function ( string $label, string $description, string $css, callable $is_installed ): array {
		return array(
			'label'        => $label,
			'description'  => $description,
			'css'          => $css,
			'is_installed' => $is_installed,
		);
	};

	return array(
		'yoast'          => array(
			'label'        => 'Yoast SEO',
			'description'  => __( 'SEO settings, metaboxes and dashboard widgets.', 'darkadmin-dark-mode-for-adminpanel' ),
			'css'          => 'yoast.css',
			'is_installed' => static function (): bool {
				return defined( 'WPSEO_VERSION' );
			},
		),
		'wordfence'      => array(
			'label'        => 'Wordfence',
			'description'  => __( 'Firewall, scan and security options pages.', 'darkadmin-dark-mode-for-adminpanel' ),
			'css'          => 'wordfence.css',
			'is_installed' => static function (): bool {
				return defined( 'WORDFENCE_VERSION' );
			},
		),
		'updraftplus'    => array(
			'label'        => 'UpdraftPlus',
			'description'  => __( 'Backup, restore and migration screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'css'          => 'updraftplus.css',
			'is_installed' => static function (): bool {
				return defined( 'UPDRAFTPLUS_VERSION' ) || class_exists( 'UpdraftPlus', false );
			},
		),
		'wp-optimize'    => array(
			'label'        => 'WP-Optimize',
			'description'  => __( 'Database, cache and image optimization UI.', 'darkadmin-dark-mode-for-adminpanel' ),
			'css'          => 'wp-optimize.css',
			'is_installed' => static function (): bool {
				return defined( 'WPO_VERSION' ) || class_exists( 'WP_Optimize', false );
			},
		),
		'contact-form-7' => array(
			'label'        => 'Contact Form 7',
			'description'  => __( 'Form editor, tag generator, integration and list table.', 'darkadmin-dark-mode-for-adminpanel' ),
			'css'          => 'contact-form-7.css',
			'is_installed' => static function (): bool {
				return defined( 'WPCF7_VERSION' );
			},
		),
		'complianz'      => $entry(
			'Complianz',
			__( 'Cookie consent wizard, dashboard, settings, banner editor and data tables.', 'darkadmin-dark-mode-for-adminpanel' ),
			'complianz.css',
			static function (): bool {
				return defined( 'cmplz_free' ) || defined( 'cmplz_premium' ) || defined( 'CMPLZ_PLUGIN' );
			}
		),
		'newsletter'     => $entry(
			'Newsletter',
			__( 'Subscription, forms, newsletters and settings tabs.', 'darkadmin-dark-mode-for-adminpanel' ),
			'newsletter.css',
			static function (): bool {
				return defined( 'NEWSLETTER_VERSION' );
			}
		),
		'duplicator'     => $entry(
			'Duplicator',
			__( 'Backups, schedules, storage and settings screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'duplicator.css',
			static function (): bool {
				return defined( 'DUPLICATOR_VERSION' );
			}
		),
		'spectra'        => $entry(
			'Spectra',
			__( 'Dashboard, blocks, popup builder and settings screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'spectra.css',
			static function (): bool {
				return defined( 'UAGB_VER' );
			}
		),
		'wpbakery'       => $entry(
			'WPBakery Page Builder',
			__( 'Backend editor, element panels, templates and settings screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'wpbakery.css',
			static function (): bool {
				return defined( 'WPB_VC_VERSION' );
			}
		),
		'elementor'      => $entry(
			'Elementor',
			__( 'Home, settings, templates, submissions, tools and system screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'elementor.css',
			static function (): bool {
				return defined( 'ELEMENTOR_VERSION' );
			}
		),
		'polylang'       => $entry(
			'Polylang',
			__( 'Languages, string translations, settings and language pickers.', 'darkadmin-dark-mode-for-adminpanel' ),
			'polylang.css',
			static function (): bool {
				return defined( 'POLYLANG_VERSION' );
			}
		),
		'fluent-forms'   => $entry(
			'Fluent Forms',
			__( 'Forms list, form editor, entries, reports and settings screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'fluent-forms.css',
			static function (): bool {
				return defined( 'FLUENTFORM_VERSION' );
			}
		),
		'jetengine'      => $entry(
			'JetEngine',
			__( 'Post types, meta boxes, relations, query builder and Crocoblock dashboard.', 'darkadmin-dark-mode-for-adminpanel' ),
			'jetengine.css',
			static function (): bool {
				return class_exists( 'Jet_Engine', false );
			}
		),
		'wp-rocket'      => $entry(
			'WP Rocket',
			__( 'Dashboard, cache, file optimization, media, preload, CDN and tools tabs.', 'darkadmin-dark-mode-for-adminpanel' ),
			'wp-rocket.css',
			static function (): bool {
				return defined( 'WP_ROCKET_VERSION' );
			}
		),
		'site-kit'       => $entry(
			'Site Kit by Google',
			__( 'Dashboard, settings, features, setup and splash screens.', 'darkadmin-dark-mode-for-adminpanel' ),
			'site-kit.css',
			static function (): bool {
				return defined( 'GOOGLESITEKIT_VERSION' );
			}
		),
		'wordpress-ai'   => array(
			'label'        => __( 'WordPress AI & Connectors', 'darkadmin-dark-mode-for-adminpanel' ),
			'description'  => __( 'Connectors, AI settings, connector approvals and request logs.', 'darkadmin-dark-mode-for-adminpanel' ),
			'css'          => 'wordpress-ai.css',
			'is_installed' => static function (): bool {
				return function_exists( 'wp_options_connectors_wp_admin_render_page' )
					|| defined( 'WPAI_VERSION' );
			},
		),
	);
}

/**
 * Screen IDs for WordPress AI admin pages (Boot/WPDS and Tools screens).
 *
 * @return string[]
 */
function darkadmin_wordpress_ai_screen_ids(): array {
	return array(
		'options-connectors',
		'settings_page_ai-wp-admin',
		'toplevel_page_ai-workspace',
		'tools_page_ai-abilities-explorer',
		'tools_page_ai-connector-approval',
		'tools_page_ai-mcp-access',
		'tools_page_ai-request-logs',
	);
}

/**
 * Whether the current admin screen is a WordPress AI page covered by wordpress-ai.css.
 *
 * @return bool
 */
function darkadmin_is_wordpress_ai_admin_screen(): bool {
	$screen = get_current_screen();
	if ( ! $screen instanceof WP_Screen ) {
		return false;
	}

	return in_array( $screen->id, darkadmin_wordpress_ai_screen_ids(), true );
}

/**
 * Enqueues WordPress AI dark styles on Connectors, AI settings and Tools screens.
 *
 * Loaded automatically on matching screens when dark mode is active so users
 * do not need to enable the optional plugin stylesheet separately.
 *
 * @return void
 */
function darkadmin_enqueue_wordpress_ai_styles(): void {
	if ( ! darkadmin_is_wordpress_ai_admin_screen() ) {
		return;
	}

	$path = DARKADMIN_PATH . 'assets/css/plugins/wordpress-ai.css';
	if ( ! is_readable( $path ) ) {
		return;
	}

	wp_enqueue_style(
		'darkadmin-wordpress-ai',
		DARKADMIN_URL . 'assets/css/plugins/wordpress-ai.css',
		array( 'darkadmin-darkmode', 'darkadmin-wpds', 'wp-components' ),
		DARKADMIN_VERSION
	);
}

/**
 * Screen IDs for admin screens rendered with the WordPress Design System
 * (@wordpress/boot layout and admin-ui Page), covered by darkadmin-wpds.css.
 *
 * Includes the core Font Library (WordPress 7.0+) and Connectors screens plus
 * all WordPress AI plugin screens.
 *
 * @return string[]
 */
function darkadmin_boot_wpds_screen_ids(): array {
	return array_values(
		array_unique(
			array_merge(
				array(
					'font-library',
					'options-connectors',
				),
				darkadmin_wordpress_ai_screen_ids()
			)
		)
	);
}

/**
 * Whether the current admin screen is a Boot/WPDS screen covered by darkadmin-wpds.css.
 *
 * @return bool
 */
function darkadmin_is_boot_wpds_admin_screen(): bool {
	$screen = get_current_screen();
	if ( ! $screen instanceof WP_Screen ) {
		return false;
	}

	return in_array( $screen->id, darkadmin_boot_wpds_screen_ids(), true );
}

/**
 * Enqueues the core WPDS dark styles (token remap and Boot layout) on Boot screens.
 *
 * @param bool $force Enqueue on any screen (used by the block editor, which also
 *                    reads WPDS tokens).
 * @return void
 */
function darkadmin_enqueue_boot_wpds_styles( bool $force = false ): void {
	if ( ! $force && ! darkadmin_is_boot_wpds_admin_screen() ) {
		return;
	}

	wp_enqueue_style(
		'darkadmin-wpds',
		DARKADMIN_URL . 'assets/css/darkadmin-wpds.css',
		array( 'darkadmin-darkmode', 'wp-components' ),
		DARKADMIN_VERSION
	);
}

/**
 * Whether a registry slug refers to an installed, active plugin.
 *
 * @param string $slug Plugin style slug.
 * @return bool
 */
function darkadmin_plugin_is_installed( string $slug ): bool {
	$registry = darkadmin_plugin_registry();
	if ( ! isset( $registry[ $slug ] ) ) {
		return false;
	}
	$callback  = $registry[ $slug ]['is_installed'];
	$installed = is_callable( $callback ) && (bool) call_user_func( $callback );

	/**
	 * Filters whether a plugin from the DarkAdmin plugin style registry counts as installed.
	 *
	 * @param bool   $installed Whether the plugin was detected.
	 * @param string $slug      Plugin style slug.
	 */
	return (bool) apply_filters( 'darkadmin_plugin_is_installed', $installed, $slug );
}

/**
 * Returns plugin slugs whose dedicated dark styles are disabled in settings.
 *
 * Reads the current array( 'disabled' => string[] ) shape and the legacy flat
 * list of disabled slugs saved before the stored shape changed.
 *
 * @return string[]
 */
function darkadmin_plugins_disabled(): array {
	$value = get_option( 'darkadmin_plugins', array() );

	if ( is_array( $value ) && isset( $value['disabled'] ) ) {
		return array_values( array_filter( (array) $value['disabled'], 'is_string' ) );
	}

	return array_values( array_filter( (array) $value, 'is_string' ) );
}

/**
 * Whether dedicated dark styles should load for a registry slug.
 *
 * @param string $slug Plugin style slug.
 * @return bool
 */
function darkadmin_plugin_styles_enabled( string $slug ): bool {
	if ( 'wordpress-ai' === $slug ) {
		return false;
	}
	if ( ! darkadmin_plugin_is_installed( $slug ) ) {
		return false;
	}

	return ! in_array( $slug, darkadmin_plugins_disabled(), true );
}

/**
 * Sanitize callback for darkadmin_plugins (stores disabled slugs).
 *
 * The settings form submits checked plugins as enabled; unchecked installed
 * plugins are persisted as disabled. A plugin that is not active cannot be
 * posted at all, so its stored preference is kept instead of being read as
 * "enabled" — the same rule the excluded-plugins setting follows. The callback
 * must be a fixed point: it returns the stored array( 'disabled' => string[] )
 * shape unchanged when WordPress sanitizes it a second time (update_option()
 * delegates to add_option() while the value still equals the registered
 * default), so the stored shape is only filtered against the registry.
 *
 * @param mixed $value Raw input (enabled slugs from checkboxes, or stored shape).
 * @return array{disabled: string[]}
 */
function darkadmin_sanitize_plugins( $value ): array {
	$allowed = array_values( array_diff( array_keys( darkadmin_plugin_registry() ), array( 'wordpress-ai' ) ) );

	$sanitize = static function ( $value ) use ( $allowed ): array {
		$slugs = array_map( 'sanitize_key', (array) $value );
		$slugs = array_values( array_filter( $slugs ) );

		return array_values( array_intersect( $slugs, $allowed ) );
	};

	if ( is_array( $value ) && isset( $value['disabled'] ) ) {
		// Second sanitize pass or a direct write of the stored shape.
		$disabled = $sanitize( $value['disabled'] );
	} else {
		$active = array_values(
			array_filter(
				$allowed,
				static function ( string $slug ): bool {
					return darkadmin_plugin_is_installed( $slug );
				}
			)
		);

		// Active plugins are authoritative: a checked one is enabled, an
		// unchecked one is disabled. Inactive plugins are never posted, so
		// keep the preference they had before this save.
		$disabled = array_diff( $active, $sanitize( $value ) );
		$disabled = array_merge( $disabled, array_intersect( darkadmin_plugins_disabled(), array_diff( $allowed, $active ) ) );
	}

	$disabled = array_values( array_unique( $disabled ) );
	sort( $disabled, SORT_STRING );

	return array( 'disabled' => $disabled );
}

/**
 * Enqueues plugin stylesheets for installed plugins (opt-out via settings).
 *
 * WordPress AI styles are loaded separately on matching admin screens only.
 *
 * @return void
 */
function darkadmin_enqueue_plugin_styles(): void {
	foreach ( darkadmin_plugin_registry() as $slug => $meta ) {
		if ( 'wordpress-ai' === $slug ) {
			continue;
		}
		if ( 'site-kit' === $slug && ! darkadmin_is_site_kit_admin_screen() ) {
			continue;
		}
		if ( ! darkadmin_plugin_styles_enabled( $slug ) ) {
			continue;
		}

		$path = DARKADMIN_PATH . 'assets/css/plugins/' . $meta['css'];
		if ( ! is_readable( $path ) ) {
			continue;
		}

		wp_enqueue_style(
			'darkadmin-plugin-' . $slug,
			DARKADMIN_URL . 'assets/css/plugins/' . $meta['css'],
			array( 'darkadmin-darkmode' ),
			DARKADMIN_VERSION
		);
	}
}

/**
 * Whether the current admin screen belongs to Site Kit by Google.
 *
 * @return bool
 */
function darkadmin_is_site_kit_admin_screen(): bool {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen instanceof WP_Screen ) {
		return false;
	}

	return false !== strpos( $screen->id, 'googlesitekit' );
}

/**
 * Whether the current admin screen belongs to Fluent Forms.
 *
 * @return bool
 */
function darkadmin_is_fluent_forms_admin_screen(): bool {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen instanceof WP_Screen ) {
		return false;
	}

	return false !== strpos( $screen->id, 'fluent_forms' );
}

/**
 * Darkens the TinyMCE content area on Fluent Forms screens.
 *
 * Fluent Forms uses TinyMCE for confirmation messages and email bodies. The
 * editing area is an iframe that admin stylesheets cannot reach, so a small
 * script adds the DarkAdmin colors to each TinyMCE document.
 *
 * @return void
 */
function darkadmin_enqueue_tinymce_dark_script(): void {
	if ( ! darkadmin_plugin_styles_enabled( 'fluent-forms' ) || ! darkadmin_is_fluent_forms_admin_screen() ) {
		return;
	}

	$src = DARKADMIN_URL . 'assets/js/tinymce-dark.js';

	// Fluent Forms dequeues scripts from other plugins on its screens ("no conflict" mode).
	add_filter(
		'fluentform/exclude_js_slugs_from_dequeue',
		static function ( $slugs ) use ( $src ) {
			$slugs   = is_array( $slugs ) ? $slugs : array();
			$slugs[] = $src;
			return $slugs;
		}
	);

	wp_enqueue_script(
		'darkadmin-tinymce-dark',
		$src,
		array(),
		DARKADMIN_VERSION,
		array( 'in_footer' => true )
	);
}
