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
 * Register DOMAG Products CPT, Product Categories taxonomy, and Enquiries CPT.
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

	// 2. Product Categories Taxonomy (6 DOMAG Categories)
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

	// 3. Product Sheet / Ingredient Enquiries CPT (Admin Inbox)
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
			'menu_position'=> 6,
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
 * Add custom meta boxes for Product details and Enquiry details.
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
		'active_ingredients' => get_post_meta( $post->ID, '_domag_active_ingredients', true ),
		'dosage_form'        => get_post_meta( $post->ID, '_domag_dosage_form', true ),
		'target_species'     => get_post_meta( $post->ID, '_domag_target_species', true ),
		'pack_sizes'         => get_post_meta( $post->ID, '_domag_pack_sizes', true ),
		'ref_code'           => get_post_meta( $post->ID, '_domag_ref_code', true ),
		'withdrawal_storage' => get_post_meta( $post->ID, '_domag_withdrawal_storage', true ),
		'sheet_pdf_url'      => get_post_meta( $post->ID, '_domag_sheet_pdf_url', true ),
		'featured_home'      => get_post_meta( $post->ID, '_domag_featured_home', true ),
		'display_order'      => get_post_meta( $post->ID, '_domag_display_order', true ),
	);
	if ( '' === $fields['display_order'] ) {
		$fields['display_order'] = 10;
	}
	?>
	<style>
		.domag-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; padding-top: 6px; }
		.domag-meta-field { display: flex; flex-direction: column; gap: 5px; }
		.domag-meta-field.full { grid-column: 1 / -1; }
		.domag-meta-field label { font-weight: 600; color: #0B2265; }
		.domag-meta-field input[type="text"],
		.domag-meta-field input[type="url"],
		.domag-meta-field input[type="number"],
		.domag-meta-field textarea { width: 100%; padding: 7px 10px; }
		.domag-pdf-row { display: flex; gap: 8px; align-items: center; }
		.domag-meta-help { color: #64748b; font-size: 12px; margin: 0; }
	</style>
	<div class="domag-meta-grid">
		<div class="domag-meta-field full">
			<label for="domag_active_ingredients"><?php esc_html_e( 'Active Ingredients (shown on product card & searchable)', 'domag-holland' ); ?></label>
			<input type="text" id="domag_active_ingredients" name="domag_active_ingredients" value="<?php echo esc_attr( $fields['active_ingredients'] ); ?>" placeholder="e.g. Amoxicillin · Colistin · Flunixin">
			<p class="domag-meta-help"><?php esc_html_e( 'Separate ingredients with " · " for clean presentation on the homepage cards.', 'domag-holland' ); ?></p>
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
			<input type="text" id="domag_ref_code" name="domag_ref_code" value="<?php echo esc_attr( $fields['ref_code'] ); ?>" placeholder="e.g. DMG-INJ-01">
		</div>

		<div class="domag-meta-field full">
			<label for="domag_withdrawal_storage"><?php esc_html_e( 'Withdrawal Period & Storage Conditions', 'domag-holland' ); ?></label>
			<textarea id="domag_withdrawal_storage" name="domag_withdrawal_storage" rows="2" placeholder="e.g. Meat: 14 days. Milk: 3 days. Store below 25°C away from light."><?php echo esc_textarea( $fields['withdrawal_storage'] ); ?></textarea>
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
				<?php esc_html_e( 'Feature on Homepage (3-card showcase)', 'domag-holland' ); ?>
			</label>
		</div>

		<div class="domag-meta-field">
			<label for="domag_display_order"><?php esc_html_e( 'Display Order (lower shows first)', 'domag-holland' ); ?></label>
			<input type="number" id="domag_display_order" name="domag_display_order" value="<?php echo esc_attr( $fields['display_order'] ); ?>" min="0" step="1">
		</div>
	</div>
	<?php
}

/**
 * Save Product specification meta box.
 */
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
		'domag_dosage_form'        => '_domag_dosage_form',
		'domag_target_species'     => '_domag_target_species',
		'domag_pack_sizes'         => '_domag_pack_sizes',
		'domag_ref_code'           => '_domag_ref_code',
	);
	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	if ( isset( $_POST['domag_withdrawal_storage'] ) ) {
		update_post_meta( $post_id, '_domag_withdrawal_storage', sanitize_textarea_field( wp_unslash( $_POST['domag_withdrawal_storage'] ) ) );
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
 * Render Enquiry meta box (read-only inbox view).
 */
function domag_render_enquiry_meta_box( $post ) {
	$rows = array(
		__( 'Requester Name', 'domag-holland' )   => get_post_meta( $post->ID, '_domag_req_name', true ),
		__( 'Company / Est.', 'domag-holland' )   => get_post_meta( $post->ID, '_domag_req_company', true ),
		__( 'Email Address', 'domag-holland' )    => get_post_meta( $post->ID, '_domag_req_email', true ),
		__( 'Country / Market', 'domag-holland' ) => get_post_meta( $post->ID, '_domag_req_country', true ),
		__( 'Enquiry Type', 'domag-holland' )     => get_post_meta( $post->ID, '_domag_req_type', true ),
		__( 'Products / Ingredients', 'domag-holland' ) => get_post_meta( $post->ID, '_domag_req_product', true ),
		__( 'Message', 'domag-holland' )          => get_post_meta( $post->ID, '_domag_req_message', true ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $label => $val ) {
		echo '<tr><th style="width:200px;">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $val ? $val : '—' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Taxonomy term icon selector (Add & Edit forms).
 */
function domag_category_icon_options() {
	return array(
		'injectable-antibiotics' => __( 'Syringe (Injectable antibiotics)', 'domag-holland' ),
		'anti-inflammatory'      => __( 'Flask (Anti-inflammatory)', 'domag-holland' ),
		'antiparasitics'         => __( 'Spiral (Antiparasitics)', 'domag-holland' ),
		'oral-solutions'         => __( 'Bottle (Oral solutions)', 'domag-holland' ),
		'water-soluble-powders'  => __( 'Scoop (Water-soluble powders)', 'domag-holland' ),
		'vitamins-supplements'   => __( 'Leaves (Vitamins & supplements)', 'domag-holland' ),
	);
}

function domag_category_add_icon_field() {
	?>
	<div class="form-field">
		<label for="domag_icon_key"><?php esc_html_e( 'Category Strip Icon', 'domag-holland' ); ?></label>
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
		<th scope="row"><label for="domag_icon_key"><?php esc_html_e( 'Category Strip Icon', 'domag-holland' ); ?></label></th>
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
	$new = array(
		'cb'                  => $columns['cb'],
		'title'               => __( 'Trade Name', 'domag-holland' ),
		'taxonomy-domag_category' => __( 'Category', 'domag-holland' ),
		'active_ingredients'  => __( 'Active Ingredients', 'domag-holland' ),
		'dosage_form'         => __( 'Dosage Form', 'domag-holland' ),
		'featured_home'       => __( 'Homepage', 'domag-holland' ),
		'date'                => $columns['date'],
	);
	return $new;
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
				echo '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#DBE9FC;color:#0B2265;font-weight:600;">Featured</span>';
			} else {
				echo '—';
			}
			break;
	}
}
add_action( 'manage_domag_product_posts_custom_column', 'domag_product_column_content', 10, 2 );
