<?php
/**
 * Main Fallback Template
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="inner-page-main" tabindex="-1">
	<div class="domag-container">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="product-detail-card" style="margin-bottom:20px;">
				<h1 class="inner-page-title"><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
		<?php endwhile; else : ?>
			<div class="product-detail-card"><p><?php esc_html_e( 'Content not found.', 'domag-holland' ); ?></p></div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
