<?php
/**
 * DOMAG Holland B.V. Theme Setup & Helpers
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOMAG_THEME_VERSION', '1.0.2' );

require_once get_template_directory() . '/inc/svg-icons.php';
require_once get_template_directory() . '/inc/cpt-products.php';
require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/rest-api.php';
require_once get_template_directory() . '/inc/seeder.php';

/**
 * Theme supports & navigation menus.
 */
function domag_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'domag-holland' ),
		)
	);
}
add_action( 'after_setup_theme', 'domag_theme_setup' );

/**
 * Determine active UI language (en / nl / ar) via query param or cookie.
 */
function domag_get_current_lang() {
	$allowed = array( 'en', 'nl', 'ar' );
	if ( isset( $_GET['lang'] ) ) {
		$q = strtolower( sanitize_key( wp_unslash( $_GET['lang'] ) ) );
		if ( in_array( $q, $allowed, true ) ) {
			return $q;
		}
	}
	if ( isset( $_COOKIE['domag_lang'] ) ) {
		$c = strtolower( sanitize_key( wp_unslash( $_COOKIE['domag_lang'] ) ) );
		if ( in_array( $c, $allowed, true ) ) {
			return $c;
		}
	}
	return 'en';
}

/**
 * Lightweight UI dictionary for instant EN / NL / AR switching.
 */
function domag_ui_strings( $lang = null ) {
	$lang = $lang ?: domag_get_current_lang();
	$dict = array(
		'en' => array(
			'nav_products'          => 'Products',
			'nav_ingredients'       => 'Ingredients',
			'nav_saudi'             => 'Saudi Arabia',
			'nav_contact'           => 'Contact',
			'request_sheets'        => 'Request product sheets',
			'find_product'          => 'Find a product',
			'search_placeholder'    => 'Search by trade name or active ingredient',
			'all_categories'        => 'All categories',
			'search_btn'            => 'Search',
			'reset_filter'          => 'Show featured',
			'view_all_catalogue'    => 'View full catalogue',
			'no_products_found'     => 'No products match your search criteria.',
			'request_this_sheet'    => 'Request product sheet',
			'full_spec_page'        => 'Open full product page',
			'dosage_form'           => 'Dosage form',
			'active_ingredients'    => 'Active ingredients',
			'target_species'        => 'Target species',
			'pack_sizes'            => 'Pack sizes',
			'ref_code'              => 'Reference code',
			'withdrawal_storage'    => 'Withdrawal & storage',
		),
		'nl' => array(
			'nav_products'          => 'Producten',
			'nav_ingredients'       => 'Werkzame stoffen',
			'nav_saudi'             => 'Saoedi-Arabië',
			'nav_contact'           => 'Contact',
			'request_sheets'        => 'Productbladen aanvragen',
			'find_product'          => 'Zoek een product',
			'search_placeholder'    => 'Zoek op merknaam of werkzame stof',
			'all_categories'        => 'Alle categorieën',
			'search_btn'            => 'Zoeken',
			'reset_filter'          => 'Toon uitgelicht',
			'view_all_catalogue'    => 'Bekijk volledige catalogus',
			'no_products_found'     => 'Geen producten gevonden voor uw zoekopdracht.',
			'request_this_sheet'    => 'Productblad aanvragen',
			'full_spec_page'        => 'Open volledige productpagina',
			'dosage_form'           => 'Toedieningsvorm',
			'active_ingredients'    => 'Werkzame stoffen',
			'target_species'        => 'Doeldieren',
			'pack_sizes'            => 'Verpakkingen',
			'ref_code'              => 'Referentiecode',
			'withdrawal_storage'    => 'Wachttijd & bewaring',
		),
		'ar' => array(
			'nav_products'          => 'المنتجات',
			'nav_ingredients'       => 'المواد الفعالة',
			'nav_saudi'             => 'السعودية',
			'nav_contact'           => 'اتصل بنا',
			'request_sheets'        => 'طلب نشرات المنتجات',
			'find_product'          => 'ابحث عن منتج',
			'search_placeholder'    => 'ابحث بالاسم التجاري أو المادة الفعالة',
			'all_categories'        => 'جميع الفئات',
			'search_btn'            => 'بحث',
			'reset_filter'          => 'عرض المنتجات المميزة',
			'view_all_catalogue'    => 'عرض الكتالوج بالكامل',
			'no_products_found'     => 'لا توجد منتجات مطابقة لبحثك.',
			'request_this_sheet'    => 'طلب النشرة الفنية للمنتج',
			'full_spec_page'        => 'فتح صفحة المنتج الكاملة',
			'dosage_form'           => 'الشكل الصيدلاني',
			'active_ingredients'    => 'المواد الفعالة',
			'target_species'        => 'الحيوانات المستهدفة',
			'pack_sizes'            => 'أحجام العبوات',
			'ref_code'              => 'كود المرجع',
			'withdrawal_storage'    => 'فترة السحب والتخزين',
		),
	);
	return $dict[ $lang ] ?? $dict['en'];
}

/**
 * Enqueue frontend fonts, styles, and scripts.
 */
function domag_enqueue_frontend_assets() {
	wp_enqueue_style(
		'domag-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'domag-style',
		get_stylesheet_uri(),
		array( 'domag-google-fonts' ),
		DOMAG_THEME_VERSION
	);

	wp_enqueue_script(
		'domag-main',
		get_template_directory_uri() . '/assets/js/domag-main.js',
		array(),
		DOMAG_THEME_VERSION,
		true
	);

	wp_localize_script(
		'domag-main',
		'DOMAG_CONFIG',
		array(
			'restProductsUrl'  => esc_url_raw( rest_url( 'domag/v1/products' ) ),
			'restEnquiriesUrl' => esc_url_raw( rest_url( 'domag/v1/enquiries' ) ),
			'nonce'            => wp_create_nonce( 'wp_rest' ),
			'archiveUrl'       => esc_url_raw( home_url( '/products/' ) ),
			'lang'             => domag_get_current_lang(),
			'strings'          => domag_ui_strings(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'domag_enqueue_frontend_assets' );

/**
 * Enqueue WP Admin media uploader script for product PDFs & hero photo.
 */
function domag_enqueue_admin_assets( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php', 'toplevel_page_domag-settings' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script(
			'domag-admin',
			get_template_directory_uri() . '/assets/js/domag-admin.js',
			array( 'jquery' ),
			DOMAG_THEME_VERSION,
			true
		);
	}
}
add_action( 'admin_enqueue_scripts', 'domag_enqueue_admin_assets' );

/**
 * Return ordered product categories.
 */
function domag_get_ordered_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'domag_category',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, 'domag_cat_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'domag_cat_order', true );
			return ( $oa ?: 99 ) <=> ( $ob ?: 99 );
		}
	);
	return $terms;
}
