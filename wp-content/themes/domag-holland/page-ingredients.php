<?php
/**
 * Active Ingredients Page Template (/ingredients/)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ingredients = array(
	array( 'name' => 'Florfenicol', 'spec' => 'Ph. Eur. / Veterinary Injectable & Oral Grade', 'desc' => 'Broad-spectrum synthetic phenicol API for bovine and poultry respiratory formulations.' ),
	array( 'name' => 'Ivermectin', 'spec' => 'EP / USP Endectocide Grade', 'desc' => 'Macrocyclic lactone active ingredient for sterile injectable and pour-on antiparasitic solutions.' ),
	array( 'name' => 'Vitamin E (dl-α-Tocopheryl Acetate)', 'spec' => 'Feed & Liquid Supplement Grade', 'desc' => 'High-purity antioxidant vitamin supporting livestock fertility, immunity, and heat-stress recovery.' ),
	array( 'name' => 'DL-Methionine', 'spec' => '99% Feed & Nutritional Grade', 'desc' => 'Essential sulfur amino acid optimizing poultry growth performance and dairy milk protein yield.' ),
	array( 'name' => 'Amoxicillin Trihydrate', 'spec' => 'Micronized Sterile Suspension Grade', 'desc' => 'Bactericidal beta-lactam API for long-acting injectable and water-soluble formulations.' ),
	array( 'name' => 'Tilmicosin Phosphate', 'spec' => 'Oral Concentrate & Premix Grade', 'desc' => 'Targeted macrolide respiratory antimicrobial for poultry and pre-ruminant calves.' ),
);
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'hero_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title"><?php esc_html_e( 'ACTIVE INGREDIENTS', 'domag-holland' ); ?></h1>
			<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'ingredient_list' ) ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">ABOUT US</a>
		<span aria-hidden="true">&gt;</span>
		<span>Ingredients</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container content-with-sidebar">
			<div>
				<h2 class="section-heading"><span class="text-blue">DOMAG</span> Veterinary APIs &amp; Raw Materials</h2>
				<p style="margin-bottom:28px;color:var(--ids-text-muted);"><?php esc_html_e( 'Our Amsterdam technical desk coordinates pharmaceutical-grade veterinary active ingredients and premix nutrients with full Certificate of Analysis (COA) and regulatory compliance documentation.', 'domag-holland' ); ?></p>

				<div class="news-2col-grid">
					<?php foreach ( $ingredients as $ing ) : ?>
						<article class="blog-card" style="padding:24px;">
							<span class="ids-cat-chip" style="align-self:flex-start;"><?php echo esc_html( $ing['spec'] ); ?></span>
							<h3 class="blog-card-title"><?php echo esc_html( $ing['name'] ); ?></h3>
							<div class="blog-card-divider" aria-hidden="true"></div>
							<p class="blog-card-excerpt"><?php echo esc_html( $ing['desc'] ); ?></p>
							<button type="button" class="ids-more-pill" style="align-self:flex-start;margin-top:8px;cursor:pointer;background:#fff;" data-open-request data-request-type="Ingredient enquiry" data-request-product="<?php echo esc_attr( $ing['name'] ); ?>">
								<?php esc_html_e( 'Request COA / Quote', 'domag-holland' ); ?>
							</button>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<?php domag_render_sidebar(); ?>
		</div>
	</section>
</main>

<?php
get_footer();
