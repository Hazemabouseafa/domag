<?php
/**
 * Saudi Arabia Distribution & Company Honors Template (/saudi-arabia/)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$certs = get_posts(
	array(
		'post_type'      => 'domag_certificate',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
	)
);
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'pasture_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title"><?php echo esc_html( domag_get_option( 'sa_title' ) ); ?></h1>
			<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'sa_partner' ) . ' · ' . domag_get_option( 'sa_period' ) ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">ABOUT US</a>
		<span aria-hidden="true">&gt;</span>
		<span>Saudi Arabia</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<div class="product-overview-card" style="grid-template-columns:1fr 1fr;align-items:center;">
				<div>
					<h2 class="section-heading"><span class="text-blue">Saudi Arabia</span> Official Agency</h2>
					<p style="font-size:16px;font-weight:700;color:var(--ids-text-heading);margin:0 0 8px;"><?php echo esc_html( domag_get_option( 'sa_partner' ) ); ?></p>
					<p style="font-size:14.5px;color:var(--ids-blue);font-weight:600;margin:0 0 18px;"><?php echo esc_html( domag_get_option( 'sa_period' ) ); ?></p>
					<p><?php esc_html_e( 'Arabian Ebel Commercial Est., headquartered in Hafr Al Batin, serves as DOMAG Holland B.V.’s authorized distribution partner across the Kingdom of Saudi Arabia for livestock, camelid, dairy, and poultry veterinary formulations.', 'domag-holland' ); ?></p>
					<button type="button" class="ids-pill-cta" data-open-request data-request-type="Distribution" data-request-product="Saudi Arabia Supply">
						<?php esc_html_e( 'Contact Distribution Desk', 'domag-holland' ); ?>
					</button>
				</div>
				<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;">
					<?php foreach ( array_slice( $certs, 0, 2 ) as $cert_post ) : ?>
						<?php domag_render_certificate_card( $cert_post, 'honor' ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
