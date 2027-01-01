<?php
/**
 * Product Catalog & Category Filter Archive (/products/) — Matching IDESEN PRODUCTS page
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$categories  = domag_get_ordered_categories();
$q           = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$cat_slug    = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( $_GET['cat'] ) ) : '';
$hot_only    = ! empty( $_GET['hot'] );
if ( is_tax( 'domag_category' ) ) {
	$queried = get_queried_object();
	if ( $queried && ! empty( $queried->slug ) ) {
		$cat_slug = $queried->slug;
	}
}

$all_items = domag_query_products(
	array(
		'q'        => $q,
		'category' => $cat_slug,
		'featured' => $hot_only,
		'per_page' => -1,
	)
);

$per_page    = 12;
$paged       = max( 1, get_query_var( 'paged' ) ? (int) get_query_var( 'paged' ) : ( isset( $_GET['pg'] ) ? (int) $_GET['pg'] : 1 ) );
$total_items = count( $all_items );
$total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
$paged       = min( $paged, $total_pages );
$offset      = ( $paged - 1 ) * $per_page;
$items       = array_slice( $all_items, $offset, $per_page );

$active_cat_name = '';
if ( $cat_slug ) {
	foreach ( $categories as $c ) {
		if ( $c->slug === $cat_slug ) {
			$active_cat_name = wp_specialchars_decode( $c->name, ENT_QUOTES );
			break;
		}
	}
}
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'pasture_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title">
				<?php
				if ( '' !== $q ) {
					echo esc_html( sprintf( __( 'SEARCH: %s', 'domag-holland' ), $q ) );
				} elseif ( $hot_only ) {
					esc_html_e( 'HOT PRODUCTS', 'domag-holland' );
				} elseif ( $active_cat_name ) {
					echo esc_html( $active_cat_name );
				} else {
					esc_html_e( 'PRODUCTS', 'domag-holland' );
				}
				?>
			</h1>
			<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'hero_subtitle' ) ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">PRODUCTS</a>
		<?php if ( $hot_only ) : ?>
			<span aria-hidden="true">&gt;</span><span>Hot Products</span>
		<?php elseif ( $active_cat_name ) : ?>
			<span aria-hidden="true">&gt;</span><span><?php echo esc_html( $active_cat_name ); ?></span>
		<?php endif; ?>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<!-- Horizontal Category Filter Tabs (matching IDESEN PRODUCTS page) -->
			<div class="cat-filter-tabs" role="navigation" aria-label="<?php esc_attr_e( 'Product Categories', 'domag-holland' ); ?>">
				<a class="cat-tab-link <?php echo ( '' === $cat_slug && ! $hot_only && '' === $q ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
					<?php esc_html_e( 'All Products', 'domag-holland' ); ?>
				</a>
				<a class="cat-tab-link <?php echo $hot_only ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/products/?hot=1' ) ); ?>">
					<?php esc_html_e( 'Hot Products', 'domag-holland' ); ?>
				</a>
				<?php foreach ( $categories as $cat ) : ?>
					<a class="cat-tab-link <?php echo ( $cat_slug === $cat->slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/products/?cat=' . $cat->slug ) ); ?>">
						<?php echo esc_html( wp_specialchars_decode( $cat->name, ENT_QUOTES ) ); ?>
					</a>
				<?php endforeach; ?>
				<a class="cat-tab-link cat-tab-ing" href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>">
					<?php esc_html_e( 'Active Ingredients & APIs (96)', 'domag-holland' ); ?>
				</a>
			</div>

			<div class="catalog-meta-bar">
				<span>
					<?php
					if ( $total_items > 0 ) {
						$from = $offset + 1;
						$to   = $offset + count( $items );
						echo esc_html( sprintf( __( 'Showing %1$d–%2$d of %3$d DOMAG products', 'domag-holland' ), $from, $to, $total_items ) );
					}
					?>
				</span>
				<?php if ( '' !== $q ) : ?>
					<a class="catalog-reset-link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Clear search ×', 'domag-holland' ); ?></a>
				<?php endif; ?>
			</div>

			<?php if ( empty( $items ) ) : ?>
				<div style="text-align:center;padding:48px 20px;border:1px dashed var(--ids-border);border-radius:10px;background:#fff;">
					<p style="margin:0 0 16px;font-size:16px;"><?php esc_html_e( 'No veterinary products matched your selection.', 'domag-holland' ); ?></p>
					<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'View All Products', 'domag-holland' ); ?></a>
				</div>
			<?php else : ?>
				<div class="products-4col-grid">
					<?php foreach ( $items as $item ) : ?>
						<?php domag_render_product_card( $item ); ?>
					<?php endforeach; ?>
				</div>

				<?php if ( $total_pages > 1 ) : ?>
					<nav class="ids-pagination" aria-label="<?php esc_attr_e( 'Pagination', 'domag-holland' ); ?>">
						<?php if ( $paged > 1 ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'pg', $paged - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Previous page', 'domag-holland' ); ?>">&lsaquo;</a>
						<?php endif; ?>
						<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
							<?php if ( $i === $paged ) : ?>
								<span class="current" aria-current="page"><?php echo esc_html( $i ); ?></span>
							<?php else : ?>
								<a href="<?php echo esc_url( add_query_arg( 'pg', $i ) ); ?>"><?php echo esc_html( $i ); ?></a>
							<?php endif; ?>
						<?php endfor; ?>
						<?php if ( $paged < $total_pages ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'pg', $paged + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Next page', 'domag-holland' ); ?>">&rsaquo;</a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			<?php endif; ?>

			<?php
			if ( '' !== $q ) :
				$ing_data = domag_get_ingredients_catalog();
				$ing_hits = array_values(
					array_filter(
						$ing_data['ingredients'],
						function ( $ing ) use ( $q ) {
							$hay = strtolower( $ing['name'] . ' ' . $ing['type'] . ' ' . $ing['subcategory'] . ' ' . $ing['group'] );
							return false !== strpos( $hay, strtolower( $q ) );
						}
					)
				);
				if ( ! empty( $ing_hits ) ) :
					?>
					<section style="margin-top:52px;" aria-labelledby="ing-search-matches">
						<div class="section-header-split" style="margin-bottom:22px;">
							<div>
								<h2 id="ing-search-matches" class="section-heading">
									<?php echo esc_html( sprintf( __( 'Matching Active Ingredients & Raw Materials (%d)', 'domag-holland' ), count( $ing_hits ) ) ); ?>
								</h2>
								<p class="section-sub-copy"><?php esc_html_e( 'Feed additive ingredients and pharmaceutical raw materials available with COA documentation.', 'domag-holland' ); ?></p>
							</div>
							<a class="ids-pill-cta" href="<?php echo esc_url( add_query_arg( 'q', $q, home_url( '/ingredients/' ) ) ); ?>"><?php esc_html_e( 'View in Ingredients', 'domag-holland' ); ?></a>
						</div>
						<div class="products-4col-grid">
							<?php
							foreach ( array_slice( $ing_hits, 0, 8 ) as $ing ) :
								$img_url = ! empty( $ing['image_file'] ) ? get_template_directory_uri() . '/assets/catalog/ingredients/' . $ing['image_file'] : '';
								?>
								<article class="ids-product-card">
									<?php if ( $img_url ) : ?>
										<div class="ids-product-thumb">
											<img class="ids-card-packshot is-real-packshot" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $ing['name'] ); ?>" width="360" height="310" loading="lazy">
										</div>
									<?php endif; ?>
									<div class="ids-product-info">
										<span class="ids-cat-chip" style="align-self:flex-start;margin-bottom:6px;"><?php echo esc_html( $ing['subcategory'] ); ?></span>
										<h3 class="ids-product-title"><?php echo esc_html( $ing['name'] ); ?></h3>
										<p class="ids-product-ing"><?php echo esc_html( $ing['type'] ); ?></p>
										<button type="button" class="ids-more-pill" style="cursor:pointer;background:#fff;" data-open-request data-request-type="Ingredient enquiry" data-request-product="<?php echo esc_attr( $ing['name'] ); ?>">
											<?php esc_html_e( 'Request COA / Quote', 'domag-holland' ); ?>
										</button>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
