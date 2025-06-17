<?php
/**
 * Elementor Widget Registration
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Elementor widgets.
 */
function my_tailwind_theme_register_elementor_widgets() {
	// Check if Elementor is active
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Register the widget
	add_action( 'elementor/widgets/register', 'my_tailwind_theme_register_hero_banner_widget' );
}
add_action( 'init', 'my_tailwind_theme_register_elementor_widgets' );

/**
 * Register Hero Banner widget
 */
function my_tailwind_theme_register_hero_banner_widget( $widgets_manager ) {
	require_once get_template_directory() . '/inc/widgets/hero/elementor-widget.php';
	$widgets_manager->register( new \My_Tailwind_Theme_Hero_Banner_Widget() );
}

/**
 * Add custom Elementor category
 */
function my_tailwind_theme_add_elementor_widget_categories( $elements_manager ) {
	$elements_manager->add_category(
		'my-tailwind-theme',
		[
			'title' => esc_html__( 'My Tailwind Theme', 'my-tailwind-theme' ),
			'icon' => 'fa fa-plug',
		]
	);
}
add_action( 'elementor/elements/categories_registered', 'my_tailwind_theme_add_elementor_widget_categories' );