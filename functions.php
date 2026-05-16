<?php
/**
 * BlogIt functions and definitions.
 *
 * @package BlogIt
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/fonts.php' ) ) {
	require_once __DIR__ . '/fonts.php';
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function blogit_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array(
			'comment-list',
			'comment-form',
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'blogit_setup' );

/**
 * Enqueue frontend assets.
 */
function blogit_enqueue_assets() {
	wp_enqueue_style(
		'blogit-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'blogit-frontend',
		get_template_directory_uri() . '/assets/js/frontend.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'blogit_enqueue_assets' );

/**
 * Register block pattern category.
 */
function blogit_register_pattern_categories() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'blogit',
			array(
				'label' => esc_html__( 'BlogIt', 'blogit' ),
			)
		);
	}
}
add_action( 'init', 'blogit_register_pattern_categories' );

/**
 * Register simple core block styles.
 */
function blogit_register_block_styles() {
	register_block_style(
		'core/quote',
		array(
			'name'  => 'editorial',
			'label' => esc_html__( 'Editorial', 'blogit' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'outline-soft',
			'label' => esc_html__( 'Soft Outline', 'blogit' ),
		)
	);
}
add_action( 'init', 'blogit_register_block_styles' );
