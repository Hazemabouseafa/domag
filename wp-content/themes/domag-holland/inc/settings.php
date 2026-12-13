<?php
/**
 * DOMAG Holland B.V. Site Settings Admin Page & WordPress Customizer
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default theme options matching the DOMAG reference design.
 */
function domag_default_options() {
	return array(
		'site_logo_url'        => get_template_directory_uri() . '/assets/images/domag-logo.png',
		'hero_eyebrow'         => 'DOMAG HOLLAND B.V. · AMSTERDAM',
		'hero_title'           => "Veterinary medicines &\nanimal nutrition",
		'hero_subtitle'        => 'Explore the DOMAG portfolio by product, active ingredient or dosage form. Contact our Amsterdam office for information specific to your market.',
		'hero_cta_primary'     => 'Explore the catalogue',
		'hero_cta_secondary'   => 'Ingredient enquiries',
		'hero_image_url'       => get_template_directory_uri() . '/assets/images/hero-veterinarian.jpg',
		'stat_records_num'     => '50',
		'stat_records_auto'    => '0',
		'stat_records_label'   => "catalogue records\nfor review",
		'stat_categories_num'  => '6',
		'stat_categories_auto' => '1',
		'stat_categories_label'=> "product\ncategories",
		'stats_footnote'       => 'Catalogue names do not represent distinct registrations.',
		'ingredient_title'     => 'Ingredient enquiries',
		'ingredient_list'      => 'Florfenicol · Ivermectin · Vitamin E · DL-methionine',
		'sa_title'             => 'Distribution in Saudi Arabia',
		'sa_partner'           => 'Arabian Ebel Commercial Est. · Hafr Al Batin',
		'sa_period'            => 'Agency certificate period: 2024–2034',
		'footer_company'       => 'DOMAG HOLLAND B.V.',
		'footer_address'       => 'Rokin 99, 1012 KM Amsterdam, The Netherlands',
		'footer_phone'         => '+31 20 626 6749',
		'footer_email'         => 'info@domag.org',
	);
}

/**
 * Get an option value with fallback to default.
 */
function domag_get_option( $key ) {
	$defaults = domag_default_options();
	$saved    = get_option( 'domag_site_settings', array() );
	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	return $defaults[ $key ] ?? '';
}

/**
 * Register DOMAG Settings admin page.
 */
function domag_register_settings_page() {
	add_menu_page(
		__( 'DOMAG Settings', 'domag-holland' ),
		__( 'DOMAG Settings', 'domag-holland' ),
		'manage_options',
		'domag-settings',
		'domag_render_settings_page',
		'dashicons-admin-generic',
		7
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
	foreach ( $defaults as $key => $default ) {
		if ( 'hero_image_url' === $key || 'site_logo_url' === $key ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( wp_unslash( $input[ $key ] ) ) : $default;
		} elseif ( 'stat_records_auto' === $key || 'stat_categories_auto' === $key ) {
			$clean[ $key ] = ! empty( $input[ $key ] ) ? '1' : '0';
		} elseif ( in_array( $key, array( 'hero_title', 'hero_subtitle', 'stat_records_label', 'stat_categories_label' ), true ) ) {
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
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'DOMAG Holland B.V. — Homepage & Corporate Settings', 'domag-holland' ); ?></h1>
		<p><?php esc_html_e( 'Edit any text, banner photo, statistics, Saudi Arabia distribution card, or footer contact details shown on the website.', 'domag-holland' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'domag_site_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr><th colspan="2"><h2><?php esc_html_e( 'Brand Logo', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="site_logo_url"><?php esc_html_e( 'Header Logo Image', 'domag-holland' ); ?></label></th>
					<td>
						<input type="url" id="site_logo_url" name="domag_site_settings[site_logo_url]" value="<?php echo esc_attr( $opts['site_logo_url'] ); ?>" class="regular-text">
						<button type="button" class="button domag-media-upload" data-target="#site_logo_url" data-title="<?php esc_attr_e( 'Choose Site Logo', 'domag-holland' ); ?>"><?php esc_html_e( 'Select / Upload Logo', 'domag-holland' ); ?></button>
					</td>
				</tr>
				<tr><th colspan="2"><h2><?php esc_html_e( 'Hero Section', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="hero_eyebrow"><?php esc_html_e( 'Eyebrow Text', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_eyebrow" name="domag_site_settings[hero_eyebrow]" value="<?php echo esc_attr( $opts['hero_eyebrow'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_title"><?php esc_html_e( 'Main Headline', 'domag-holland' ); ?></label></th>
					<td><textarea id="hero_title" name="domag_site_settings[hero_title]" rows="2" class="large-text"><?php echo esc_textarea( $opts['hero_title'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_subtitle"><?php esc_html_e( 'Subtitle Paragraph', 'domag-holland' ); ?></label></th>
					<td><textarea id="hero_subtitle" name="domag_site_settings[hero_subtitle]" rows="3" class="large-text"><?php echo esc_textarea( $opts['hero_subtitle'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_image_url"><?php esc_html_e( 'Hero Photo', 'domag-holland' ); ?></label></th>
					<td>
						<input type="url" id="hero_image_url" name="domag_site_settings[hero_image_url]" value="<?php echo esc_attr( $opts['hero_image_url'] ); ?>" class="regular-text">
						<button type="button" class="button domag-media-upload" data-target="#hero_image_url" data-title="<?php esc_attr_e( 'Choose Hero Image', 'domag-holland' ); ?>"><?php esc_html_e( 'Select / Upload Image', 'domag-holland' ); ?></button>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_cta_primary"><?php esc_html_e( 'Primary CTA Label', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_cta_primary" name="domag_site_settings[hero_cta_primary]" value="<?php echo esc_attr( $opts['hero_cta_primary'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_cta_secondary"><?php esc_html_e( 'Secondary CTA Label', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="hero_cta_secondary" name="domag_site_settings[hero_cta_secondary]" value="<?php echo esc_attr( $opts['hero_cta_secondary'] ); ?>" class="regular-text"></td>
				</tr>

				<tr><th colspan="2"><h2><?php esc_html_e( 'Catalogue Summary Strip', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="stat_records_num"><?php esc_html_e( 'Records Number', 'domag-holland' ); ?></label></th>
					<td>
						<input type="text" id="stat_records_num" name="domag_site_settings[stat_records_num]" value="<?php echo esc_attr( $opts['stat_records_num'] ); ?>" class="small-text">
						<label style="margin-left:12px;">
							<input type="checkbox" name="domag_site_settings[stat_records_auto]" value="1" <?php checked( $opts['stat_records_auto'], '1' ); ?>>
							<?php esc_html_e( 'Auto-count published products', 'domag-holland' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="stat_records_label"><?php esc_html_e( 'Records Label', 'domag-holland' ); ?></label></th>
					<td><textarea id="stat_records_label" name="domag_site_settings[stat_records_label]" rows="2" class="regular-text"><?php echo esc_textarea( $opts['stat_records_label'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="stat_categories_num"><?php esc_html_e( 'Categories Number', 'domag-holland' ); ?></label></th>
					<td>
						<input type="text" id="stat_categories_num" name="domag_site_settings[stat_categories_num]" value="<?php echo esc_attr( $opts['stat_categories_num'] ); ?>" class="small-text">
						<label style="margin-left:12px;">
							<input type="checkbox" name="domag_site_settings[stat_categories_auto]" value="1" <?php checked( $opts['stat_categories_auto'], '1' ); ?>>
							<?php esc_html_e( 'Auto-count product categories', 'domag-holland' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="stat_categories_label"><?php esc_html_e( 'Categories Label', 'domag-holland' ); ?></label></th>
					<td><textarea id="stat_categories_label" name="domag_site_settings[stat_categories_label]" rows="2" class="regular-text"><?php echo esc_textarea( $opts['stat_categories_label'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="stats_footnote"><?php esc_html_e( 'Stats Footnote', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="stats_footnote" name="domag_site_settings[stats_footnote]" value="<?php echo esc_attr( $opts['stats_footnote'] ); ?>" class="large-text"></td>
				</tr>

				<tr><th colspan="2"><h2><?php esc_html_e( 'Feature Cards (Ingredients & Saudi Arabia)', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="ingredient_title"><?php esc_html_e( 'Ingredient Card Title', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="ingredient_title" name="domag_site_settings[ingredient_title]" value="<?php echo esc_attr( $opts['ingredient_title'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ingredient_list"><?php esc_html_e( 'Ingredient List', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="ingredient_list" name="domag_site_settings[ingredient_list]" value="<?php echo esc_attr( $opts['ingredient_list'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="sa_title"><?php esc_html_e( 'Saudi Arabia Card Title', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="sa_title" name="domag_site_settings[sa_title]" value="<?php echo esc_attr( $opts['sa_title'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="sa_partner"><?php esc_html_e( 'Saudi Distributor Name & City', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="sa_partner" name="domag_site_settings[sa_partner]" value="<?php echo esc_attr( $opts['sa_partner'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="sa_period"><?php esc_html_e( 'Agency Certificate Period', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="sa_period" name="domag_site_settings[sa_period]" value="<?php echo esc_attr( $opts['sa_period'] ); ?>" class="regular-text"></td>
				</tr>

				<tr><th colspan="2"><h2><?php esc_html_e( 'Footer Contact Bar', 'domag-holland' ); ?></h2></th></tr>
				<tr>
					<th scope="row"><label for="footer_company"><?php esc_html_e( 'Company Name', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_company" name="domag_site_settings[footer_company]" value="<?php echo esc_attr( $opts['footer_company'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_address"><?php esc_html_e( 'Office Address', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_address" name="domag_site_settings[footer_address]" value="<?php echo esc_attr( $opts['footer_address'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_phone"><?php esc_html_e( 'Phone Number', 'domag-holland' ); ?></label></th>
					<td><input type="text" id="footer_phone" name="domag_site_settings[footer_phone]" value="<?php echo esc_attr( $opts['footer_phone'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="footer_email"><?php esc_html_e( 'Contact Email', 'domag-holland' ); ?></label></th>
					<td><input type="email" id="footer_email" name="domag_site_settings[footer_email]" value="<?php echo esc_attr( $opts['footer_email'] ); ?>" class="regular-text"></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save DOMAG Settings', 'domag-holland' ) ); ?>
		</form>
	</div>
	<?php
}
