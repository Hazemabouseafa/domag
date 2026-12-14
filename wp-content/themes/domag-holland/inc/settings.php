<?php
/**
 * DOMAG Holland B.V. Site Settings Admin Page
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function domag_default_options() {
	$img = get_template_directory_uri() . '/assets/images';
	return array(
		'site_logo_url'         => $img . '/domag-logo.png',
		'site_logo_white_url'   => $img . '/domag-logo-white.png',
		'hero_eyebrow'          => 'DOMAG HOLLAND B.V. · AMSTERDAM',
		'hero_title'            => 'INNOVATIVE VETERINARY MEDICINES TO BUILD A HEALTHY FUTURE',
		'hero_slide2_eyebrow'   => 'EUROPEAN GMP FORMULATIONS · GLOBAL ANIMAL HEALTH',
		'hero_slide2_title'     => 'INTEGRATING SCIENCE AND NUTRITION FOR MODERN LIVESTOCK CARE',
		'hero_subtitle'         => 'Explore the DOMAG portfolio by product, active ingredient or dosage form. Contact our Amsterdam office for information specific to your market.',
		'hero_image_url'        => $img . '/hero-lab.jpg',
		'hero_slide2_image_url' => $img . '/hero-veterinarian.jpg',
		'facility_image_url'    => $img . '/facility-aerial.jpg',
		'pasture_image_url'     => $img . '/pasture-cattle.jpg',
		'packshot_image_url'    => $img . '/packshot-vet.jpg',
		// About Us & 4 Stat Counters
		'about_p1'              => 'DOMAG Holland B.V. is a Dutch veterinary pharmaceutical and animal nutrition company headquartered in Amsterdam, integrating active ingredient sourcing, formulation development, regulatory documentation, and global livestock distribution.',
		'about_p2'              => 'Our portfolio spans sterile injectable antibiotics, non-steroidal anti-inflammatories, broad-spectrum antiparasitics, oral solutions, water-soluble powders, and vitamin-mineral concentrates — serving dairy, beef, camelid, sheep, goat, and poultry producers across Europe and the Middle East.',
		'stat_1_num'            => '50',
		'stat_1_plus'           => '+',
		'stat_1_label'          => 'Catalogue Formulations & Records',
		'stat_2_num'            => '6',
		'stat_2_plus'           => '',
		'stat_2_label'          => 'Therapeutic Veterinary Categories',
		'stat_3_num'            => '10',
		'stat_3_plus'           => 'yr',
		'stat_3_label'          => 'Saudi Agency Period (2024–2034)',
		'stat_4_num'            => '100',
		'stat_4_plus'           => '%',
		'stat_4_label'          => 'Batch Quality & COA Verification',
		// 3-Pillar Campus Banner
		'pillar_banner_title'   => 'DOMAG Holland B.V. — Amsterdam Veterinary Science',
		'pillar_1_title'        => 'Efficient Service',
		'pillar_1_desc'         => 'Dedicated regulatory dossiers, fast technical sheets, and responsive export support from Amsterdam.',
		'pillar_2_title'        => 'Technological Innovation',
		'pillar_2_desc'         => 'High-bioavailability veterinary medicines and chelated nutritional blends engineered for modern farms.',
		'pillar_3_title'        => 'Quality Assurance',
		'pillar_3_desc'         => 'Produced under strict EU-GMP standards with complete raw-material and finished-batch COA traceability.',
		// Ingredient & Saudi Arabia details
		'ingredient_title'      => 'Ingredient enquiries',
		'ingredient_list'       => 'Florfenicol · Ivermectin · Vitamin E · DL-methionine',
		'sa_title'              => 'Distribution in Saudi Arabia',
		'sa_partner'            => 'Arabian Ebel Commercial Est. · Hafr Al Batin',
		'sa_period'             => 'Agency certificate period: 2024–2034',
		// Footer & Quick Contact Channels
		'footer_company'        => 'DOMAG HOLLAND B.V.',
		'footer_address'        => 'Rokin 99, 1012 KM Amsterdam, The Netherlands',
		'footer_phone'          => '+31 20 626 6749',
		'footer_whatsapp'       => '+31206266749',
		'footer_email'          => 'info@domag.org',
		'facebook_url'          => 'https://domag.org',
	);
}

function domag_get_option( $key ) {
	$defaults = domag_default_options();
	$saved    = get_option( 'domag_site_settings', array() );
	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	return $defaults[ $key ] ?? '';
}

function domag_register_settings_page() {
	add_menu_page(
		__( 'DOMAG Settings', 'domag-holland' ),
		__( 'DOMAG Settings', 'domag-holland' ),
		'manage_options',
		'domag-settings',
		'domag_render_settings_page',
		'dashicons-admin-generic',
		9
	);
}
add_action( 'admin_menu', 'domag_register_settings_page' );

function domag_register_settings_fields() {
	register_setting(
		'domag_site_settings_group',
		'domag_site_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'domag_sanitize_settings',
		)
	);
}
add_action( 'admin_init', 'domag_register_settings_fields' );

function domag_sanitize_settings( $input ) {
	$defaults = domag_default_options();
	$clean    = array();
	$url_keys = array( 'site_logo_url', 'site_logo_white_url', 'hero_image_url', 'hero_slide2_image_url', 'facility_image_url', 'pasture_image_url', 'packshot_image_url', 'facebook_url' );
	$txt_area = array( 'hero_title', 'hero_slide2_title', 'hero_subtitle', 'about_p1', 'about_p2', 'pillar_1_desc', 'pillar_2_desc', 'pillar_3_desc' );

	foreach ( $defaults as $key => $default ) {
		if ( in_array( $key, $url_keys, true ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( wp_unslash( $input[ $key ] ) ) : $default;
		} elseif ( in_array( $key, $txt_area, true ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_textarea_field( wp_unslash( $input[ $key ] ) ) : $default;
		} elseif ( 'footer_email' === $key ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_email( wp_unslash( $input[ $key ] ) ) : $default;
		} else {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( wp_unslash( $input[ $key ] ) ) : $default;
		}
	}
	return $clean;
}

function domag_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = array();
	foreach ( array_keys( domag_default_options() ) as $key ) {
		$opts[ $key ] = domag_get_option( $key );
	}
	$image_fields = array(
		'site_logo_url'         => __( 'Header / Card Logo (Dark Ink)', 'domag-holland' ),
		'site_logo_white_url'   => __( 'Overlay Header / Footer Logo (White Ink)', 'domag-holland' ),
		'hero_image_url'        => __( 'Hero Slide 1 Image', 'domag-holland' ),
		'hero_slide2_image_url' => __( 'Hero Slide 2 Image', 'domag-holland' ),
		'facility_image_url'    => __( 'Facility Campus Aerial Banner', 'domag-holland' ),
		'pasture_image_url'     => __( 'Pasture Cattle Banner & Footer Background', 'domag-holland' ),
		'packshot_image_url'    => __( 'Default Product Packshot Image', 'domag-holland' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'DOMAG Holland B.V. — Site & Brand Settings', 'domag-holland' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'domag_site_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr><th colspan="2"><h2><?php esc_html_e( 'Brand Logos & Banner Media', 'domag-holland' ); ?></h2></th></tr>
				<?php foreach ( $image_fields as $key => $label ) : ?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<input type="url" id="<?php echo esc_attr( $key ); ?>" name="domag_site_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $opts[ $key ] ); ?>" class="regular-text">
							<button type="button" class="button domag-media-upload" data-target="#<?php echo esc_attr( $key ); ?>"><?php esc_html_e( 'Select Image', 'domag-holland' ); ?></button>
						</td>
					</tr>
				<?php endforeach; ?>

				<tr><th colspan="2"><h2><?php esc_html_e( 'Hero Slider Headlines', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="hero_eyebrow"><?php esc_html_e( 'Slide 1 Eyebrow', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_eyebrow" name="domag_site_settings[hero_eyebrow]" value="<?php echo esc_attr( $opts['hero_eyebrow'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_title"><?php esc_html_e( 'Slide 1 Headline', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_title" name="domag_site_settings[hero_title]" value="<?php echo esc_attr( $opts['hero_title'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_slide2_eyebrow"><?php esc_html_e( 'Slide 2 Eyebrow', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_slide2_eyebrow" name="domag_site_settings[hero_slide2_eyebrow]" value="<?php echo esc_attr( $opts['hero_slide2_eyebrow'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_slide2_title"><?php esc_html_e( 'Slide 2 Headline', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_slide2_title" name="domag_site_settings[hero_slide2_title]" value="<?php echo esc_attr( $opts['hero_slide2_title'] ); ?>" class="large-text"></td>
				</tr>

				<tr><th colspan="2"><h2><?php esc_html_e( 'About Us & 4 Stat Counters', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="about_p1"><?php esc_html_e( 'About Paragraph 1', 'domag-holland' ); ?></label></th>
					<td><textarea id="about_p1" name="domag_site_settings[about_p1]" rows="3" class="large-text"><?php echo esc_textarea( $opts['about_p1'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="about_p2"><?php esc_html_e( 'About Paragraph 2', 'domag-holland' ); ?></label></th>
					<td><textarea id="about_p2" name="domag_site_settings[about_p2]" rows="3" class="large-text"><?php echo esc_textarea( $opts['about_p2'] ); ?></textarea></td>
				</tr>
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( sprintf( __( 'Stat Counter %d', 'domag-holland' ), $i ) ); ?></th>
						<td>
							<input type="text" name="domag_site_settings[stat_<?php echo $i; ?>_num]" value="<?php echo esc_attr( $opts[ "stat_{$i}_num" ] ); ?>" class="small-text" placeholder="50">
							<input type="text" name="domag_site_settings[stat_<?php echo $i; ?>_plus]" value="<?php echo esc_attr( $opts[ "stat_{$i}_plus" ] ); ?>" class="small-text" placeholder="+">
							<input type="text" name="domag_site_settings[stat_<?php echo $i; ?>_label]" value="<?php echo esc_attr( $opts[ "stat_{$i}_label" ] ); ?>" class="regular-text" placeholder="Label">
						</td>
					</tr>
				<?php endfor; ?>

				<tr><th colspan="2"><h2><?php esc_html_e( 'Ingredients & Saudi Arabia Partner', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="ingredient_list"><?php esc_html_e( 'Key Active Ingredients', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="ingredient_list" name="domag_site_settings[ingredient_list]" value="<?php echo esc_attr( $opts['ingredient_list'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="sa_partner"><?php esc_html_e( 'Saudi Distributor', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="sa_partner" name="domag_site_settings[sa_partner]" value="<?php echo esc_attr( $opts['sa_partner'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="sa_period"><?php esc_html_e( 'Agency Certificate Period', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="sa_period" name="domag_site_settings[sa_period]" value="<?php echo esc_attr( $opts['sa_period'] ); ?>" class="regular-text"></td>
				</tr>

				<tr><th colspan="2"><h2><?php esc_html_e( 'Amsterdam HQ & Contact Channels', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="footer_company"><?php esc_html_e( 'Company Name', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_company" name="domag_site_settings[footer_company]" value="<?php echo esc_attr( $opts['footer_company'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_address"><?php esc_html_e( 'Address', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_address" name="domag_site_settings[footer_address]" value="<?php echo esc_attr( $opts['footer_address'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_phone"><?php esc_html_e( 'Telephone', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_phone" name="domag_site_settings[footer_phone]" value="<?php echo esc_attr( $opts['footer_phone'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_whatsapp"><?php esc_html_e( 'WhatsApp Number (digits with country code)', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_whatsapp" name="domag_site_settings[footer_whatsapp]" value="<?php echo esc_attr( $opts['footer_whatsapp'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_email"><?php esc_html_e( 'Email', 'domag-holland' ); ?></label></th>
					<td><input type="email" id="footer_email" name="domag_site_settings[footer_email]" value="<?php echo esc_attr( $opts['footer_email'] ); ?>" class="regular-text"></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save DOMAG Settings', 'domag-holland' ) ); ?>
		</form>
	</div>
	<?php
}
