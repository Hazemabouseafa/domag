<?php
/**
 * Full Product Catalogue Archive Template (/products/)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$strings    = domag_ui_strings();
$categories = domag_get_ordered_categories();
$q          = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$cat_slug   = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( $_GET['cat'] ) ) : '';
$items      = domag_query_products(
	array(
		'q'        => $q,
		'category' => $cat_slug,
		'per_page' => 100,
	)
);
?>

<main id="main-content" tabindex="-1">
	<section class="inner-page-header">
		<div class="domag-container">
			<div class="hero-eyebrow">
				<span class="hero-eyebrow-dash" aria-hidden="true"></span>
				<span><?php echo esc_html( domag_get_option( 'hero_eyebrow' ) ); ?></span>
			</div>
			<h1 class="inner-page-title"><?php esc_html_e( 'DOMAG Product Catalogue', 'domag-holland' ); ?></h1>
			<p style="margin:0;color:var(--domag-text-muted);"><?php esc_html_e( 'Browse veterinary medicines and animal nutrition formulations by category, trade name, or active ingredient.', 'domag-holland' ); ?></p>
		</div>
	</section>

	<section class="inner-page-main">
		<div class="domag-container">
			<search>
				<form class="search-bar-row" action="<?php echo esc_url( home_url( '/products/' ) ); ?>" method="GET">
					<h2 class="search-heading"><?php echo esc_html( $strings['find_product'] ); ?></h2>
					<div class="search-input-wrap">
						<label for="archive-search-input" class="visually-hidden"><?php echo esc_html( $strings['search_placeholder'] ); ?></label>
						<span class="search-input-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'search' ); ?></span>
						<input type="search" id="archive-search-input" name="q" class="search-input" value="<?php echo esc_attr( $q ); ?>" placeholder="<?php echo esc_attr( $strings['search_placeholder'] ); ?>">
					</div>
					<div class="category-select-wrap">
						<label for="archive-cat-select" class="visually-hidden"><?php echo esc_html( $strings['all_categories'] ); ?></label>
						<select id="archive-cat-select" name="cat" class="category-select">
							<option value=""><?php echo esc_html( $strings['all_categories'] ); ?></option>
							<?php foreach ( $categories as $cat ) : ?>
								<option value="<?php echo esc_attr( $cat->slug ); ?>" <?php selected( $cat_slug, $cat->slug ); ?>><?php echo esc_html( wp_specialchars_decode( $cat->name, ENT_QUOTES ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<button type="submit" class="btn-primary btn-search"><?php echo esc_html( $strings['search_btn'] ); ?></button>
				</form>
			</search>

			<div id="domag-products-grid" class="products-grid">
				<?php if ( empty( $items ) ) : ?>
					<div class="catalogue-empty">
						<p><?php echo esc_html( $strings['no_products_found'] ); ?></p>
						<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="btn-secondary"><?php esc_html_e( 'Reset filters', 'domag-holland' ); ?></a>
					</div>
				<?php else : ?>
					<?php foreach ( $items as $item ) : ?>
						<article class="product-card" data-product-json="<?php echo esc_attr( wp_json_encode( $item ) ); ?>">
							<div class="product-card-body">
								<h3 class="product-card-title">
									<a href="<?php echo esc_url( $item['permalink'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
								</h3>
								<?php if ( ! empty( $item['category_name'] ) ) : ?>
									<span class="product-category-pill"><?php echo esc_html( $item['category_name'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $item['active_ingredients'] ) ) : ?>
									<p class="product-ingredients"><?php echo esc_html( $item['active_ingredients'] ); ?></p>
								<?php endif; ?>
							</div>
							<span class="product-card-arrow" aria-hidden="true"><?php echo domag_get_icon_svg( 'arrow-right' ); ?></span>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
