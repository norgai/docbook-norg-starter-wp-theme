<?php
/**
 * Hero Banner Block Registration
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Hero Banner Gutenberg block.
 *
 * @return void
 */
function my_tailwind_theme_hero_register_block() {
	if ( function_exists( 'acf_register_block_type_from_json' ) ) {
		// Preferred - pick up settings from block.json.
		acf_register_block_type_from_json( __DIR__ );
		return;
	}

	// Fallback for legacy ACF versions.
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	acf_register_block_type(
		array(
			'name'            => 'hero-banner',
			'title'           => __( 'Hero Banner', 'my-tailwind-theme' ),
			'description'     => __( 'A hero banner with background image, heading and CTA.', 'my-tailwind-theme' ),
			'render_template' => __DIR__ . '/template.php',
			'category'        => 'formatting',
			'icon'            => 'cover-image',
			'keywords'        => array( 'hero', 'banner', 'header' ),
			'supports'        => array(
				'align' => array( 'full' ),
				'jsx'   => true,
			),
			'align'           => 'full',
		)
	);
}

add_action( 'acf/init', 'my_tailwind_theme_hero_register_block' );