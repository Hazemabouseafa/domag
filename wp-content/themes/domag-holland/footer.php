<?php
/**
 * Footer Template — Rounded-Top Pasture Footer, Floating Estimate Card, Quick Contact Dock & Modal
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company    = domag_get_option( 'footer_company' );
$address    = domag_get_option( 'footer_address' );
$phone      = domag_get_option( 'footer_phone' );
$whatsapp   = preg_replace( '/[^0-9]/', '', domag_get_option( 'footer_whatsapp' ) );
$email      = domag_get_option( 'footer_email' );
$categories = domag_get_ordered_categories();
?>

<footer class="site-footer-wrap">
	<section class="footer-pasture-section" aria-labelledby="footer-heading">
		<img
			src="<?php echo esc_url( domag_get_option( 'pasture_image_url' ) ); ?>"
			alt=""
			class="footer-pasture-bg"
			loading="lazy"
		>
		<div class="footer-pasture-overlay" aria-hidden="true"></div>

		<div class="ids-container footer-grid">
			<!-- Left Company + Categories + 3 Contact Columns -->
			<div>
				<div class="footer-brand-row">
					<span class="footer-logo-badge">
						<img
							src="<?php echo esc_url( domag_get_option( 'site_logo_url' ) ); ?>"
							alt="DOMAG Holland B.V."
							class="footer-logo-white"
							width="292"
							height="70"
							loading="lazy"
						>
					</span>
				</div>

				<h2 id="footer-heading" class="footer-company-heading"><?php echo esc_html( $company ); ?></h2>

				<div class="footer-cat-pills" aria-label="<?php esc_attr_e( 'Product Categories', 'domag-holland' ); ?>">
					<?php foreach ( $categories as $cat ) : ?>
						<a class="footer-cat-btn" href="<?php echo esc_url( home_url( '/products/?cat=' . $cat->slug ) ); ?>">
							<?php echo esc_html( wp_specialchars_decode( $cat->name, ENT_QUOTES ) ); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<p class="footer-contact-heading">// <?php esc_html_e( 'Contact Us', 'domag-holland' ); ?></p>

				<div class="footer-contacts-3col">
					<ul class="footer-rep-list">
						<li><strong><?php esc_html_e( 'Amsterdam HQ', 'domag-holland' ); ?></strong></li>
						<li><?php echo domag_get_icon_svg( 'phone' ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
						<li><?php echo domag_get_icon_svg( 'whatsapp' ); ?> <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener">+<?php echo esc_html( $whatsapp ); ?></a></li>
						<li><?php echo domag_get_icon_svg( 'mail' ); ?> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					</ul>

					<ul class="footer-rep-list">
						<li><strong><?php esc_html_e( 'Ingredient Desk', 'domag-holland' ); ?></strong></li>
						<li><?php echo domag_get_icon_svg( 'flask' ); ?> <span><?php esc_html_e( 'APIs & COA Dossiers', 'domag-holland' ); ?></span></li>
						<li><?php echo domag_get_icon_svg( 'mail' ); ?> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
						<li><?php echo domag_get_icon_svg( 'globe' ); ?> <a href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php esc_html_e( 'Ingredient Portfolio', 'domag-holland' ); ?></a></li>
					</ul>

					<ul class="footer-rep-list">
						<li><strong><?php esc_html_e( 'Export & Quality Desk', 'domag-holland' ); ?></strong></li>
						<li><span><?php esc_html_e( 'EU-GMP Formulations & Dossiers', 'domag-holland' ); ?></span></li>
						<li><span><?php esc_html_e( 'Worldwide Veterinary Supply', 'domag-holland' ); ?></span></li>
						<li><a href="<?php echo esc_url( home_url( '/certificates/' ) ); ?>" style="text-decoration:underline;"><?php esc_html_e( 'Quality & Certificates', 'domag-holland' ); ?></a></li>
					</ul>
				</div>

				<div class="footer-address-line">
					<?php echo domag_get_icon_svg( 'pin' ); ?>
					<span><strong><?php esc_html_e( 'Address:', 'domag-holland' ); ?></strong> <?php echo esc_html( $address ); ?></span>
				</div>
			</div>

			<!-- Right Floating White Estimate Card -->
			<div class="footer-estimate-card">
				<h2 class="footer-estimate-title"><?php esc_html_e( 'Request a Free Estimate', 'domag-holland' ); ?></h2>
				<p class="footer-estimate-sub"><?php esc_html_e( 'Need product sheets or a market quotation?', 'domag-holland' ); ?></p>

				<form class="domag-form" novalidate>
					<div class="form-feedback" role="status" aria-live="polite" hidden></div>
					<input type="hidden" name="type" value="Free Estimate">
					<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

					<div class="form-field">
						<label for="ft-name" class="visually-hidden"><?php esc_html_e( 'Name', 'domag-holland' ); ?></label>
						<input type="text" id="ft-name" name="name" placeholder="<?php esc_attr_e( 'Please enter your name', 'domag-holland' ); ?>" autocomplete="name">
					</div>

					<div class="form-field">
						<label for="ft-phone" class="visually-hidden"><?php esc_html_e( 'Phone number', 'domag-holland' ); ?></label>
						<input type="tel" id="ft-phone" name="phone" required placeholder="<?php esc_attr_e( 'Please enter your phone number *', 'domag-holland' ); ?>" autocomplete="tel" data-error="ft-phone-err">
						<span id="ft-phone-err" class="error-msg"><?php esc_html_e( 'Please enter your phone number.', 'domag-holland' ); ?></span>
					</div>

					<div class="form-field">
						<label for="ft-email" class="visually-hidden"><?php esc_html_e( 'Email', 'domag-holland' ); ?></label>
						<input type="email" id="ft-email" name="email" required placeholder="<?php esc_attr_e( 'Please enter your email *', 'domag-holland' ); ?>" autocomplete="email" data-error="ft-email-err">
						<span id="ft-email-err" class="error-msg"><?php esc_html_e( 'Enter a valid email address.', 'domag-holland' ); ?></span>
					</div>

					<div class="form-field">
						<label for="ft-msg" class="visually-hidden"><?php esc_html_e( 'Message', 'domag-holland' ); ?></label>
						<textarea id="ft-msg" name="message" rows="3" placeholder="<?php esc_attr_e( 'Please enter your message (product name, ingredients, or market)', 'domag-holland' ); ?>"></textarea>
					</div>

					<button type="submit" class="ids-pill-cta" style="width:100%;"><?php esc_html_e( 'Submit', 'domag-holland' ); ?></button>
				</form>
			</div>
		</div>
	</section>

	<div class="footer-copyright-bar">
		<div class="ids-container footer-copyright-inner">
			<span>CopyRight &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $company ); ?></span>
			<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'domag-holland' ); ?></a>
		</div>
	</div>
</footer>

<!-- Sticky Right Quick Contact Dock -->
<nav class="floating-contact-dock" aria-label="<?php esc_attr_e( 'Quick contact channels', 'domag-holland' ); ?>">
	<a class="dock-item" href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener">
		<?php echo domag_get_icon_svg( 'whatsapp' ); ?>
		<span>WhatsApp</span>
	</a>
	<a class="dock-item" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
		<?php echo domag_get_icon_svg( 'phone' ); ?>
		<span>Tel</span>
	</a>
	<button type="button" class="dock-item" data-open-request data-request-type="Product sheets">
		<?php echo domag_get_icon_svg( 'mail' ); ?>
		<span>Email</span>
	</button>
	<button type="button" id="scroll-top-btn" class="dock-item" aria-label="<?php esc_attr_e( 'Back to top', 'domag-holland' ); ?>">
		<?php echo domag_get_icon_svg( 'chevron-up' ); ?>
		<span>Top</span>
	</button>
</nav>

<!-- Request Product Sheets / Inquiry Modal -->
<dialog id="request-modal" class="domag-dialog" closedby="any" aria-labelledby="request-modal-title">
	<div class="dialog-header">
		<h1 id="request-modal-title" class="dialog-title"><?php esc_html_e( 'Request Product Sheets & Quotation', 'domag-holland' ); ?></h1>
		<button type="button" class="dialog-close-btn" data-close-dialog aria-label="<?php esc_attr_e( 'Close dialog', 'domag-holland' ); ?>">
			<?php echo domag_get_icon_svg( 'close' ); ?>
		</button>
	</div>
	<div class="dialog-body">
		<form id="domag-request-form" class="domag-form" novalidate>
			<div id="req-feedback" class="form-feedback" role="status" aria-live="polite" hidden></div>
			<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

			<div class="form-grid">
				<div class="form-field">
					<label for="req-name"><?php esc_html_e( 'Full name', 'domag-holland' ); ?> *</label>
					<input type="text" id="req-name" name="name" required autocomplete="name" data-error="req-name-err" autofocus>
					<span id="req-name-err" class="error-msg"><?php esc_html_e( 'Please enter your full name.', 'domag-holland' ); ?></span>
				</div>
				<div class="form-field">
					<label for="req-phone"><?php esc_html_e( 'Phone / WhatsApp', 'domag-holland' ); ?></label>
					<input type="tel" id="req-phone" name="phone" autocomplete="tel">
				</div>
				<div class="form-field">
					<label for="req-email"><?php esc_html_e( 'Work email', 'domag-holland' ); ?> *</label>
					<input type="email" id="req-email" name="email" required autocomplete="email" inputmode="email" autocorrect="off" autocapitalize="none" spellcheck="false" data-error="req-email-err">
					<span id="req-email-err" class="error-msg"><?php esc_html_e( 'Enter a valid email address.', 'domag-holland' ); ?></span>
				</div>
				<div class="form-field">
					<label for="req-company"><?php esc_html_e( 'Company / Organization', 'domag-holland' ); ?></label>
					<input type="text" id="req-company" name="company" autocomplete="organization">
				</div>
				<div class="form-field">
					<label for="req-type"><?php esc_html_e( 'Enquiry type', 'domag-holland' ); ?></label>
					<select id="req-type" name="type">
						<option value="Product sheets">Product sheets / Dossiers</option>
						<option value="Ingredient enquiry">Active ingredient enquiry</option>
						<option value="Distribution">Market distribution / Quotation</option>
					</select>
				</div>
				<div class="form-field">
					<label for="req-product"><?php esc_html_e( 'Product or active ingredient', 'domag-holland' ); ?></label>
					<input type="text" id="req-product" name="product" placeholder="e.g. AMOXICOL FN, Florfenicol">
				</div>
				<div class="form-field form-field-full">
					<label for="req-message"><?php esc_html_e( 'Message / Target market', 'domag-holland' ); ?></label>
					<textarea id="req-message" name="message" rows="3"></textarea>
				</div>
			</div>

			<div class="dialog-actions">
				<button type="button" class="btn-secondary" data-close-dialog><?php esc_html_e( 'Cancel', 'domag-holland' ); ?></button>
				<button type="submit" class="ids-pill-cta"><?php esc_html_e( 'Submit Request', 'domag-holland' ); ?></button>
			</div>
		</form>
	</div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
