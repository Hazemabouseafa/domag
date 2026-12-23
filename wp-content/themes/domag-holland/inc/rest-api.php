<?php
/**
 * REST API Endpoints for Live Product Filtering & Sheet Requests / Enquiries
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function domag_format_product_data( $post ) {
	$terms    = get_the_terms( $post->ID, 'domag_category' );
	$cat_name = '';
	$cat_slug = '';
	$cat_icon = 'bottle';

	if ( is_array( $terms ) && ! empty( $terms ) ) {
		$term     = $terms[0];
		$cat_name = wp_specialchars_decode( $term->name, ENT_QUOTES );
		$cat_slug = $term->slug;
		$icon_key = get_term_meta( $term->term_id, 'domag_icon_key', true );
		$cat_icon = $icon_key ?: $term->slug;
	}

	$thumb_url = get_the_post_thumbnail_url( $post->ID, 'medium_large' );
	if ( ! $thumb_url ) {
		$packshot_file = (string) get_post_meta( $post->ID, '_domag_packshot_file', true );
		if ( $packshot_file ) {
			$thumb_url = get_template_directory_uri() . '/assets/catalog/images/' . ltrim( $packshot_file, '/' );
		} else {
			$thumb_url = domag_get_option( 'packshot_image_url' );
		}
	}

	$pdf_url = (string) get_post_meta( $post->ID, '_domag_sheet_pdf_url', true );
	if ( ! $pdf_url ) {
		$pdf_file = (string) get_post_meta( $post->ID, '_domag_pdf_file', true );
		if ( $pdf_file ) {
			$pdf_url = get_template_directory_uri() . '/assets/catalog/pdfs/' . ltrim( $pdf_file, '/' );
		}
	}

	return array(
		'id'                  => $post->ID,
		'title'               => wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES ),
		'permalink'           => get_permalink( $post ),
		'excerpt'             => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'thumb_url'           => $thumb_url,
		'has_real_packshot'   => (bool) ( get_the_post_thumbnail_url( $post->ID, 'medium_large' ) || get_post_meta( $post->ID, '_domag_packshot_file', true ) ),
		'category_name'       => $cat_name,
		'category_slug'       => $cat_slug,
		'category_icon'       => $cat_icon,
		'active_ingredients'  => (string) get_post_meta( $post->ID, '_domag_active_ingredients', true ),
		'active_pill'         => (string) get_post_meta( $post->ID, '_domag_active_pill', true ),
		'dosage_form'         => (string) get_post_meta( $post->ID, '_domag_dosage_form', true ),
		'target_species'      => (string) get_post_meta( $post->ID, '_domag_target_species', true ),
		'pack_sizes'          => (string) get_post_meta( $post->ID, '_domag_pack_sizes', true ),
		'ref_code'            => (string) get_post_meta( $post->ID, '_domag_ref_code', true ),
		'clinical_tags'       => (string) get_post_meta( $post->ID, '_domag_clinical_tags', true ),
		'indications_title'   => (string) ( get_post_meta( $post->ID, '_domag_indications_title', true ) ?: 'Indications' ),
		'indications'         => (string) get_post_meta( $post->ID, '_domag_indications', true ),
		'what_ingredients_do' => (string) get_post_meta( $post->ID, '_domag_what_ingredients_do', true ),
		'key_benefits'        => (string) get_post_meta( $post->ID, '_domag_key_benefits', true ),
		'composition_rows'    => (string) get_post_meta( $post->ID, '_domag_composition_rows', true ),
		'composition_other'   => (string) get_post_meta( $post->ID, '_domag_composition_other', true ),
		'dosage_title'        => (string) ( get_post_meta( $post->ID, '_domag_dosage_title', true ) ?: 'Dosage and administration' ),
		'dosage_list'         => (string) get_post_meta( $post->ID, '_domag_dosage_list', true ),
		'withdrawal'          => (string) get_post_meta( $post->ID, '_domag_withdrawal', true ),
		'storage'             => (string) get_post_meta( $post->ID, '_domag_storage', true ),
		'withdrawal_storage'  => (string) get_post_meta( $post->ID, '_domag_withdrawal_storage', true ),
		'precautions'         => (string) get_post_meta( $post->ID, '_domag_precautions', true ),
		'sheet_pdf_url'       => $pdf_url,
		'featured'            => '1' === get_post_meta( $post->ID, '_domag_featured_home', true ),
	);
}

function domag_query_products( $args = array() ) {
	$q        = isset( $args['q'] ) ? trim( (string) $args['q'] ) : '';
	$category = isset( $args['category'] ) ? sanitize_title( (string) $args['category'] ) : '';
	$featured = ! empty( $args['featured'] );
	$per_page = isset( $args['per_page'] ) ? intval( $args['per_page'] ) : 200;

	$query_args = array(
		'post_type'      => 'domag_product',
		'post_status'    => 'publish',
		'posts_per_page' => ( '' !== $q ) ? -1 : $per_page,
		'meta_key'       => '_domag_display_order',
		'orderby'        => array(
			'meta_value_num' => 'ASC',
			'title'          => 'ASC',
		),
	);

	if ( $category ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'domag_category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	if ( $featured && '' === $q && '' === $category ) {
		$query_args['meta_query'] = array(
			array(
				'key'   => '_domag_featured_home',
				'value' => '1',
			),
		);
	}

	$posts   = get_posts( $query_args );
	$results = array();

	foreach ( $posts as $post ) {
		$item = domag_format_product_data( $post );
		if ( '' !== $q ) {
			$haystack = strtolower(
				$item['title'] . ' ' .
				$item['active_ingredients'] . ' ' .
				$item['active_pill'] . ' ' .
				$item['dosage_form'] . ' ' .
				$item['category_name'] . ' ' .
				$item['target_species'] . ' ' .
				$item['clinical_tags'] . ' ' .
				$item['composition_rows'] . ' ' .
				$item['indications'] . ' ' .
				$item['ref_code'] . ' ' .
				$item['excerpt']
			);
			if ( false === strpos( $haystack, strtolower( $q ) ) ) {
				continue;
			}
		}
		$results[] = $item;
	}

	return $results;
}

function domag_register_rest_routes() {
	register_rest_route(
		'domag/v1',
		'/products',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => function ( WP_REST_Request $request ) {
				$q        = sanitize_text_field( (string) $request->get_param( 'q' ) );
				$category = sanitize_title( (string) $request->get_param( 'category' ) );
				$featured = filter_var( $request->get_param( 'featured' ), FILTER_VALIDATE_BOOLEAN );
				$items    = domag_query_products(
					array(
						'q'        => $q,
						'category' => $category,
						'featured' => $featured,
					)
				);
				return rest_ensure_response(
					array(
						'count' => count( $items ),
						'items' => $items,
					)
				);
			},
		)
	);

	register_rest_route(
		'domag/v1',
		'/enquiries',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'permission_callback' => '__return_true',
			'callback'            => 'domag_handle_enquiry_submission',
		)
	);
}
add_action( 'rest_api_init', 'domag_register_rest_routes' );

function domag_handle_enquiry_submission( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( empty( $params ) ) {
		$params = $request->get_body_params();
	}

	$name    = sanitize_text_field( (string) ( $params['name'] ?? '' ) );
	$phone   = sanitize_text_field( (string) ( $params['phone'] ?? '' ) );
	$company = sanitize_text_field( (string) ( $params['company'] ?? '' ) );
	$email   = sanitize_email( (string) ( $params['email'] ?? '' ) );
	$country = sanitize_text_field( (string) ( $params['country'] ?? '' ) );
	$type    = sanitize_text_field( (string) ( $params['type'] ?? 'General / Estimate' ) );
	$product = sanitize_text_field( (string) ( $params['product'] ?? '' ) );
	$message = sanitize_textarea_field( (string) ( $params['message'] ?? '' ) );
	$hp      = trim( (string) ( $params['website'] ?? '' ) );

	if ( '' !== $hp ) {
		return rest_ensure_response( array( 'ok' => true, 'message' => __( 'Request received.', 'domag-holland' ) ) );
	}

	if ( ! is_email( $email ) ) {
		return new WP_Error(
			'domag_invalid_enquiry',
			__( 'Please enter a valid email address.', 'domag-holland' ),
			array( 'status' => 422 )
		);
	}

	$display_name = $name ?: ( $company ?: $email );
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'domag_enquiry',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — %s (%s)', $type, $display_name, $phone ?: $email ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'domag_save_failed', __( 'Could not save your request.', 'domag-holland' ), array( 'status' => 500 ) );
	}

	update_post_meta( $post_id, '_domag_req_name', $display_name );
	update_post_meta( $post_id, '_domag_req_phone', $phone );
	update_post_meta( $post_id, '_domag_req_company', $company );
	update_post_meta( $post_id, '_domag_req_email', $email );
	update_post_meta( $post_id, '_domag_req_country', $country );
	update_post_meta( $post_id, '_domag_req_type', $type );
	update_post_meta( $post_id, '_domag_req_product', $product );
	update_post_meta( $post_id, '_domag_req_message', $message );

	$admin_email = domag_get_option( 'footer_email' ) ?: get_option( 'admin_email' );
	$subject     = sprintf( '[DOMAG Portal] New %s from %s', $type, $display_name );
	$body        = "Name: {$display_name}\nPhone: {$phone}\nCompany: {$company}\nEmail: {$email}\nCountry: {$country}\nType: {$type}\nProduct/Ingredient: {$product}\n\nMessage:\n{$message}";
	@wp_mail( $admin_email, $subject, $body );

	return rest_ensure_response(
		array(
			'ok'      => true,
			'id'      => $post_id,
			'message' => __( 'Thank you. Your inquiry has been logged for our Amsterdam team.', 'domag-holland' ),
		)
	);
}
