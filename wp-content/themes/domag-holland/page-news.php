<?php
/**
 * News Listing Page Template (/news/) — Matching IDESEN /News 2-Column Layout + Sidebar
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged = max( 1, get_query_var( 'paged' ) ? (int) get_query_var( 'paged' ) : ( isset( $_GET['pg'] ) ? (int) $_GET['pg'] : 1 ) );
$q     = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'paged'          => $paged,
	)
);
$fallback_imgs = array(
	domag_get_option( 'pasture_image_url' ),
	domag_get_option( 'hero_image_url' ),
	domag_get_option( 'facility_image_url' ),
	domag_get_option( 'hero_slide2_image_url' ),
);
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title">NEWS</h1>
			<p class="subpage-hero-sub"><?php esc_html_e( 'Veterinary science updates, regulatory milestones, and product announcements from DOMAG Holland B.V.', 'domag-holland' ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<span>NEWS</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container content-with-sidebar">
			<div>
				<div class="news-2col-grid">
					<?php
					$idx = 0;
					while ( $q->have_posts() ) :
						$q->the_post();
						$thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ?: $fallback_imgs[ $idx % count( $fallback_imgs ) ];
						$idx++;
						?>
						<article class="news-article-card">
							<a href="<?php the_permalink(); ?>">
								<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="news-card-img" loading="lazy">
							</a>
							<div class="news-card-body">
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>

				<?php if ( $q->max_num_pages > 1 ) : ?>
					<nav class="ids-pagination" aria-label="<?php esc_attr_e( 'News pagination', 'domag-holland' ); ?>">
						<?php for ( $i = 1; $i <= $q->max_num_pages; $i++ ) : ?>
							<?php if ( $i === $paged ) : ?>
								<span class="current" aria-current="page"><?php echo esc_html( $i ); ?></span>
							<?php else : ?>
								<a href="<?php echo esc_url( add_query_arg( 'pg', $i ) ); ?>"><?php echo esc_html( $i ); ?></a>
							<?php endif; ?>
						<?php endfor; ?>
					</nav>
				<?php endif; ?>
			</div>

			<?php domag_render_sidebar(); ?>
		</div>
	</section>
</main>

<?php
get_footer();
