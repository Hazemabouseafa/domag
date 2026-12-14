<?php
/**
 * Standard / Privacy Policy / Generic Page Fallback Template
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main-content" tabindex="-1">
		<section class="subpage-hero">
			<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
			<div class="subpage-hero-scrim" aria-hidden="true"></div>
			<div class="subpage-hero-content">
				<h1 class="subpage-hero-title"><?php the_title(); ?></h1>
			</div>
		</section>

		<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
			<span aria-hidden="true">&gt;</span>
			<span><?php the_title(); ?></span>
		</nav>

		<section class="subpage-main">
			<div class="ids-container" style="max-width:960px;">
				<article style="background:#fff;border:1px solid var(--ids-border);border-radius:10px;padding:34px;line-height:1.8;">
					<?php the_content(); ?>
				</article>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
