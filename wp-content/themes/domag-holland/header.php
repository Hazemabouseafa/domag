<?php
/**
 * Header Template for DOMAG Holland B.V.
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lang    = domag_get_current_lang();
$dir     = ( 'ar' === $lang ) ? 'rtl' : 'ltr';
$strings = domag_ui_strings( $lang );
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

<header class="site-header">
	<div class="domag-container header-inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="DOMAG Holland B.V. Home">
			<img
				src="<?php echo esc_url( domag_get_option( 'site_logo_url' ) ); ?>"
				alt="DOMAG Holland"
				class="domag-logo-img"
				width="292"
				height="70"
			>
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'domag-holland' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'primary-nav-list',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="primary-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php echo esc_html( $strings['nav_products'] ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/ingredients/' ) ); ?>"><?php echo esc_html( $strings['nav_ingredients'] ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/saudi-arabia/' ) ); ?>"><?php echo esc_html( $strings['nav_saudi'] ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html( $strings['nav_contact'] ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="header-actions">
			<div class="lang-wrapper">
				<button type="button" id="lang-toggle-btn" class="btn-lang" popovertarget="lang-popover" aria-label="<?php esc_attr_e( 'Select language', 'domag-holland' ); ?>">
					<?php echo esc_html( strtoupper( $lang ) ); ?>
				</button>
				<div id="lang-popover" class="lang-popover" popover="auto" aria-label="<?php esc_attr_e( 'Language selector', 'domag-holland' ); ?>">
					<a class="lang-option" data-lang="en" href="<?php echo esc_url( add_query_arg( 'lang', 'en' ) ); ?>" <?php echo ( 'en' === $lang ) ? 'aria-current="true"' : ''; ?>>
						<span>English</span><span>EN</span>
					</a>
					<a class="lang-option" data-lang="nl" href="<?php echo esc_url( add_query_arg( 'lang', 'nl' ) ); ?>" <?php echo ( 'nl' === $lang ) ? 'aria-current="true"' : ''; ?>>
						<span>Nederlands</span><span>NL</span>
					</a>
					<a class="lang-option" data-lang="ar" href="<?php echo esc_url( add_query_arg( 'lang', 'ar' ) ); ?>" <?php echo ( 'ar' === $lang ) ? 'aria-current="true"' : ''; ?>>
						<span>العربية</span><span>AR</span>
					</a>
				</div>
			</div>

			<button type="button" class="btn-primary" data-open-request data-request-type="Product sheets">
				<?php echo esc_html( $strings['request_sheets'] ); ?>
			</button>

			<button type="button" id="mobile-menu-btn" class="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Open menu', 'domag-holland' ); ?>">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
					<path d="M4 6h16M4 12h16M4 18h16"/>
				</svg>
			</button>
		</div>
	</div>
</header>
