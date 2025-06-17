<?php
/**
 * Hero Banner Component
 *
 * Main entry point for the Hero Banner component.
 * Loads all necessary files for ACF blocks and Elementor widgets.
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load ACF field registration
require_once __DIR__ . '/acf-fields.php';

// Load block registration
require_once __DIR__ . '/block-registration.php';

// Note: Elementor widget is loaded separately by the Elementor system
// via inc/elementor-widgets.php