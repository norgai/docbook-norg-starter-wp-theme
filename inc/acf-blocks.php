<?php
/**
 * ACF field‑group & block registration for theme blocks.
 *
 * @package My_Tailwind_Theme
 */

// -----------------------------------------------------------------------------
// Safety: Prevent direct access.
// -----------------------------------------------------------------------------
if ( ! defined( 'ABSPATH' ) ) {
	error_log( '[My_Tailwind_Theme] ACF Blocks: Direct access to registration file is not allowed.' );
	exit;
}

// -----------------------------------------------------------------------------
// Field‑group registration.
// -----------------------------------------------------------------------------

/**
 * Register the field group used by the Hero Banner block.
 *
 * Fires on `acf/init`, so ACF’s API is guaranteed to exist.
 *
 * @return void
 */
function my_tailwind_theme_register_acf_field_groups() {

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		error_log( '[My_Tailwind_Theme] ACF Blocks: ACF is not active – field group not registered.' );
		return;
	}

	acf_add_local_field_group(
		array(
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
					'instructions'  => 'Upload a background image for the hero banner x.',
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
			'description' => 'Fields for the Hero Banner block.',
		)
	);
}

// -----------------------------------------------------------------------------
// Block registration.
// -----------------------------------------------------------------------------

/**
 * Register Gutenberg block(s) that rely on the above field group.
 *
 * We first try the JSON helper (ACF 6.1 +) to pick up everything from
 * <code>blocks/hero-banner/block.json</code>.  If the helper is unavailable
 * (older ACF), we fall back to a manual PHP registration that mirrors the same
 * settings.
 *
 * @return void
 */
function my_tailwind_theme_register_acf_blocks() {

	if ( function_exists( 'acf_register_block_type_from_json' ) ) {
		// Preferred ‑ pick up settings from block.json.
		acf_register_block_type_from_json(
			get_template_directory() . '/blocks/hero-banner'
		);
		return;
	}

	// Fallback for legacy ACF versions.
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		error_log( '[My_Tailwind_Theme] ACF Blocks: acf_register_block_type() missing – block not registered.' );
		return;
	}

	acf_register_block_type(
		array(
			'name'            => 'hero-banner',
			'title'           => __( 'Hero Banner', 'my-tailwind-theme' ),
			'description'     => __( 'A hero banner with background image, heading and CTA.', 'my-tailwind-theme' ),
			'render_template' => get_template_directory() . '/blocks/hero-banner/index.php',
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

// -----------------------------------------------------------------------------
// Hooks.
// -----------------------------------------------------------------------------

// Log when the file is loaded (useful for debugging inclusion order).
error_log( '[My_Tailwind_Theme] ACF Blocks: Registration file loaded – attaching hooks.' );

add_action( 'acf/init', 'my_tailwind_theme_register_acf_field_groups' );
add_action( 'acf/init', 'my_tailwind_theme_register_acf_blocks' );

// Optional: keep the ACF admin visible during development.
add_filter( 'acf/settings/show_admin', '__return_true', 999 );