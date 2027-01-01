<?php
/**
 * Header Template — Fixed Transparent Frosted Overlay Header (IDESEN style adapted for DOMAG)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lang       = domag_get_current_lang();
$dir        = ( 'ar' === $lang ) ? 'rtl' : 'ltr';
$categories = domag_get_ordered_categories();
$is_home    = is_front_page();
$is_prod    = is_post_type_archive( 'domag_product' ) || is_singular( 'domag_product' ) || is_tax( 'domag_category' ) || is_page( 'ingredients' );
$is_about   = is_page( array( 'about-us', 'certificates' ) );
$is_dist    = is_page( 'distribution' );
$is_video   = is_post_type_archive( 'domag_video' ) || is_singular( 'domag_video' );
$is_news    = is_page( 'news' ) || is_singular( 'post' ) || is_home() || is_category() || is_tag();
$is_contact = is_page( 'contact' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="<?php echo esc_attr( $dir ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link visually-hidden" href="#main-content"><?php esc_html_e( 'Skip to main content', 'domag-holland' ); ?></a>

<header id="site-header" class="site-header is-wide">
	<div class="ids-container header-inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="DOMAG Holland B.V. Home">
			<img
				src="<?php echo esc_url( domag_get_option( 'site_logo_url' ) ); ?>"
				alt="DOMAG Holland"
				class="domag-logo-img"
				width="292"
				height="70"
			>
		</a>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'domag-holland' ); ?>">
			<button
				class="menu-button"
				type="button"
				popovertarget="site-menu"
				popovertargetaction="toggle"
				aria-controls="site-menu"
			>
				<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
					<path d="M4 6h16M4 12h16M4 18h16"/>
				</svg>
				<span><?php esc_html_e( 'Menu', 'domag-holland' ); ?></span>
			</button>

			<ul id="site-menu" class="site-menu">
				<li class="nav-item <?php echo $is_home ? 'is-active' : ''; ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo $is_home ? 'aria-current="page"' : ''; ?>>HOME</a>
				</li>

				<li class="nav-item nav-dropdown <?php echo $is_prod ? 'is-active' : ''; ?>">
					<button
						class="dropdown-trigger"
						type="button"
						aria-expanded="false"
						aria-controls="products-submenu"
						popovertarget="products-submenu"
					>
						<span>PRODUCTS</span>
						<?php echo domag_get_icon_svg( 'chevron-down' ); ?>
					</button>
					<ul id="products-submenu" class="dropdown-list">
						<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" <?php echo ( is_post_type_archive( 'domag_product' ) && empty( $_GET['cat'] ) && empty( $_GET['hot'] ) ) ? 'aria-current="page"' : ''; ?>>All Products (81)</a></li>
						<li><a href="<?php echo esc_url( home_url( '/products/?hot=1' ) ); ?>" <?php echo ! empty( $_GET['hot'] ) ? 'aria-current="page"' : ''; ?>>Hot Products</a></li>
						<li><a href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>" <?php echo is_page( 'ingredients' ) ? 'aria-current="page"' : ''; ?>><strong>Active Ingredients &amp; APIs (96)</strong></a></li>
						<?php foreach ( $categories as $cat ) : ?>
							<li>
								<a href="<?php echo esc_url( home_url( '/products/?cat=' . $cat->slug ) ); ?>" <?php echo ( isset( $_GET['cat'] ) && $_GET['cat'] === $cat->slug ) ? 'aria-current="page"' : ''; ?>>
									<?php echo esc_html( wp_specialchars_decode( $cat->name, ENT_QUOTES ) ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</li>

				<li class="nav-item nav-dropdown <?php echo $is_about ? 'is-active' : ''; ?>">
					<button
						class="dropdown-trigger"
						type="button"
						aria-expanded="false"
						aria-controls="about-submenu"
						popovertarget="about-submenu"
					>
						<span>ABOUT US</span>
						<?php echo domag_get_icon_svg( 'chevron-down' ); ?>
					</button>
					<ul id="about-submenu" class="dropdown-list">
						<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" <?php echo is_page( 'about-us' ) ? 'aria-current="page"' : ''; ?>>Company Profile</a></li>
						<li><a href="<?php echo esc_url( home_url( '/certificates/' ) ); ?>" <?php echo is_page( 'certificates' ) ? 'aria-current="page"' : ''; ?>>Quality & Certificates</a></li>
					</ul>
				</li>

				<li class="nav-item <?php echo $is_dist ? 'is-active' : ''; ?>">
					<a href="<?php echo esc_url( home_url( '/distribution/' ) ); ?>" <?php echo $is_dist ? 'aria-current="page"' : ''; ?>>DISTRIBUTION</a>
				</li>

				<li class="nav-item <?php echo $is_video ? 'is-active' : ''; ?>">
					<a href="<?php echo esc_url( home_url( '/video/' ) ); ?>" <?php echo $is_video ? 'aria-current="page"' : ''; ?>>VIDEO</a>
				</li>

				<li class="nav-item <?php echo $is_news ? 'is-active' : ''; ?>">
					<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" <?php echo $is_news ? 'aria-current="page"' : ''; ?>>NEWS</a>
				</li>

				<li class="nav-item <?php echo $is_contact ? 'is-active' : ''; ?>">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" <?php echo $is_contact ? 'aria-current="page"' : ''; ?>>CONTACT US</a>
				</li>
			</ul>
		</nav>

		<div class="header-right-tools">
			<search>
				<form class="header-search-form" action="<?php echo esc_url( home_url( '/products/' ) ); ?>" method="GET">
					<label for="hdr-search" class="visually-hidden"><?php esc_html_e( 'Search products or active ingredients', 'domag-holland' ); ?></label>
					<input
						type="search"
						id="hdr-search"
						name="q"
						class="header-search-input"
						placeholder="<?php esc_attr_e( 'search starts here', 'domag-holland' ); ?>"
						value="<?php echo isset( $_GET['q'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : ''; ?>"
						autocorrect="off"
						autocapitalize="none"
						spellcheck="false"
					>
					<button type="submit" class="header-search-btn" aria-label="<?php esc_attr_e( 'Search catalogue', 'domag-holland' ); ?>">
						<?php echo domag_get_icon_svg( 'search' ); ?>
					</button>
				</form>
			</search>

			<a class="lang-toggle-link" data-lang="<?php echo ( 'ar' === $lang ) ? 'en' : 'ar'; ?>" href="<?php echo esc_url( add_query_arg( 'lang', ( 'ar' === $lang ) ? 'en' : 'ar' ) ); ?>">
				<?php echo ( 'ar' === $lang ) ? 'EN' : 'AR'; ?>
			</a>
		</div>
	</div>
</header>
