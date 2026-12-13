<?php
/**
 * Homepage Template — Exact Visual Match for DOMAG Holland B.V.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$strings    = domag_ui_strings();
$categories = domag_get_ordered_categories();

// Stats computation (respecting admin Customizer/Settings auto or manual override)
$records_num = domag_get_option( 'stat_records_num' );
if ( '1' === domag_get_option( 'stat_records_auto' ) ) {
	$counts      = wp_count_posts( 'domag_product' );
	$records_num = isset( $counts->publish ) ? (string) $counts->publish : $records_num;
}

$categories_num = domag_get_option( 'stat_categories_num' );
if ( '1' === domag_get_option( 'stat_categories_auto' ) && ! empty( $categories ) ) {
	$categories_num = (string) count( $categories );
}

// Initial 3 featured products for homepage showcase (fallback to latest 3 if none flagged featured)
$featured_items = domag_query_products(
	array(
		'featured' => true,
		'per_page' => 3,
	)
);
if ( empty( $featured_items ) ) {
	$featured_items = domag_query_products( array( 'per_page' => 3 ) );
}

// Two-line visual breaks matching the screenshot layout cleanly
$multiline_labels = array(
	'injectable-antibiotics' => "Injectable\nantibiotics",
	'anti-inflammatory'      => "Anti-\ninflammatory",
	'antiparasitics'         => 'Antiparasitics',
	'oral-solutions'         => "Oral\nsolutions",
	'water-soluble-powders'  => "Water-soluble\npowders",
	'vitamins-supplements'   => "Vitamins &\nsupplements",
);
?>

<main id="main-content" tabindex="-1">
	<!-- 1. Hero Section -->
	<section class="hero-section" aria-labelledby="hero-heading">
		<div class="hero-media">
			<img
				src="<?php echo esc_url( domag_get_option( 'hero_image_url' ) ); ?>"
				alt="<?php esc_attr_e( 'DOMAG veterinarian inspecting dairy cows in a modern Dutch barn', 'domag-holland' ); ?>"
				width="1408"
				height="768"
				fetchpriority="high"
			>
		</div>

		<div class="domag-container hero-content-wrap">
			<div class="hero-copy">
				<div class="hero-eyebrow">
					<span class="hero-eyebrow-dash" aria-hidden="true"></span>
					<span><?php echo esc_html( domag_get_option( 'hero_eyebrow' ) ); ?></span>
				</div>

				<h1 id="hero-heading" class="hero-title">
					<?php echo nl2br( esc_html( domag_get_option( 'hero_title' ) ) ); ?>
				</h1>

				<p class="hero-subtitle">
					<?php echo esc_html( domag_get_option( 'hero_subtitle' ) ); ?>
				</p>

				<div class="hero-actions">
					<a href="#catalogue" id="explore-catalogue-btn" class="btn-primary">
						<span><?php echo esc_html( domag_get_option( 'hero_cta_primary' ) ); ?></span>
						<?php echo domag_get_icon_svg( 'arrow-right' ); ?>
					</a>

					<button type="button" class="btn-link-arrow" data-open-request data-request-type="Ingredient enquiry">
						<span><?php echo esc_html( domag_get_option( 'hero_cta_secondary' ) ); ?></span>
						<?php echo domag_get_icon_svg( 'arrow-right' ); ?>
					</button>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. Stats & 6 Product Categories Strip -->
	<section class="stats-categories-band" aria-label="<?php esc_attr_e( 'Catalogue overview and product categories', 'domag-holland' ); ?>">
		<div class="domag-container stats-categories-grid">
			<div class="stats-block">
				<div class="stats-numbers-row">
					<div class="stat-item">
						<span class="stat-value"><?php echo esc_html( $records_num ); ?></span>
						<span class="stat-label"><?php echo nl2br( esc_html( domag_get_option( 'stat_records_label' ) ) ); ?></span>
					</div>
					<div class="stat-item">
						<span class="stat-value"><?php echo esc_html( $categories_num ); ?></span>
						<span class="stat-label"><?php echo nl2br( esc_html( domag_get_option( 'stat_categories_label' ) ) ); ?></span>
					</div>
				</div>
				<p class="stats-footnote"><?php echo esc_html( domag_get_option( 'stats_footnote' ) ); ?></p>
			</div>

			<div class="category-strip">
				<?php foreach ( $categories as $cat ) :
					$icon_key = get_term_meta( $cat->term_id, 'domag_icon_key', true ) ?: $cat->slug;
					$label    = $multiline_labels[ $cat->slug ] ?? $cat->name;
					?>
					<button
						type="button"
						class="category-tile"
						data-category-slug="<?php echo esc_attr( $cat->slug ); ?>"
						aria-pressed="false"
					>
						<span class="category-tile-icon">
							<?php echo domag_get_icon_svg( $icon_key ); ?>
						</span>
						<span class="category-tile-name"><?php echo nl2br( esc_html( $label ) ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 3. Find a Product Search Bar & 3-Card Product Grid -->
	<section id="catalogue" class="catalogue-section">
		<div class="domag-container">
			<search>
				<form id="domag-search-form" class="search-bar-row" action="<?php echo esc_url( home_url( '/products/' ) ); ?>" method="GET">
					<h2 class="search-heading"><?php echo esc_html( $strings['find_product'] ); ?></h2>

					<div class="search-input-wrap">
						<label for="domag-search-input" class="visually-hidden"><?php echo esc_html( $strings['search_placeholder'] ); ?></label>
						<span class="search-input-icon" aria-hidden="true">
							<?php echo domag_get_icon_svg( 'search' ); ?>
						</span>
						<input
							type="search"
							id="domag-search-input"
							name="q"
							class="search-input"
							placeholder="<?php echo esc_attr( $strings['search_placeholder'] ); ?>"
							autocorrect="off"
							autocapitalize="none"
							spellcheck="false"
						>
					</div>

					<div class="category-select-wrap">
						<label for="domag-category-select" class="visually-hidden"><?php echo esc_html( $strings['all_categories'] ); ?></label>
						<select id="domag-category-select" name="cat" class="category-select">
							<option value=""><?php echo esc_html( $strings['all_categories'] ); ?></option>
							<?php foreach ( $categories as $cat ) : ?>
								<option value="<?php echo esc_attr( $cat->slug ); ?>"><?php echo esc_html( wp_specialchars_decode( $cat->name, ENT_QUOTES ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<button type="submit" class="btn-primary btn-search">
						<?php echo esc_html( $strings['search_btn'] ); ?>
					</button>
				</form>
			</search>

			<div id="catalogue-status-bar" class="catalogue-status-bar" hidden>
				<span id="catalogue-status-text"></span>
				<div style="display:flex;gap:10px;align-items:center;">
					<button type="button" id="catalogue-reset-btn" class="btn-reset-filter"><?php echo esc_html( $strings['reset_filter'] ); ?></button>
					<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" style="font-weight:600;color:var(--domag-cobalt);"><?php echo esc_html( $strings['view_all_catalogue'] ); ?> →</a>
				</div>
			</div>

			<div id="domag-products-grid" class="products-grid" data-home-live="1">
				<?php foreach ( $featured_items as $item ) : ?>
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
						<span class="product-card-arrow" aria-hidden="true">
							<?php echo domag_get_icon_svg( 'arrow-right' ); ?>
						</span>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 4. Bottom 2 Feature Banner Cards -->
	<section class="feature-banners-section" aria-label="<?php esc_attr_e( 'Enquiries and regional distribution', 'domag-holland' ); ?>">
		<div class="domag-container feature-banners-grid">
			<a href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>" class="feature-banner-card" data-open-request data-request-type="Ingredient enquiry">
				<div class="feature-icon-box" aria-hidden="true">
					<?php echo domag_get_icon_svg( 'flask' ); ?>
				</div>
				<div>
					<h2 class="feature-banner-title"><?php echo esc_html( domag_get_option( 'ingredient_title' ) ); ?></h2>
					<p class="feature-banner-text"><?php echo esc_html( domag_get_option( 'ingredient_list' ) ); ?></p>
				</div>
			</a>

			<a href="<?php echo esc_url( home_url( '/saudi-arabia/' ) ); ?>" class="feature-banner-card">
				<div class="feature-icon-box" aria-hidden="true">
					<?php echo domag_get_icon_svg( 'handshake' ); ?>
				</div>
				<div>
					<h2 class="feature-banner-title"><?php echo esc_html( domag_get_option( 'sa_title' ) ); ?></h2>
					<p class="feature-banner-text"><?php echo esc_html( domag_get_option( 'sa_partner' ) ); ?></p>
					<p class="feature-banner-sub"><?php echo esc_html( domag_get_option( 'sa_period' ) ); ?></p>
				</div>
			</a>
		</div>
	</section>
</main>

<?php
get_footer();
