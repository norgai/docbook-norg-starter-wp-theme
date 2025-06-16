<?php
/**
 * ACF field‑group registration for theme blocks.
 *
 * @package My_Tailwind_Theme
 */

// -----------------------------------------------------------------------------
// Safety: Prevent direct access.
// -----------------------------------------------------------------------------
if ( ! defined( 'ABSPATH' ) ) {
	error_log( '[My_Tailwind_Theme] ACF Blocks: Direct access to field‑group registration file is not allowed.' );
	exit; // 🚫 Bail early.
}

// -----------------------------------------------------------------------------
// Field‑group registration.
// -----------------------------------------------------------------------------

/**
 * Register the field group used by the Hero Banner block.
 *
 * Runs on the `acf/init` hook, so ACF’s API is guaranteed to exist.
 *
 * @return void
 */
function my_tailwind_theme_register_acf_field_groups() {
	// ── Guard: Is ACF active? ────────────────────────────────────────────────
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		error_log( '[My_Tailwind_Theme] ACF Blocks: ACF is not active or not available – field group not registered.' );
		return;
	}

	// Log that we’re about to register the group.
	error_log( '[My_Tailwind_Theme] ACF Blocks: Registering field group for Hero Banner block.' );

	acf_add_local_field_group( array(
		'key'        => 'group_hero_banner',
		'title'      => 'Hero Banner Fields',
		'fields'     => array(
			array(
				'key'           => 'field_hero_title',
				'label'         => 'Title',
				'name'          => 'title',
				'type'          => 'text',
				'instructions'  => 'Enter the main heading for the hero banner.',
				'required'      => 1,
				'default_value' => 'Give me a title',
				'placeholder'   => 'Enter hero title',
			),
			array(
				'key'           => 'field_hero_background_image',
				'label'         => 'Background Image',
				'name'          => 'background_image',
				'type'          => 'image',
				'instructions'  => 'Upload a background image for the hero banner.',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'mime_types'    => 'jpg,jpeg,png,webp',
			),
			array(
				'key'           => 'field_hero_cta_text',
				'label'         => 'CTA Button Text',
				'name'          => 'cta_text',
				'type'          => 'text',
				'instructions'  => 'Enter the text for the call‑to‑action button.',
				'placeholder'   => 'Learn More',
				'maxlength'     => 50,
			),
			array(
				'key'           => 'field_hero_cta_url',
				'label'         => 'CTA Button URL',
				'name'          => 'cta_url',
				'type'          => 'url',
				'instructions'  => 'Enter the URL for the call‑to‑action button.',
				'placeholder'   => 'https://example.com',
			),
		),
		'location'   => array(
			array(
				array(
					'param'    => 'block',
					'operator' => '==',
					'value'    => 'acf/hero-banner', // Matches blocks/hero-banner/block.json.
				),
			),
		),
		'active'      => true,
		'orientation' => 'vertical',
		'style'       => 'default',
		'description' => 'Fields for the Hero Banner block.',
	) );
}

// -----------------------------------------------------------------------------
// Hook.
// -----------------------------------------------------------------------------

// Immediate log when the file is loaded (useful for ensuring inclusion order).
error_log( '[My_Tailwind_Theme] ACF Blocks: Field‑group file loaded – attaching to acf/init.' );

// Register the groups once ACF is ready.
add_action( 'acf/init', 'my_tailwind_theme_register_acf_field_groups' );


// add_action( 'acf/init', function () {
//     $probe = acf_get_local_field_group( 'group_hero_banner' );
//     error_log( '[Probe] group_hero_banner = ' . print_r( $probe, true ) );
// }, 20 );               // run **after** your registration (priority 20)

add_filter( 'acf/settings/show_admin', '__return_true', 999 );