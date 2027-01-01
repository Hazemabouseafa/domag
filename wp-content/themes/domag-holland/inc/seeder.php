<?php
/**
 * Comprehensive Seeder for DOMAG Holland B.V.
 * Seeds 6 categories, 12 products (with composition tables), 4 videos, 8 certificates,
 * 4 news articles, all matching pages (About Us, Certificates, Ingredients,
 * News, Contact, Privacy Policy), and nested Primary Menu.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function domag_seed_initial_content() {
	if ( get_option( 'domag_seeded_v3' ) ) {
		return;
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 );
	}

	$catalog_path = __DIR__ . '/catalog-data.json';
	$catalog_data = file_exists( $catalog_path ) ? wp_json_file_decode( $catalog_path, array( 'associative' => true ) ) : array();
	$categories   = ! empty( $catalog_data['categories'] ) ? $catalog_data['categories'] : array();
	$products     = ! empty( $catalog_data['products'] ) ? $catalog_data['products'] : array();

	wp_defer_term_counting( true );

	// 1. Seed / Upsert the 8 Real Brochure Product Categories
	$cat_term_ids = array();
	foreach ( $categories as $cat ) {
		$existing = term_exists( $cat['slug'], 'domag_category' );
		if ( ! $existing ) {
			$inserted = wp_insert_term( $cat['name'], 'domag_category', array( 'slug' => $cat['slug'] ) );
			if ( is_wp_error( $inserted ) ) {
				continue;
			}
			$term_id = (int) $inserted['term_id'];
		} else {
			$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
			wp_update_term( $term_id, 'domag_category', array( 'name' => $cat['name'] ) );
		}
		update_term_meta( $term_id, 'domag_icon_key', $cat['icon'] );
		update_term_meta( $term_id, 'domag_cat_order', $cat['order'] );
		$cat_term_ids[ $cat['slug'] ] = $term_id;
	}

	// Remove retired v1/v2 placeholder products that are not in the official DOMAG brochure
	$legacy_dummy_slugs = array(
		'domag-tilmicosin-300',
		'domag-vital',
		'domag-florfenicol-300',
		'domag-meloxicam-20',
		'domag-flunixin-50',
		'domag-ivermectin-1',
		'domag-albendazol-10',
		'domag-enroflox-10',
		'domag-doxy-50-wsp',
		'domag-amprolium-20-wsp',
		'domag-ad3e-selenium',
	);
	foreach ( $legacy_dummy_slugs as $old_slug ) {
		$old_post = get_page_by_path( $old_slug, OBJECT, 'domag_product' );
		if ( $old_post ) {
			wp_delete_post( $old_post->ID, true );
		}
	}

	// Clean up retired v1/v2 placeholder category slugs once products are detached
	foreach ( array( 'injectable-antibiotics', 'anti-inflammatory', 'antiparasitics', 'vitamins-supplements' ) as $old_cat ) {
		$old_term = get_term_by( 'slug', $old_cat, 'domag_category' );
		if ( $old_term && ! is_wp_error( $old_term ) ) {
			wp_delete_term( $old_term->term_id, 'domag_category' );
		}
	}

	// 2. Seed / Upsert all 81 Veterinary Products from DOMAG-Product-Brochures-EN-v3.pdf
	foreach ( $products as $p ) {
		$existing_prod = get_page_by_path( $p['slug'], OBJECT, 'domag_product' );
		$post_args     = array(
			'post_type'    => 'domag_product',
			'post_status'  => 'publish',
			'post_title'   => $p['title'],
			'post_name'    => $p['slug'],
			'post_content' => $p['tagline'],
			'post_excerpt' => $p['tagline'],
		);
		if ( $existing_prod ) {
			$post_args['ID'] = $existing_prod->ID;
			$pid             = wp_update_post( $post_args );
		} else {
			$pid = wp_insert_post( $post_args );
		}

		if ( $pid && ! is_wp_error( $pid ) ) {
			if ( isset( $cat_term_ids[ $p['category'] ] ) ) {
				wp_set_object_terms( $pid, array( $cat_term_ids[ $p['category'] ] ), 'domag_category' );
			}

			$comp_lines = array();
			if ( ! empty( $p['composition'] ) && is_array( $p['composition'] ) ) {
				foreach ( $p['composition'] as $row ) {
					$parts = array( $row['name'] ?? '', $row['amount'] ?? '' );
					if ( ! empty( $row['note'] ) ) {
						$parts[] = $row['note'];
					}
					$comp_lines[] = implode( ' | ', $parts );
				}
			}

			$packs_str      = ! empty( $p['packs'] ) ? implode( ', ', $p['packs'] ) : '';
			$species_str    = ! empty( $p['species'] ) ? implode( ', ', $p['species'] ) : '';
			$tags_str       = ! empty( $p['clinical_tags'] ) ? implode( ', ', $p['clinical_tags'] ) : '';
			$ind_str        = ! empty( $p['indications'] ) ? implode( "\n", $p['indications'] ) : '';
			$what_do_str    = ! empty( $p['what_ingredients_do'] ) ? implode( "\n", $p['what_ingredients_do'] ) : '';
			$benefits_str   = ! empty( $p['key_benefits'] ) ? implode( "\n", $p['key_benefits'] ) : '';
			$dosage_str     = ! empty( $p['dosage'] ) ? implode( "\n", $p['dosage'] ) : '';
			$pre_str        = ! empty( $p['precautions'] ) ? implode( "\n", $p['precautions'] ) : '';
			$withdraw_store = trim( ( ! empty( $p['withdrawal'] ) ? 'Withdrawal period: ' . $p['withdrawal'] . "\n" : '' ) . ( ! empty( $p['storage'] ) ? 'Storage & shelf life: ' . $p['storage'] : '' ) );

			update_post_meta( $pid, '_domag_active_ingredients', $p['active_ingredients'] );
			update_post_meta( $pid, '_domag_active_pill', $p['active_pill'] );
			update_post_meta( $pid, '_domag_dosage_form', $p['category_name'] . ' — ' . $p['active_pill'] );
			update_post_meta( $pid, '_domag_target_species', $species_str );
			update_post_meta( $pid, '_domag_pack_sizes', $packs_str );
			update_post_meta( $pid, '_domag_ref_code', $p['ref'] );
			update_post_meta( $pid, '_domag_clinical_tags', $tags_str );
			update_post_meta( $pid, '_domag_indications_title', $p['indications_title'] );
			update_post_meta( $pid, '_domag_indications', $ind_str );
			update_post_meta( $pid, '_domag_what_ingredients_do', $what_do_str );
			update_post_meta( $pid, '_domag_key_benefits', $benefits_str );
			update_post_meta( $pid, '_domag_composition_rows', implode( "\n", $comp_lines ) );
			update_post_meta( $pid, '_domag_composition_other', $p['composition_other'] ?? '' );
			update_post_meta( $pid, '_domag_dosage_title', $p['dosage_title'] );
			update_post_meta( $pid, '_domag_dosage_list', $dosage_str );
			update_post_meta( $pid, '_domag_withdrawal', $p['withdrawal'] ?? '' );
			update_post_meta( $pid, '_domag_storage', $p['storage'] ?? '' );
			update_post_meta( $pid, '_domag_withdrawal_storage', $withdraw_store );
			update_post_meta( $pid, '_domag_precautions', $pre_str );
			update_post_meta( $pid, '_domag_packshot_file', $p['image_file'] );
			update_post_meta( $pid, '_domag_pdf_file', $p['pdf_file'] );
			update_post_meta( $pid, '_domag_featured_home', $p['featured'] );
			update_post_meta( $pid, '_domag_display_order', (int) $p['page'] );
		}
	}

	wp_defer_term_counting( false );

	// Upgrade homepage stat counters if saved settings still show old v1/v2 numbers
	$saved_settings = get_option( 'domag_site_settings', array() );
	if ( is_array( $saved_settings ) ) {
		if ( ! isset( $saved_settings['stat_1_num'] ) || '50' === (string) $saved_settings['stat_1_num'] || '81' === (string) $saved_settings['stat_1_num'] ) {
			$saved_settings['stat_1_num']   = '1993';
			$saved_settings['stat_1_plus']  = '';
			$saved_settings['stat_1_label'] = 'Manufacturing in the Netherlands since';
		}
		if ( ! isset( $saved_settings['stat_2_num'] ) || '6' === (string) $saved_settings['stat_2_num'] || '8' === (string) $saved_settings['stat_2_num'] ) {
			$saved_settings['stat_2_num']   = '81';
			$saved_settings['stat_2_plus']  = '';
			$saved_settings['stat_2_label'] = 'Finished products';
		}
		$saved_settings['stat_3_num']   = '96';
		$saved_settings['stat_3_plus']  = '';
		$saved_settings['stat_3_label'] = 'Feed and pharmaceutical ingredients';
		$saved_settings['stat_4_num']   = '25';
		$saved_settings['stat_4_plus']  = '';
		$saved_settings['stat_4_label'] = 'Export destinations';
		update_option( 'domag_site_settings', $saved_settings );
	}

	// 3. Seed Certificates (for Homepage 3D Coverflow & Certificates / Honors pages)
	$certs = array(
		array( 'title' => 'European Free Sale & Veterinary Export Certificate', 'slug' => 'cert-eu-free-sale', 'group' => 'agency', 'code' => 'NL-FSE-2026', 'issuer' => 'Netherlands Veterinary Export Authority', 'period' => '2024–2029' ),
		array( 'title' => 'EU-GMP Veterinary Manufacturing Compliance', 'slug' => 'cert-eu-gmp', 'group' => 'gmp', 'code' => 'NL-GMP-2026-088', 'issuer' => 'European Veterinary Inspectorate', 'period' => '2024–2029' ),
		array( 'title' => 'ISO 9001:2015 Quality Management System', 'slug' => 'cert-iso-9001', 'group' => 'gmp', 'code' => 'ISO-NL-9001-412', 'issuer' => 'TÜV Nederland QA', 'period' => '2024–2027' ),
		array( 'title' => 'Sterile Injectable Line Validation', 'slug' => 'cert-sterile-line', 'group' => 'gmp', 'code' => 'GMP-INJ-310', 'issuer' => 'DOMAG Amsterdam QA Lab', 'period' => '2025–2028' ),
		array( 'title' => 'Certificate of Analysis (COA) Batch Protocol', 'slug' => 'cert-coa-protocol', 'group' => 'gmp', 'code' => 'QC-COA-2026', 'issuer' => 'Amsterdam Analytical Laboratory', 'period' => 'Continuous' ),
		array( 'title' => 'International Veterinary Export Compliance', 'slug' => 'cert-intl-export', 'group' => 'agency', 'code' => 'NL-EXP-774', 'issuer' => 'Netherlands Chamber & Veterinary Export', 'period' => '2024–2030' ),
		array( 'title' => 'European Animal Health Excellence Award', 'slug' => 'honor-animal-health', 'group' => 'honor', 'code' => 'HON-NL-2025', 'issuer' => 'Livestock Nutrition Forum Amsterdam', 'period' => '2025' ),
		array( 'title' => 'Sustainable Dairy Herd Partner Recognition', 'slug' => 'honor-dairy-partner', 'group' => 'honor', 'code' => 'HON-DAIRY-2026', 'issuer' => 'Benelux Dairy Veterinary Association', 'period' => '2026' ),
	);
	foreach ( $certs as $c ) {
		if ( get_page_by_path( $c['slug'], OBJECT, 'domag_certificate' ) ) {
			continue;
		}
		$cid = wp_insert_post(
			array(
				'post_type'   => 'domag_certificate',
				'post_status' => 'publish',
				'post_title'  => $c['title'],
				'post_name'   => $c['slug'],
				'post_excerpt'=> $c['issuer'] . ' (' . $c['period'] . ')',
			)
		);
		if ( $cid && ! is_wp_error( $cid ) ) {
			update_post_meta( $cid, '_domag_cert_group', $c['group'] );
			update_post_meta( $cid, '_domag_cert_code', $c['code'] );
			update_post_meta( $cid, '_domag_cert_issuer', $c['issuer'] );
			update_post_meta( $cid, '_domag_cert_period', $c['period'] );
		}
	}

	// 4. Seed Videos (for /video/ archive)
	$videos = array(
		array( 'title' => 'DOMAG Amsterdam Quality Control & Analytical Laboratory Tour', 'slug' => 'video-amsterdam-qc-lab', 'topic' => 'Quality Control', 'duration' => '03:18', 'desc' => 'Inside DOMAG Holland B.V. analytical testing workflows verifying purity, potency, and stability for veterinary active ingredients and finished formulations.' ),
		array( 'title' => 'Sterile Injectable Formulation & Batch Release Standards', 'slug' => 'video-sterile-injectables', 'topic' => 'Production Line', 'duration' => '02:42', 'desc' => 'Step-by-step overview of sterile vial filling, seal integrity checks, and batch Certificate of Analysis documentation.' ),
		array( 'title' => 'Global Veterinary Supply & Cold-Chain Distribution Tour', 'slug' => 'video-global-supply', 'topic' => 'Global Distribution', 'duration' => '02:15', 'desc' => 'Coordinating compliant EU veterinary medicines, COA batch documentation, and international livestock distribution from Amsterdam.' ),
		array( 'title' => 'Dairy Herd Herd-Health & Vitamin Supplementation Field Review', 'slug' => 'video-dairy-nutrition', 'topic' => 'Livestock Nutrition', 'duration' => '04:05', 'desc' => 'Veterinary field nutrition protocols combining DOMAG VITAL and targeted antimicrobial stewardship on modern European dairy farms.' ),
	);
	foreach ( $videos as $v ) {
		if ( get_page_by_path( $v['slug'], OBJECT, 'domag_video' ) ) {
			continue;
		}
		$vid = wp_insert_post(
			array(
				'post_type'    => 'domag_video',
				'post_status'  => 'publish',
				'post_title'   => $v['title'],
				'post_name'    => $v['slug'],
				'post_content' => $v['desc'],
				'post_excerpt' => $v['desc'],
			)
		);
		if ( $vid && ! is_wp_error( $vid ) ) {
			update_post_meta( $vid, '_domag_video_duration', $v['duration'] );
			update_post_meta( $vid, '_domag_video_topic', $v['topic'] );
		}
	}

	// 5. Seed News / Blog Posts (replacing default Hello World for /news/ & Homepage Latest Blog)
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_trash_post( $hello->ID );
	}
	$news_posts = array(
		array(
			'title'   => 'DOMAG Holland Expands Veterinary Portfolio for International Livestock Markets',
			'slug'    => 'domag-expands-gcc-veterinary-portfolio',
			'excerpt' => 'DOMAG Holland B.V. strengthens registration dossiers and veterinary pharmaceutical supply across global agricultural markets.',
			'content' => '<p>DOMAG Holland B.V. continues to broaden availability of its core injectable antibiotics, oral concentrates, and chelated vitamin-mineral supplements for international livestock producers.</p><p>Veterinary clinics, integrators, and distributors receive direct access to technical product sheets, COA batch verification, and market-specific registration support from our Amsterdam office.</p>',
		),
		array(
			'title'   => 'Stewardship & Precision Dosing with AMOXICOL FN and Tilmicosin Formulations',
			'slug'    => 'precision-dosing-amoxicol-tilmicosin',
			'excerpt' => 'How combining bactericidal synergy with anti-inflammatory therapy shortens clinical recovery in bovine and small-ruminant respiratory cases.',
			'content' => '<p>Effective management of respiratory and systemic bacterial infections requires rapid tissue penetration paired with targeted control of pyrexia and endotoxic inflammation.</p><p>DOMAG formulations such as AMOXICOL FN and DOMAG TILMICOSIN 300 are engineered for consistent stability, predictable withdrawal timelines, and dependable clinical outcomes in commercial livestock operations.</p>',
		),
		array(
			'title'   => 'High-Purity Active Ingredients: Florfenicol, Ivermectin, Vitamin E & DL-Methionine',
			'slug'    => 'high-purity-veterinary-active-ingredients',
			'excerpt' => 'DOMAG Amsterdam provides GMP-compliant pharmaceutical raw materials and full analytical documentation for regional veterinary formulators.',
			'content' => '<p>Beyond finished veterinary dosage forms, DOMAG Holland B.V. supplies verified active pharmaceutical ingredients (APIs) and nutritional intermediates directly from our Amsterdam coordination desk.</p><p>Every batch of Florfenicol, Ivermectin, Vitamin E, and DL-methionine undergoes multi-point identity, assay, and impurity verification prior to dispatch.</p>',
		),
		array(
			'title'   => 'Managing Heat Stress & Immunity in Dairy and Camelid Herds with DOMAG VITAL',
			'slug'    => 'managing-heat-stress-domag-vital',
			'excerpt' => 'Practical liquid electrolyte, fat-soluble vitamin, and chelated trace mineral strategies to preserve milk yield and fertility during peak summer temperatures.',
			'content' => '<p>Elevated ambient temperatures rapidly deplete antioxidant reserves and trace minerals in high-producing dairy cows and racing or breeding camelids.</p><p>DOMAG VITAL delivers balanced bioavailable vitamins and chelated minerals via drinking water with zero withdrawal period, supporting feed intake and immune resilience year-round.</p>',
		),
	);
	foreach ( $news_posts as $np ) {
		if ( get_page_by_path( $np['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $np['title'],
				'post_name'    => $np['slug'],
				'post_excerpt' => $np['excerpt'],
				'post_content' => $np['content'],
			)
		);
	}

	// 6. Seed Corporate Pages (About Us, Certificates, Ingredients, News, Contact, Privacy Policy)
	$pages = array(
		'about-us' => array(
			'title'   => 'About Us',
			'content' => 'DOMAG Holland B.V. is headquartered at Rokin 99, Amsterdam, delivering EU-quality veterinary medicines, nutritional concentrates, and pharmaceutical raw materials to distributors and agricultural producers worldwide.',
		),
		'certificates' => array(
			'title'   => 'Quality & Certificates',
			'content' => 'Strict EU-GMP manufacturing compliance, Certificate of Analysis (COA) batch validation, and official regional agency documentation.',
		),
		'ingredients' => array(
			'title'   => 'Active Ingredients',
			'content' => '96 Feed Additive Ingredients and Veterinary Raw Materials supplied by DOMAG Holland B.V. with full Certificate of Analysis (COA) documentation.',
		),
		'distribution' => array(
			'title'   => 'Distribution',
			'content' => 'DOMAG products are exported from our factory in the Netherlands to 25 destinations in the Middle East, Asia, Caucasus, Africa and the Americas.',
		),
		'news' => array(
			'title'   => 'News',
			'content' => 'Latest updates, technical notes, and market announcements from DOMAG Holland B.V.',
		),
		'contact' => array(
			'title'   => 'Contact Us',
			'content' => 'Reach our Amsterdam regulatory and export desk for product sheets, distribution enquiries, and active ingredient specifications.',
		),
		'privacy-policy' => array(
			'title'   => 'Privacy Policy',
			'content' => 'DOMAG Holland B.V. respects the privacy of veterinary partners, distributors, and visitors. Information submitted via product sheet request or enquiry forms is used solely by our Amsterdam regulatory and commercial team to respond to your request and is never sold or shared with unrelated third parties.',
		),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $existing ) {
			$page_ids[ $slug ] = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $slug,
					'post_content' => $page['content'],
				)
			);
		} else {
			$page_ids[ $slug ] = $existing->ID;
			if ( 'publish' !== $existing->post_status || 'privacy-policy' === $slug ) {
				wp_update_post(
					array(
						'ID'           => $existing->ID,
						'post_status'  => 'publish',
						'post_title'   => $page['title'],
						'post_content' => $page['content'],
					)
				);
			}
		}
	}

	// Note: /news/ uses page-news.php directly so front-page.php works regardless of show_on_front

	// 7. Create/Rebuild Nested Primary Menu matching IDESEN header structure
	$menu_name = 'DOMAG Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	if ( $menu_obj ) {
		wp_delete_nav_menu( $menu_obj->term_id );
	}
	$menu_id = wp_create_nav_menu( $menu_name );
	if ( ! is_wp_error( $menu_id ) ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'HOME',
				'menu-item-url'    => home_url( '/' ),
				'menu-item-status' => 'publish',
			)
		);

		$products_parent = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'PRODUCTS',
				'menu-item-url'    => home_url( '/products/' ),
				'menu-item-status' => 'publish',
			)
		);
		if ( ! is_wp_error( $products_parent ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => 'All Products (81)',
					'menu-item-url'       => home_url( '/products/' ),
					'menu-item-parent-id' => $products_parent,
					'menu-item-status'    => 'publish',
				)
			);
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => 'Hot Products',
					'menu-item-url'       => home_url( '/products/?hot=1' ),
					'menu-item-parent-id' => $products_parent,
					'menu-item-status'    => 'publish',
				)
			);
			if ( ! empty( $page_ids['ingredients'] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => 'Active Ingredients & APIs (96)',
						'menu-item-object-id' => $page_ids['ingredients'],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-parent-id' => $products_parent,
						'menu-item-status'    => 'publish',
					)
				);
			}
			foreach ( $categories as $cat ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $cat['name'],
						'menu-item-url'       => home_url( '/products/?cat=' . $cat['slug'] ),
						'menu-item-parent-id' => $products_parent,
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		$about_parent = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'ABOUT US',
				'menu-item-object-id' => $page_ids['about-us'],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
		if ( ! is_wp_error( $about_parent ) ) {
			if ( ! empty( $page_ids['certificates'] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => 'Quality & Certificates',
						'menu-item-object-id' => $page_ids['certificates'],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-parent-id' => $about_parent,
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		if ( ! empty( $page_ids['distribution'] ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => 'DISTRIBUTION',
					'menu-item-object-id' => $page_ids['distribution'],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'VIDEO',
				'menu-item-url'    => home_url( '/video/' ),
				'menu-item-status' => 'publish',
			)
		);

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'NEWS',
				'menu-item-object-id' => $page_ids['news'],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'CONTACT US',
				'menu-item-object-id' => $page_ids['contact'],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'domag_seeded_v3', 1 );
	update_option( 'domag_seeded_v2', 1 );
	update_option( 'domag_seeded_v1', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'domag_seed_initial_content' );
add_action( 'init', 'domag_seed_initial_content', 30 );

/**
 * Migrate any persisted domag.org domain/email references in DB options, users, posts, and meta to domag.site.
 */
function domag_sync_official_domain() {
	if ( get_option( 'domag_domain_site_migrated_v1' ) ) {
		return;
	}

	global $wpdb;

	$admin_email = (string) get_option( 'admin_email', '' );
	if ( false !== stripos( $admin_email, 'domag.org' ) ) {
		update_option( 'admin_email', str_ireplace( 'domag.org', 'domag.site', $admin_email ) );
	}

	$settings = get_option( 'domag_site_settings', array() );
	if ( is_array( $settings ) && ! empty( $settings ) ) {
		$changed = false;
		foreach ( $settings as $k => $v ) {
			if ( is_string( $v ) && false !== stripos( $v, 'domag.org' ) ) {
				$settings[ $k ] = str_ireplace( 'domag.org', 'domag.site', $v );
				$changed        = true;
			}
		}
		if ( $changed ) {
			update_option( 'domag_site_settings', $settings );
		}
	}

	$users = $wpdb->get_results( "SELECT ID, user_email, user_url FROM {$wpdb->users} WHERE user_email LIKE '%domag.org%' OR user_url LIKE '%domag.org%'" );
	foreach ( (array) $users as $u ) {
		$wpdb->update(
			$wpdb->users,
			array(
				'user_email' => str_ireplace( 'domag.org', 'domag.site', (string) $u->user_email ),
				'user_url'   => str_ireplace( 'domag.org', 'domag.site', (string) $u->user_url ),
			),
			array( 'ID' => (int) $u->ID ),
			array( '%s', '%s' ),
			array( '%d' )
		);
	}

	$posts = $wpdb->get_results( "SELECT ID, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_title LIKE '%domag.org%' OR post_content LIKE '%domag.org%' OR post_excerpt LIKE '%domag.org%'" );
	foreach ( (array) $posts as $p ) {
		$wpdb->update(
			$wpdb->posts,
			array(
				'post_title'   => str_ireplace( 'domag.org', 'domag.site', (string) $p->post_title ),
				'post_content' => str_ireplace( 'domag.org', 'domag.site', (string) $p->post_content ),
				'post_excerpt' => str_ireplace( 'domag.org', 'domag.site', (string) $p->post_excerpt ),
			),
			array( 'ID' => (int) $p->ID ),
			array( '%s', '%s', '%s' ),
			array( '%d' )
		);
	}

	$metas = $wpdb->get_results( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE '%domag.org%'" );
	foreach ( (array) $metas as $m ) {
		if ( ! is_serialized( $m->meta_value ) ) {
			$wpdb->update(
				$wpdb->postmeta,
				array( 'meta_value' => str_ireplace( 'domag.org', 'domag.site', (string) $m->meta_value ) ),
				array( 'meta_id' => (int) $m->meta_id ),
				array( '%s' ),
				array( '%d' )
			);
		}
	}

	update_option( 'domag_domain_site_migrated_v1', 1 );
}
add_action( 'init', 'domag_sync_official_domain', 35 );

/**
 * Remove the Saudi Arabia agency page, nav menu link, and associated partner copy/items cleanly.
 */
function domag_cleanup_saudi_agency_v1() {
	if ( get_option( 'domag_saudi_removed_v1' ) ) {
		return;
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 );
	}

	// 1. Permanently delete Saudi Arabia page if it exists
	$sa_page = get_page_by_path( 'saudi-arabia', OBJECT, 'page' );
	if ( $sa_page ) {
		wp_delete_post( $sa_page->ID, true );
	}

	// 2. Remove Saudi-specific seeded certificate & video, replacing with neutral international items
	$old_cert = get_page_by_path( 'cert-saudi-agency', OBJECT, 'domag_certificate' );
	if ( $old_cert ) {
		wp_delete_post( $old_cert->ID, true );
	}
	if ( ! get_page_by_path( 'cert-eu-free-sale', OBJECT, 'domag_certificate' ) ) {
		$cid = wp_insert_post(
			array(
				'post_type'    => 'domag_certificate',
				'post_status'  => 'publish',
				'post_title'   => 'European Free Sale & Veterinary Export Certificate',
				'post_name'    => 'cert-eu-free-sale',
				'post_excerpt' => 'Netherlands Veterinary Export Authority (2024–2029)',
			)
		);
		if ( $cid && ! is_wp_error( $cid ) ) {
			update_post_meta( $cid, '_domag_cert_group', 'agency' );
			update_post_meta( $cid, '_domag_cert_code', 'NL-FSE-2026' );
			update_post_meta( $cid, '_domag_cert_issuer', 'Netherlands Veterinary Export Authority' );
			update_post_meta( $cid, '_domag_cert_period', '2024–2029' );
		}
	}

	$old_vid = get_page_by_path( 'video-saudi-partnership', OBJECT, 'domag_video' );
	if ( $old_vid ) {
		wp_delete_post( $old_vid->ID, true );
	}
	if ( ! get_page_by_path( 'video-global-supply', OBJECT, 'domag_video' ) ) {
		$vid = wp_insert_post(
			array(
				'post_type'    => 'domag_video',
				'post_status'  => 'publish',
				'post_title'   => 'Global Veterinary Supply & Cold-Chain Distribution Tour',
				'post_name'    => 'video-global-supply',
				'post_content' => 'Coordinating compliant EU veterinary medicines, COA batch documentation, and international livestock distribution from Amsterdam.',
				'post_excerpt' => 'Coordinating compliant EU veterinary medicines, COA batch documentation, and international livestock distribution from Amsterdam.',
			)
		);
		if ( $vid && ! is_wp_error( $vid ) ) {
			update_post_meta( $vid, '_domag_video_duration', '02:15' );
			update_post_meta( $vid, '_domag_video_topic', 'Global Distribution' );
		}
	}

	// 3. Clean seeded blog post copy mentioning Saudi Arabia / Arabian Ebel
	$news_post = get_page_by_path( 'domag-expands-gcc-veterinary-portfolio', OBJECT, 'post' );
	if ( $news_post ) {
		wp_update_post(
			array(
				'ID'           => $news_post->ID,
				'post_title'   => 'DOMAG Holland Expands Veterinary Portfolio for International Livestock Markets',
				'post_excerpt' => 'DOMAG Holland B.V. strengthens registration dossiers and veterinary pharmaceutical supply across global agricultural markets.',
				'post_content' => '<p>DOMAG Holland B.V. continues to broaden availability of its core injectable antibiotics, oral concentrates, and chelated vitamin-mineral supplements for international livestock producers.</p><p>Veterinary clinics, integrators, and distributors receive direct access to technical product sheets, COA batch verification, and market-specific registration support from our Amsterdam office.</p>',
			)
		);
	}

	// 4. Remove Saudi Arabia link from Primary Nav Menu
	$menu_obj = wp_get_nav_menu_object( 'DOMAG Primary Menu' );
	if ( $menu_obj ) {
		$menu_items = wp_get_nav_menu_items( $menu_obj->term_id );
		foreach ( (array) $menu_items as $mi ) {
			$u = (string) ( $mi->url ?? '' );
			$t = (string) ( $mi->title ?? '' );
			if ( false !== stripos( $u, 'saudi-arabia' ) || false !== stripos( $t, 'Saudi Arabia' ) || ( $sa_page && (int) $mi->object_id === (int) $sa_page->ID ) ) {
				wp_delete_post( $mi->ID, true );
			}
		}
	}

	// 5. Clean saved site settings
	$settings = get_option( 'domag_site_settings', array() );
	if ( is_array( $settings ) && ! empty( $settings ) ) {
		unset( $settings['sa_title'], $settings['sa_partner'], $settings['sa_period'] );
		if ( ! isset( $settings['stat_3_label'] ) || false !== stripos( (string) $settings['stat_3_label'], 'Saudi' ) ) {
			$settings['stat_3_num']   = '25';
			$settings['stat_3_plus']  = '+';
			$settings['stat_3_label'] = 'Global Livestock & Export Markets';
		}
		update_option( 'domag_site_settings', $settings );
	}

	update_option( 'domag_saudi_removed_v1', 1 );
	flush_rewrite_rules( false );
}
add_action( 'init', 'domag_cleanup_saudi_agency_v1', 36 );

/**
 * Migrate live DB to v4: clean title to DOMAG, purge phone/WhatsApp settings & copy,
 * sync Page 2 counters/narrative, ensure Distribution page exists, and rebuild Primary Menu.
 */
function domag_migrate_v4_catalogue_distribution() {
	if ( get_option( 'domag_v4_migrated_v1' ) ) {
		return;
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 );
	}

	// 1. Clean site title / tagline so no Saudi Arabia suffix ever renders
	update_option( 'blogname', 'DOMAG' );
	update_option( 'blogdescription', '' );

	// 2. Scrub old phone/WhatsApp strings and upgrade Page 2 counters & narrative in settings
	$settings = get_option( 'domag_site_settings', array() );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}
	unset( $settings['footer_phone'], $settings['footer_whatsapp'] );
	$settings['hero_eyebrow']        = 'DOMAG HOLLAND B.V. · THE NETHERLANDS SINCE 1993';
	$settings['hero_slide2_eyebrow'] = '81 FINISHED PRODUCTS · 96 INGREDIENTS · 25 EXPORT DESTINATIONS';
	$settings['hero_subtitle']       = 'The DOMAG factory has operated in the Netherlands since 1993, supplying veterinary medicines, feed additives and raw materials to 25 global destinations.';
	$settings['about_p1']            = 'The DOMAG factory has operated in the Netherlands since 1993. It is an important producer of high-quality veterinary medicines and feed additives, serving every part of the livestock sector.';
	$settings['about_p2']            = 'This portfolio presents 81 finished products and 96 feed and pharmaceutical ingredients backed by people and expertise, advanced production lines, European raw materials, and certified experience — exported from the Netherlands to 25 destinations across the Middle East, Asia, Africa, and the Americas.';
	$settings['stat_1_num']          = '1993';
	$settings['stat_1_plus']         = '';
	$settings['stat_1_label']        = 'Manufacturing in the Netherlands since';
	$settings['stat_2_num']          = '81';
	$settings['stat_2_plus']         = '';
	$settings['stat_2_label']        = 'Finished products';
	$settings['stat_3_num']          = '96';
	$settings['stat_3_plus']         = '';
	$settings['stat_3_label']        = 'Feed and pharmaceutical ingredients';
	$settings['stat_4_num']          = '25';
	$settings['stat_4_plus']         = '';
	$settings['stat_4_label']        = 'Export destinations';
	$settings['pillar_banner_title'] = 'DOMAG Holland B.V. — Veterinary Medicines Since 1993';
	$settings['pillar_1_title']      = 'People & Expertise';
	$settings['pillar_1_desc']       = 'Skilled teams with long experience. We regularly bring in experts from the pharmaceutical industry.';
	$settings['pillar_2_title']      = 'Advanced Production Lines';
	$settings['pillar_2_desc']       = 'Several lines with advanced machinery, upgraded continuously to raise output and quality using the best European raw materials.';
	$settings['pillar_3_title']      = 'Certified Experience';
	$settings['pillar_3_desc']       = 'The factory holds a range of certificates in its field with complete raw-material and batch COA traceability.';
	$settings['ingredient_title']    = 'Feed additive ingredients & veterinary raw materials';
	$settings['ingredient_list']     = '96 Feed Additive Ingredients & Veterinary Raw Materials — Vitamins, Minerals, Amino Acids, APIs & Excipients';
	update_option( 'domag_site_settings', $settings );

	// 3. Clean contact page copy (remove old Phone: +31 20 626 6749 | string)
	$contact_page = get_page_by_path( 'contact', OBJECT, 'page' );
	if ( $contact_page ) {
		wp_update_post(
			array(
				'ID'           => $contact_page->ID,
				'post_title'   => 'Contact',
				'post_content' => 'DOMAG Holland B.V. — Rokin 99, 1012 KM Amsterdam, The Netherlands. Email: info@domag.site. Reach our Amsterdam regulatory and export desk for product sheets, distribution enquiries, and active ingredient specifications.',
			)
		);
	}

	// 4. Update Active Ingredients page summary & ensure standalone Distribution page exists
	$ing_page = get_page_by_path( 'ingredients', OBJECT, 'page' );
	$ing_id   = $ing_page ? (int) $ing_page->ID : 0;
	if ( $ing_page ) {
		wp_update_post(
			array(
				'ID'           => $ing_page->ID,
				'post_title'   => 'Active Ingredients',
				'post_content' => '96 Feed Additive Ingredients and Veterinary Raw Materials supplied by DOMAG Holland B.V. with full Certificate of Analysis (COA) documentation.',
			)
		);
	} else {
		$ing_id = (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Active Ingredients',
				'post_name'    => 'ingredients',
				'post_content' => '96 Feed Additive Ingredients and Veterinary Raw Materials supplied by DOMAG Holland B.V. with full Certificate of Analysis (COA) documentation.',
			)
		);
	}

	$dist_page = get_page_by_path( 'distribution', OBJECT, 'page' );
	$dist_id   = $dist_page ? (int) $dist_page->ID : 0;
	if ( ! $dist_page ) {
		$dist_id = (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Distribution',
				'post_name'    => 'distribution',
				'post_content' => 'DOMAG products are exported from our factory in the Netherlands to 25 destinations in the Middle East, Asia, Caucasus, Africa and the Americas.',
			)
		);
	} elseif ( 'publish' !== $dist_page->post_status ) {
		wp_update_post( array( 'ID' => $dist_id, 'post_status' => 'publish' ) );
	}

	// 5. Rebuild Primary Nav Menu: move Active Ingredients under PRODUCTS and add top-level DISTRIBUTION
	$menu_name = 'DOMAG Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	if ( $menu_obj ) {
		wp_delete_nav_menu( $menu_obj->term_id );
	}
	$about_page = get_page_by_path( 'about-us', OBJECT, 'page' );
	$cert_page  = get_page_by_path( 'certificates', OBJECT, 'page' );
	$news_page  = get_page_by_path( 'news', OBJECT, 'page' );
	$categories = domag_get_ordered_categories();

	$menu_id = wp_create_nav_menu( $menu_name );
	if ( ! is_wp_error( $menu_id ) ) {
		wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'HOME', 'menu-item-url' => home_url( '/' ), 'menu-item-status' => 'publish' ) );

		$products_parent = wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'PRODUCTS', 'menu-item-url' => home_url( '/products/' ), 'menu-item-status' => 'publish' ) );
		if ( ! is_wp_error( $products_parent ) ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'All Products (81)', 'menu-item-url' => home_url( '/products/' ), 'menu-item-parent-id' => $products_parent, 'menu-item-status' => 'publish' ) );
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Hot Products', 'menu-item-url' => home_url( '/products/?hot=1' ), 'menu-item-parent-id' => $products_parent, 'menu-item-status' => 'publish' ) );
			if ( $ing_id ) {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Active Ingredients & APIs (96)', 'menu-item-object-id' => $ing_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-parent-id' => $products_parent, 'menu-item-status' => 'publish' ) );
			}
			foreach ( $categories as $cat ) {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $cat->name, 'menu-item-url' => home_url( '/products/?cat=' . $cat->slug ), 'menu-item-parent-id' => $products_parent, 'menu-item-status' => 'publish' ) );
			}
		}

		if ( $about_page ) {
			$about_parent = wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'ABOUT US', 'menu-item-object-id' => $about_page->ID, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
			if ( ! is_wp_error( $about_parent ) && $cert_page ) {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Quality & Certificates', 'menu-item-object-id' => $cert_page->ID, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-parent-id' => $about_parent, 'menu-item-status' => 'publish' ) );
			}
		}

		if ( $dist_id ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'DISTRIBUTION', 'menu-item-object-id' => $dist_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
		wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'VIDEO', 'menu-item-url' => home_url( '/video/' ), 'menu-item-status' => 'publish' ) );
		if ( $news_page ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'NEWS', 'menu-item-object-id' => $news_page->ID, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
		if ( $contact_page ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'CONTACT US', 'menu-item-object-id' => $contact_page->ID, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'domag_v4_migrated_v1', 1 );
	flush_rewrite_rules( false );
}
add_action( 'init', 'domag_migrate_v4_catalogue_distribution', 37 );
