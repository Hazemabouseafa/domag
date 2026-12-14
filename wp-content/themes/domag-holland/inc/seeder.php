<?php
/**
 * Initial Content Seeder for DOMAG Holland B.V.
 * Seeds the 6 product categories, 12 veterinary products (including the 3 homepage featured cards),
 * corporate pages, and primary menu automatically once.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed default categories, products, pages, and menus idempotently.
 */
function domag_seed_initial_content() {
	if ( get_option( 'domag_seeded_v1' ) ) {
		return;
	}

	// 1. Seed exact 6 Product Categories
	$categories = array(
		array(
			'name'  => 'Injectable antibiotics',
			'slug'  => 'injectable-antibiotics',
			'icon'  => 'injectable-antibiotics',
			'order' => 1,
		),
		array(
			'name'  => 'Anti-inflammatory',
			'slug'  => 'anti-inflammatory',
			'icon'  => 'anti-inflammatory',
			'order' => 2,
		),
		array(
			'name'  => 'Antiparasitics',
			'slug'  => 'antiparasitics',
			'icon'  => 'antiparasitics',
			'order' => 3,
		),
		array(
			'name'  => 'Oral solutions',
			'slug'  => 'oral-solutions',
			'icon'  => 'oral-solutions',
			'order' => 4,
		),
		array(
			'name'  => 'Water-soluble powders',
			'slug'  => 'water-soluble-powders',
			'icon'  => 'water-soluble-powders',
			'order' => 5,
		),
		array(
			'name'  => 'Vitamins & supplements',
			'slug'  => 'vitamins-supplements',
			'icon'  => 'vitamins-supplements',
			'order' => 6,
		),
	);

	$cat_term_ids = array();
	foreach ( $categories as $cat ) {
		$existing = term_exists( $cat['slug'], 'domag_category' );
		if ( ! $existing ) {
			$inserted = wp_insert_term( $cat['name'], 'domag_category', array( 'slug' => $cat['slug'] ) );
			if ( ! is_wp_error( $inserted ) ) {
				$term_id = (int) $inserted['term_id'];
			} else {
				continue;
			}
		} else {
			$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
		}
		update_term_meta( $term_id, 'domag_icon_key', $cat['icon'] );
		update_term_meta( $term_id, 'domag_cat_order', $cat['order'] );
		$cat_term_ids[ $cat['slug'] ] = $term_id;
	}

	// 2. Seed Products (First 3 match homepage screenshot exactly)
	$products = array(
		array(
			'title'       => 'AMOXICOL FN',
			'slug'        => 'amoxicol-fn',
			'category'    => 'injectable-antibiotics',
			'ingredients' => 'Amoxicillin · Colistin · Flunixin',
			'dosage'      => '150 mg/ml + 500,000 IU/ml + 20 mg/ml Suspension for Injection',
			'species'     => 'Cattle, Sheep, Goats, Camels',
			'packs'       => '100 ml multi-dose amber glass vial, 250 ml vial',
			'ref'         => 'DMG-INJ-001',
			'withdrawal'  => 'Meat & offal: 18 days. Milk: 72 hours. Shake well before use; store below 25°C.',
			'content'     => 'Broad-spectrum bactericidal injectable suspension combining amoxicillin trihydrate and colistin sulfate with the potent non-steroidal anti-inflammatory analgesic flunixin meglumine for acute respiratory, enteric, and post-partum infections.',
			'featured'    => '1',
			'order'       => 1,
		),
		array(
			'title'       => 'DOMAG TILMICOSIN 300',
			'slug'        => 'domag-tilmicosin-300',
			'category'    => 'oral-solutions',
			'ingredients' => 'Tilmicosin phosphate',
			'dosage'      => '300 mg/ml Oral Concentrate Solution',
			'species'     => 'Poultry (Broilers, Turkeys), Calves',
			'packs'       => '100 ml, 500 ml, 1 L HDPE bottle',
			'ref'         => 'DMG-ORL-002',
			'withdrawal'  => 'Poultry meat: 12 days. Calves: 42 days. Not authorized for birds producing eggs for human consumption.',
			'content'     => 'Macrolide antimicrobial oral solution formulated for targeted respiratory tract therapy in commercial poultry flocks and pre-ruminant calves via drinking water.',
			'featured'    => '1',
			'order'       => 2,
		),
		array(
			'title'       => 'DOMAG VITAL',
			'slug'        => 'domag-vital',
			'category'    => 'vitamins-supplements',
			'ingredients' => 'Vitamins · Minerals',
			'dosage'      => 'Balanced Liquid Vitamin & Trace Mineral Complex',
			'species'     => 'Cattle, Camelids, Sheep, Poultry',
			'packs'       => '1 L, 5 L jerrycan',
			'ref'         => 'DMG-VIT-003',
			'withdrawal'  => 'Zero withdrawal period for meat, milk, and eggs. Store in cool dry place.',
			'content'     => 'High-bioavailability liquid supplement containing fat- and water-soluble vitamins alongside chelated trace minerals to support immunity, fertility, and metabolic recovery during peak production or heat stress.',
			'featured'    => '1',
			'order'       => 3,
		),
		array(
			'title'       => 'DOMAG FLORFENICOL 300',
			'slug'        => 'domag-florfenicol-300',
			'category'    => 'injectable-antibiotics',
			'ingredients' => 'Florfenicol',
			'dosage'      => '300 mg/ml Solution for Injection',
			'species'     => 'Cattle, Sheep, Camels',
			'packs'       => '100 ml, 250 ml vial',
			'ref'         => 'DMG-INJ-004',
			'withdrawal'  => 'Meat: 30 days (IM). Not for use in lactating cows producing milk for human consumption.',
			'content'     => 'Long-acting synthetic broad-spectrum phenicol antibiotic indicated for bovine respiratory disease (BRD), Mannheimia haemolytica, and interdigital necrobacillosis.',
			'featured'    => '0',
			'order'       => 4,
		),
		array(
			'title'       => 'DOMAG MELOXICAM 20',
			'slug'        => 'domag-meloxicam-20',
			'category'    => 'anti-inflammatory',
			'ingredients' => 'Meloxicam',
			'dosage'      => '20 mg/ml Solution for Injection',
			'species'     => 'Cattle, Horses, Camels',
			'packs'       => '50 ml, 100 ml glass vial',
			'ref'         => 'DMG-INF-005',
			'withdrawal'  => 'Cattle meat: 15 days. Milk: 5 days.',
			'content'     => 'Selective COX-2 inhibitor NSAID providing sustained anti-inflammatory, anti-endotoxic, and analgesic relief in acute mastitis, respiratory disease, and musculoskeletal disorders.',
			'featured'    => '0',
			'order'       => 5,
		),
		array(
			'title'       => 'DOMAG FLUNIXIN 50',
			'slug'        => 'domag-flunixin-50',
			'category'    => 'anti-inflammatory',
			'ingredients' => 'Flunixin meglumine',
			'dosage'      => '50 mg/ml Injectable Solution',
			'species'     => 'Cattle, Horses, Sheep',
			'packs'       => '100 ml vial',
			'ref'         => 'DMG-INF-006',
			'withdrawal'  => 'Meat: 7 days (IV). Milk: 36 hours.',
			'content'     => 'Rapid-onset non-steroidal anti-inflammatory, antipyretic, and visceral analgesic agent for equine colic and bovine endotoxemia.',
			'featured'    => '0',
			'order'       => 6,
		),
		array(
			'title'       => 'DOMAG IVERMECTIN 1%',
			'slug'        => 'domag-ivermectin-1',
			'category'    => 'antiparasitics',
			'ingredients' => 'Ivermectin',
			'dosage'      => '10 mg/ml Sterile Injectable Solution',
			'species'     => 'Cattle, Sheep, Goats, Camels',
			'packs'       => '50 ml, 100 ml, 500 ml bottle',
			'ref'         => 'DMG-PAR-007',
			'withdrawal'  => 'Meat: 35 days (cattle), 28 days (sheep). Not for lactating dairy animals.',
			'content'     => 'Endectocide formulation for effective control of gastrointestinal nematodes, lungworms, eyeworms, warbles, mange mites, and sucking lice.',
			'featured'    => '0',
			'order'       => 7,
		),
		array(
			'title'       => 'DOMAG ALBENDAZOL 10%',
			'slug'        => 'domag-albendazol-10',
			'category'    => 'antiparasitics',
			'ingredients' => 'Albendazole',
			'dosage'      => '100 mg/ml Oral Drench Suspension',
			'species'     => 'Cattle, Sheep, Goats',
			'packs'       => '1 L, 2.5 L backpack container',
			'ref'         => 'DMG-PAR-008',
			'withdrawal'  => 'Meat: 14 days. Milk: 4 days.',
			'content'     => 'Broad-spectrum benzimidazole anthelmintic active against mature and larval stages of roundworms, tapeworms, and adult liver flukes.',
			'featured'    => '0',
			'order'       => 8,
		),
		array(
			'title'       => 'DOMAG ENROFLOX 10%',
			'slug'        => 'domag-enroflox-10',
			'category'    => 'oral-solutions',
			'ingredients' => 'Enrofloxacin',
			'dosage'      => '100 mg/ml Oral Solution',
			'species'     => 'Poultry (Chickens, Turkeys)',
			'packs'       => '1 L, 5 L bottle',
			'ref'         => 'DMG-ORL-009',
			'withdrawal'  => 'Meat: 7 days. Not for layers producing eggs for human consumption.',
			'content'     => 'Fluoroquinolone antimicrobial indicated for chronic respiratory disease (Mycoplasma gallisepticum), colibacillosis, and salmonellosis in poultry.',
			'featured'    => '0',
			'order'       => 9,
		),
		array(
			'title'       => 'DOMAG DOXY-50 WSP',
			'slug'        => 'domag-doxy-50-wsp',
			'category'    => 'water-soluble-powders',
			'ingredients' => 'Doxycycline hyclate',
			'dosage'      => '500 mg/g Water-Soluble Powder',
			'species'     => 'Poultry, Calves',
			'packs'       => '100 g, 500 g, 1 kg foil pouch / jar',
			'ref'         => 'DMG-WSP-010',
			'withdrawal'  => 'Poultry meat: 5 days. Calves: 14 days.',
			'content'     => 'Highly soluble second-generation tetracycline powder formulated for rapid drinking-water administration against Mycoplasma, Chlamydia, and Pasteurella infections.',
			'featured'    => '0',
			'order'       => 10,
		),
		array(
			'title'       => 'DOMAG AMPROLIUM 20% WSP',
			'slug'        => 'domag-amprolium-20-wsp',
			'category'    => 'water-soluble-powders',
			'ingredients' => 'Amprolium HCl',
			'dosage'      => '200 mg/g Water-Soluble Powder',
			'species'     => 'Poultry, Calves, Lambs',
			'packs'       => '100 g, 1 kg jar',
			'ref'         => 'DMG-WSP-011',
			'withdrawal'  => 'Meat: 0 days. Eggs: 0 days.',
			'content'     => 'Anticoccidial water-soluble powder for prevention and treatment of intestinal and caecal coccidiosis caused by Eimeria species.',
			'featured'    => '0',
			'order'       => 11,
		),
		array(
			'title'       => 'DOMAG AD3E + SELENIUM',
			'slug'        => 'domag-ad3e-selenium',
			'category'    => 'vitamins-supplements',
			'ingredients' => 'Vitamin A · Vitamin D3 · Vitamin E · Selenium',
			'dosage'      => 'Oral Nutritional Solution',
			'species'     => 'Cattle, Sheep, Camels, Poultry',
			'packs'       => '1 L, 5 L bottle',
			'ref'         => 'DMG-VIT-012',
			'withdrawal'  => 'Zero withdrawal period.',
			'content'     => 'Synergistic antioxidant and reproductive support formula combining essential fat-soluble vitamins with sodium selenite and DL-methionine cofactors.',
			'featured'    => '0',
			'order'       => 12,
		),
	);

	foreach ( $products as $p ) {
		if ( get_page_by_path( $p['slug'], OBJECT, 'domag_product' ) ) {
			continue;
		}
		$pid = wp_insert_post(
			array(
				'post_type'    => 'domag_product',
				'post_status'  => 'publish',
				'post_title'   => $p['title'],
				'post_name'    => $p['slug'],
				'post_content' => $p['content'],
				'post_excerpt' => $p['content'],
			)
		);
		if ( $pid && ! is_wp_error( $pid ) ) {
			if ( isset( $cat_term_ids[ $p['category'] ] ) ) {
				wp_set_object_terms( $pid, array( $cat_term_ids[ $p['category'] ] ), 'domag_category' );
			}
			update_post_meta( $pid, '_domag_active_ingredients', $p['ingredients'] );
			update_post_meta( $pid, '_domag_dosage_form', $p['dosage'] );
			update_post_meta( $pid, '_domag_target_species', $p['species'] );
			update_post_meta( $pid, '_domag_pack_sizes', $p['packs'] );
			update_post_meta( $pid, '_domag_ref_code', $p['ref'] );
			update_post_meta( $pid, '_domag_withdrawal_storage', $p['withdrawal'] );
			update_post_meta( $pid, '_domag_featured_home', $p['featured'] );
			update_post_meta( $pid, '_domag_display_order', $p['order'] );
		}
	}

	// 3. Seed Pages (Ingredients, Saudi Arabia, Contact)
	$pages = array(
		'ingredients'  => array(
			'title'   => 'Ingredients',
			'content' => 'DOMAG Holland B.V. supplies pharmaceutical-grade veterinary active ingredients, premix intermediates, and nutritional raw materials including Florfenicol, Ivermectin, Vitamin E, DL-methionine, Amoxicillin, Colistin, and Tilmicosin phosphate. Contact our Amsterdam technical desk for COA documentation, GMP compliance files, and market-specific availability.',
		),
		'saudi-arabia' => array(
			'title'   => 'Saudi Arabia',
			'content' => 'Official Distribution Partner in the Kingdom of Saudi Arabia: Arabian Ebel Commercial Est., Hafr Al Batin. Agency certificate period: 2024–2034. Authorized for distribution, veterinary product registration liaison, and regional supply across livestock, camelid, and poultry sectors.',
		),
		'contact'      => array(
			'title'   => 'Contact',
			'content' => 'DOMAG Holland B.V. — Rokin 99, 1012 KM Amsterdam, The Netherlands. Phone: +31 20 626 6749 | Email: info@domag.org. Reach out to our regulatory and export team for product sheets, distribution enquiries, and registration support.',
		),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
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
		}
	}

	// 4. Create Primary Navigation Menu matching header
	$menu_name = 'DOMAG Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? (int) $menu_obj->term_id : 0;
	if ( ! $menu_id ) {
		$created_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $created_id ) ) {
			$menu_id = (int) $created_id;
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => 'Products',
					'menu-item-url'    => home_url( '/products/' ),
					'menu-item-status' => 'publish',
				)
			);
			foreach ( array( 'ingredients' => 'Ingredients', 'saudi-arabia' => 'Saudi Arabia', 'contact' => 'Contact' ) as $slug => $label ) {
				if ( ! empty( $page_ids[ $slug ] ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $label,
							'menu-item-object-id' => $page_ids[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
		}
	}

	if ( $menu_id ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( empty( $locations['primary'] ) ) {
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	update_option( 'domag_seeded_v1', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'domag_seed_initial_content' );
add_action( 'init', 'domag_seed_initial_content', 30 );
