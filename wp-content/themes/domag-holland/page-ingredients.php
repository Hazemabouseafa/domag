<?php
/**
 * Active Ingredients & Veterinary Raw Materials Page Template (/ingredients/)
 * Displays all 96 Feed Additive Ingredients and Veterinary Raw Materials from DOMAG-Holland-Product-Catalogue-EN-v24.pdf
 * Integrated under PRODUCTS navigation and filterable by group, subcategory, and keyword.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$catalog       = domag_get_ingredients_catalog();
$groups        = $catalog['groups'];
$subcategories = $catalog['subcategories'];
$ingredients   = $catalog['ingredients'];

$req_group = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : '';
$req_sub   = isset( $_GET['sub'] ) ? sanitize_title( wp_unslash( $_GET['sub'] ) ) : '';
$req_q     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'hero_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title"><?php esc_html_e( 'ACTIVE INGREDIENTS & RAW MATERIALS', 'domag-holland' ); ?></h1>
			<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'ingredient_list' ) ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">PRODUCTS</a>
		<span aria-hidden="true">&gt;</span>
		<span><?php esc_html_e( 'Active Ingredients (96)', 'domag-holland' ); ?></span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<div class="section-header-split" style="margin-bottom:22px;">
				<div>
					<h2 class="section-heading">
						<span class="text-blue">DOMAG</span> <?php esc_html_e( 'Feed Additive Ingredients & Veterinary Raw Materials', 'domag-holland' ); ?>
					</h2>
					<p class="section-sub-copy">
						<?php esc_html_e( '96 feed additives and active pharmaceutical ingredients (APIs) supplied from the Netherlands with full Certificate of Analysis (COA) and manufacturing documentation.', 'domag-holland' ); ?>
					</p>
				</div>
				<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
					<?php esc_html_e( 'Finished Products (81)', 'domag-holland' ); ?>
				</a>
			</div>

			<!-- Portfolio & Group Filter Controls -->
			<div class="ing-controls-panel" data-ing-root data-initial-group="<?php echo esc_attr( $req_group ); ?>" data-initial-sub="<?php echo esc_attr( $req_sub ); ?>" data-initial-q="<?php echo esc_attr( $req_q ); ?>">
				<div class="ing-top-bar">
					<div class="ing-tablist" role="tablist" aria-label="<?php esc_attr_e( 'Ingredient portfolio groups', 'domag-holland' ); ?>">
						<button type="button" class="ing-tab-btn" role="tab" id="ing-tab-all" data-ing-group="" aria-selected="<?php echo '' === $req_group ? 'true' : 'false'; ?>">
							<?php echo esc_html( sprintf( __( 'All Ingredients (%d)', 'domag-holland' ), count( $ingredients ) ) ); ?>
						</button>
						<?php
						foreach ( $groups as $grp ) :
							$cnt = count( array_filter( $ingredients, static fn( $i ) => $i['group_slug'] === $grp['slug'] ) );
							$sel = ( $req_group === $grp['slug'] );
							?>
							<button type="button" class="ing-tab-btn" role="tab" id="ing-tab-<?php echo esc_attr( $grp['slug'] ); ?>" data-ing-group="<?php echo esc_attr( $grp['slug'] ); ?>" aria-selected="<?php echo $sel ? 'true' : 'false'; ?>">
								<?php echo esc_html( sprintf( '%s (%d)', $grp['name'], $cnt ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="ing-search-wrap">
						<label for="ing-filter-q" class="visually-hidden"><?php esc_html_e( 'Filter ingredients by name or class', 'domag-holland' ); ?></label>
						<input
							type="search"
							id="ing-filter-q"
							class="ing-search-input"
							value="<?php echo esc_attr( $req_q ); ?>"
							placeholder="<?php esc_attr_e( 'Search ingredient or class (e.g. Florfenicol, Vitamin, Beta-lactam)...', 'domag-holland' ); ?>"
						>
					</div>
				</div>

				<div class="ing-subcat-bar" aria-label="<?php esc_attr_e( 'Filter by chemical or nutritional class', 'domag-holland' ); ?>">
					<button type="button" class="cat-tab-link <?php echo '' === $req_sub ? 'is-active' : ''; ?>" data-ing-sub="">
						<?php esc_html_e( 'All Classes', 'domag-holland' ); ?>
					</button>
					<?php foreach ( $subcategories as $sub ) : ?>
						<button
							type="button"
							class="cat-tab-link <?php echo ( $req_sub === $sub['slug'] ) ? 'is-active' : ''; ?>"
							data-ing-sub="<?php echo esc_attr( $sub['slug'] ); ?>"
							data-sub-group="<?php echo esc_attr( $sub['group'] ); ?>"
						>
							<?php echo esc_html( $sub['name'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="catalog-meta-bar" style="margin-top:16px;">
					<span id="ing-result-count" role="status" aria-live="polite">
						<?php echo esc_html( sprintf( __( 'Showing all %d DOMAG ingredients', 'domag-holland' ), count( $ingredients ) ) ); ?>
					</span>
					<button type="button" id="ing-reset-btn" class="catalog-reset-link" style="background:transparent;border:0;cursor:pointer;" hidden>
						<?php esc_html_e( 'Clear filters ×', 'domag-holland' ); ?>
					</button>
				</div>

				<div id="ing-grid" class="products-4col-grid" style="margin-top:18px;">
					<?php
					foreach ( $ingredients as $ing ) :
						$img_url = ! empty( $ing['image_file'] ) ? get_template_directory_uri() . '/assets/catalog/ingredients/' . $ing['image_file'] : '';
						$search  = strtolower( $ing['name'] . ' ' . $ing['type'] . ' ' . $ing['subcategory'] . ' ' . $ing['group'] );
						?>
						<article
							class="ids-product-card ing-card"
							data-group="<?php echo esc_attr( $ing['group_slug'] ); ?>"
							data-sub="<?php echo esc_attr( $ing['subcategory_slug'] ); ?>"
							data-search="<?php echo esc_attr( $search ); ?>"
						>
							<?php if ( $img_url ) : ?>
								<div class="ids-product-thumb">
									<img
										class="ids-card-packshot is-real-packshot"
										src="<?php echo esc_url( $img_url ); ?>"
										alt="<?php echo esc_attr( $ing['name'] ); ?>"
										width="360"
										height="310"
										loading="lazy"
										decoding="async"
									>
								</div>
							<?php endif; ?>
							<div class="ids-product-info">
								<span class="ids-cat-chip" style="align-self:flex-start;margin-bottom:6px;"><?php echo esc_html( $ing['subcategory'] ); ?></span>
								<h3 class="ids-product-title"><?php echo esc_html( $ing['name'] ); ?></h3>
								<p class="ids-product-ing">
									<strong>【<?php echo esc_html( $ing['group'] ); ?>】</strong>
									<?php echo esc_html( $ing['type'] ); ?>
								</p>
								<button
									type="button"
									class="ids-more-pill"
									style="cursor:pointer;background:#fff;"
									data-open-request
									data-request-type="Ingredient enquiry"
									data-request-product="<?php echo esc_attr( $ing['name'] ); ?>"
								>
									<?php esc_html_e( 'Request COA / Quote', 'domag-holland' ); ?>
								</button>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<div id="ing-empty-state" style="text-align:center;padding:42px 20px;border:1px dashed var(--ids-border);border-radius:10px;background:#fff;margin-top:18px;" hidden>
					<p style="margin:0 0 14px;font-size:16px;"><?php esc_html_e( 'No active ingredients or raw materials matched your filter.', 'domag-holland' ); ?></p>
					<button type="button" class="ids-pill-cta" id="ing-empty-reset"><?php esc_html_e( 'Show All 96 Ingredients', 'domag-holland' ); ?></button>
				</div>
			</div>

			<div class="dist-cta-band" style="margin-top:48px;">
				<div>
					<h3 style="margin:0 0 6px;font-size:21px;"><?php esc_html_e( 'Manufacturing & COA Dossiers from The Netherlands', 'domag-holland' ); ?></h3>
					<p style="margin:0;color:var(--ids-text-muted);"><?php esc_html_e( 'Need bulk packaging specifications, batch COA, or finished veterinary formulations? Contact our Amsterdam technical desk.', 'domag-holland' ); ?></p>
				</div>
				<div style="display:flex;flex-wrap:wrap;gap:12px;">
					<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Browse 81 Finished Products', 'domag-holland' ); ?></a>
					<button type="button" class="ids-btn-green-pill" data-open-request data-request-type="Ingredient enquiry"><?php esc_html_e( 'Request COA / Quote', 'domag-holland' ); ?></button>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
