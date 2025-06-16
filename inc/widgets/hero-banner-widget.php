<?php
/**
 * Hero Banner Elementor Widget
 *
 * @package My_Tailwind_Theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero Banner Widget
 */
class My_Tailwind_Theme_Hero_Banner_Widget extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'my-tailwind-hero-banner';
	}

	/**
	 * Get widget title.
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Hero Banner', 'my-tailwind-theme' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-header';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'my-tailwind-theme' ];
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array Widget keywords.
	 */
	public function get_keywords() {
		return [ 'hero', 'banner', 'header', 'cta' ];
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content Section
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'my-tailwind-theme' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'my-tailwind-theme' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Welcome to Our Website', 'my-tailwind-theme' ),
				'placeholder' => esc_html__( 'Enter hero title', 'my-tailwind-theme' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'background_image',
			[
				'label'   => esc_html__( 'Background Image', 'my-tailwind-theme' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'cta_text',
			[
				'label'       => esc_html__( 'CTA Button Text', 'my-tailwind-theme' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Learn More', 'my-tailwind-theme' ),
				'placeholder' => esc_html__( 'Button text', 'my-tailwind-theme' ),
			]
		);

		$this->add_control(
			'cta_url',
			[
				'label'         => esc_html__( 'CTA Button URL', 'my-tailwind-theme' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => esc_html__( 'https://your-link.com', 'my-tailwind-theme' ),
				'show_external' => true,
				'default'       => [
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->end_controls_section();

		// Style Section
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Style', 'my-tailwind-theme' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'min_height',
			[
				'label'      => esc_html__( 'Minimum Height', 'my-tailwind-theme' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [
					'px' => [
						'min'  => 200,
						'max'  => 1000,
						'step' => 10,
					],
					'vh' => [
						'min' => 10,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 400,
				],
				'selectors'  => [
					'{{WRAPPER}} .hero-banner-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'overlay_opacity',
			[
				'label'      => esc_html__( 'Background Overlay Opacity', 'my-tailwind-theme' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => '%',
					'size' => 30,
				],
				'selectors'  => [
					'{{WRAPPER}} .hero-banner-wrapper::before' => 'opacity: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		// Prepare the data for the ACF block template
		$title = $settings['title'];
		$bg    = ! empty( $settings['background_image']['url'] ) ? $settings['background_image'] : null;
		$cta   = [
			'text' => $settings['cta_text'],
			'url'  => $settings['cta_url']['url'],
		];

		// Use the same template as the ACF block
		?>
		<div class="hero-banner-wrapper">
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
						   <?php echo $settings['cta_url']['is_external'] ? 'target="_blank"' : ''; ?>
						   <?php echo $settings['cta_url']['nofollow'] ? 'rel="nofollow"' : ''; ?>>
							<?php echo esc_html( $cta['text'] ); ?>
						</a>
					<?php endif; ?>
				</div>
			</section>
		</div>

		<style>
			.hero-banner-wrapper {
				position: relative;
			}
			.hero-banner-wrapper::before {
				content: '';
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background: rgba(0, 0, 0, 0.3);
				z-index: 1;
			}
		</style>
		<?php
	}

	/**
	 * Render widget output in the editor.
	 *
	 * Written as a Backbone JavaScript template and used to generate the live preview.
	 */
	protected function content_template() {
		?>
		<#
		var imageUrl = settings.background_image.url;
		#>
		<div class="hero-banner-wrapper">
			<section class="relative isolate">
				<# if ( imageUrl ) { #>
					<img src="{{ imageUrl }}"
						 alt=""
						 class="absolute inset-0 h-full w-full object-cover opacity-70" />
				<# } #>
				<div class="relative z-10 mx-auto max-w-5xl px-6 py-24 text-center">
					<h1 class="font-bold text-4xl md:text-6xl text-white drop-shadow">
						{{{ settings.title }}}
					</h1>
					<# if ( settings.cta_text && settings.cta_url.url ) { #>
						<a href="{{ settings.cta_url.url }}"
						   class="mt-8 inline-block rounded-lg bg-brand px-8 py-3
								  font-semibold text-white shadow-lg hover:scale-105
								  transition-transform">
							{{{ settings.cta_text }}}
						</a>
					<# } #>
				</div>
			</section>
		</div>
		<?php
	}
}