<?php
/**
 * Section 8 Airsoft Housing Theme functions and definitions.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'S8_HOUSING_VERSION', '1.0.0' );
define( 'S8_HOUSING_DIR', get_template_directory() );
define( 'S8_HOUSING_URI', get_template_directory_uri() );

require_once S8_HOUSING_DIR . '/inc/theme-options.php';

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function s8_housing_setup(): void {
	load_theme_textdomain( 's8-housing', S8_HOUSING_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 's8-housing' ),
			'footer'  => esc_html__( 'Footer Navigation', 's8-housing' ),
		)
	);
}
add_action( 'after_setup_theme', 's8_housing_setup' );

/**
 * Enqueue front-end scripts and styles.
 */
function s8_housing_enqueue_assets(): void {
	wp_enqueue_style(
		's8-housing-style',
		get_stylesheet_uri(),
		array(),
		S8_HOUSING_VERSION
	);

	wp_enqueue_script(
		's8-housing-navigation',
		S8_HOUSING_URI . '/assets/js/navigation.js',
		array(),
		S8_HOUSING_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			's8-housing-pre-eligibility',
			S8_HOUSING_URI . '/assets/js/pre-eligibility.js',
			array(),
			S8_HOUSING_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_enqueue_script(
			's8-housing-alert-banner',
			S8_HOUSING_URI . '/assets/js/alert-banner.js',
			array(),
			S8_HOUSING_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			's8-housing-pre-eligibility',
			's8EligibilityData',
			s8_housing_get_eligibility_thresholds()
		);
	}
}
add_action( 'wp_enqueue_scripts', 's8_housing_enqueue_assets' );

/**
 * Register widget areas.
 */
function s8_housing_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Column', 's8-housing' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Optional widgets for the footer area.', 's8-housing' ),
			'before_widget' => '<div id="%1$s" class="s8-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="s8-site-footer__heading">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 's8_housing_widgets_init' );

/**
 * Add a body class for front-page identification.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function s8_housing_body_classes( array $classes ): array {
	if ( is_front_page() ) {
		$classes[] = 's8-front-page';
	}
	return $classes;
}
add_filter( 'body_class', 's8_housing_body_classes' );

/**
 * Render a template part with optional arguments.
 *
 * @param string $slug Template part slug.
 * @param array  $args Variables passed to the template.
 */
function s8_housing_get_template_part( string $slug, array $args = array() ): void {
	if ( ! empty( $args ) ) {
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- Controlled template args.
		extract( $args, EXTR_SKIP );
	}

	$template = locate_template( "template-parts/{$slug}.php" );

	if ( $template ) {
		include $template;
	}
}
