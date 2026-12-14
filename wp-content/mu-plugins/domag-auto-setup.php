<?php
/**
 * Plugin Name: DOMAG Auto Setup & Theme Guard
 * Description: Ensures the DOMAG Holland B.V. custom theme, permalinks, and initial product catalogue are active even after a fresh manual WordPress web setup.
 * Version: 1.0.0
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Automatically activate domag-holland theme on fresh installs (including right after wp-admin/install.php)
 * and ensure pretty permalinks & initial content seeding run cleanly.
 */
add_action(
	'init',
	function () {
		if ( wp_installing() || ! function_exists( 'is_blog_installed' ) || ! is_blog_installed() ) {
			return;
		}

		$current_theme = get_stylesheet();
		$stock_themes  = array(
			'twentytwentyone',
			'twentytwentytwo',
			'twentytwentythree',
			'twentytwentyfour',
			'twentytwentyfive',
			'twentytwentysix',
			'ipsum',
		);

		$theme_obj = wp_get_theme( 'domag-holland' );
		if ( ! $theme_obj->exists() ) {
			return;
		}

		$already_bootstrapped = get_option( 'domag_theme_bootstrapped_v1' );

		// If fresh install (never bootstrapped) and currently on a stock WP theme, or theme is broken/missing
		if ( ( ! $already_bootstrapped && in_array( $current_theme, $stock_themes, true ) ) || ! wp_get_theme( $current_theme )->exists() ) {
			switch_theme( 'domag-holland' );
			update_option( 'domag_theme_bootstrapped_v1', 1 );

			if ( '' === (string) get_option( 'permalink_structure' ) ) {
				update_option( 'permalink_structure', '/%postname%/' );
			}

			// Seed initial DOMAG content on this request if theme functions aren't loaded yet
			if ( ! function_exists( 'domag_seed_initial_content' ) ) {
				$theme_dir = $theme_obj->get_stylesheet_directory();
				if ( file_exists( $theme_dir . '/inc/cpt-products.php' ) ) {
					require_once $theme_dir . '/inc/cpt-products.php';
					if ( function_exists( 'domag_register_post_types_and_taxonomies' ) ) {
						domag_register_post_types_and_taxonomies();
					}
				}
				if ( file_exists( $theme_dir . '/inc/seeder.php' ) ) {
					require_once $theme_dir . '/inc/seeder.php';
				}
			}

			if ( function_exists( 'domag_seed_initial_content' ) ) {
				domag_seed_initial_content();
			}
			// Re-attach Primary menu after WordPress check_theme_switched() runs at init priority 10
			add_action(
				'init',
				function () {
					$menu_obj = wp_get_nav_menu_object( 'DOMAG Primary Menu' );
					if ( $menu_obj ) {
						$locs = get_theme_mod( 'nav_menu_locations', array() );
						if ( empty( $locs['primary'] ) ) {
							$locs['primary'] = (int) $menu_obj->term_id;
							set_theme_mod( 'nav_menu_locations', $locs );
						}
					}
				},
				25
			);
			flush_rewrite_rules( false );
		} elseif ( 'domag-holland' === $current_theme && ! $already_bootstrapped ) {
			update_option( 'domag_theme_bootstrapped_v1', 1 );
		}
	},
	1
);
