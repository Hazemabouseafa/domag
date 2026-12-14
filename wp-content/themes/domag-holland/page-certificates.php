<?php
/**
 * Quality & Certificates Page Template (/certificates/) — Matching IDESEN Patent-Certificate page
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$all_certs = get_posts(
	array(
		'post_type'      => 'domag_certificate',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => 'date',
		'order'          => 'ASC',
	)
);
$groups = array(
	'gmp'    => __( 'GMP & Quality Management Certificates', 'domag-holland' ),
	'agency' => __( 'Distribution & Export Registrations', 'domag-holland' ),
	'honor'  => __( 'Industry Accreditations & Honors', 'domag-holland' ),
);
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title"><?php esc_html_e( 'QUALITY & CERTIFICATES', 'domag-holland' ); ?></h1>
			<p class="subpage-hero-sub"><?php esc_html_e( 'European veterinary GMP compliance, COA batch standards, and official market agency authorizations.', 'domag-holland' ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">ABOUT US</a>
		<span aria-hidden="true">&gt;</span>
		<span>Certificates</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<?php foreach ( $groups as $gkey => $gtitle ) :
				$items = array_values(
					array_filter(
						$all_certs,
						function ( $c ) use ( $gkey ) {
							return ( get_post_meta( $c->ID, '_domag_cert_group', true ) ?: 'gmp' ) === $gkey;
						}
					)
				);
				if ( empty( $items ) ) {
					continue;
				}
				?>
				<div style="margin-bottom:54px;">
					<h2 class="section-heading" style="text-align:center;"><?php echo esc_html( $gtitle ); ?></h2>
					<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,280px));justify-content:center;gap:24px;">
						<?php foreach ( $items as $cert_post ) : ?>
							<?php domag_render_certificate_card( $cert_post, 'honor' === $gkey ? 'honor' : 'cert' ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
</main>

<?php
get_footer();
