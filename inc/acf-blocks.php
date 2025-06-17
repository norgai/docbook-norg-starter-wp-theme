<?php
/**
 * ACF Blocks Registration
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Log when the file is loaded
error_log( '[My_Tailwind_Theme] ACF Blocks: Registration file loaded.' );

// Load Hero Banner component
require_once get_template_directory() . '/inc/widgets/hero/index.php';

// Optional: keep the ACF admin visible during development.
add_filter( 'acf/settings/show_admin', '__return_true', 999 );