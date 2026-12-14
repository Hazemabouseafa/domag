<?php
/**
 * Comprehensive Seeder for DOMAG Holland B.V.
 * Seeds 6 categories, 12 products (with composition tables), 4 videos, 8 certificates,
 * 4 news articles, all matching pages (About Us, Certificates, Saudi Arabia, Ingredients,
 * News, Contact, Privacy Policy), and nested Primary Menu.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function domag_seed_initial_content() {
	if ( get_option( 'domag_seeded_v2' ) ) {
		return;
	}

	// 1. Seed 6 Product Categories
	$categories = array(
		array( 'name' => 'Injectable antibiotics', 'slug' => 'injectable-antibiotics', 'icon' => 'injectable-antibiotics', 'order' => 1 ),
		array( 'name' => 'Anti-inflammatory', 'slug' => 'anti-inflammatory', 'icon' => 'anti-inflammatory', 'order' => 2 ),
		array( 'name' => 'Antiparasitics', 'slug' => 'antiparasitics', 'icon' => 'antiparasitics', 'order' => 3 ),
		array( 'name' => 'Oral solutions', 'slug' => 'oral-solutions', 'icon' => 'oral-solutions', 'order' => 4 ),
		array( 'name' => 'Water-soluble powders', 'slug' => 'water-soluble-powders', 'icon' => 'water-soluble-powders', 'order' => 5 ),
		array( 'name' => 'Vitamins & supplements', 'slug' => 'vitamins-supplements', 'icon' => 'vitamins-supplements', 'order' => 6 ),
	);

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
		}
		update_term_meta( $term_id, 'domag_icon_key', $cat['icon'] );
		update_term_meta( $term_id, 'domag_cat_order', $cat['order'] );
		$cat_term_ids[ $cat['slug'] ] = $term_id;
	}

	// 2. Seed 12 Veterinary Products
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
			'indications' => 'Indicated for acute respiratory tract infections, shipping fever, septicemia, mastitis-metritis-agalactia, and enteric bacterial diseases accompanied by fever and inflammation.',
			'comp'        => "Amoxicillin trihydrate | 150 mg/ml\nColistin sulfate | 500,000 IU/ml\nFlunixin meglumine | 20 mg/ml\nSterile oily vehicle | q.s. 1 ml",
			'withdrawal'  => 'Meat & offal: 18 days. Milk: 72 hours. Shake well before use; store below 25°C.',
			'content'     => 'Broad-spectrum bactericidal injectable suspension combining amoxicillin trihydrate and colistin sulfate with the potent non-steroidal anti-inflammatory analgesic flunixin meglumine for rapid clinical recovery.',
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
			'indications' => 'Treatment and metaphylaxis of respiratory infections associated with Mycoplasma gallisepticum, Mycoplasma synoviae, Ornithobacterium rhinotracheale, and Pasteurella multocida.',
			'comp'        => "Tilmicosin (as phosphate) | 300 mg/ml\nPurified aqueous stabilizer | q.s. 1 ml",
			'withdrawal'  => 'Poultry meat: 12 days. Calves: 42 days. Not authorized for birds producing eggs for human consumption.',
			'content'     => 'Macrolide antimicrobial oral solution formulated for targeted lung tissue penetration and respiratory tract therapy in commercial poultry flocks and pre-ruminant calves.',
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
			'indications' => 'Supports immune defense, feed conversion, hatchability, fertility, and metabolic recovery during vaccination, transport, weaning, or summer heat stress.',
			'comp'        => "Vitamin A | 50,000,000 IU / 1000 ml\nVitamin D3 | 10,000,000 IU / 1000 ml\nVitamin E | 20,000 mg / 1000 ml\nDL-Methionine | 10,000 mg / 1000 ml\nChelated Zinc & Selenium | 4,500 mg / 1000 ml",
			'withdrawal'  => 'Zero withdrawal period for meat, milk, and eggs. Store in cool dry place.',
			'content'     => 'High-bioavailability liquid nutritional concentrate combining fat- and water-soluble vitamins with amino acids and chelated trace minerals.',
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
			'indications' => 'Treatment of bovine respiratory disease (BRD) associated with Mannheimia haemolytica, Pasteurella multocida, and Histophilus somni.',
			'comp'        => "Florfenicol (Ph. Eur.) | 300 mg/ml\nOrganic solvent system | q.s. 1 ml",
			'withdrawal'  => 'Meat: 30 days (IM). Not for use in lactating dairy cows.',
			'content'     => 'Long-acting synthetic broad-spectrum phenicol antibiotic delivering therapeutic plasma levels for 48 hours per intramuscular dose.',
			'featured'    => '1',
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
			'indications' => 'Adjunctive therapy in acute respiratory infection, diarrhea in calves, acute mastitis, and post-operative analgesia.',
			'comp'        => "Meloxicam | 20 mg/ml\nEthanol & buffer excipient | q.s. 1 ml",
			'withdrawal'  => 'Cattle meat: 15 days. Milk: 5 days.',
			'content'     => 'Selective COX-2 inhibitor NSAID providing sustained anti-inflammatory, anti-endotoxic, and analgesic relief.',
			'featured'    => '1',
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
			'indications' => 'Control of acute inflammation, endotoxic shock, bovine mastitis pyrexia, and equine visceral colic pain.',
			'comp'        => "Flunixin (as meglumine) | 50 mg/ml\nSterile aqueous base | q.s. 1 ml",
			'withdrawal'  => 'Meat: 7 days (IV). Milk: 36 hours.',
			'content'     => 'Rapid-onset non-steroidal anti-inflammatory, antipyretic, and visceral analgesic agent.',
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
			'indications' => 'Treatment and control of gastrointestinal roundworms, lungworms, eyeworms, warbles, mange mites, and sucking lice.',
			'comp'        => "Ivermectin | 10 mg/ml\nPropylene glycol / glycerol formal | q.s. 1 ml",
			'withdrawal'  => 'Meat: 35 days (cattle), 28 days (sheep). Not for lactating dairy animals.',
			'content'     => 'Broad-spectrum macrocyclic lactone endectocide engineered for clean subcutaneous administration.',
			'featured'    => '1',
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
			'indications' => 'Control of mature and larval gastrointestinal nematodes, lungworms, tapeworms (Moniezia spp.), and adult liver flukes (Fasciola hepatica).',
			'comp'        => "Albendazole | 100 mg/ml\nMicronized oral suspension | q.s. 1 ml",
			'withdrawal'  => 'Meat: 14 days. Milk: 4 days.',
			'content'     => 'Micronized broad-spectrum benzimidazole anthelmintic drench with uniform suspension stability.',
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
			'indications' => 'Treatment of chronic respiratory disease (CRD), colibacillosis, pasteurellosis, and salmonellosis in poultry.',
			'comp'        => "Enrofloxacin | 100 mg/ml\nAlkaline oral solution base | q.s. 1 ml",
			'withdrawal'  => 'Meat: 7 days. Not for layers producing eggs for human consumption.',
			'content'     => 'Fluoroquinolone oral concentrate with rapid drinking-water dispersion and high intestinal absorption.',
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
			'indications' => 'Systemic treatment of respiratory and digestive infections caused by Mycoplasma, Chlamydia, Pasteurella, and Bordetella.',
			'comp'        => "Doxycycline hyclate | 500 mg/g\nSoluble carrier | q.s. 1 g",
			'withdrawal'  => 'Poultry meat: 5 days. Calves: 14 days.',
			'content'     => 'Highly soluble second-generation tetracycline powder formulated for automated drinking-water dosing lines.',
			'featured'    => '1',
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
			'indications' => 'Prevention and treatment of intestinal and caecal coccidiosis caused by Eimeria tenella, E. necatrix, and E. acervulina.',
			'comp'        => "Amprolium hydrochloride | 200 mg/g\nSoluble dextrose carrier | q.s. 1 g",
			'withdrawal'  => 'Meat: 0 days. Eggs: 0 days.',
			'content'     => 'Fast-dissolving anticoccidial water-soluble powder safe for broilers, replacement pullets, and young ruminants.',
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
			'indications' => 'Correction of vitamin E/selenium deficiency, white muscle disease prevention, reproductive efficiency, and neonatal vitality.',
			'comp'        => "Vitamin A | 100,000 IU/ml\nVitamin D3 | 20,000 IU/ml\nVitamin E | 40 mg/ml\nSodium selenite | 0.5 mg/ml",
			'withdrawal'  => 'Zero withdrawal period.',
			'content'     => 'Synergistic antioxidant and reproductive support formula combining essential fat-soluble vitamins with selenium and DL-methionine cofactors.',
			'featured'    => '1',
			'order'       => 12,
		),
	);

	foreach ( $products as $p ) {
		$existing_prod = get_page_by_path( $p['slug'], OBJECT, 'domag_product' );
		if ( $existing_prod ) {
			$pid = $existing_prod->ID;
		} else {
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
		}
		if ( $pid && ! is_wp_error( $pid ) ) {
			if ( isset( $cat_term_ids[ $p['category'] ] ) ) {
				wp_set_object_terms( $pid, array( $cat_term_ids[ $p['category'] ] ), 'domag_category' );
			}
			update_post_meta( $pid, '_domag_active_ingredients', $p['ingredients'] );
			update_post_meta( $pid, '_domag_dosage_form', $p['dosage'] );
			update_post_meta( $pid, '_domag_target_species', $p['species'] );
			update_post_meta( $pid, '_domag_pack_sizes', $p['packs'] );
			update_post_meta( $pid, '_domag_ref_code', $p['ref'] );
			update_post_meta( $pid, '_domag_indications', $p['indications'] );
			update_post_meta( $pid, '_domag_composition_rows', $p['comp'] );
			update_post_meta( $pid, '_domag_withdrawal_storage', $p['withdrawal'] );
			update_post_meta( $pid, '_domag_featured_home', $p['featured'] );
			update_post_meta( $pid, '_domag_display_order', $p['order'] );
		}
	}

	// 3. Seed Certificates (for Homepage 3D Coverflow & Certificates / Honors pages)
	$certs = array(
		array( 'title' => 'Saudi Arabia Distribution Agency Certificate', 'slug' => 'cert-saudi-agency', 'group' => 'agency', 'code' => 'KSA-2024-2034', 'issuer' => 'Arabian Ebel Commercial Est. · Hafr Al Batin', 'period' => '2024–2034' ),
		array( 'title' => 'EU-GMP Veterinary Manufacturing Compliance', 'slug' => 'cert-eu-gmp', 'group' => 'gmp', 'code' => 'NL-GMP-2026-088', 'issuer' => 'European Veterinary Inspectorate', 'period' => '2024–2029' ),
		array( 'title' => 'ISO 9001:2015 Quality Management System', 'slug' => 'cert-iso-9001', 'group' => 'gmp', 'code' => 'ISO-NL-9001-412', 'issuer' => 'TÜV Nederland QA', 'period' => '2024–2027' ),
		array( 'title' => 'Sterile Injectable Line Validation', 'slug' => 'cert-sterile-line', 'group' => 'gmp', 'code' => 'GMP-INJ-310', 'issuer' => 'DOMAG Amsterdam QA Lab', 'period' => '2025–2028' ),
		array( 'title' => 'Certificate of Analysis (COA) Batch Protocol', 'slug' => 'cert-coa-protocol', 'group' => 'gmp', 'code' => 'QC-COA-2026', 'issuer' => 'Amsterdam Analytical Laboratory', 'period' => 'Continuous' ),
		array( 'title' => 'Middle East Veterinary Export Registration', 'slug' => 'cert-gcc-export', 'group' => 'agency', 'code' => 'GCC-EXP-774', 'issuer' => 'Netherlands Chamber & Veterinary Export', 'period' => '2024–2030' ),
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
		array( 'title' => 'Saudi Arabia Partnership Showcase — Arabian Ebel Commercial Est.', 'slug' => 'video-saudi-partnership', 'topic' => 'Global Distribution', 'duration' => '02:15', 'desc' => 'Supporting camelid, dairy, and poultry farms across Hafr Al Batin and the Kingdom of Saudi Arabia under the 2024–2034 agency certificate.' ),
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
			'title'   => 'DOMAG Holland Expands Veterinary Portfolio for Middle East & GCC Markets (2024–2034)',
			'slug'    => 'domag-expands-gcc-veterinary-portfolio',
			'excerpt' => 'In partnership with Arabian Ebel Commercial Est. in Hafr Al Batin, DOMAG Holland B.V. strengthens registration dossiers and product supply across Saudi Arabia.',
			'content' => '<p>DOMAG Holland B.V. continues to broaden availability of its core injectable antibiotics, oral concentrates, and chelated vitamin-mineral supplements across Saudi Arabia and regional Gulf markets.</p><p>Under our long-term agency certificate (2024–2034) with Arabian Ebel Commercial Est. in Hafr Al Batin, veterinary clinics, integrators, and livestock farms receive direct access to technical product sheets, COA batch verification, and market-specific registration support from our Amsterdam office.</p>',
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

	// 6. Seed Corporate Pages (About Us, Certificates, Saudi Arabia, Ingredients, News, Contact, Privacy Policy)
	$pages = array(
		'about-us' => array(
			'title'   => 'About Us',
			'content' => 'DOMAG Holland B.V. is headquartered at Rokin 99, Amsterdam, delivering EU-quality veterinary medicines, nutritional concentrates, and pharmaceutical raw materials to distributors and agricultural producers worldwide.',
		),
		'certificates' => array(
			'title'   => 'Quality & Certificates',
			'content' => 'Strict EU-GMP manufacturing compliance, Certificate of Analysis (COA) batch validation, and official regional agency documentation.',
		),
		'saudi-arabia' => array(
			'title'   => 'Saudi Arabia Distribution',
			'content' => 'Official Distribution Partner in the Kingdom of Saudi Arabia: Arabian Ebel Commercial Est., Hafr Al Batin. Agency certificate period: 2024–2034.',
		),
		'ingredients' => array(
			'title'   => 'Active Ingredients',
			'content' => 'Pharmaceutical-grade veterinary active ingredients including Florfenicol, Ivermectin, Vitamin E, DL-methionine, Amoxicillin, Colistin, and Tilmicosin phosphate.',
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
					'menu-item-title'     => 'Hot Products',
					'menu-item-url'       => home_url( '/products/?hot=1' ),
					'menu-item-parent-id' => $products_parent,
					'menu-item-status'    => 'publish',
				)
			);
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
			foreach ( array( 'certificates' => 'Quality & Certificates', 'saudi-arabia' => 'Saudi Arabia Distribution', 'ingredients' => 'Active Ingredients' ) as $slug => $label ) {
				if ( ! empty( $page_ids[ $slug ] ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $label,
							'menu-item-object-id' => $page_ids[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-parent-id' => $about_parent,
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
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

	update_option( 'domag_seeded_v2', 1 );
	update_option( 'domag_seeded_v1', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'domag_seed_initial_content' );
add_action( 'init', 'domag_seed_initial_content', 30 );
