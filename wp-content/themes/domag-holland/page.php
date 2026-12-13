<?php
/**
 * Standard Corporate Page Template (Ingredients, Saudi Arabia, Contact)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$slug = get_post_field( 'post_name', get_the_ID() );
	?>
	<main id="main-content" tabindex="-1">
		<section class="inner-page-header">
			<div class="domag-container">
				<div class="hero-eyebrow">
					<span class="hero-eyebrow-dash" aria-hidden="true"></span>
					<span><?php echo esc_html( domag_get_option( 'hero_eyebrow' ) ); ?></span>
				</div>
				<h1 class="inner-page-title"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="inner-page-main">
			<div class="domag-container">
				<article class="product-detail-card">
					<div style="font-size:15.5px;line-height:1.7;margin-bottom:24px;">
						<?php the_content(); ?>
					</div>

					<?php if ( 'saudi-arabia' === $slug ) : ?>
						<div class="feature-banner-card" style="margin-bottom:24px;">
							<div class="feature-icon-box" aria-hidden="true"><?php echo domag_get_icon_svg( 'handshake' ); ?></div>
							<div>
								<h2 class="feature-banner-title"><?php echo esc_html( domag_get_option( 'sa_title' ) ); ?></h2>
								<p class="feature-banner-text"><?php echo esc_html( domag_get_option( 'sa_partner' ) ); ?></p>
								<p class="feature-banner-sub"><?php echo esc_html( domag_get_option( 'sa_period' ) ); ?></p>
							</div>
						</div>
					<?php elseif ( 'ingredients' === $slug ) : ?>
						<div class="feature-banner-card" style="margin-bottom:24px;">
							<div class="feature-icon-box" aria-hidden="true"><?php echo domag_get_icon_svg( 'flask' ); ?></div>
							<div>
								<h2 class="feature-banner-title"><?php echo esc_html( domag_get_option( 'ingredient_title' ) ); ?></h2>
								<p class="feature-banner-text"><?php echo esc_html( domag_get_option( 'ingredient_list' ) ); ?></p>
							</div>
						</div>
					<?php endif; ?>

					<button type="button" class="btn-primary" data-open-request data-request-type="<?php echo ( 'ingredients' === $slug ) ? 'Ingredient enquiry' : 'Distribution'; ?>">
						<?php esc_html_e( 'Contact Amsterdam regulatory desk', 'domag-holland' ); ?>
					</button>
				</article>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
