<?php
/**
 * Hero Banner Template
 *
 * Shared template for both ACF block and Elementor widget.
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// For ACF blocks, get field values if not already set
if ( ! isset( $title ) || ! isset( $bg ) || ! isset( $cta ) ) {
	$title = get_field( 'title' ) ?: 'Give me a title';
	$bg    = get_field( 'background_image' );
	$cta   = [ 
		'text' => get_field( 'cta_text' ), 
		'url' => get_field( 'cta_url' ) 
	];
}

// Elementor specific attributes
$link_attrs = '';
if ( isset( $elementor_data ) ) {
	$link_attrs .= $elementor_data['is_external'] ? ' target="_blank"' : '';
	$link_attrs .= $elementor_data['nofollow'] ? ' rel="nofollow"' : '';
}
?>
<section class="relative isolate">
	<?php if ( $bg ) : ?>
		<img src="<?php echo esc_url( $bg['url'] ); ?>"
			 alt=""
			 class="absolute inset-0 h-full w-full object-cover opacity-70" />
	<?php endif; ?>
	<div class="relative z-10 mx-auto max-w-5xl px-6 py-24 text-center">
		<h1 class="font-bold text-4xl md:text-6xl text-white drop-shadow">
			<?php echo esc_html( $title ); ?>
		</h1>
		<?php if ( $cta['text'] && $cta['url'] ) : ?>
			<a href="<?php echo esc_url( $cta['url'] ); ?>"
			   class="mt-8 inline-block rounded-lg bg-brand px-8 py-3
					  font-semibold text-white shadow-lg hover:scale-105
					  transition-transform"
			   <?php echo $link_attrs; ?>>
				<?php echo esc_html( $cta['text'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>