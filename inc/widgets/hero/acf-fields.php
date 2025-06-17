<?php
/**
 * Hero Banner ACF Field Group Registration
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the field group used by the Hero Banner block.
 *
 * @return void
 */
function my_tailwind_theme_hero_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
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
					'instructions'  => 'Enter the text for the call-to-action button.',
					'placeholder'   => 'Learn More',
					'maxlength'     => 50,
				),
				array(
					'key'           => 'field_hero_cta_url',
					'label'         => 'CTA Button URL',
					'name'          => 'cta_url',
					'type'          => 'url',
					'instructions'  => 'Enter the URL for the call-to-action button.',
					'placeholder'   => 'https://example.com',
				),
			),
			'location'   => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/hero-banner',
					),
				),
			),
			'active'      => true,
			'description' => 'Fields for the Hero Banner block.',
		)
	);
}

add_action( 'acf/init', 'my_tailwind_theme_hero_register_acf_fields' );