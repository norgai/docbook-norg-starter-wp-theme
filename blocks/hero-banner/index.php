<?php
/**
 * Hero Banner Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Get field values
$title = get_field( 'title' ) ?: 'Give me a title';
$bg    = get_field( 'background_image' );
$cta   = [ 'text' => get_field( 'cta_text' ), 'url' => get_field( 'cta_url' ) ];
?>
<section class="relative isolate">
  <?php if ( $bg ) : ?>
    <img src="<?= esc_url( $bg['url'] ); ?>"
         alt=""
         class="absolute inset-0 h-full w-full object-cover opacity-70" />
  <?php endif; ?>

  <div class="relative z-10 mx-auto max-w-5xl px-6 py-24 text-center">
    <h1 class="font-bold text-4xl md:text-6xl text-white drop-shadow">
      <?= esc_html( $title ); ?>
    </h1>

    <?php if ( $cta['text'] ) : ?>
      <a href="<?= esc_url( $cta['url'] ); ?>"
         class="mt-8 inline-block rounded-lg bg-brand px-8 py-3
                font-semibold text-white shadow-lg hover:scale-105
                transition-transform">
         <?= esc_html( $cta['text'] ); ?>
      </a>
    <?php endif; ?>
  </div>
</section>