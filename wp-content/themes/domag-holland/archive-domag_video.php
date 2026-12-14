<?php
/**
 * Video Gallery Archive Template (/video/) — Matching IDESEN VIDEO.html
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$videos = get_posts(
	array(
		'post_type'      => 'domag_video',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
$fallback_imgs = array(
	domag_get_option( 'hero_image_url' ),
	domag_get_option( 'facility_image_url' ),
	domag_get_option( 'pasture_image_url' ),
	domag_get_option( 'hero_slide2_image_url' ),
);
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title">VIDEO</h1>
			<p class="subpage-hero-sub"><?php esc_html_e( 'Laboratory quality control, sterile GMP lines, and livestock nutrition showcases.', 'domag-holland' ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<span>VIDEO</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<div class="video-4col-grid">
				<?php foreach ( $videos as $idx => $v ) :
					$thumb = get_the_post_thumbnail_url( $v->ID, 'medium_large' ) ?: $fallback_imgs[ $idx % count( $fallback_imgs ) ];
					?>
					<article class="video-card">
						<a href="<?php echo esc_url( get_permalink( $v ) ); ?>">
							<div class="video-thumb-wrap">
								<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $v ) ); ?>" loading="lazy">
								<span class="video-play-badge" aria-hidden="true"><?php echo domag_get_icon_svg( 'play' ); ?></span>
							</div>
							<div class="video-title-bar"><?php echo esc_html( get_the_title( $v ) ); ?></div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
