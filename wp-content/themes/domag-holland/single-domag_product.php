<?php
/**
 * Single Product Specification Page Template
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$strings = domag_ui_strings();

while ( have_posts() ) :
	the_post();
	$item = domag_format_product_data( get_post() );
	?>
	<main id="main-content" tabindex="-1">
		<section class="inner-page-header">
			<div class="domag-container">
				<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" style="font-size:13.5px;font-weight:600;color:var(--domag-cobalt);">← <?php esc_html_e( 'Back to product catalogue', 'domag-holland' ); ?></a>
				<h1 class="inner-page-title"><?php the_title(); ?></h1>
				<?php if ( $item['category_name'] ) : ?>
					<span class="product-category-pill"><?php echo esc_html( $item['category_name'] ); ?></span>
				<?php endif; ?>
			</div>
		</section>

		<section class="inner-page-main">
			<div class="domag-container">
				<article class="product-detail-card">
					<div style="font-size:15.5px;line-height:1.65;">
						<?php the_content(); ?>
					</div>

					<table class="spec-table">
						<tbody>
							<?php
							$specs = array(
								$strings['active_ingredients'] => $item['active_ingredients'],
								$strings['dosage_form']        => $item['dosage_form'],
								$strings['target_species']     => $item['target_species'],
								$strings['pack_sizes']         => $item['pack_sizes'],
								$strings['ref_code']           => $item['ref_code'],
								$strings['withdrawal_storage'] => $item['withdrawal_storage'],
							);
							foreach ( $specs as $label => $val ) :
								if ( ! $val ) {
									continue;
								}
								?>
								<tr>
									<th scope="row"><?php echo esc_html( $label ); ?></th>
									<td><?php echo esc_html( $val ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>

					<div style="display:flex;flex-wrap:wrap;gap:12px;">
						<button type="button" class="btn-primary" data-open-request data-request-type="Product sheets" data-request-product="<?php echo esc_attr( $item['title'] ); ?>">
							<?php echo esc_html( $strings['request_this_sheet'] ); ?>
						</button>
						<?php if ( $item['sheet_pdf_url'] ) : ?>
							<a href="<?php echo esc_url( $item['sheet_pdf_url'] ); ?>" class="btn-secondary" target="_blank" rel="noopener">
								<?php esc_html_e( 'Download Product Sheet (PDF)', 'domag-holland' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</article>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
