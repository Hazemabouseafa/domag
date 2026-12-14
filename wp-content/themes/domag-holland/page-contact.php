<?php
/**
 * Contact Us Page Template (/contact/) — Matching IDESEN CONTACT-US page
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$address  = domag_get_option( 'footer_address' );
$phone    = domag_get_option( 'footer_phone' );
$whatsapp = preg_replace( '/[^0-9]/', '', domag_get_option( 'footer_whatsapp' ) );
$email    = domag_get_option( 'footer_email' );
?>

<main id="main-content" tabindex="-1">
	<section class="subpage-hero">
		<img src="<?php echo esc_url( domag_get_option( 'facility_image_url' ) ); ?>" alt="" class="subpage-hero-bg">
		<div class="subpage-hero-scrim" aria-hidden="true"></div>
		<div class="subpage-hero-content">
			<h1 class="subpage-hero-title">CONTACT US</h1>
			<p class="subpage-hero-sub"><?php esc_html_e( 'Questions? Feel Free to Reach Out to Our Amsterdam Regulatory & Export Desk.', 'domag-holland' ); ?></p>
		</div>
	</section>

	<nav class="breadcrumb-bar" aria-label="<?php esc_attr_e( 'Breadcrumb', 'domag-holland' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo domag_get_icon_svg( 'home' ); ?> <span>HOME</span></a>
		<span aria-hidden="true">&gt;</span>
		<span>CONTACT US</span>
	</nav>

	<section class="subpage-main">
		<div class="ids-container">
			<div class="contact-4cards">
				<div class="contact-info-box">
					<div class="contact-info-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'mail' ); ?></div>
					<h2 style="margin:0 0 6px;font-size:17px;">Email</h2>
					<a href="mailto:<?php echo esc_attr( $email ); ?>" style="color:var(--ids-blue);font-weight:600;"><?php echo esc_html( $email ); ?></a>
				</div>
				<div class="contact-info-box">
					<div class="contact-info-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'whatsapp' ); ?></div>
					<h2 style="margin:0 0 6px;font-size:17px;">WhatsApp</h2>
					<a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener" style="color:var(--ids-blue);font-weight:600;">+<?php echo esc_html( $whatsapp ); ?></a>
				</div>
				<div class="contact-info-box">
					<div class="contact-info-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'phone' ); ?></div>
					<h2 style="margin:0 0 6px;font-size:17px;">Tel</h2>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" style="color:var(--ids-blue);font-weight:600;"><?php echo esc_html( $phone ); ?></a>
				</div>
				<div class="contact-info-box">
					<div class="contact-info-icon" aria-hidden="true"><?php echo domag_get_icon_svg( 'pin' ); ?></div>
					<h2 style="margin:0 0 6px;font-size:17px;">Address</h2>
					<p style="margin:0;font-size:13.5px;color:var(--ids-text-muted);"><?php echo esc_html( $address ); ?></p>
				</div>
			</div>

			<div class="contact-split-map">
				<div>
					<h2 class="section-heading" style="margin-bottom:14px;">Send Us Your Inquiry</h2>
					<form class="domag-form" novalidate>
						<div class="form-feedback" role="status" aria-live="polite" hidden></div>
						<input type="hidden" name="type" value="Contact Us Inquiry">
						<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="visually-hidden">

						<div class="form-grid">
							<div class="form-field">
								<label for="ct-name"><?php esc_html_e( 'Name', 'domag-holland' ); ?></label>
								<input type="text" id="ct-name" name="name" autocomplete="name">
							</div>
							<div class="form-field">
								<label for="ct-phone"><?php esc_html_e( 'Phone / WhatsApp', 'domag-holland' ); ?> *</label>
								<input type="tel" id="ct-phone" name="phone" required autocomplete="tel" data-error="ct-phone-err">
								<span id="ct-phone-err" class="error-msg"><?php esc_html_e( 'Please enter a phone number.', 'domag-holland' ); ?></span>
							</div>
							<div class="form-field">
								<label for="ct-company"><?php esc_html_e( 'Company / Est.', 'domag-holland' ); ?></label>
								<input type="text" id="ct-company" name="company" autocomplete="organization">
							</div>
							<div class="form-field">
								<label for="ct-email"><?php esc_html_e( 'Email', 'domag-holland' ); ?> *</label>
								<input type="email" id="ct-email" name="email" required autocomplete="email" data-error="ct-email-err">
								<span id="ct-email-err" class="error-msg"><?php esc_html_e( 'Please enter a valid email.', 'domag-holland' ); ?></span>
							</div>
							<div class="form-field form-field-full">
								<label for="ct-msg"><?php esc_html_e( 'Message', 'domag-holland' ); ?></label>
								<textarea id="ct-msg" name="message" rows="4"></textarea>
							</div>
						</div>
						<div style="margin-top:16px;">
							<button type="submit" class="ids-pill-cta"><?php esc_html_e( 'SUBMIT', 'domag-holland' ); ?></button>
						</div>
					</form>
				</div>

				<div style="border-radius:10px;overflow:hidden;border:1px solid var(--ids-border);min-height:360px;background:#E5ECF4;">
					<iframe
						title="DOMAG Holland B.V. Amsterdam Location Map"
						src="https://www.openstreetmap.org/export/embed.html?bbox=4.8885%2C52.3680%2C4.8965%2C52.3728&amp;layer=mapnik&amp;marker=52.3704%2C4.8925"
						style="width:100%;height:100%;min-height:360px;border:0;display:block;"
						loading="lazy"
					></iframe>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
