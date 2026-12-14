<?php
/**
 * Single News Article Page Template
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: domag_get_option( 'pasture_image_url' );
	?>
	<main id="main-content" tabindex="-1">
		<section class="subpage-hero">
			<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
			<div class="subpage-hero-scrim" aria-hidden="true"></div>
			<div class="subpage-hero-content">
				<p class="subpage-hero-title">NEWS</p>
			</div>
		</section>

		<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
			<span aria-hidden="true">&gt;</span>
			<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">NEWS</a>
			<span aria-hidden="true">&gt;</span>
			<span><?php the_title(); ?></span>
		</nav>

		<section class="subpage-main">
			<div class="ids-container content-with-sidebar">
				<article>
					<h1 class="section-heading"><?php the_title(); ?></h1>
					<p style="font-size:13px;color:var(--ids-text-muted);margin:-10px 0 22px;"><?php echo esc_html( get_the_date() ); ?> · DOMAG Holland B.V.</p>
					<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;max-height:420px;object-fit:cover;border-radius:10px;margin-bottom:24px;">
					<div style="font-size:15.5px;line-height:1.8;">
						<?php the_content(); ?>
					</div>

					<div style="display:flex;justify-content:space-between;gap:16px;margin-top:34px;padding-top:20px;border-top:1px solid var(--ids-border);font-weight:600;color:var(--ids-blue);">
						<div><?php previous_post_link( '%link', '← Previous article' ); ?></div>
						<div><?php next_post_link( '%link', 'Next article →' ); ?></div>
					</div>
				</article>

				<?php domag_render_sidebar(); ?>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
