<?php
/**
 * My Tailwind Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package My_Tailwind_Theme
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Lightweight wrapper around error_log that only fires when WP_DEBUG_LOG is on.
 *
 * @param string $message Message to write to the debug log.
 */
if ( ! function_exists( 'my_tailwind_theme_log' ) ) {
	function my_tailwind_theme_log( $message ) {
		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			error_log( '[My_Tailwind_Theme] ' . trim( $message ) );
		}
	}
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function my_tailwind_theme_setup() {
	my_tailwind_theme_log( 'Running my_tailwind_theme_setup()' );

	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on My Tailwind Theme, use a find and replace
	 * to change 'my-tailwind-theme' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'my-tailwind-theme', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'my-tailwind-theme' ),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'my_tailwind_theme_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'my_tailwind_theme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function my_tailwind_theme_content_width() {
	my_tailwind_theme_log( 'Setting content width to 640' );
	$GLOBALS['content_width'] = apply_filters( 'my_tailwind_theme_content_width', 640 );
}
add_action( 'after_setup_theme', 'my_tailwind_theme_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function my_tailwind_theme_widgets_init() {
	my_tailwind_theme_log( 'Registering sidebar widgets' );
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'my-tailwind-theme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'my-tailwind-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'my_tailwind_theme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function my_tailwind_theme_scripts() {
	my_tailwind_theme_log( 'Enqueuing theme styles and scripts' );
	wp_enqueue_style( 'my-tailwind-theme-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'my-tailwind-theme-style', 'rtl', 'replace' );

	wp_enqueue_script( 'my-tailwind-theme-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		my_tailwind_theme_log( 'Enqueuing comment-reply script' );
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'my_tailwind_theme_scripts' );

/**
 * Implement the Custom Header feature.
 */
my_tailwind_theme_log( 'Loading custom-header.php' );
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
my_tailwind_theme_log( 'Loading template-tags.php' );
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
my_tailwind_theme_log( 'Loading template-functions.php' );
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
my_tailwind_theme_log( 'Loading customizer.php' );
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	my_tailwind_theme_log( 'Loading jetpack.php' );
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load ACF Blocks.
 */
my_tailwind_theme_log( 'Loading acf-blocks.php' );
require get_template_directory() . '/inc/acf-blocks.php';
