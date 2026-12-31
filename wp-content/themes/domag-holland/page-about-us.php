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
				<a class="ids-btn-green-pill" href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php esc_html_e( 'Active Ingredients', 'domag-holland' ); ?></a>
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
						<a class="ids-pill-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Explore Products', 'domag-holland' ); ?></a>
						<a class="ids-btn-green-pill" href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php esc_html_e( 'Active Ingredients', 'domag-holland' ); ?></a>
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
