<?php
/**
 * Enqueue Google Fonts for BlogIt theme.
 *
 * @package BlogIt
 * @since 1.0.0
 */

add_action( 'enqueue_block_assets', 'blogit_enqueue_fonts' );

/**
 * Enqueue Google Fonts stylesheet.
 *
 * Fonts declared in theme.json:
 * - Cormorant Garamond: 400 italic, 600 normal
 * - DM Sans: 300, 400, 500, 700 normal
 */
function blogit_enqueue_fonts() {
	$font_url = 'https://fonts.googleapis.com/css2?'
		. 'family=Cormorant+Garamond:ital,wght@0,600;1,400'
		. '&family=DM+Sans:wght@300;400;500;700'
		. '&display=swap';

	wp_enqueue_style(
		'blogit-google-fonts',
		$font_url,
		array(),
		null
	);
}