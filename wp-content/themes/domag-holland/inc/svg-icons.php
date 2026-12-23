<?php
/**
 * SVG Icons Library for DOMAG Holland B.V. (IDESEN-inspired layout + veterinary icons)
 *
 * @package DomagHolland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function domag_get_icon_svg( $name, $class = 'domag-icon' ) {
	$c = esc_attr( $class );
	switch ( $name ) {
		case 'injectable-antibiotics':
		case 'single-antibiotic-injectables':
		case 'syringe':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M27.5 7.5l5 5"/><path d="M30 10l-3.5 3.5"/><path d="M21 8l11 11"/><path d="M23.5 10.5l-12 12a2 2 0 0 0-.4.7l-1.3 4.3 4.3-1.3a2 2 0 0 0 .7-.4l12-12"/><path d="M18 16l2.5 2.5"/><path d="M15.5 18.5l2.5 2.5"/><path d="M9.8 27.5L5 32.3"/></svg>';

		case 'injectable-antibiotic-combinations':
		case 'anti-inflammatory':
		case 'flask':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 7h10"/><path d="M17 7v8.2l-7.2 12.1A2.8 2.8 0 0 0 12.2 31.5h15.6a2.8 2.8 0 0 0 2.4-4.2L23 15.2V7"/><path d="M11.8 24.5h16.4"/></svg>';

		case 'intramammary-tubes':
		case 'tube':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 20h14v7H10z"/><path d="M24 22.2h9.5v2.6H24"/><path d="M10 23.5H5.5M5.5 20.5v6"/><path d="M14 20v7"/></svg>';

		case 'antiparasitics':
		case 'anti-inflammatories-antiparasitics':
		case 'spiral':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 20a2.2 2.2 0 1 0 2.2-2.2 4.6 4.6 0 0 0-4.6 4.6 7 7 0 0 0 7 7 9.5 9.5 0 0 0 9.5-9.5A12 12 0 0 0 22 8 13.5 13.5 0 0 0 8.5 21.5c0 6.5 4.8 11.5 10.5 12"/><circle cx="20" cy="20" r="1" fill="currentColor"/></svg>';

		case 'oral-solutions':
		case 'bottle':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="15.5" y="6.5" width="9" height="4.5" rx="1"/><path d="M16.5 11v2.5l-4 2.8A2.5 2.5 0 0 0 11.5 18.4V31a2.5 2.5 0 0 0 2.5 2.5h12a2.5 2.5 0 0 0 2.5-2.5V18.4a2.5 2.5 0 0 0-1-2.1l-4-2.8V11"/><path d="M14.5 21.5h11"/></svg>';

		case 'water-soluble-powders':
		case 'scoop':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 16.5h13.5a1.5 1.5 0 0 1 1.4 2c-1 3.4-4 5.5-7.8 5.5-3.9 0-7-2.2-7.8-5.5a1.5 1.5 0 0 1 .7-2z"/><path d="M25.5 17.5l8-4"/><circle cx="9.5" cy="26" r="1" fill="currentColor" stroke="none"/><circle cx="14" cy="28.5" r="1" fill="currentColor" stroke="none"/><circle cx="18.5" cy="27.5" r="1" fill="currentColor" stroke="none"/></svg>';

		case 'vitamins-supplements':
		case 'feed-additives-supplements':
		case 'leaves':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 32V17"/><path d="M20 22c-6.5 0-11-4.5-11-11 6.5 0 11 4.5 11 11z"/><path d="M20 19c0-6.5 4.5-11 11-11 0 6.5-4.5 11-11 11z"/></svg>';

		case 'disinfectants-wound-care':
			return '<svg class="' . $c . '" viewBox="0 0 40 40" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6l12 5v8.5c0 8-5.2 14.5-12 16.5-6.8-2-12-8.5-12-16.5V11l12-5z"/><path d="M15 20l3.5 3.5L26 16"/></svg>';

		case 'pdf':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M12 18v-6M9.5 15.5L12 18l2.5-2.5"/></svg>';

		case 'trophy':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v6a5 5 0 0 1-10 0V4z"/><path d="M7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/></svg>';

		case 'shield-check':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.9-3 8.9-7 10-4-1.1-7-5.1-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>';

		case 'microscope':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18h8M3 21h18M14 21a7 7 0 0 0 0-14h-1"/><path d="M9 14h2M9 12a2 2 0 0 1-2-2V6h6v4a2 2 0 0 1-2 2z"/><path d="M12 6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3"/></svg>';

		case 'factory':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l6 4V9l6 4V4h6v17H3z"/><path d="M7 17h2M13 17h2M17 10h2"/></svg>';

		case 'globe':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a13 13 0 0 1 0 18M12 3a13 13 0 0 0 0 18"/></svg>';

		case 'whatsapp':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.7a8.5 8.5 0 0 1-12.5 7.5L3.5 20.5l1.3-4.3a8.5 8.5 0 1 1 15.7-4.5z"/><path d="M9.2 8.7c-.2.5-.2 1.2.1 2 .7 1.7 2.2 3.2 3.9 3.9.8.3 1.5.3 2 .1l1.1-.8-.9-1.6-1.1.4c-.9-.4-1.7-1.2-2.1-2.1l.4-1.1-1.6-.9-.8 1.1z"/></svg>';

		case 'phone':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>';

		case 'mail':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';

		case 'pin':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6 7-11.5a7 7 0 1 0-14 0C5 15 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>';

		case 'search':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.8"/><path d="M13.2 13.2L17 17"/></svg>';

		case 'chevron-down':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.5 7.75L10 12.25l4.5-4.5"/></svg>';

		case 'chevron-left':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 5l-5 5 5 5"/></svg>';

		case 'chevron-right':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 5l5 5-5 5"/></svg>';

		case 'chevron-up':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l5-5 5 5"/></svg>';

		case 'home':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M10 2.5L2.5 9.2H5v7.3h3.8v-4.5h2.4v4.5H15V9.2h2.5L10 2.5z"/></svg>';

		case 'play':
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l11-6.5-11-6.5z"/></svg>';

		case 'close':
			return '<svg class="' . $c . '" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>';

		default:
			return '<svg class="' . $c . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>';
	}
}
