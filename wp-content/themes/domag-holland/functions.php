<?php
/**
 * DOMAG Holland B.V. Theme Setup, Helpers & Shared UI Components
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOMAG_THEME_VERSION', '3.1.0' );

require_once get_template_directory() . '/inc/svg-icons.php';
require_once get_template_directory() . '/inc/cpt-products.php';
require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/rest-api.php';
require_once get_template_directory() . '/inc/seeder.php';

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
 * Keep browser page titles strictly branded as DOMAG (homepage: "DOMAG", subpages: "<Page> – DOMAG").
 */
function domag_filter_document_title_parts( $parts ) {
	if ( is_front_page() ) {
		return array( 'title' => 'DOMAG' );
	}
	$parts['site'] = 'DOMAG';
	unset( $parts['tagline'] );
	return $parts;
}
add_filter( 'document_title_parts', 'domag_filter_document_title_parts', 20 );

/**
 * Return all 96 feed additive ingredients and veterinary raw materials from DOMAG-Holland-Product-Catalogue-EN-v24.pdf.
 */
function domag_get_ingredients_catalog() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$path = get_template_directory() . '/inc/ingredients-data.json';
	if ( file_exists( $path ) ) {
		$decoded = wp_json_file_decode( $path, array( 'associative' => true ) );
		if ( is_array( $decoded ) && ! empty( $decoded['ingredients'] ) ) {
			$cache = $decoded;
			return $cache;
		}
	}
	$cache = array(
		'total'         => 0,
		'groups'        => array(),
		'subcategories' => array(),
		'ingredients'   => array(),
	);
	return $cache;
}

/**
 * Return the 25 official export destinations across 4 regions from Catalogue Page 5 (DOMAG-Holland-Product-Catalogue-EN-v24.pdf).
 */
function domag_get_export_markets() {
	return array(
		'origin'  => array(
			'name'    => 'DOMAG factory',
			'country' => 'The Netherlands',
			'city'    => 'Rokin 99, 1012 KM Amsterdam',
			'x'       => 47.7,
			'y'       => 14.0,
		),
		'regions' => array(
			'middle-east' => array(
				'slug'      => 'middle-east',
				'name'      => 'Middle East',
				'color'     => '#E09F2D',
				'countries' => array(
					array( 'slug' => 'saudi-arabia', 'name' => 'Saudi Arabia', 'x' => 62.5, 'y' => 33.5 ),
					array( 'slug' => 'bahrain', 'name' => 'Bahrain', 'x' => 65.8, 'y' => 31.8 ),
					array( 'slug' => 'uae', 'name' => 'UAE', 'x' => 67.3, 'y' => 34.5 ),
					array( 'slug' => 'oman', 'name' => 'Oman', 'x' => 68.5, 'y' => 37.0 ),
					array( 'slug' => 'syria', 'name' => 'Syria', 'x' => 59.7, 'y' => 25.0 ),
				),
			),
			'asia-caucasus' => array(
				'slug'      => 'asia-caucasus',
				'name'      => 'Asia, Caucasus',
				'color'     => '#C85A42',
				'countries' => array(
					array( 'slug' => 'pakistan', 'name' => 'Pakistan', 'x' => 71.5, 'y' => 29.0 ),
					array( 'slug' => 'dagestan', 'name' => 'Dagestan', 'x' => 62.6, 'y' => 20.5 ),
					array( 'slug' => 'vietnam', 'name' => 'Vietnam', 'x' => 84.3, 'y' => 37.0 ),
					array( 'slug' => 'india', 'name' => 'India', 'x' => 75.5, 'y' => 34.0 ),
					array( 'slug' => 'indonesia', 'name' => 'Indonesia', 'x' => 89.5, 'y' => 52.0 ),
				),
			),
			'africa' => array(
				'slug'      => 'africa',
				'name'      => 'Africa',
				'color'     => '#66A142',
				'countries' => array(
					array( 'slug' => 'morocco', 'name' => 'Morocco', 'x' => 43.3, 'y' => 27.5 ),
					array( 'slug' => 'libya', 'name' => 'Libya', 'x' => 52.8, 'y' => 31.0 ),
					array( 'slug' => 'sudan', 'name' => 'Sudan', 'x' => 57.5, 'y' => 40.5 ),
					array( 'slug' => 'burkina-faso', 'name' => 'Burkina Faso', 'x' => 44.7, 'y' => 40.0 ),
					array( 'slug' => 'cote-divoire', 'name' => "Côte d'Ivoire", 'x' => 44.0, 'y' => 44.0 ),
					array( 'slug' => 'ghana', 'name' => 'Ghana', 'x' => 45.7, 'y' => 44.0 ),
					array( 'slug' => 'nigeria', 'name' => 'Nigeria', 'x' => 49.0, 'y' => 44.5 ),
					array( 'slug' => 'kenya', 'name' => 'Kenya', 'x' => 61.0, 'y' => 50.0 ),
					array( 'slug' => 'south-africa', 'name' => 'South Africa', 'x' => 55.5, 'y' => 71.5 ),
				),
			),
			'the-americas' => array(
				'slug'      => 'the-americas',
				'name'      => 'The Americas',
				'color'     => '#9E6CC3',
				'countries' => array(
					array( 'slug' => 'canada', 'name' => 'Canada', 'x' => 16.0, 'y' => 11.0 ),
					array( 'slug' => 'mexico', 'name' => 'Mexico', 'x' => 7.5, 'y' => 35.0 ),
					array( 'slug' => 'venezuela', 'name' => 'Venezuela', 'x' => 19.5, 'y' => 44.0 ),
					array( 'slug' => 'brazil', 'name' => 'Brazil', 'x' => 26.5, 'y' => 56.0 ),
					array( 'slug' => 'uruguay', 'name' => 'Uruguay', 'x' => 25.5, 'y' => 71.0 ),
					array( 'slug' => 'argentina', 'name' => 'Argentina', 'x' => 22.2, 'y' => 75.0 ),
				),
			),
		),
	);
}

function domag_get_current_lang() {
	$allowed = array( 'en', 'ar' );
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

function domag_enqueue_frontend_assets() {
	wp_enqueue_style(
		'domag-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap',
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
		)
	);
}
add_action( 'wp_enqueue_scripts', 'domag_enqueue_frontend_assets' );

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

/**
 * Shared IDESEN-style Product Card (used in homepage carousel, /products/, category filter, search).
 */
function domag_render_product_card( $item, $show_more = true ) {
	$subtitle_prefix = ! empty( $item['active_pill'] ) ? $item['active_pill'] : ( $item['active_ingredients'] ?: $item['category_name'] );
	$summary_text    = ! empty( $item['excerpt'] ) ? $item['excerpt'] : $item['dosage_form'];
	?>
	<article class="ids-product-card">
		<a class="ids-product-thumb" href="<?php echo esc_url( $item['permalink'] ); ?>">
			<img class="ids-card-packshot <?php echo ! empty( $item['has_real_packshot'] ) ? 'is-real-packshot' : ''; ?>" src="<?php echo esc_url( $item['thumb_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" width="360" height="310" decoding="async">
			<?php if ( empty( $item['has_real_packshot'] ) ) : ?>
				<span class="ids-card-bottle-label" aria-hidden="true">
					<strong><?php echo esc_html( $item['title'] ); ?></strong>
					<span><?php echo esc_html( $item['ref_code'] ?: 'DOMAG HOLLAND' ); ?></span>
				</span>
			<?php endif; ?>
		</a>
		<div class="ids-product-info">
			<h3 class="ids-product-title">
				<a href="<?php echo esc_url( $item['permalink'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
			</h3>
			<?php if ( $subtitle_prefix || $summary_text ) : ?>
				<p class="ids-product-ing">
					<?php
					if ( $subtitle_prefix ) {
						echo '<strong>【' . esc_html( $subtitle_prefix ) . '】</strong> ';
					}
					echo esc_html( wp_trim_words( $summary_text, 14 ) );
					?>
				</p>
			<?php endif; ?>
			<?php if ( $show_more ) : ?>
				<a class="ids-more-pill" href="<?php echo esc_url( $item['permalink'] ); ?>">
					<?php esc_html_e( 'MORE +', 'domag-holland' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Render an official DOMAG Certificate frame (for Homepage 3D coverflow & /certificates/).
 */
function domag_render_certificate_card( $cert_post, $variant = 'cert' ) {
	$code   = get_post_meta( $cert_post->ID, '_domag_cert_code', true ) ?: 'DOMAG-QA';
	$issuer = get_post_meta( $cert_post->ID, '_domag_cert_issuer', true ) ?: 'DOMAG Holland B.V.';
	$period = get_post_meta( $cert_post->ID, '_domag_cert_period', true ) ?: 'Verified';
	$thumb  = get_the_post_thumbnail_url( $cert_post->ID, 'medium_large' );
	if ( $thumb ) {
		?>
		<div class="cert-frame cert-frame-<?php echo esc_attr( $variant ); ?>">
			<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $cert_post ) ); ?>" loading="lazy">
		</div>
		<?php
		return;
	}
	?>
	<div class="cert-frame cert-frame-<?php echo esc_attr( $variant ); ?>">
		<div class="cert-inner-border">
			<div class="cert-top-seal">
				<img src="<?php echo esc_url( domag_get_option( 'site_logo_url' ) ); ?>" alt="" width="118" height="28">
				<span class="cert-code"><?php echo esc_html( $code ); ?></span>
			</div>
			<div class="cert-emblem" aria-hidden="true"><?php echo domag_get_icon_svg( 'shield-check' ); ?></div>
			<h3 class="cert-title"><?php echo esc_html( get_the_title( $cert_post ) ); ?></h3>
			<p class="cert-issuer"><?php echo esc_html( $issuer ); ?></p>
			<div class="cert-footer-stamp">
				<span><?php esc_html_e( 'VALIDITY:', 'domag-holland' ); ?> <?php echo esc_html( $period ); ?></span>
				<span class="cert-stamp-ring"><?php esc_html_e( 'VERIFIED', 'domag-holland' ); ?></span>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Shared Right Sidebar matching IDESEN News & Video pages ("Leave a Message" + "Product Classification").
 */
function domag_render_sidebar() {
	$categories = domag_get_ordered_categories();
	?>
	<aside class="ids-sidebar" aria-label="<?php esc_attr_e( 'Product classification and inquiry sidebar', 'domag-holland' ); ?>">
		<div class="ids-sidebar-card">
			<h2 class="ids-sidebar-heading"><?php esc_html_e( "Can't find what you're looking for?", 'domag-holland' ); ?></h2>
			<p class="ids-sidebar-sub"><?php esc_html_e( 'Leave a Message', 'domag-holland' ); ?></p>
			<form class="domag-form ids-sidebar-form" novalidate>
				<div class="form-feedback" role="status" aria-live="polite" hidden></div>
				<input type="hidden" name="type" value="Sidebar Inquiry">
				<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

				<div class="form-field">
					<label for="sb-name" class="visually-hidden"><?php esc_html_e( 'Name', 'domag-holland' ); ?></label>
					<input type="text" id="sb-name" name="name" placeholder="<?php esc_attr_e( 'Please enter your name', 'domag-holland' ); ?>" autocomplete="name">
				</div>
				<div class="form-field">
					<label for="sb-company" class="visually-hidden"><?php esc_html_e( 'Company / Country', 'domag-holland' ); ?></label>
					<input type="text" id="sb-company" name="company" placeholder="<?php esc_attr_e( 'Company / Country', 'domag-holland' ); ?>" autocomplete="organization">
				</div>
				<div class="form-field">
					<label for="sb-email" class="visually-hidden"><?php esc_html_e( 'Email', 'domag-holland' ); ?></label>
					<input type="email" id="sb-email" name="email" required placeholder="<?php esc_attr_e( 'Email *', 'domag-holland' ); ?>" autocomplete="email" data-error="sb-email-err">
					<span id="sb-email-err" class="error-msg"><?php esc_html_e( 'Please enter a valid email address.', 'domag-holland' ); ?></span>
				</div>
				<div class="form-field">
					<label for="sb-msg" class="visually-hidden"><?php esc_html_e( 'Message', 'domag-holland' ); ?></label>
					<textarea id="sb-msg" name="message" rows="3" required placeholder="<?php esc_attr_e( 'Message *', 'domag-holland' ); ?>" data-error="sb-msg-err"></textarea>
					<span id="sb-msg-err" class="error-msg"><?php esc_html_e( 'Please enter your message.', 'domag-holland' ); ?></span>
				</div>
				<button type="submit" class="ids-btn-solid-blue"><?php esc_html_e( 'SUBMIT', 'domag-holland' ); ?></button>
			</form>
		</div>

		<div class="ids-sidebar-card">
			<h2 class="ids-sidebar-heading"><?php esc_html_e( 'Product Classification', 'domag-holland' ); ?></h2>
			<div class="ids-classification-list">
				<a class="ids-class-pill" href="<?php echo esc_url( home_url( '/products/?hot=1' ) ); ?>"><?php esc_html_e( 'Hot Products', 'domag-holland' ); ?></a>
				<?php foreach ( $categories as $cat ) : ?>
					<a class="ids-class-pill" href="<?php echo esc_url( home_url( '/products/?cat=' . $cat->slug ) ); ?>">
						<?php echo esc_html( wp_specialchars_decode( $cat->name, ENT_QUOTES ) ); ?>
					</a>
				<?php endforeach; ?>
				<a class="ids-class-pill" href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php esc_html_e( 'Active Ingredients (96)', 'domag-holland' ); ?></a>
			</div>
		</div>
	</aside>
	<?php
}
