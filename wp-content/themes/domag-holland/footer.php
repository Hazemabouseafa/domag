<?php
/**
 * Footer Template & Accessible Native <dialog> Modals
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company = domag_get_option( 'footer_company' );
$address = domag_get_option( 'footer_address' );
$phone   = domag_get_option( 'footer_phone' );
$email   = domag_get_option( 'footer_email' );
$strings = domag_ui_strings();
?>

<footer class="site-footer" id="contact">
	<div class="domag-container footer-bar">
		<div class="footer-item footer-company"><?php echo esc_html( $company ); ?></div>
		<span class="footer-divider" aria-hidden="true"></span>
		<div class="footer-item">
			<?php echo domag_get_icon_svg( 'pin', 'domag-footer-icon' ); ?>
			<span><?php echo esc_html( $address ); ?></span>
		</div>
		<span class="footer-divider" aria-hidden="true"></span>
		<div class="footer-item">
			<?php echo domag_get_icon_svg( 'phone', 'domag-footer-icon' ); ?>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
		</div>
		<span class="footer-divider" aria-hidden="true"></span>
		<div class="footer-item">
			<?php echo domag_get_icon_svg( 'mail', 'domag-footer-icon' ); ?>
			<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
		</div>
	</div>
</footer>

<!-- Product Quick-View Modal -->
<dialog id="product-modal" class="domag-dialog" closedby="any" aria-labelledby="product-modal-title">
	<div class="dialog-header">
		<h1 id="product-modal-title" class="dialog-title">Product Specifications</h1>
		<button type="button" class="dialog-close-btn" data-close-dialog aria-label="<?php esc_attr_e( 'Close dialog', 'domag-holland' ); ?>">
			<?php echo domag_get_icon_svg( 'close' ); ?>
		</button>
	</div>
	<div id="product-modal-body" class="dialog-body"></div>
</dialog>

<!-- Request Product Sheets / Ingredient Enquiry Modal -->
<dialog id="request-modal" class="domag-dialog" closedby="any" aria-labelledby="request-modal-title">
	<div class="dialog-header">
		<h1 id="request-modal-title" class="dialog-title"><?php echo esc_html( $strings['request_sheets'] ); ?></h1>
		<button type="button" class="dialog-close-btn" data-close-dialog aria-label="<?php esc_attr_e( 'Close dialog', 'domag-holland' ); ?>">
			<?php echo domag_get_icon_svg( 'close' ); ?>
		</button>
	</div>
	<div class="dialog-body">
		<form id="domag-request-form" class="domag-form" novalidate>
			<div id="req-feedback" class="form-feedback" role="status" aria-live="polite" hidden></div>

			<!-- Honeypot anti-spam field -->
			<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

			<div class="form-grid">
				<div class="form-field">
					<label for="req-name"><?php esc_html_e( 'Full name', 'domag-holland' ); ?> <span class="req-star" aria-hidden="true">*</span></label>
					<input type="text" id="req-name" name="name" required autocomplete="name" data-error="req-name-err" autofocus>
					<span id="req-name-err" class="error-msg"><?php esc_html_e( 'Please enter your full name.', 'domag-holland' ); ?></span>
				</div>

				<div class="form-field">
					<label for="req-company"><?php esc_html_e( 'Company / Organization', 'domag-holland' ); ?></label>
					<input type="text" id="req-company" name="company" autocomplete="organization">
				</div>

				<div class="form-field">
					<label for="req-email"><?php esc_html_e( 'Work email', 'domag-holland' ); ?> <span class="req-star" aria-hidden="true">*</span></label>
					<span id="req-email-hint" class="field-hint"><?php esc_html_e( 'Format: name@company.com', 'domag-holland' ); ?></span>
					<input type="email" id="req-email" name="email" required autocomplete="email" inputmode="email" autocorrect="off" autocapitalize="none" spellcheck="false" aria-describedby="req-email-hint" data-error="req-email-err">
					<span id="req-email-err" class="error-msg"><?php esc_html_e( 'Enter a valid email address such as name@company.com.', 'domag-holland' ); ?></span>
				</div>

				<div class="form-field">
					<label for="req-country"><?php esc_html_e( 'Country / Target market', 'domag-holland' ); ?></label>
					<input type="text" id="req-country" name="country" autocomplete="country-name" placeholder="e.g. Saudi Arabia, Netherlands">
				</div>

				<div class="form-field">
					<label for="req-type"><?php esc_html_e( 'Enquiry type', 'domag-holland' ); ?></label>
					<select id="req-type" name="type">
						<option value="Product sheets"><?php esc_html_e( 'Product sheets / Dossiers', 'domag-holland' ); ?></option>
						<option value="Ingredient enquiry"><?php esc_html_e( 'Active ingredient enquiry', 'domag-holland' ); ?></option>
						<option value="Distribution"><?php esc_html_e( 'Market distribution enquiry', 'domag-holland' ); ?></option>
					</select>
				</div>

				<div class="form-field">
					<label for="req-product"><?php esc_html_e( 'Product or active ingredient', 'domag-holland' ); ?></label>
					<input type="text" id="req-product" name="product" placeholder="e.g. AMOXICOL FN, Florfenicol">
				</div>

				<div class="form-field form-field-full">
					<label for="req-message"><?php esc_html_e( 'Notes or registration requirements', 'domag-holland' ); ?></label>
					<textarea id="req-message" name="message" placeholder="<?php esc_attr_e( 'Specify pack sizes, regulatory needs, or quantities...', 'domag-holland' ); ?>"></textarea>
				</div>
			</div>

			<div class="dialog-actions">
				<button type="button" class="btn-secondary" data-close-dialog><?php esc_html_e( 'Cancel', 'domag-holland' ); ?></button>
				<button type="submit" class="btn-primary"><?php esc_html_e( 'Submit request', 'domag-holland' ); ?></button>
			</div>
		</form>
	</div>
</dialog>

<!-- Mobile Navigation Drawer Dialog -->
<dialog id="mobile-nav-dialog" class="domag-dialog" closedby="any" aria-labelledby="mobile-nav-title">
	<div class="dialog-header">
		<h1 id="mobile-nav-title" class="dialog-title">DOMAG HOLLAND B.V.</h1>
		<button type="button" class="dialog-close-btn" data-close-dialog aria-label="<?php esc_attr_e( 'Close menu', 'domag-holland' ); ?>">
			<?php echo domag_get_icon_svg( 'close' ); ?>
		</button>
	</div>
	<div class="dialog-body">
		<ul style="list-style:none;padding:0;margin:0 0 18px;display:flex;flex-direction:column;gap:12px;font-weight:700;color:var(--domag-navy);font-size:17px;">
			<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php echo esc_html( $strings['nav_products'] ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php echo esc_html( $strings['nav_ingredients'] ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/saudi-arabia/' ) ); ?>"><?php echo esc_html( $strings['nav_saudi'] ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html( $strings['nav_contact'] ); ?></a></li>
		</ul>
		<button type="button" class="btn-primary" style="width:100%;" data-close-dialog data-open-request data-request-type="Product sheets">
			<?php echo esc_html( $strings['request_sheets'] ); ?>
		</button>
	</div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
