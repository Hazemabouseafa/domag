<?php
/**
 * Custom Post Types, Taxonomy, Meta Boxes & Admin Columns for DOMAG Holland B.V.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register DOMAG Products, Videos, Certificates, Enquiries CPTs and Product Categories taxonomy.
 */
function domag_register_post_types_and_taxonomies() {
	// 1. Veterinary Products CPT
	register_post_type(
		'domag_product',
		array(
			'labels'       => array(
				'name'               => __( 'Products', 'domag-holland' ),
				'singular_name'      => __( 'Product', 'domag-holland' ),
				'menu_name'          => __( 'DOMAG Products', 'domag-holland' ),
				'add_new'            => __( 'Add New Product', 'domag-holland' ),
				'add_new_item'       => __( 'Add New Product', 'domag-holland' ),
				'edit_item'          => __( 'Edit Product', 'domag-holland' ),
				'new_item'           => __( 'New Product', 'domag-holland' ),
				'view_item'          => __( 'View Product', 'domag-holland' ),
				'all_items'          => __( 'All Products', 'domag-holland' ),
				'search_items'       => __( 'Search Products', 'domag-holland' ),
				'not_found'          => __( 'No products found.', 'domag-holland' ),
				'not_found_in_trash' => __( 'No products found in Trash.', 'domag-holland' ),
			),
			'public'       => true,
			'has_archive'  => 'products',
			'rewrite'      => array( 'slug' => 'product', 'with_front' => false ),
			'menu_icon'    => 'dashicons-products',
			'menu_position'=> 5,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	// 2. Product Categories Taxonomy
	register_taxonomy(
		'domag_category',
		'domag_product',
		array(
			'labels'            => array(
				'name'          => __( 'Product Categories', 'domag-holland' ),
				'singular_name' => __( 'Product Category', 'domag-holland' ),
				'all_items'     => __( 'All Categories', 'domag-holland' ),
				'edit_item'     => __( 'Edit Category', 'domag-holland' ),
				'add_new_item'  => __( 'Add New Category', 'domag-holland' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'product-category', 'with_front' => false ),
		)
	);

	// 3. Videos CPT
	register_post_type(
		'domag_video',
		array(
			'labels'       => array(
				'name'          => __( 'Videos', 'domag-holland' ),
				'singular_name' => __( 'Video', 'domag-holland' ),
				'menu_name'     => __( 'DOMAG Videos', 'domag-holland' ),
				'add_new'       => __( 'Add New Video', 'domag-holland' ),
				'all_items'     => __( 'All Videos', 'domag-holland' ),
			),
			'public'       => true,
			'has_archive'  => 'video',
			'rewrite'      => array( 'slug' => 'video-item', 'with_front' => false ),
			'menu_icon'    => 'dashicons-video-alt3',
			'menu_position'=> 6,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	// 4. Certificates & Honors CPT
	register_post_type(
		'domag_certificate',
		array(
			'labels'       => array(
				'name'          => __( 'Certificates', 'domag-holland' ),
				'singular_name' => __( 'Certificate', 'domag-holland' ),
				'menu_name'     => __( 'Certificates', 'domag-holland' ),
				'add_new'       => __( 'Add Certificate', 'domag-holland' ),
				'all_items'     => __( 'All Certificates', 'domag-holland' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-awards',
			'menu_position'=> 7,
			'supports'     => array( 'title', 'thumbnail', 'excerpt' ),
		)
	);

	// 5. Enquiries / Sheet Requests CPT (Admin Inbox)
	register_post_type(
		'domag_enquiry',
		array(
			'labels'       => array(
				'name'          => __( 'Product Requests', 'domag-holland' ),
				'singular_name' => __( 'Product Request', 'domag-holland' ),
				'menu_name'     => __( 'Sheet Requests', 'domag-holland' ),
				'all_items'     => __( 'All Requests', 'domag-holland' ),
				'view_item'     => __( 'View Request', 'domag-holland' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position'=> 8,
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
			'supports'     => array( 'title' ),
		)
	);
}
add_action( 'init', 'domag_register_post_types_and_taxonomies' );

/**
 * Add custom meta boxes.
 */
function domag_add_meta_boxes() {
	add_meta_box(
		'domag_product_details',
		__( 'DOMAG Product Specifications & Datasheet', 'domag-holland' ),
		'domag_render_product_meta_box',
		'domag_product',
		'normal',
		'high'
	);

	add_meta_box(
		'domag_video_details',
		__( 'Video Media Details', 'domag-holland' ),
		'domag_render_video_meta_box',
		'domag_video',
		'normal',
		'high'
	);

	add_meta_box(
		'domag_cert_details',
		__( 'Certificate / Honor Details', 'domag-holland' ),
		'domag_render_cert_meta_box',
		'domag_certificate',
		'normal',
		'high'
	);

	add_meta_box(
		'domag_enquiry_details',
		__( 'Submitted Request Details', 'domag-holland' ),
		'domag_render_enquiry_meta_box',
		'domag_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'domag_add_meta_boxes' );

/**
 * Render Product specification meta box.
 */
function domag_render_product_meta_box( $post ) {
	wp_nonce_field( 'domag_save_product_meta', 'domag_product_meta_nonce' );

	$fields = array(
		'active_ingredients'   => get_post_meta( $post->ID, '_domag_active_ingredients', true ),
		'active_pill'          => get_post_meta( $post->ID, '_domag_active_pill', true ),
		'dosage_form'          => get_post_meta( $post->ID, '_domag_dosage_form', true ),
		'target_species'       => get_post_meta( $post->ID, '_domag_target_species', true ),
		'pack_sizes'           => get_post_meta( $post->ID, '_domag_pack_sizes', true ),
		'ref_code'             => get_post_meta( $post->ID, '_domag_ref_code', true ),
		'clinical_tags'        => get_post_meta( $post->ID, '_domag_clinical_tags', true ),
		'indications_title'    => get_post_meta( $post->ID, '_domag_indications_title', true ) ?: 'Indications',
		'indications'          => get_post_meta( $post->ID, '_domag_indications', true ),
		'what_ingredients_do'  => get_post_meta( $post->ID, '_domag_what_ingredients_do', true ),
		'key_benefits'         => get_post_meta( $post->ID, '_domag_key_benefits', true ),
		'composition_rows'     => get_post_meta( $post->ID, '_domag_composition_rows', true ),
		'composition_other'    => get_post_meta( $post->ID, '_domag_composition_other', true ),
		'dosage_title'         => get_post_meta( $post->ID, '_domag_dosage_title', true ) ?: 'Dosage and administration',
		'dosage_list'          => get_post_meta( $post->ID, '_domag_dosage_list', true ),
		'withdrawal_storage'   => get_post_meta( $post->ID, '_domag_withdrawal_storage', true ),
		'precautions'          => get_post_meta( $post->ID, '_domag_precautions', true ),
		'sheet_pdf_url'        => get_post_meta( $post->ID, '_domag_sheet_pdf_url', true ),
		'packshot_file'        => get_post_meta( $post->ID, '_domag_packshot_file', true ),
		'pdf_file'             => get_post_meta( $post->ID, '_domag_pdf_file', true ),
		'featured_home'        => get_post_meta( $post->ID, '_domag_featured_home', true ),
		'display_order'        => get_post_meta( $post->ID, '_domag_display_order', true ),
	);
	if ( '' === $fields['display_order'] ) {
		$fields['display_order'] = 10;
	}
	?>
	<style>
		.domag-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; padding-top: 6px; }
		.domag-meta-field { display: flex; flex-direction: column; gap: 5px; }
		.domag-meta-field.full { grid-column: 1 / -1; }
		.domag-meta-field label { font-weight: 600; color: #005CAC; }
		.domag-meta-field input[type="text"],
		.domag-meta-field input[type="url"],
		.domag-meta-field input[type="number"],
		.domag-meta-field textarea { width: 100%; padding: 7px 10px; }
		.domag-pdf-row { display: flex; gap: 8px; align-items: center; }
		.domag-meta-help { color: #64748b; font-size: 12px; margin: 0; }
	</style>
	<div class="domag-meta-grid">
		<div class="domag-meta-field full">
			<label for="domag_active_ingredients"><?php esc_html_e( 'Active Ingredients (shown on cards & searchable)', 'domag-holland' ); ?></label>
			<input type="text" id="domag_active_ingredients" name="domag_active_ingredients" value="<?php echo esc_attr( $fields['active_ingredients'] ); ?>" placeholder="e.g. Amoxicillin · Colistin · Flunixin">
		</div>

		<div class="domag-meta-field">
			<label for="domag_dosage_form"><?php esc_html_e( 'Dosage Form / Strength', 'domag-holland' ); ?></label>
			<input type="text" id="domag_dosage_form" name="domag_dosage_form" value="<?php echo esc_attr( $fields['dosage_form'] ); ?>" placeholder="e.g. 150 mg/ml Suspension for Injection">
		</div>

		<div class="domag-meta-field">
			<label for="domag_target_species"><?php esc_html_e( 'Target Species', 'domag-holland' ); ?></label>
			<input type="text" id="domag_target_species" name="domag_target_species" value="<?php echo esc_attr( $fields['target_species'] ); ?>" placeholder="e.g. Cattle, Sheep, Goats, Poultry">
		</div>

		<div class="domag-meta-field">
			<label for="domag_pack_sizes"><?php esc_html_e( 'Pack Sizes', 'domag-holland' ); ?></label>
			<input type="text" id="domag_pack_sizes" name="domag_pack_sizes" value="<?php echo esc_attr( $fields['pack_sizes'] ); ?>" placeholder="e.g. 100 ml vial, 1 L bottle">
		</div>

		<div class="domag-meta-field">
			<label for="domag_ref_code"><?php esc_html_e( 'Catalogue / Reference Code', 'domag-holland' ); ?></label>
			<input type="text" id="domag_ref_code" name="domag_ref_code" value="<?php echo esc_attr( $fields['ref_code'] ); ?>" placeholder="e.g. DMG-INJ-001">
		</div>

		<div class="domag-meta-field full">
			<label for="domag_indications"><?php esc_html_e( 'Clinical Indications & Administration', 'domag-holland' ); ?></label>
			<textarea id="domag_indications" name="domag_indications" rows="2" placeholder="Indicated for respiratory, enteric, and post-partum bacterial infections..."><?php echo esc_textarea( $fields['indications'] ); ?></textarea>
		</div>

		<div class="domag-meta-field full">
			<label for="domag_composition_rows"><?php esc_html_e( 'Composition Rows (one per line: Ingredient | Amount | Role/Note)', 'domag-holland' ); ?></label>
			<textarea id="domag_composition_rows" name="domag_composition_rows" rows="4" placeholder="Tylosin | 100 mg/ml | Macrolide, active against Gram-positive bacteria and mycoplasma."><?php echo esc_textarea( $fields['composition_rows'] ); ?></textarea>
		</div>

		<div class="domag-meta-field full">
			<label for="domag_composition_other"><?php esc_html_e( 'Other Composition Ingredients Note (Optional)', 'domag-holland' ); ?></label>
			<input type="text" id="domag_composition_other" name="domag_composition_other" value="<?php echo esc_attr( $fields['composition_other'] ); ?>">
		</div>

		<div class="domag-meta-field full">
			<label for="domag_what_ingredients_do"><?php esc_html_e( 'What the Ingredients Do (one per line, optional)', 'domag-holland' ); ?></label>
			<textarea id="domag_what_ingredients_do" name="domag_what_ingredients_do" rows="2"><?php echo esc_textarea( $fields['what_ingredients_do'] ); ?></textarea>
		</div>

		<div class="domag-meta-field full">
			<label for="domag_key_benefits"><?php esc_html_e( 'Key Benefits (one bullet per line)', 'domag-holland' ); ?></label>
			<textarea id="domag_key_benefits" name="domag_key_benefits" rows="3"><?php echo esc_textarea( $fields['key_benefits'] ); ?></textarea>
		</div>

		<div class="domag-meta-field full">
			<label for="domag_dosage_list"><?php esc_html_e( 'Dosage & Administration / Dilution Steps (one bullet per line)', 'domag-holland' ); ?></label>
			<textarea id="domag_dosage_list" name="domag_dosage_list" rows="3"><?php echo esc_textarea( $fields['dosage_list'] ); ?></textarea>
		</div>

		<div class="domag-meta-field full">
			<label for="domag_precautions"><?php esc_html_e( 'Precautions (one bullet per line)', 'domag-holland' ); ?></label>
			<textarea id="domag_precautions" name="domag_precautions" rows="3"><?php echo esc_textarea( $fields['precautions'] ); ?></textarea>
		</div>

		<div class="domag-meta-field">
			<label for="domag_clinical_tags"><?php esc_html_e( 'Clinical Focus Tags (comma separated)', 'domag-holland' ); ?></label>
			<input type="text" id="domag_clinical_tags" name="domag_clinical_tags" value="<?php echo esc_attr( $fields['clinical_tags'] ); ?>" placeholder="Respiratory, Udder health, Foot and hoof">
		</div>

		<div class="domag-meta-field">
			<label for="domag_active_pill"><?php esc_html_e( 'Brochure Active Ingredient / Subtitle Pill', 'domag-holland' ); ?></label>
			<input type="text" id="domag_active_pill" name="domag_active_pill" value="<?php echo esc_attr( $fields['active_pill'] ); ?>">
		</div>

		<div class="domag-meta-field full">
			<label for="domag_withdrawal_storage"><?php esc_html_e( 'Withdrawal Period & Storage Conditions', 'domag-holland' ); ?></label>
			<textarea id="domag_withdrawal_storage" name="domag_withdrawal_storage" rows="2" placeholder="Meat: 14 days. Milk: 3 days. Store below 25°C away from light."><?php echo esc_textarea( $fields['withdrawal_storage'] ); ?></textarea>
		</div>

		<div class="domag-meta-field full">
			<label for="domag_sheet_pdf_url"><?php esc_html_e( 'Product Sheet PDF URL (Optional)', 'domag-holland' ); ?></label>
			<div class="domag-pdf-row">
				<input type="url" id="domag_sheet_pdf_url" name="domag_sheet_pdf_url" value="<?php echo esc_attr( $fields['sheet_pdf_url'] ); ?>" placeholder="https://...">
				<button type="button" class="button domag-media-upload" data-target="#domag_sheet_pdf_url" data-title="<?php esc_attr_e( 'Select Product Sheet PDF', 'domag-holland' ); ?>"><?php esc_html_e( 'Upload / Select File', 'domag-holland' ); ?></button>
			</div>
		</div>

		<div class="domag-meta-field">
			<label>
				<input type="checkbox" name="domag_featured_home" value="1" <?php checked( $fields['featured_home'], '1' ); ?>>
				<?php esc_html_e( 'Hot Product (shown in Homepage Carousel & Hot Products tab)', 'domag-holland' ); ?>
			</label>
		</div>

		<div class="domag-meta-field">
			<label for="domag_display_order"><?php esc_html_e( 'Display Order (lower shows first)', 'domag-holland' ); ?></label>
			<input type="number" id="domag_display_order" name="domag_display_order" value="<?php echo esc_attr( $fields['display_order'] ); ?>" min="0" step="1">
		</div>
	</div>
	<?php
}

function domag_save_product_meta( $post_id ) {
	if ( ! isset( $_POST['domag_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['domag_product_meta_nonce'] ) ), 'domag_save_product_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'domag_active_ingredients' => '_domag_active_ingredients',
		'domag_active_pill'        => '_domag_active_pill',
		'domag_dosage_form'        => '_domag_dosage_form',
		'domag_target_species'     => '_domag_target_species',
		'domag_pack_sizes'         => '_domag_pack_sizes',
		'domag_ref_code'           => '_domag_ref_code',
		'domag_clinical_tags'      => '_domag_clinical_tags',
		'domag_composition_other'  => '_domag_composition_other',
	);
	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$textarea_fields = array(
		'domag_indications'         => '_domag_indications',
		'domag_what_ingredients_do' => '_domag_what_ingredients_do',
		'domag_key_benefits'        => '_domag_key_benefits',
		'domag_composition_rows'    => '_domag_composition_rows',
		'domag_dosage_list'         => '_domag_dosage_list',
		'domag_withdrawal_storage'  => '_domag_withdrawal_storage',
		'domag_precautions'         => '_domag_precautions',
	);
	foreach ( $textarea_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	if ( isset( $_POST['domag_sheet_pdf_url'] ) ) {
		update_post_meta( $post_id, '_domag_sheet_pdf_url', esc_url_raw( wp_unslash( $_POST['domag_sheet_pdf_url'] ) ) );
	}

	update_post_meta( $post_id, '_domag_featured_home', isset( $_POST['domag_featured_home'] ) ? '1' : '0' );
	$order = isset( $_POST['domag_display_order'] ) ? absint( $_POST['domag_display_order'] ) : 10;
	update_post_meta( $post_id, '_domag_display_order', $order );
}
add_action( 'save_post_domag_product', 'domag_save_product_meta' );

/**
 * Video Meta Box.
 */
function domag_render_video_meta_box( $post ) {
	wp_nonce_field( 'domag_save_video_meta', 'domag_video_meta_nonce' );
	$url      = get_post_meta( $post->ID, '_domag_video_url', true );
	$duration = get_post_meta( $post->ID, '_domag_video_duration', true );
	$topic    = get_post_meta( $post->ID, '_domag_video_topic', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="domag_video_url"><?php esc_html_e( 'Video URL (YouTube / Vimeo / MP4)', 'domag-holland' ); ?></label></th>
			<td>
				<input type="url" id="domag_video_url" name="domag_video_url" value="<?php echo esc_attr( $url ); ?>" class="large-text" placeholder="https://...">
				<button type="button" class="button domag-media-upload" data-target="#domag_video_url" data-title="<?php esc_attr_e( 'Select Video File', 'domag-holland' ); ?>" style="margin-top:6px;"><?php esc_html_e( 'Upload / Select MP4', 'domag-holland' ); ?></button>
			</td>
		</tr>
		<tr>
			<th><label for="domag_video_duration"><?php esc_html_e( 'Duration Label', 'domag-holland' ); ?></label></th>
			<td><input type="text" id="domag_video_duration" name="domag_video_duration" value="<?php echo esc_attr( $duration ); ?>" class="regular-text" placeholder="e.g. 02:45"></td>
		</tr>
		<tr>
			<th><label for="domag_video_topic"><?php esc_html_e( 'Topic / Tag', 'domag-holland' ); ?></label></th>
			<td><input type="text" id="domag_video_topic" name="domag_video_topic" value="<?php echo esc_attr( $topic ); ?>" class="regular-text" placeholder="e.g. GMP Laboratory, Export Logistics"></td>
		</tr>
	</table>
	<?php
}

function domag_save_video_meta( $post_id ) {
	if ( ! isset( $_POST['domag_video_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['domag_video_meta_nonce'] ) ), 'domag_save_video_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( isset( $_POST['domag_video_url'] ) ) {
		update_post_meta( $post_id, '_domag_video_url', esc_url_raw( wp_unslash( $_POST['domag_video_url'] ) ) );
	}
	if ( isset( $_POST['domag_video_duration'] ) ) {
		update_post_meta( $post_id, '_domag_video_duration', sanitize_text_field( wp_unslash( $_POST['domag_video_duration'] ) ) );
	}
	if ( isset( $_POST['domag_video_topic'] ) ) {
		update_post_meta( $post_id, '_domag_video_topic', sanitize_text_field( wp_unslash( $_POST['domag_video_topic'] ) ) );
	}
}
add_action( 'save_post_domag_video', 'domag_save_video_meta' );

/**
 * Certificate Meta Box.
 */
function domag_render_cert_meta_box( $post ) {
	wp_nonce_field( 'domag_save_cert_meta', 'domag_cert_meta_nonce' );
	$group  = get_post_meta( $post->ID, '_domag_cert_group', true ) ?: 'gmp';
	$code   = get_post_meta( $post->ID, '_domag_cert_code', true );
	$issuer = get_post_meta( $post->ID, '_domag_cert_issuer', true );
	$period = get_post_meta( $post->ID, '_domag_cert_period', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="domag_cert_group"><?php esc_html_e( 'Certificate Category', 'domag-holland' ); ?></label></th>
			<td>
				<select id="domag_cert_group" name="domag_cert_group">
					<option value="gmp" <?php selected( $group, 'gmp' ); ?>><?php esc_html_e( 'GMP & Quality Standards', 'domag-holland' ); ?></option>
					<option value="agency" <?php selected( $group, 'agency' ); ?>><?php esc_html_e( 'Distribution & Agency Registration', 'domag-holland' ); ?></option>
					<option value="honor" <?php selected( $group, 'honor' ); ?>><?php esc_html_e( 'Company Honors & Accreditations', 'domag-holland' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="domag_cert_code"><?php esc_html_e( 'Certificate Reference No.', 'domag-holland' ); ?></label></th>
			<td><input type="text" id="domag_cert_code" name="domag_cert_code" value="<?php echo esc_attr( $code ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="domag_cert_issuer"><?php esc_html_e( 'Issuing Authority / Partner', 'domag-holland' ); ?></label></th>
			<td><input type="text" id="domag_cert_issuer" name="domag_cert_issuer" value="<?php echo esc_attr( $issuer ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="domag_cert_period"><?php esc_html_e( 'Validity Period', 'domag-holland' ); ?></label></th>
			<td><input type="text" id="domag_cert_period" name="domag_cert_period" value="<?php echo esc_attr( $period ); ?>" class="regular-text" placeholder="e.g. 2024–2029"></td>
		</tr>
	</table>
	<?php
}

function domag_save_cert_meta( $post_id ) {
	if ( ! isset( $_POST['domag_cert_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['domag_cert_meta_nonce'] ) ), 'domag_save_cert_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	foreach ( array( 'domag_cert_group' => '_domag_cert_group', 'domag_cert_code' => '_domag_cert_code', 'domag_cert_issuer' => '_domag_cert_issuer', 'domag_cert_period' => '_domag_cert_period' ) as $in => $meta ) {
		if ( isset( $_POST[ $in ] ) ) {
			update_post_meta( $post_id, $meta, sanitize_text_field( wp_unslash( $_POST[ $in ] ) ) );
		}
	}
}
add_action( 'save_post_domag_certificate', 'domag_save_cert_meta' );

/**
 * Render Enquiry meta box (read-only inbox view).
 */
function domag_render_enquiry_meta_box( $post ) {
	$rows = array(
		__( 'Requester Name', 'domag-holland' )         => get_post_meta( $post->ID, '_domag_req_name', true ),
		__( 'Phone / WhatsApp', 'domag-holland' )       => get_post_meta( $post->ID, '_domag_req_phone', true ),
		__( 'Company / Est.', 'domag-holland' )         => get_post_meta( $post->ID, '_domag_req_company', true ),
		__( 'Email Address', 'domag-holland' )          => get_post_meta( $post->ID, '_domag_req_email', true ),
		__( 'Country / Market', 'domag-holland' )       => get_post_meta( $post->ID, '_domag_req_country', true ),
		__( 'Enquiry Type', 'domag-holland' )           => get_post_meta( $post->ID, '_domag_req_type', true ),
		__( 'Products / Ingredients', 'domag-holland' ) => get_post_meta( $post->ID, '_domag_req_product', true ),
		__( 'Message', 'domag-holland' )                => get_post_meta( $post->ID, '_domag_req_message', true ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $label => $val ) {
		echo '<tr><th style="width:200px;">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $val ? $val : '—' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Taxonomy term icon selector.
 */
function domag_category_icon_options() {
	return array(
		'injectable-antibiotics'             => __( 'Syringe (Single-antibiotic injectables)', 'domag-holland' ),
		'syringe'                            => __( 'Flask (Injectable combinations)', 'domag-holland' ),
		'tube'                               => __( 'Syringe Tube (Intramammary tubes)', 'domag-holland' ),
		'antiparasitics'                     => __( 'Spiral (Anti-inflammatories & antiparasitics)', 'domag-holland' ),
		'oral-solutions'                     => __( 'Bottle (Oral solutions)', 'domag-holland' ),
		'water-soluble-powders'              => __( 'Scoop (Water-soluble powders)', 'domag-holland' ),
		'vitamins-supplements'               => __( 'Leaves (Feed additives & supplements)', 'domag-holland' ),
		'shield-check'                       => __( 'Shield (Disinfectants & wound care)', 'domag-holland' ),
	);
}

function domag_category_add_icon_field() {
	?>
	<div class="form-field">
		<label for="domag_icon_key"><?php esc_html_e( 'Category Icon', 'domag-holland' ); ?></label>
		<select name="domag_icon_key" id="domag_icon_key">
			<?php foreach ( domag_category_icon_options() as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<?php
}
add_action( 'domag_category_add_form_fields', 'domag_category_add_icon_field' );

function domag_category_edit_icon_field( $term ) {
	$current = get_term_meta( $term->term_id, 'domag_icon_key', true );
	$order   = get_term_meta( $term->term_id, 'domag_cat_order', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="domag_icon_key"><?php esc_html_e( 'Category Icon', 'domag-holland' ); ?></label></th>
		<td>
			<select name="domag_icon_key" id="domag_icon_key">
				<?php foreach ( domag_category_icon_options() as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current, $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="domag_cat_order"><?php esc_html_e( 'Display Order', 'domag-holland' ); ?></label></th>
		<td>
			<input type="number" name="domag_cat_order" id="domag_cat_order" value="<?php echo esc_attr( '' === $order ? 10 : $order ); ?>" min="1" step="1">
		</td>
	</tr>
	<?php
}
add_action( 'domag_category_edit_form_fields', 'domag_category_edit_icon_field' );

function domag_save_category_meta( $term_id ) {
	if ( isset( $_POST['domag_icon_key'] ) ) {
		update_term_meta( $term_id, 'domag_icon_key', sanitize_key( wp_unslash( $_POST['domag_icon_key'] ) ) );
	}
	if ( isset( $_POST['domag_cat_order'] ) ) {
		update_term_meta( $term_id, 'domag_cat_order', absint( $_POST['domag_cat_order'] ) );
	}
}
add_action( 'created_domag_category', 'domag_save_category_meta' );
add_action( 'edited_domag_category', 'domag_save_category_meta' );

/**
 * Admin List Columns for Products.
 */
function domag_product_columns( $columns ) {
	return array(
		'cb'                      => $columns['cb'],
		'title'                   => __( 'Trade Name', 'domag-holland' ),
		'taxonomy-domag_category' => __( 'Category', 'domag-holland' ),
		'active_ingredients'      => __( 'Active Ingredients', 'domag-holland' ),
		'dosage_form'             => __( 'Dosage Form', 'domag-holland' ),
		'featured_home'           => __( 'Hot Product', 'domag-holland' ),
		'date'                    => $columns['date'],
	);
}
add_filter( 'manage_domag_product_posts_columns', 'domag_product_columns' );

function domag_product_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'active_ingredients':
			echo esc_html( get_post_meta( $post_id, '_domag_active_ingredients', true ) ?: '—' );
			break;
		case 'dosage_form':
			echo esc_html( get_post_meta( $post_id, '_domag_dosage_form', true ) ?: '—' );
			break;
		case 'featured_home':
			if ( '1' === get_post_meta( $post_id, '_domag_featured_home', true ) ) {
				echo '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#E2F2C8;color:#005CAC;font-weight:700;">Hot Product</span>';
			} else {
				echo '—';
			}
			break;
	}
}
add_action( 'manage_domag_product_posts_custom_column', 'domag_product_column_content', 10, 2 );
