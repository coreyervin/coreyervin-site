<?php
/**
 * This file adds functions to the Corey Ervin WordPress theme.
 *
 * @package Corey Ervin
 * @author  Corey Ervin
 * @license GNU General Public License v2 or later
 * @link    https://coreyervin.com/
 */

if ( ! function_exists( 'coreyervin_setup' ) ) {

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since 0.0.1
	 *
	 * @return void
	 */
	function coreyervin_setup() {

		// Make theme available for translation.
		load_theme_textdomain( 'coreyervin', get_template_directory() . '/languages' );

		// Enqueue editor stylesheet.
		add_editor_style( get_template_directory_uri() . '/style.css' );

		// Remove core block patterns.
		remove_theme_support( 'core-block-patterns' );

	}
}
add_action( 'after_setup_theme', 'coreyervin_setup' );

/**
 * Enqueue stylesheet.
 *
 * @since 0.0.1
 *
 * @return void
 */
function coreyervin_enqueue_stylesheet() {
	wp_enqueue_style( 'coreyervin', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'coreyervin_enqueue_stylesheet' );

/**
 * Register block styles.
 *
 * @since 0.0.1
 *
 * @return void
 */
function coreyervin_register_block_styles() {

	$block_styles = array(
		'core/columns' => array(
			'columns-reverse' => __( 'Reverse', 'coreyervin' ),
		),
		'core/group' => array(
			'shadow-light' => __( 'Shadow', 'coreyervin' ),
			'shadow-solid' => __( 'Solid', 'coreyervin' ),
		),
		'core/list' => array(
			'no-disc' => __( 'No Disc', 'coreyervin' ),
		),
		'core/quote' => array(
			'shadow-light' => __( 'Shadow', 'coreyervin' ),
			'shadow-solid' => __( 'Solid', 'coreyervin' ),
		),
		'core/social-links' => array(
			'outline' => __( 'Outline', 'coreyervin' ),
		),
	);

	foreach ( $block_styles as $block => $styles ) {
		foreach ( $styles as $style_name => $style_label ) {
			register_block_style(
				$block,
				array(
					'name'  => $style_name,
					'label' => $style_label,
				)
			);
		}
	}
}
add_action( 'init', 'coreyervin_register_block_styles' );

/**
 * Register block pattern categories.
 *
 * @since 0.0.1
 *
 * @return void
 */
function coreyervin_register_block_pattern_categories() {

	register_block_pattern_category(
		'coreyervin-page',
		array(
			'label'       => __( 'Page', 'coreyervin' ),
			'description' => __( 'Full page layouts for the portfolio.', 'coreyervin' ),
		)
	);

}
add_action( 'init', 'coreyervin_register_block_pattern_categories' );
