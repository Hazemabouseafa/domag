<?php
/**
 * Distribution & Export Markets Page Template (/distribution/)
 * Standalone showcase matching Catalogue Page 5: "From the Netherlands to 25 destinations"
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$markets = domag_get_export_markets();
$origin  = $markets['origin'];
$regions = $markets['regions'];

$total_countries = 0;
foreach ( $regions as $reg ) {
	$total_countries += count( $reg['countries'] );
}
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title"><?php esc_html_e( 'DISTRIBUTION', 'domag-holland' ); ?></h1>
			<p class="subpage-hero-sub">
				<?php esc_html_e( 'From the Netherlands to 25 destinations across the Middle East, Asia, Africa and the Americas.', 'domag-holland' ); ?>
			</p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<span><?php esc_html_e( 'DISTRIBUTION', 'domag-holland' ); ?></span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<div class="section-header-split" style="margin-bottom:20px;">
				<div>
					<span class="ids-cat-chip" style="margin-bottom:8px;"><?php esc_html_e( 'Export markets', 'domag-holland' ); ?></span>
					<h2 class="section-heading" style="margin-bottom:8px;">
						<?php esc_html_e( 'From the Netherlands to', 'domag-holland' ); ?> <span class="text-blue">25 <?php esc_html_e( 'destinations', 'domag-holland' ); ?></span>
					</h2>
					<p class="section-sub-copy">
						<?php esc_html_e( 'DOMAG products are exported from our factory in the Netherlands to customers in the Middle East, Asia, Africa and the Americas.', 'domag-holland' ); ?>
					</p>
				</div>
				<button type="button" class="ids-pill-cta" data-open-request data-request-type="Distribution">
					<?php esc_html_e( 'Export Desk Enquiry', 'domag-holland' ); ?>
				</button>
			</div>

			<div class="dist-interactive-root" data-dist-root>
				<!-- Regional Tabs (Single Horizontal Row per modern-web-guidance tabs pattern) -->
				<div class="dist-tablist" role="tablist" aria-label="<?php esc_attr_e( 'Filter export map by region', 'domag-holland' ); ?>">
					<button type="button" class="dist-tab-btn" role="tab" id="dist-tab-all" data-dist-region="all" aria-selected="true">
						<?php echo esc_html( sprintf( __( 'All Destinations (%d)', 'domag-holland' ), $total_countries ) ); ?>
					</button>
					<?php foreach ( $regions as $reg ) : ?>
						<button type="button" class="dist-tab-btn" role="tab" id="dist-tab-<?php echo esc_attr( $reg['slug'] ); ?>" data-dist-region="<?php echo esc_attr( $reg['slug'] ); ?>" aria-selected="false">
							<span class="dist-color-dot" style="background-color:<?php echo esc_attr( $reg['color'] ); ?>;" aria-hidden="true"></span>
							<?php echo esc_html( sprintf( '%s (%d)', $reg['name'], count( $reg['countries'] ) ) ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<!-- Interactive Map Canvas + Active Market Details Card -->
				<div class="dist-map-card">
					<div class="dist-map-stage">
						<img
							src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/domag-export-map.png' ); ?>"
							alt="<?php esc_attr_e( 'World distribution map showing DOMAG exports from the Netherlands to 25 countries across Middle East, Asia, Caucasus, Africa and the Americas', 'domag-holland' ); ?>"
							class="dist-map-img"
							width="1722"
							height="1110"
						>

						<!-- Netherlands Origin Hub Marker -->
						<div
							class="dist-origin-pin"
							style="left:<?php echo esc_attr( $origin['x'] ); ?>%;top:<?php echo esc_attr( $origin['y'] ); ?>%;"
							title="<?php esc_attr_e( 'DOMAG factory — The Netherlands', 'domag-holland' ); ?>"
						>
							<span class="dist-origin-pulse" aria-hidden="true"></span>
						</div>

						<!-- 25 Country Pins Overlaid in Exact Catalogue Map Positions -->
						<?php foreach ( $regions as $reg ) : ?>
							<?php foreach ( $reg['countries'] as $c ) : ?>
								<button
									type="button"
									class="dist-pin"
									data-country-pin="<?php echo esc_attr( $c['slug'] ); ?>"
									data-region="<?php echo esc_attr( $reg['slug'] ); ?>"
									data-country-name="<?php echo esc_attr( $c['name'] ); ?>"
									data-region-name="<?php echo esc_attr( $reg['name'] ); ?>"
									data-region-color="<?php echo esc_attr( $reg['color'] ); ?>"
									aria-label="<?php echo esc_attr( sprintf( '%s — %s', $c['name'], $reg['name'] ) ); ?>"
									aria-pressed="false"
									style="left:<?php echo esc_attr( $c['x'] ); ?>%;top:<?php echo esc_attr( $c['y'] ); ?>%;--pin-color:<?php echo esc_attr( $reg['color'] ); ?>;"
								>
									<span class="dist-pin-core" aria-hidden="true"></span>
									<span class="dist-pin-label"><?php echo esc_html( $c['name'] ); ?></span>
								</button>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</div>

					<div class="dist-map-footer">
						<div class="dist-spotlight" id="dist-spotlight" role="status" aria-live="polite">
							<span class="dist-spotlight-badge" id="dist-spotlight-badge">DOMAG factory · The Netherlands</span>
							<strong id="dist-spotlight-title"><?php esc_html_e( 'Click any country pin on the map or list below to inspect market route', 'domag-holland' ); ?></strong>
						</div>
						<p class="dist-map-disclaimer">
							<?php esc_html_e( 'Schematic map. Borders shown do not express a position on any territory.', 'domag-holland' ); ?>
						</p>
					</div>
				</div>

				<!-- 4 Regional Country Columns Matching Catalogue Page 5 -->
				<div class="dist-regions-4col">
					<?php foreach ( $regions as $reg ) : ?>
						<section
							class="dist-region-card"
							data-region-card="<?php echo esc_attr( $reg['slug'] ); ?>"
							style="--reg-accent:<?php echo esc_attr( $reg['color'] ); ?>;"
							aria-labelledby="reg-heading-<?php echo esc_attr( $reg['slug'] ); ?>"
						>
							<div class="dist-region-head">
								<h3 id="reg-heading-<?php echo esc_attr( $reg['slug'] ); ?>" class="dist-region-title">
									<?php echo esc_html( $reg['name'] ); ?>
								</h3>
								<span class="dist-region-count"><?php echo esc_html( count( $reg['countries'] ) ); ?></span>
							</div>

							<ul class="dist-country-list">
								<?php foreach ( $reg['countries'] as $c ) : ?>
									<li>
										<button
											type="button"
											class="dist-country-btn"
											data-country-item="<?php echo esc_attr( $c['slug'] ); ?>"
											data-region="<?php echo esc_attr( $reg['slug'] ); ?>"
											aria-pressed="false"
										>
											<span class="dist-country-dot" aria-hidden="true"></span>
											<span><?php echo esc_html( $c['name'] ); ?></span>
										</button>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="dist-cta-band" style="margin-top:40px;">
				<div>
					<h3 style="margin:0 0 6px;font-size:21px;"><?php esc_html_e( 'Distributor & Registration Support Across 25 Countries', 'domag-holland' ); ?></h3>
					<p style="margin:0;color:var(--ids-text-muted);"><?php esc_html_e( 'Request country-specific regulatory dossiers, Certificate of Analysis (COA), and veterinary export quotations from our Amsterdam office.', 'domag-holland' ); ?></p>
				</div>
				<button type="button" id="dist-request-btn" class="ids-btn-green-pill" data-open-request data-request-type="Distribution">
					<?php esc_html_e( 'Request Export Dossiers', 'domag-holland' ); ?>
				</button>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
