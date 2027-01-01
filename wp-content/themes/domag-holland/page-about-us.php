<?php
/**
 * About Us Page Template (/about-us/) — Matching IDESEN ABOUT-US page
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title">ABOUT US</h1>
			<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'hero_eyebrow' ) ); ?></p>
			<div class="subpage-hero-pills">
				<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/certificates/' ) ); ?>"><?php esc_html_e( 'Quality & Certificates', 'domag-holland' ); ?></a>
				<a class="ids-btn-green-pill" href="<?php echo esc_url( home_url( '/distribution/' ) ); ?>"><?php esc_html_e( 'Distribution · 25 Countries', 'domag-holland' ); ?></a>
			</div>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<span>ABOUT US</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<div class="about-grid" style="margin-bottom:52px;">
				<div>
					<h2 class="section-heading">ABOUT US - <span class="text-blue">DOMAG</span></h2>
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
						<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Explore Products (81)', 'domag-holland' ); ?></a>
						<a class="ids-btn-green-pill" href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php esc_html_e( 'Active Ingredients (96)', 'domag-holland' ); ?></a>
						<a class="ids-btn-outline-blue" href="<?php echo esc_url( home_url( '/distribution/' ) ); ?>"><?php esc_html_e( '25 Export Destinations', 'domag-holland' ); ?></a>
					</div>
				</div>
			</div>

			<!-- Catalogue Page 2: Veterinary medicines from the Netherlands since 1993 -->
			<?php
			$factory_ext = get_template_directory_uri() . '/assets/images/domag-factory-exterior.jpg';
			$factory_air = get_template_directory_uri() . '/assets/images/domag-factory-aerial.jpg';
			?>
			<div class="about-p2-showcase">
				<div class="about-p2-photos">
					<figure class="about-factory-fig">
						<img src="<?php echo esc_url( $factory_ext ); ?>" alt="<?php esc_attr_e( 'DOMAG factory exterior in the Netherlands', 'domag-holland' ); ?>" width="1640" height="1240" loading="lazy">
						<figcaption><?php esc_html_e( 'DOMAG factory — The Netherlands (Signage digitally added)', 'domag-holland' ); ?></figcaption>
					</figure>
					<figure class="about-factory-fig">
						<img src="<?php echo esc_url( $factory_air ); ?>" alt="<?php esc_attr_e( 'DOMAG manufacturing facility aerial view', 'domag-holland' ); ?>" width="1370" height="1090" loading="lazy">
						<figcaption><?php esc_html_e( 'DOMAG factory aerial view — Manufacturing since 1993', 'domag-holland' ); ?></figcaption>
					</figure>
				</div>

				<div class="about-p2-copy">
					<h2 class="section-heading" style="margin-bottom:10px;"><?php esc_html_e( 'Veterinary medicines from the Netherlands since 1993', 'domag-holland' ); ?></h2>
					<p class="section-sub-copy" style="max-width:780px;margin-bottom:26px;">
						<?php esc_html_e( 'The DOMAG factory has operated in the Netherlands since 1993. It is an important producer of high-quality veterinary medicines and feed additives, serving every part of the livestock sector.', 'domag-holland' ); ?>
					</p>

					<div class="about-p2-pillars-grid">
						<div class="about-p2-pillar">
							<h3><?php esc_html_e( 'People and expertise', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'Skilled teams with long experience. We regularly bring in experts from the pharmaceutical industry.', 'domag-holland' ); ?></p>
						</div>
						<div class="about-p2-pillar">
							<h3><?php esc_html_e( 'Advanced production lines', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'Several lines with advanced machinery, upgraded continuously to raise output and quality.', 'domag-holland' ); ?></p>
						</div>
						<div class="about-p2-pillar">
							<h3><?php esc_html_e( 'European raw materials', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'The factory relies on the best European raw materials.', 'domag-holland' ); ?></p>
						</div>
						<div class="about-p2-pillar">
							<h3><?php esc_html_e( 'Certified experience', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'The factory holds a range of certificates in its field.', 'domag-holland' ); ?></p>
						</div>
					</div>
				</div>
			</div>

			<h2 class="section-heading" style="text-align:center;"><?php esc_html_e( 'Capability & Facility Display', 'domag-holland' ); ?></h2>
			<div class="blog-carousel" style="margin-top:24px;">
				<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px;">
					<div class="news-article-card">
						<img src="<?php echo esc_url( domag_get_option( 'hero_image_url' ) ); ?>" alt="Analytical Quality Lab" class="news-card-img" loading="lazy">
						<div class="news-card-body">
							<h3><?php esc_html_e( 'Amsterdam Regulatory & QA Desk', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'Batch COA verification, registration dossier coordination, and pharmacovigilance from Rokin 99, Amsterdam.', 'domag-holland' ); ?></p>
						</div>
					</div>
					<div class="news-article-card">
						<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="Manufacturing Campus" class="news-card-img" loading="lazy">
						<div class="news-card-body">
							<h3><?php esc_html_e( 'EU-GMP Production Lines', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'Dedicated lines for sterile injectables, oral concentrates, water-soluble powders, and vitamin-mineral blends.', 'domag-holland' ); ?></p>
						</div>
					</div>
					<div class="news-article-card">
						<img src="<?php echo esc_url( domag_get_option( 'hero_slide2_image_url' ) ); ?>" alt="Veterinary Herd Field Team" class="news-card-img" loading="lazy">
						<div class="news-card-body">
							<h3><?php esc_html_e( 'Veterinary Field & Partner Support', 'domag-holland' ); ?></h3>
							<p><?php esc_html_e( 'Dedicated veterinary technical support, batch traceability, and export partner coordination from our Amsterdam headquarters.', 'domag-holland' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
