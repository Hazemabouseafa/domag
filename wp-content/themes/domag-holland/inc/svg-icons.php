<?php
/**
 * Exact DOMAG HOLLAND B.V. SVG Brand Logo & Category Icons
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the DOMAG HOLLAND B.V. corporate logo SVG (cow silhouette + divider + wordmark).
 */
function domag_get_logo_svg( $class = 'domag-logo-svg', $id_suffix = 'header' ) {
	$title_id = 'domag-logo-title-' . esc_attr( $id_suffix );
	ob_start();
	?>
	<svg class="<?php echo esc_attr( $class ); ?>" viewBox="0 0 264 56" width="224" height="48" role="img" aria-labelledby="<?php echo $title_id; ?>" xmlns="http://www.w3.org/2000/svg">
		<title id="<?php echo $title_id; ?>">DOMAG Holland B.V.</title>
		<!-- Dairy cow silhouette facing left in deep navy #0B2265 -->
		<g fill="#0B2265">
			<path d="M5.2 14.3c1.6-.6 3.5-1.1 5.3-1.2 1.2-.1 2.2-.8 3.2-1.8 1.5-1.5 3.2-2.2 5.4-2.1 2.1.1 3.7.7 5.9.6 6.2-.2 15.1-.5 21.8-1.4 4.1-.5 7.4-.9 10.6-.2 2.4.5 4.2 1.5 5 3.6.7 1.8 1.1 4.1 1.4 7 .3 2.5.4 5.5.4 8.2 0 1-.4 1.7-1.1 1.8-.5.1-.7-.5-.8-1.5-.1-2.8-.2-6.1-.8-8.3-.3-1.1-.8-1.2-1-.3-.4 1.8-.6 4.7-.5 7.8.1 3.4.3 6.8.5 10.2.2 2.6.6 5.2 1.2 7.4.2.8.8 1.4 1.3 1.9.3.3.2.8-.2.9-.8.2-2.4.2-3.3-.2-.8-.3-1.2-1.1-1.5-2.1-.6-2.1-1-4.8-1.4-7.4-.3-1.8-.7-3.4-1.5-4.3-.4-.4-.7-.2-.8.5-.2 2-.2 4.3.1 6.7.2 1.6.5 3.2.9 4.5.2.6-.1 1-.7 1.1-.8.1-2.1 0-2.8-.4-.6-.4-.9-1.1-1.1-2-.4-2.3-.7-5-.8-7.4-.1-1.5-.5-2.6-1.5-3.1-1.8-.8-4.5-.8-6.4-.8-1.1 0-1.6.4-2.1 1.4-1.2 2.3-3.6 3.5-6.4 3.4-2-.1-3.6-.8-4.7-2.2-.5-.6-1-.8-1.8-.8-2.3-.1-5.1-.4-7.2-1.1-1.1-.4-1.7 0-2 1.2-.5 2.2-.7 4.7-.6 7.5.1 1.9.3 3.7.7 5.2.2.7-.1 1.1-.7 1.2-.9.1-2.2 0-3-.4-.6-.3-1-.9-1.2-1.9-.5-2.2-.8-4.9-.8-7.6 0-1.9-.3-3.8-1-5.3-.3-.6-.6-.7-.9-.1-.8 1.5-1.5 3.6-2 6-.4 1.7-.7 3.5-.8 5.2-.1.7-.5 1.1-1.1 1.1-.9 0-2.1-.2-2.7-.6-.5-.3-.7-.9-.6-1.7.3-2.6 1.1-5.8 2.2-8.7.6-1.7 1.1-3.3 1.1-4.8 0-1.3-.6-2.3-1.7-3.1-1.6-1.2-3.4-2.5-5.1-4-1.6-1.4-3-2.3-4.6-2.7-1.1-.3-1.9-.9-2.2-1.8-.3-.8-.1-1.6.6-2.3.9-.8 2.1-1.5 3.6-2.1zm10.4-3.7c-.6-.9-1.2-1.8-2-2.4-.5-.4-.2-.9.5-.8 1.4.2 2.9 1.1 3.9 2.3.5.6.2 1.1-.6 1.2-.7.1-1.4-.1-1.8-.3zm3.6-.6c.5-1.1 1.3-2 2.4-2.5.6-.3 1 .2.6.8-.6 1-1.4 1.8-2.3 2.3-.5.3-.9 0-.7-.6z"/>
		</g>
		<!-- Vertical separator bar -->
		<rect x="76" y="7" width="1.75" height="41" fill="#0B2265" opacity="0.88"/>
		<!-- Brand Wordmark -->
		<text x="90" y="30" fill="#0B2265" font-family="'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif" font-size="25.5" font-weight="800" letter-spacing="1.6">DOMAG</text>
		<text x="91" y="45.5" fill="#0B2265" font-family="'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif" font-size="10.2" font-weight="600" letter-spacing="4.6">HOLLAND B.V.</text>
	</svg>
	<?php
	return trim( ob_get_clean() );
}

/**
 * Returns crisp line-art SVG icon for each DOMAG product category or UI element.
 */
function domag_get_icon_svg( $name, $class = 'domag-icon' ) {
	$c = esc_attr( $class );
	switch ( $name ) {
		case 'injectable-antibiotics':
		case 'syringe':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M27.5 7.5l5 5"/>
				<path d="M30 10l-3.5 3.5"/>
				<path d="M21 8l11 11"/>
				<path d="M23.5 10.5l-12 12a2 2 0 0 0-.4.7l-1.3 4.3 4.3-1.3a2 2 0 0 0 .7-.4l12-12"/>
				<path d="M18 16l2.5 2.5"/>
				<path d="M15.5 18.5l2.5 2.5"/>
				<path d="M13 21l2.5 2.5"/>
				<path d="M9.8 27.5L5 32.3"/>
			</svg>';

		case 'anti-inflammatory':
		case 'flask':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M15 7h10"/>
				<path d="M17 7v8.2l-7.2 12.1A2.8 2.8 0 0 0 12.2 31.5h15.6a2.8 2.8 0 0 0 2.4-4.2L23 15.2V7"/>
				<path d="M11.8 24.5h16.4"/>
			</svg>';

		case 'antiparasitics':
		case 'spiral':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M20 20a2.2 2.2 0 1 0 2.2-2.2 4.6 4.6 0 0 0-4.6 4.6 7 7 0 0 0 7 7 9.5 9.5 0 0 0 9.5-9.5A12 12 0 0 0 22 8 13.5 13.5 0 0 0 8.5 21.5c0 6.5 4.8 11.5 10.5 12"/>
				<circle cx="20" cy="20" r="1" fill="currentColor"/>
			</svg>';

		case 'oral-solutions':
		case 'bottle':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<rect x="15.5" y="6.5" width="9" height="4.5" rx="1"/>
				<path d="M16.5 11v2.5l-4 2.8A2.5 2.5 0 0 0 11.5 18.4V31a2.5 2.5 0 0 0 2.5 2.5h12a2.5 2.5 0 0 0 2.5-2.5V18.4a2.5 2.5 0 0 0-1-2.1l-4-2.8V11"/>
				<path d="M14.5 21.5h11"/>
			</svg>';

		case 'water-soluble-powders':
		case 'scoop':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M11 16.5h13.5a1.5 1.5 0 0 1 1.4 2c-1 3.4-4 5.5-7.8 5.5-3.9 0-7-2.2-7.8-5.5a1.5 1.5 0 0 1 .7-2z"/>
				<path d="M25.5 17.5l8-4"/>
				<circle cx="9.5" cy="26" r="0.9" fill="currentColor" stroke="none"/>
				<circle cx="14" cy="28.5" r="0.9" fill="currentColor" stroke="none"/>
				<circle cx="18.5" cy="27.5" r="0.9" fill="currentColor" stroke="none"/>
				<circle cx="11.5" cy="30.5" r="0.9" fill="currentColor" stroke="none"/>
				<circle cx="16.5" cy="31.5" r="0.9" fill="currentColor" stroke="none"/>
			</svg>';

		case 'vitamins-supplements':
		case 'leaves':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M20 32V17"/>
				<path d="M20 22c-6.5 0-11-4.5-11-11 6.5 0 11 4.5 11 11z"/>
				<path d="M20 19c0-6.5 4.5-11 11-11 0 6.5-4.5 11-11 11z"/>
				<path d="M13 15l7 7"/>
				<path d="M27 12l-7 7"/>
			</svg>';

		case 'handshake':
			return '<svg class="' . $c . '" viewBox="0 0 44 44" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M8 16l6-5 6 4 6-4 8 6"/>
				<path d="M6 17l7 8.5 4.5-3.5"/>
				<path d="M38 17l-7.5 9-6.5-5.5a3 3 0 0 0-4.2.2l-1.8 2a2.2 2.2 0 0 0 3.1 3.1l1.2-1.1"/>
				<path d="M16.5 29.5l2 2a2 2 0 0 0 2.8 0l1-1"/>
				<path d="M20.5 32.5l1.8 1.5a2 2 0 0 0 2.8-.2l1.2-1.3"/>
				<path d="M24.5 30.5l2 1.8a2 2 0 0 0 2.8-.2l3.7-4.1"/>
			</svg>';

		case 'arrow-right':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M3.5 10h13"/>
				<path d="M11.5 5l5 5-5 5"/>
			</svg>';

		case 'search':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<circle cx="8.8" cy="8.8" r="5.8"/>
				<path d="M13.2 13.2L17 17"/>
			</svg>';

		case 'chevron-down':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M5.5 7.75L10 12.25l4.5-4.5"/>
			</svg>';

		case 'pin':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M10 17.5s5.5-4.8 5.5-9.2a5.5 5.5 0 1 0-11 0c0 4.4 5.5 9.2 5.5 9.2z"/>
				<circle cx="10" cy="8.3" r="1.9" fill="currentColor" stroke="none"/>
			</svg>';

		case 'phone':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M4.2 3.5h2.6l1.3 3.4-1.6 1.3a9.2 9.2 0 0 0 5.3 5.3l1.3-1.6 3.4 1.3v2.6a1.5 1.5 0 0 1-1.6 1.5A12.5 12.5 0 0 1 2.7 5.1 1.5 1.5 0 0 1 4.2 3.5z"/>
			</svg>';

		case 'mail':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<rect x="2.5" y="4.5" width="15" height="11" rx="1.8"/>
				<path d="M3.2 5.4L10 10.7l6.8-5.3"/>
			</svg>';

		case 'close':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
				<path d="M5 5l10 10M15 5L5 15"/>
			</svg>';

		default:
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true"><circle cx="20" cy="20" r="11"/></svg>';
	}
}
