<?php
/**
 * Single Product Detail Page (/product/<slug>/) — Matching IDESEN Product Detail Layout
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$phone    = domag_get_option( 'footer_phone' );
$whatsapp = preg_replace( '/[^0-9]/', '', domag_get_option( 'footer_whatsapp' ) );
$email    = domag_get_option( 'footer_email' );

while ( have_posts() ) :
	the_post();
	$item = domag_format_product_data( get_post() );

	$seen_ids = array( $item['id'] => true );
	$related  = array();
	foreach ( domag_query_products( array( 'category' => $item['category_slug'], 'per_page' => 8 ) ) as $r ) {
		if ( empty( $seen_ids[ $r['id'] ] ) ) {
			$seen_ids[ $r['id'] ] = true;
			$related[]            = $r;
		}
	}
	if ( count( $related ) < 4 ) {
		foreach ( domag_query_products( array( 'featured' => true, 'per_page' => 8 ) ) as $m ) {
			if ( empty( $seen_ids[ $m['id'] ] ) ) {
				$seen_ids[ $m['id'] ] = true;
				$related[]            = $m;
			}
		}
	}
	$related = array_slice( $related, 0, 4 );
	?>
	<main id="main-content" tabindex="-1">
		<section class="subpage-hero">
			<img src="<?php echo esc_url( domag_get_option( 'pasture_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
			<div class="subpage-hero-scrim" aria-hidden="true"></div>
			<div class="subpage-hero-content">
				<p class="subpage-hero-title">PRODUCTS</p>
				<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'hero_subtitle' ) ); ?></p>
			</div>
		</section>

		<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
			<span aria-hidden="true">&gt;</span>
			<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">PRODUCTS</a>
			<?php if ( $item['category_name'] ) : ?>
				<span aria-hidden="true">&gt;</span>
				<a href="<?php echo esc_url( home_url( '/products/?cat=' . $item['category_slug'] ) ); ?>"><?php echo esc_html( $item['category_name'] ); ?></a>
			<?php endif; ?>
			<span aria-hidden="true">&gt;</span>
			<span><?php echo esc_html( $item['title'] ); ?></span>
		</nav>

		<section class="subpage-main">
			<div class="ids-container">
				<!-- Top 2-Column Overview Card -->
				<div class="product-overview-card">
					<div class="product-overview-photo">
						<img class="ids-card-brand-mark" src="<?php echo esc_url( domag_get_option( 'site_logo_url' ) ); ?>" alt="" width="120" height="28">
						<img class="ids-card-packshot" src="<?php echo esc_url( $item['thumb_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" width="360" height="360">
						<span class="ids-card-bottle-label" aria-hidden="true">
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
							<span><?php echo esc_html( $item['ref_code'] ?: 'DOMAG HOLLAND' ); ?></span>
						</span>
					</div>

					<div>
						<?php if ( $item['category_name'] ) : ?>
							<span class="ids-cat-chip" style="margin-bottom:10px;"><?php echo esc_html( $item['category_name'] ); ?></span>
						<?php endif; ?>
						<h1 class="product-overview-title"><?php echo esc_html( $item['title'] ); ?></h1>
						<p style="font-size:15px;color:#475569;line-height:1.7;"><?php echo esc_html( $item['excerpt'] ); ?></p>

						<p class="product-price-note">* <?php esc_html_e( 'Technical product sheet & export quotation upon request', 'domag-holland' ); ?></p>

						<div class="product-contact-icons">
							<a class="icon-circle-btn" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" aria-label="<?php esc_attr_e( 'Call Amsterdam office', 'domag-holland' ); ?>"><?php echo domag_get_icon_svg( 'phone' ); ?></a>
							<a class="icon-circle-btn" href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'WhatsApp inquiry', 'domag-holland' ); ?>"><?php echo domag_get_icon_svg( 'whatsapp' ); ?></a>
							<a class="icon-circle-btn" href="mailto:<?php echo esc_attr( $email ); ?>" aria-label="<?php esc_attr_e( 'Email Amsterdam office', 'domag-holland' ); ?>"><?php echo domag_get_icon_svg( 'mail' ); ?></a>
						</div>

						<div style="display:flex;flex-wrap:wrap;gap:12px;">
							<button type="button" class="ids-btn-green-pill" data-open-request data-request-type="Product sheets" data-request-product="<?php echo esc_attr( $item['title'] ); ?>">
								<?php esc_html_e( 'Contact Us', 'domag-holland' ); ?>
							</button>
							<?php if ( $item['sheet_pdf_url'] ) : ?>
								<a class="ids-pill-cta" href="<?php echo esc_url( $item['sheet_pdf_url'] ); ?>" target="_blank" rel="noopener">
									<?php esc_html_e( 'Download PDF Sheet', 'domag-holland' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<!-- PRODUCT DESCRIPTION & Specification Tables -->
				<h2 class="product-desc-heading"><?php esc_html_e( 'PRODUCT DESCRIPTION', 'domag-holland' ); ?></h2>
				<div style="max-width:980px;margin:0 auto 38px;">
					<div style="font-size:15.5px;line-height:1.75;margin-bottom:22px;">
						<?php the_content(); ?>
					</div>

					<table class="spec-table">
						<tbody>
							<?php
							$specs = array(
								__( 'Veterinary Product Name', 'domag-holland' ) => $item['title'],
								__( 'Active Ingredients', 'domag-holland' )      => $item['active_ingredients'],
								__( 'Dosage Form / Strength', 'domag-holland' )  => $item['dosage_form'],
								__( 'Target Species', 'domag-holland' )          => $item['target_species'],
								__( 'Pack Sizes', 'domag-holland' )              => $item['pack_sizes'],
								__( 'Indications', 'domag-holland' )             => $item['indications'],
								__( 'Withdrawal & Storage', 'domag-holland' )    => $item['withdrawal_storage'],
								__( 'Catalogue Reference', 'domag-holland' )     => $item['ref_code'],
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

					<?php
					if ( $item['composition_rows'] ) :
						$lines = array_filter( array_map( 'trim', explode( "\n", $item['composition_rows'] ) ) );
						if ( ! empty( $lines ) ) :
							?>
							<h3 style="margin:26px 0 10px;color:var(--ids-blue);font-size:18px;"><?php esc_html_e( '【COMPOSITION & SPECIFICATION】', 'domag-holland' ); ?></h3>
							<table class="spec-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Active Component', 'domag-holland' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Concentration / Content', 'domag-holland' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $lines as $line ) :
										$parts = array_map( 'trim', explode( '|', $line, 2 ) );
										?>
										<tr>
											<td><?php echo esc_html( $parts[0] ?? '' ); ?></td>
											<td><?php echo esc_html( $parts[1] ?? '' ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
							<?php
						endif;
					endif;
					?>
				</div>

				<!-- Related Products -->
				<?php if ( ! empty( $related ) ) : ?>
					<h2 class="section-heading" style="text-align:center;margin-bottom:24px;"><?php esc_html_e( 'Related Veterinary Products', 'domag-holland' ); ?></h2>
					<div class="products-4col-grid" style="margin-bottom:46px;">
						<?php foreach ( $related as $rel ) : ?>
							<?php domag_render_product_card( $rel ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<!-- Inline SEND US YOUR INQUIRY Form -->
				<div class="ids-sidebar-card" style="max-width:920px;margin:0 auto;padding:34px;">
					<h2 class="section-heading" style="text-align:center;margin-bottom:18px;"><?php esc_html_e( 'SEND US YOUR INQUIRY', 'domag-holland' ); ?></h2>
					<form class="domag-form" novalidate>
						<div class="form-feedback" role="status" aria-live="polite" hidden></div>
						<input type="hidden" name="type" value="Product Sheet Inquiry">
						<input type="hidden" name="product" value="<?php echo esc_attr( $item['title'] ); ?>">
						<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

						<div class="form-grid">
							<div class="form-field">
								<label for="pd-name"><?php esc_html_e( 'Name', 'domag-holland' ); ?></label>
								<input type="text" id="pd-name" name="name" autocomplete="name">
							</div>
							<div class="form-field">
								<label for="pd-phone"><?php esc_html_e( 'Phone / WhatsApp', 'domag-holland' ); ?> *</label>
								<input type="tel" id="pd-phone" name="phone" required autocomplete="tel" data-error="pd-phone-err">
								<span id="pd-phone-err" class="error-msg"><?php esc_html_e( 'Please enter a phone number.', 'domag-holland' ); ?></span>
							</div>
							<div class="form-field">
								<label for="pd-company"><?php esc_html_e( 'Company / Est.', 'domag-holland' ); ?></label>
								<input type="text" id="pd-company" name="company" autocomplete="organization">
							</div>
							<div class="form-field">
								<label for="pd-email"><?php esc_html_e( 'Email', 'domag-holland' ); ?> *</label>
								<input type="email" id="pd-email" name="email" required autocomplete="email" data-error="pd-email-err">
								<span id="pd-email-err" class="error-msg"><?php esc_html_e( 'Please enter a valid email address.', 'domag-holland' ); ?></span>
							</div>
							<div class="form-field form-field-full">
								<label for="pd-msg"><?php esc_html_e( 'Message', 'domag-holland' ); ?></label>
								<textarea id="pd-msg" name="message" rows="3" placeholder="<?php esc_attr_e( 'Specify target market, pack sizes, or dossier requirements...', 'domag-holland' ); ?>"></textarea>
							</div>
						</div>
						<div style="margin-top:16px;text-align:center;">
							<button type="submit" class="ids-pill-cta"><?php esc_html_e( 'SUBMIT', 'domag-holland' ); ?></button>
						</div>
					</form>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
