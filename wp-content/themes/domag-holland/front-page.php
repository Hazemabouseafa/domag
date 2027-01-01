<?php
/**
 * Homepage Template — DOMAG Holland B.V. (IDESEN-inspired Industrial Veterinary Layout)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hot_products = domag_query_products(
	array(
		'featured' => true,
		'per_page' => 8,
	)
);
if ( empty( $hot_products ) ) {
	$hot_products = domag_query_products( array( 'per_page' => 8 ) );
}

$certs = get_posts(
	array(
		'post_type'      => 'domag_certificate',
		'post_status'    => 'publish',
		'posts_per_page' => 10,
		'orderby'        => 'date',
		'order'          => 'ASC',
	)
);

$blog_posts = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>

<main id="main-content" tabindex="-1">
	<!-- 1. Hero Carousel -->
	<section class="domag-carousel hero-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured DOMAG Highlights', 'domag-holland' ); ?>">
		<div class="carousel-controls">
			<button type="button" class="carousel-btn" data-direction="previous" aria-label="<?php esc_attr_e( 'Previous slide', 'domag-holland' ); ?>">
				<?php echo domag_get_icon_svg( 'chevron-left' ); ?>
			</button>
			<button type="button" class="carousel-btn" data-direction="next" aria-label="<?php esc_attr_e( 'Next slide', 'domag-holland' ); ?>">
				<?php echo domag_get_icon_svg( 'chevron-right' ); ?>
			</button>
		</div>

		<div class="carousel-track" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Hero slides', 'domag-holland' ); ?>">
			<div class="hero-slide" role="group" aria-roledescription="slide" aria-label="1 of 2" data-marker-name="<?php esc_attr_e( 'Go to slide 1', 'domag-holland' ); ?>">
				<img src="<?php echo esc_url( domag_get_option( 'hero_image_url' ) ); ?>" alt="<?php esc_attr_e( 'Veterinary laboratory quality control scientist', 'domag-holland' ); ?>" class="hero-slide-img" width="1408" height="768" fetchpriority="high">
				<div class="hero-slide-scrim" aria-hidden="true"></div>
				<div class="ids-container hero-slide-content">
					<p class="hero-eyebrow"><?php echo esc_html( domag_get_option( 'hero_eyebrow' ) ); ?></p>
					<h1 class="hero-headline"><?php echo esc_html( domag_get_option( 'hero_title' ) ); ?></h1>
					<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Explore Products', 'domag-holland' ); ?></a>
				</div>
			</div>

			<div class="hero-slide" role="group" aria-roledescription="slide" aria-label="2 of 2" data-marker-name="<?php esc_attr_e( 'Go to slide 2', 'domag-holland' ); ?>">
				<img src="<?php echo esc_url( domag_get_option( 'hero_slide2_image_url' ) ); ?>" alt="<?php esc_attr_e( 'DOMAG veterinarian in dairy barn', 'domag-holland' ); ?>" class="hero-slide-img" width="1408" height="768">
				<div class="hero-slide-scrim" aria-hidden="true"></div>
				<div class="ids-container hero-slide-content">
					<p class="hero-eyebrow"><?php echo esc_html( domag_get_option( 'hero_slide2_eyebrow' ) ); ?></p>
					<h2 class="hero-headline"><?php echo esc_html( domag_get_option( 'hero_slide2_title' ) ); ?></h2>
					<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About DOMAG', 'domag-holland' ); ?></a>
				</div>
			</div>
		</div>

		<p class="visually-hidden" role="status" aria-live="polite"></p>
		<nav class="carousel-markers" aria-label="<?php esc_attr_e( 'Choose a hero slide', 'domag-holland' ); ?>"></nav>
	</section>

	<!-- 2. Overlapping Rounded-Top About Us & 4 Stat Counters -->
	<section class="about-overlap-section" aria-labelledby="about-home-heading">
		<div class="ids-container">
			<div class="about-top-bars" aria-hidden="true"><span></span><span></span></div>

			<div class="about-grid">
				<div>
					<h2 id="about-home-heading" class="section-heading">ABOUT US - <span class="text-blue">DOMAG</span></h2>
					<div class="stats-2x2">
						<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
							<div class="stat-card">
								<div class="stat-big-num">
									<span><?php echo esc_html( domag_get_option( "stat_{$i}_num" ) ); ?></span>
									<?php if ( domag_get_option( "stat_{$i}_plus" ) ) : ?>
										<span class="stat-plus"><?php echo esc_html( domag_get_option( "stat_{$i}_plus" ) ); ?></span>
									<?php endif; ?>
								</div>
								<p class="stat-desc"><?php echo esc_html( domag_get_option( "stat_{$i}_label" ) ); ?></p>
							</div>
						<?php endfor; ?>
					</div>
				</div>

				<div class="about-copy">
					<p><?php echo esc_html( domag_get_option( 'about_p1' ) ); ?></p>
					<p><?php echo esc_html( domag_get_option( 'about_p2' ) ); ?></p>
					<div style="display:flex;flex-wrap:wrap;gap:12px;">
						<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'Learn More', 'domag-holland' ); ?></a>
						<a class="ids-btn-outline-blue" href="<?php echo esc_url( home_url( '/distribution/' ) ); ?>"><?php esc_html_e( '25 Export Destinations', 'domag-holland' ); ?></a>
					</div>
				</div>
			</div>

			<div class="about-p2-strip" aria-label="<?php esc_attr_e( 'Factory capabilities since 1993', 'domag-holland' ); ?>">
				<div class="about-p2-mini">
					<h3><?php esc_html_e( 'People and expertise', 'domag-holland' ); ?></h3>
					<p><?php esc_html_e( 'Skilled teams with long experience. We regularly bring in experts from the pharmaceutical industry.', 'domag-holland' ); ?></p>
				</div>
				<div class="about-p2-mini">
					<h3><?php esc_html_e( 'Advanced production lines', 'domag-holland' ); ?></h3>
					<p><?php esc_html_e( 'Several lines with advanced machinery, upgraded continuously to raise output and quality.', 'domag-holland' ); ?></p>
				</div>
				<div class="about-p2-mini">
					<h3><?php esc_html_e( 'European raw materials', 'domag-holland' ); ?></h3>
					<p><?php esc_html_e( 'The factory relies on the best European raw materials.', 'domag-holland' ); ?></p>
				</div>
				<div class="about-p2-mini">
					<h3><?php esc_html_e( 'Certified experience', 'domag-holland' ); ?></h3>
					<p><?php esc_html_e( 'The factory holds a range of certificates in its field.', 'domag-holland' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. 3-Pillar Campus Banner -->
	<section class="campus-banner-section" aria-labelledby="campus-banner-heading">
		<div class="ids-container">
			<div class="campus-banner-box">
				<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="campus-banner-bg" loading="lazy">
				<div class="campus-banner-overlay" aria-hidden="true"></div>

				<div class="campus-banner-inner">
					<h2 id="campus-banner-heading" class="campus-banner-title"><?php echo esc_html( domag_get_option( 'pillar_banner_title' ) ); ?></h2>
					<div class="pillars-3col">
						<div class="pillar-item">
							<div class="pillar-icon-badge" aria-hidden="true"><?php echo domag_get_icon_svg( 'trophy' ); ?></div>
							<h3><?php echo esc_html( domag_get_option( 'pillar_1_title' ) ); ?></h3>
							<p><?php echo esc_html( domag_get_option( 'pillar_1_desc' ) ); ?></p>
						</div>
						<div class="pillar-item">
							<div class="pillar-icon-badge" aria-hidden="true"><?php echo domag_get_icon_svg( 'flask' ); ?></div>
							<h3><?php echo esc_html( domag_get_option( 'pillar_2_title' ) ); ?></h3>
							<p><?php echo esc_html( domag_get_option( 'pillar_2_desc' ) ); ?></p>
						</div>
						<div class="pillar-item">
							<div class="pillar-icon-badge" aria-hidden="true"><?php echo domag_get_icon_svg( 'shield-check' ); ?></div>
							<h3><?php echo esc_html( domag_get_option( 'pillar_3_title' ) ); ?></h3>
							<p><?php echo esc_html( domag_get_option( 'pillar_3_desc' ) ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. DOMAG Health Business Zone - Hot Products Carousel -->
	<section class="hot-products-section" aria-labelledby="hot-products-heading">
		<div class="ids-container">
			<div class="section-header-split">
				<div>
					<h2 id="hot-products-heading" class="section-heading"><span class="text-blue">DOMAG</span> Health Business Zone - Hot Products</h2>
					<p class="section-sub-copy"><?php echo esc_html( domag_get_option( 'hero_subtitle' ) ); ?></p>
				</div>
				<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'ALL PRODUCTS', 'domag-holland' ); ?></a>
			</div>

			<div class="domag-carousel products-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Hot Products', 'domag-holland' ); ?>">
				<div class="carousel-controls">
					<button type="button" class="carousel-btn carousel-btn-light" data-direction="previous" aria-label="<?php esc_attr_e( 'Previous products', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'chevron-left' ); ?>
					</button>
					<button type="button" class="carousel-btn carousel-btn-light" data-direction="next" aria-label="<?php esc_attr_e( 'Next products', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'chevron-right' ); ?>
					</button>
				</div>

				<div class="carousel-track" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Featured veterinary formulations', 'domag-holland' ); ?>">
					<?php $total_hot = count( $hot_products ); foreach ( $hot_products as $idx => $item ) : ?>
						<div class="carousel-slide-item" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d of %d', $idx + 1, $total_hot ) ); ?>" data-marker-name="<?php echo esc_attr( $item['title'] ); ?>">
							<?php domag_render_product_card( $item ); ?>
						</div>
					<?php endforeach; ?>
				</div>

				<p class="visually-hidden" role="status" aria-live="polite"></p>
				<nav class="carousel-markers" aria-label="<?php esc_attr_e( 'Choose featured product', 'domag-holland' ); ?>"></nav>
			</div>
		</div>
	</section>

	<!-- 5. Strong Production & R&D Strength (3-Panel Gallery) -->
	<section class="rd-strength-section" aria-labelledby="rd-strength-heading">
		<div class="ids-container" style="margin-bottom:26px;">
			<h2 id="rd-strength-heading" class="section-heading">Strong Production and R&amp;D Strength</h2>
			<p class="section-sub-copy"><?php esc_html_e( 'Multiple GMP veterinary dosage lines, pharmaceutical active ingredients, and regulatory coordination across European and Middle East markets.', 'domag-holland' ); ?></p>
		</div>

		<div class="rd-3panels">
			<img src="<?php echo esc_url( domag_get_option( 'hero_image_url' ) ); ?>" alt="" class="rd-bg-photo" loading="lazy">
			<a class="rd-panel" href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>">
				<span class="rd-panel-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'microscope' ); ?></span>
				<h3><?php esc_html_e( 'Laboratory & APIs', 'domag-holland' ); ?></h3>
				<p><?php echo esc_html( domag_get_option( 'ingredient_list' ) ); ?></p>
			</a>
			<a class="rd-panel" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
				<span class="rd-panel-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'factory' ); ?></span>
				<h3><?php esc_html_e( 'Production Lines', 'domag-holland' ); ?></h3>
				<p><?php esc_html_e( 'Injectables, oral concentrates, water-soluble powders & nutrition.', 'domag-holland' ); ?></p>
			</a>
			<a class="rd-panel" href="<?php echo esc_url( home_url( '/distribution/' ) ); ?>">
				<span class="rd-panel-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'globe' ); ?></span>
				<h3><?php esc_html_e( '25 Global Export Destinations', 'domag-holland' ); ?></h3>
				<p><?php esc_html_e( 'Supplied from our Netherlands factory to the Middle East, Asia, Africa & the Americas.', 'domag-holland' ); ?></p>
			</a>
		</div>
	</section>

	<!-- 6. Certification Carousel -->
	<section class="certification-section" aria-labelledby="cert-heading">
		<div class="ids-container">
			<h2 id="cert-heading" class="section-heading"><?php esc_html_e( 'Certification', 'domag-holland' ); ?></h2>

			<div class="domag-carousel cert-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Quality and Agency Certificates', 'domag-holland' ); ?>">
				<div class="carousel-controls">
					<button type="button" class="carousel-btn carousel-btn-light" data-direction="previous" aria-label="<?php esc_attr_e( 'Previous certificate', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'chevron-left' ); ?>
					</button>
					<button type="button" class="carousel-btn carousel-btn-light" data-direction="next" aria-label="<?php esc_attr_e( 'Next certificate', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'chevron-right' ); ?>
					</button>
				</div>

				<div class="carousel-track" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Certificates list', 'domag-holland' ); ?>">
					<?php $total_certs = count( $certs ); foreach ( $certs as $idx => $cert_post ) : ?>
						<div class="cert-slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d of %d', $idx + 1, $total_certs ) ); ?>" data-marker-name="<?php echo esc_attr( get_the_title( $cert_post ) ); ?>">
							<?php domag_render_certificate_card( $cert_post, 'cert' ); ?>
						</div>
					<?php endforeach; ?>
				</div>

				<p class="visually-hidden" role="status" aria-live="polite"></p>
				<nav class="carousel-markers" aria-label="<?php esc_attr_e( 'Choose certificate', 'domag-holland' ); ?>"></nav>
			</div>
		</div>
	</section>

	<!-- 7. Latest From The Blog -->
	<section class="blog-section" aria-labelledby="blog-home-heading">
		<div class="ids-container">
			<div class="section-header-split">
				<div>
					<h2 id="blog-home-heading" class="section-heading">LATEST FROM THE BLOG</h2>
					<p class="section-sub-copy"><?php esc_html_e( 'Technical briefs, veterinary product announcements, and regional distribution updates from DOMAG Amsterdam.', 'domag-holland' ); ?></p>
				</div>
				<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php esc_html_e( 'LEARN MORE', 'domag-holland' ); ?></a>
			</div>

			<div class="domag-carousel blog-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Latest News Articles', 'domag-holland' ); ?>">
				<div class="carousel-controls">
					<button type="button" class="carousel-btn carousel-btn-light" data-direction="previous" aria-label="<?php esc_attr_e( 'Previous articles', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'chevron-left' ); ?>
					</button>
					<button type="button" class="carousel-btn carousel-btn-light" data-direction="next" aria-label="<?php esc_attr_e( 'Next articles', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'chevron-right' ); ?>
					</button>
				</div>

				<div class="carousel-track" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Recent articles', 'domag-holland' ); ?>">
					<?php $total_blog = count( $blog_posts ); foreach ( $blog_posts as $idx => $post_obj ) : ?>
						<article class="blog-card" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d of %d', $idx + 1, $total_blog ) ); ?>" data-marker-name="<?php echo esc_attr( get_the_title( $post_obj ) ); ?>">
							<a class="blog-arrow-badge" href="<?php echo esc_url( get_permalink( $post_obj ) ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Read: %s', get_the_title( $post_obj ) ) ); ?>">
								<?php echo domag_get_icon_svg( 'chevron-right' ); ?>
							</a>
							<h3 class="blog-card-title">
								<a href="<?php echo esc_url( get_permalink( $post_obj ) ); ?>"><?php echo esc_html( get_the_title( $post_obj ) ); ?></a>
							</h3>
							<div class="blog-card-divider" aria-hidden="true"></div>
							<p class="blog-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_obj ), 24 ) ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>

				<p class="visually-hidden" role="status" aria-live="polite"></p>
				<nav class="carousel-markers" aria-label="<?php esc_attr_e( 'Choose article', 'domag-holland' ); ?>"></nav>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
