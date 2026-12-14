<?php
/**
 * Single Video Detail Template (/video-item/<slug>/)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$video_url = get_post_meta( get_the_ID(), '_domag_video_url', true );
	$topic     = get_post_meta( get_the_ID(), '_domag_video_topic', true );
	$duration  = get_post_meta( get_the_ID(), '_domag_video_duration', true );
	$thumb     = get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: domag_get_option( 'facility_image_url' );
	?>
	<main id="main-content" tabindex="-1">
		<section class="subpage-hero">
			<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
			<div class="subpage-hero-scrim" aria-hidden="true"></div>
			<div class="subpage-hero-content">
				<p class="subpage-hero-title">VIDEO</p>
			</div>
		</section>

		<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
			<span aria-hidden="true">&gt;</span>
			<a href="<?php echo esc_url( home_url( '/video/' ) ); ?>">VIDEO</a>
			<span aria-hidden="true">&gt;</span>
			<span><?php the_title(); ?></span>
		</nav>

		<section class="subpage-main">
			<div class="ids-container content-with-sidebar">
				<article>
					<h1 class="section-heading"><?php the_title(); ?></h1>
					<?php if ( $topic || $duration ) : ?>
						<p style="margin:0 0 18px;color:var(--ids-blue);font-weight:600;"><?php echo esc_html( trim( $topic . ( $duration ? ' · ' . $duration : '' ) ) ); ?></p>
					<?php endif; ?>

					<div style="border-radius:10px;overflow:hidden;margin-bottom:24px;background:#111827;">
						<?php if ( $video_url ) : ?>
							<video controls width="960" height="540" poster="<?php echo esc_url( $thumb ); ?>" style="width:100%;height:auto;display:block;">
								<source src="<?php echo esc_url( $video_url ); ?>">
							</video>
						<?php else : ?>
							<div style="position:relative;">
								<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;opacity:0.86;">
								<div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
									<button type="button" class="ids-pill-cta" data-open-request data-request-type="Product sheets" data-request-product="<?php the_title_attribute(); ?>">
										<?php esc_html_e( 'Request Technical Briefing Video', 'domag-holland' ); ?>
									</button>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div style="font-size:15.5px;line-height:1.75;"><?php the_content(); ?></div>
				</article>

				<?php domag_render_sidebar(); ?>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
