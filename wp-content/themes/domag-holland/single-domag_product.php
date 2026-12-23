<?php
/**
 * Single Product Detail Page (/product/<slug>/) — Matching IDESEN Product Detail Layout + DOMAG Brochure Data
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
	foreach ( domag_query_products( array( 'category' => $item['category_slug'], 'per_page' => 16 ) ) as $r ) {
		if ( empty( $seen_ids[ $r['id'] ] ) ) {
			$seen_ids[ $r['id'] ] = true;
			$related[]            = $r;
		}
	}
	if ( count( $related ) < 8 ) {
		foreach ( domag_query_products( array( 'featured' => true, 'per_page' => 16 ) ) as $m ) {
			if ( empty( $seen_ids[ $m['id'] ] ) ) {
				$seen_ids[ $m['id'] ] = true;
				$related[]            = $m;
			}
		}
	}
	$related = array_slice( $related, 0, 8 );

	$to_lines = static function ( $str ) {
		return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $str ) ) ) );
	};

	$to_csv = static function ( $str ) {
		return array_values( array_filter( array_map( 'trim', explode( ',', (string) $str ) ) ) );
	};

	$comp_lines    = $to_lines( $item['composition_rows'] );
	$has_comp_note = false;
	$comp_parsed   = array();
	foreach ( $comp_lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 3 ) );
		if ( ! empty( $parts[2] ) ) {
			$has_comp_note = true;
		}
		$comp_parsed[] = array(
			'name'   => $parts[0] ?? '',
			'amount' => $parts[1] ?? '',
			'note'   => $parts[2] ?? '',
		);
	}

	$what_do_lines  = $to_lines( $item['what_ingredients_do'] );
	$ind_lines      = $to_lines( $item['indications'] );
	$benefit_lines  = $to_lines( $item['key_benefits'] );
	$dosage_lines   = $to_lines( $item['dosage_list'] );
	$prec_lines     = $to_lines( $item['precautions'] );
	$pack_chips     = $to_csv( $item['pack_sizes'] );
	$species_chips  = $to_csv( $item['target_species'] );
	$tag_chips      = $to_csv( $item['clinical_tags'] );
	$withdrawal_txt = $item['withdrawal'] ?: $item['withdrawal_storage'];
	$storage_txt    = $item['storage'];
	?>
	<main id="main-content" tabindex="-1" class="product-detail-bg">
		<section class="subpage-hero">
			<img src="<?php echo esc_url( domag_get_option( 'pasture_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
			<div class="subpage-hero-scrim" aria-hidden="true"></div>
			<div class="subpage-hero-content">
				<p class="subpage-hero-title">PRODUCTS</p>
				<p class="subpage-hero-sub"><?php echo esc_html( domag_get_option( 'hero_subtitle' ) ); ?></p>
			</div>
		</section>

		<div class="ids-container">
			<div class="product-detail-shell">
				<nav class="breadcrumb-bar breadcrumb-bar-inline" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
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

				<!-- Top 2-Column Product Hero -->
				<div class="product-overview-card">
					<div class="product-overview-photo">
						<img class="ids-card-packshot <?php echo ! empty( $item['has_real_packshot'] ) ? 'is-real-packshot' : ''; ?>" src="<?php echo esc_url( $item['thumb_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" width="400" height="380">
						<?php if ( empty( $item['has_real_packshot'] ) ) : ?>
							<span class="ids-card-bottle-label" aria-hidden="true">
								<strong><?php echo esc_html( $item['title'] ); ?></strong>
								<span><?php echo esc_html( $item['ref_code'] ?: 'DOMAG HOLLAND' ); ?></span>
							</span>
						<?php endif; ?>
					</div>

					<div>
						<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px;">
							<?php if ( $item['category_name'] ) : ?>
								<a class="ids-cat-chip" href="<?php echo esc_url( home_url( '/products/?cat=' . $item['category_slug'] ) ); ?>"><?php echo esc_html( $item['category_name'] ); ?></a>
							<?php endif; ?>
							<?php if ( $item['ref_code'] ) : ?>
								<span class="ids-ref-chip"><?php echo esc_html( $item['ref_code'] ); ?></span>
							<?php endif; ?>
						</div>

						<h1 class="product-overview-title"><?php echo esc_html( $item['title'] ); ?></h1>

						<?php if ( $item['active_pill'] || $item['active_ingredients'] ) : ?>
							<p class="product-monograph-lead">
								<strong>【<?php esc_html_e( 'Active Substance', 'domag-holland' ); ?>】</strong>
								<?php echo esc_html( $item['active_pill'] ?: $item['active_ingredients'] ); ?>
							</p>
						<?php endif; ?>

						<p style="font-size:15px;color:#475569;line-height:1.7;margin:0 0 14px;"><?php echo esc_html( $item['excerpt'] ); ?></p>

						<?php if ( ! empty( $pack_chips ) || ! empty( $species_chips ) ) : ?>
							<div class="product-quick-specs">
								<?php if ( ! empty( $pack_chips ) ) : ?>
									<div class="quick-spec-row">
										<span class="quick-spec-label"><?php esc_html_e( 'Available packs:', 'domag-holland' ); ?></span>
										<div class="quick-chip-list">
											<?php foreach ( $pack_chips as $pk ) : ?>
												<span class="quick-chip quick-chip-pack"><?php echo esc_html( $pk ); ?></span>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $species_chips ) ) : ?>
									<div class="quick-spec-row">
										<span class="quick-spec-label"><?php esc_html_e( 'Target animals:', 'domag-holland' ); ?></span>
										<div class="quick-chip-list">
											<?php foreach ( $species_chips as $sp ) : ?>
												<span class="quick-chip quick-chip-animal"><?php echo esc_html( $sp ); ?></span>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<p class="product-price-note">* <?php esc_html_e( 'Technical datasheet & export price upon request', 'domag-holland' ); ?></p>

						<div class="product-contact-channels">
							<div class="product-contact-line">
								<span class="icon-circle-btn" aria-hidden="true"><?php echo domag_get_icon_svg( 'phone' ); ?></span>
								<span><strong><?php esc_html_e( 'Phone:', 'domag-holland' ); ?></strong> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></span>
							</div>
							<div class="product-contact-line">
								<span class="icon-circle-btn" aria-hidden="true"><?php echo domag_get_icon_svg( 'whatsapp' ); ?></span>
								<span><strong><?php esc_html_e( 'WhatsApp:', 'domag-holland' ); ?></strong> <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener">+<?php echo esc_html( $whatsapp ); ?></a></span>
							</div>
							<div class="product-contact-line">
								<span class="icon-circle-btn" aria-hidden="true"><?php echo domag_get_icon_svg( 'mail' ); ?></span>
								<span><strong><?php esc_html_e( 'E-mail:', 'domag-holland' ); ?></strong> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span>
							</div>
						</div>

						<div style="display:flex;flex-wrap:wrap;gap:12px;">
							<a class="ids-btn-green-pill" href="#product-inquiry-section">
								<?php esc_html_e( 'Contact Us', 'domag-holland' ); ?>
							</a>
							<?php if ( $item['sheet_pdf_url'] ) : ?>
								<a class="ids-btn-outline-blue" href="<?php echo esc_url( $item['sheet_pdf_url'] ); ?>" target="_blank" rel="noopener">
									<?php echo domag_get_icon_svg( 'pdf' ); ?>
									<span><?php esc_html_e( 'Download PDF Brochure', 'domag-holland' ); ?></span>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<!-- PRODUCT DESCRIPTION (Matching IDESEN green-ruled section + full DOMAG brochure monograph) -->
				<h2 class="product-desc-heading"><?php esc_html_e( 'PRODUCT DESCRIPTION', 'domag-holland' ); ?></h2>
				<div class="product-monograph-wrap">
					<div class="monograph-meta-strip">
						<div><strong>【<?php esc_html_e( 'Veterinary Product Name', 'domag-holland' ); ?>】</strong> <?php echo esc_html( $item['title'] ); ?></div>
						<?php if ( $item['category_name'] ) : ?>
							<div><strong>【<?php esc_html_e( 'Category', 'domag-holland' ); ?>】</strong> <?php echo esc_html( $item['category_name'] ); ?></div>
						<?php endif; ?>
						<?php if ( $item['active_pill'] ) : ?>
							<div><strong>【<?php esc_html_e( 'Main Ingredient / Class', 'domag-holland' ); ?>】</strong> <?php echo esc_html( $item['active_pill'] ); ?></div>
						<?php endif; ?>
						<?php if ( ! empty( $tag_chips ) ) : ?>
							<div><strong>【<?php esc_html_e( 'Clinical Focus', 'domag-holland' ); ?>】</strong> <?php echo esc_html( implode( ' · ', $tag_chips ) ); ?></div>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $comp_parsed ) ) : ?>
						<div class="monograph-block">
							<h3 class="monograph-subhead">【<?php esc_html_e( 'Composition', 'domag-holland' ); ?>】</h3>
							<table class="spec-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Active Component', 'domag-holland' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Concentration / Content', 'domag-holland' ); ?></th>
										<?php if ( $has_comp_note ) : ?>
											<th scope="col"><?php esc_html_e( 'Pharmacological Role', 'domag-holland' ); ?></th>
										<?php endif; ?>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $comp_parsed as $row ) : ?>
										<tr>
											<td><strong><?php echo esc_html( $row['name'] ); ?></strong></td>
											<td><span style="color:var(--ids-blue);font-weight:600;"><?php echo esc_html( $row['amount'] ); ?></span></td>
											<?php if ( $has_comp_note ) : ?>
												<td><?php echo esc_html( $row['note'] ); ?></td>
											<?php endif; ?>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
							<?php if ( $item['composition_other'] ) : ?>
								<p class="monograph-footnote"><?php echo esc_html( $item['composition_other'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $what_do_lines ) ) : ?>
						<div class="monograph-block">
							<h3 class="monograph-subhead">【<?php esc_html_e( 'What the Ingredients Do', 'domag-holland' ); ?>】</h3>
							<ul class="monograph-list">
								<?php foreach ( $what_do_lines as $wd ) : ?>
									<li><?php echo esc_html( $wd ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<div class="monograph-2col">
						<?php if ( ! empty( $ind_lines ) ) : ?>
							<div class="monograph-card">
								<h3 class="monograph-card-title monograph-card-blue">【<?php echo esc_html( $item['indications_title'] ); ?>】</h3>
								<ul class="monograph-list">
									<?php foreach ( $ind_lines as $ind ) : ?>
										<li><?php echo esc_html( $ind ); ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $benefit_lines ) ) : ?>
							<div class="monograph-card">
								<h3 class="monograph-card-title monograph-card-green">【<?php esc_html_e( 'Key Benefits', 'domag-holland' ); ?>】</h3>
								<ul class="monograph-benefits-list">
									<?php foreach ( $benefit_lines as $ben ) : ?>
										<li><?php echo esc_html( $ben ); ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $dosage_lines ) ) : ?>
							<div class="monograph-card">
								<h3 class="monograph-card-title monograph-card-blue">【<?php echo esc_html( $item['dosage_title'] ); ?>】</h3>
								<ul class="monograph-list">
									<?php foreach ( $dosage_lines as $dl ) : ?>
										<li><?php echo esc_html( $dl ); ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( $withdrawal_txt || $storage_txt ) : ?>
							<div class="monograph-card">
								<h3 class="monograph-card-title monograph-card-blue">【<?php esc_html_e( 'Withdrawal & Storage', 'domag-holland' ); ?>】</h3>
								<?php if ( $item['withdrawal'] ) : ?>
									<p class="monograph-para"><strong><?php esc_html_e( 'Withdrawal period:', 'domag-holland' ); ?></strong> <?php echo esc_html( $item['withdrawal'] ); ?></p>
								<?php endif; ?>
								<?php if ( $storage_txt ) : ?>
									<p class="monograph-para"><strong><?php esc_html_e( 'Storage & shelf life:', 'domag-holland' ); ?></strong> <?php echo esc_html( $storage_txt ); ?></p>
								<?php elseif ( ! $item['withdrawal'] && $item['withdrawal_storage'] ) : ?>
									<p class="monograph-para"><?php echo nl2br( esc_html( $item['withdrawal_storage'] ) ); ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $prec_lines ) ) : ?>
						<div class="monograph-precautions">
							<h3 class="monograph-card-title monograph-card-red">【<?php esc_html_e( 'Precautions', 'domag-holland' ); ?>】</h3>
							<ul class="monograph-list">
								<?php foreach ( $prec_lines as $pr ) : ?>
									<li><?php echo esc_html( $pr ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<p class="monograph-legal-note">
						<?php esc_html_e( 'For veterinary use only. Read the product leaflet before use. Approved label claims and withdrawal periods are subject to regional registration.', 'domag-holland' ); ?>
					</p>
				</div>

				<!-- RELATED SUGGESTION Carousel (Matching IDESEN blue-ruled carousel) -->
				<?php if ( ! empty( $related ) ) : ?>
					<h2 class="related-desc-heading"><?php esc_html_e( 'RELATED SUGGESTION', 'domag-holland' ); ?></h2>
					<div class="domag-carousel products-carousel related-products-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Related Suggestion', 'domag-holland' ); ?>" style="margin-bottom:46px;">
						<div class="carousel-controls">
							<button type="button" class="carousel-btn carousel-btn-light" data-direction="previous" aria-label="<?php esc_attr_e( 'Previous products', 'domag-holland' ); ?>">
								<?php echo domag_get_icon_svg( 'chevron-left' ); ?>
							</button>
							<button type="button" class="carousel-btn carousel-btn-light" data-direction="next" aria-label="<?php esc_attr_e( 'Next products', 'domag-holland' ); ?>">
								<?php echo domag_get_icon_svg( 'chevron-right' ); ?>
							</button>
						</div>
						<div class="carousel-track" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Related veterinary formulations', 'domag-holland' ); ?>">
							<?php $total_rel = count( $related ); foreach ( $related as $idx => $rel ) : ?>
								<div class="carousel-slide-item" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d of %d', $idx + 1, $total_rel ) ); ?>" data-marker-name="<?php echo esc_attr( $rel['title'] ); ?>">
									<?php domag_render_product_card( $rel ); ?>
								</div>
							<?php endforeach; ?>
						</div>
						<p class="visually-hidden" role="status" aria-live="polite"></p>
					</div>
				<?php endif; ?>

				<!-- SEND US YOUR INQUIRY (Matching IDESEN green-ruled bottom card) -->
				<div id="product-inquiry-section" class="product-inquiry-card">
					<h2 class="product-desc-heading"><?php esc_html_e( 'SEND US YOUR INQUIRY', 'domag-holland' ); ?></h2>
					<form class="domag-form" novalidate style="margin-top:22px;">
						<div class="form-feedback" role="status" aria-live="polite" hidden></div>
						<input type="hidden" name="type" value="Product Sheet Inquiry">
						<input type="hidden" name="product" value="<?php echo esc_attr( $item['title'] ); ?>">
						<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

						<div class="form-grid">
							<div class="form-field">
								<label for="pd-name"><?php esc_html_e( 'Name', 'domag-holland' ); ?></label>
								<input type="text" id="pd-name" name="name" placeholder="<?php esc_attr_e( 'Name', 'domag-holland' ); ?>" autocomplete="name">
							</div>
							<div class="form-field">
								<label for="pd-phone"><?php esc_html_e( 'Telephone / WhatsApp', 'domag-holland' ); ?> *</label>
								<input type="tel" id="pd-phone" name="phone" required placeholder="<?php esc_attr_e( 'Telephone', 'domag-holland' ); ?>" autocomplete="tel" data-error="pd-phone-err">
								<span id="pd-phone-err" class="error-msg"><?php esc_html_e( 'Please enter a phone number.', 'domag-holland' ); ?></span>
							</div>
							<div class="form-field">
								<label for="pd-email"><?php esc_html_e( 'Email', 'domag-holland' ); ?> *</label>
								<input type="email" id="pd-email" name="email" required placeholder="<?php esc_attr_e( 'Email *', 'domag-holland' ); ?>" autocomplete="email" data-error="pd-email-err">
								<span id="pd-email-err" class="error-msg"><?php esc_html_e( 'Please enter a valid email address.', 'domag-holland' ); ?></span>
							</div>
							<div class="form-field">
								<label for="pd-company"><?php esc_html_e( 'Company / Est.', 'domag-holland' ); ?></label>
								<input type="text" id="pd-company" name="company" placeholder="<?php esc_attr_e( 'Company', 'domag-holland' ); ?>" autocomplete="organization">
							</div>
							<div class="form-field form-field-full">
								<label for="pd-msg"><?php esc_html_e( 'Message', 'domag-holland' ); ?></label>
								<textarea id="pd-msg" name="message" rows="4" placeholder="<?php esc_attr_e( 'Specify target market, pack sizes, or dossier requirements...', 'domag-holland' ); ?>"></textarea>
							</div>
						</div>
						<div style="margin-top:20px;">
							<button type="submit" class="ids-gradient-send-btn"><?php esc_html_e( 'SEND', 'domag-holland' ); ?></button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</main>
	<?php
endwhile;

get_footer();
