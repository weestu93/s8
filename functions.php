<?php
/**
 * Section 8 Airsoft Theme Functions
 *
 * @package Section8_Airsoft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'S8_THEME_VERSION', '1.0.0' );
define( 'S8_THEME_DIR', get_template_directory() );
define( 'S8_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function s8_theme_setup() {
	load_theme_textdomain( 'section8-airsoft', S8_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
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
			'primary' => esc_html__( 'Primary Navigation', 'section8-airsoft' ),
			'footer'  => esc_html__( 'Footer Navigation', 'section8-airsoft' ),
		)
	);

	set_post_thumbnail_size( 1200, 675, true );
	add_image_size( 's8-feature', 800, 600, true );
	add_image_size( 's8-hero', 1920, 1080, true );
}
add_action( 'after_setup_theme', 's8_theme_setup' );

/**
 * Enqueue styles and scripts.
 */
function s8_enqueue_assets() {
	wp_enqueue_style(
		's8-google-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Rajdhani:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		's8-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		array(),
		'6.5.2'
	);

	wp_enqueue_style(
		's8-theme-style',
		get_stylesheet_uri(),
		array( 's8-google-fonts', 's8-fontawesome' ),
		S8_THEME_VERSION
	);

	wp_enqueue_script(
		's8-main',
		S8_THEME_URI . '/assets/js/main.js',
		array(),
		S8_THEME_VERSION,
		true
	);

	wp_localize_script(
		's8-main',
		's8Theme',
		array(
			'nextGameTimestamp' => s8_get_next_game_timestamp(),
			'countdownLabels'   => array(
				'days'    => esc_html__( 'Days', 'section8-airsoft' ),
				'hours'   => esc_html__( 'Hrs', 'section8-airsoft' ),
				'minutes' => esc_html__( 'Min', 'section8-airsoft' ),
				'seconds' => esc_html__( 'Sec', 'section8-airsoft' ),
			),
			'eventLive'         => esc_html__( 'Live Now', 'section8-airsoft' ),
			'eventPassed'       => esc_html__( 'Next Event TBA', 'section8-airsoft' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 's8_enqueue_assets' );

/**
 * Register widget areas.
 */
function s8_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Column', 'section8-airsoft' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Optional footer widget area.', 'section8-airsoft' ),
			'before_widget' => '<div id="%1$s" class="s8-footer__widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="s8-footer__heading">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 's8_widgets_init' );

/**
 * Customizer settings for game-day intel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function s8_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		's8_game_intel',
		array(
			'title'    => esc_html__( 'Game Day Intel', 'section8-airsoft' ),
			'priority' => 30,
		)
	);

	$settings = array(
		's8_next_game_date'     => array(
			'default'           => '2026-07-12 09:00:00',
			'sanitize_callback' => 'sanitize_text_field',
			'label'             => esc_html__( 'Next Game Date (Y-m-d H:i:s)', 'section8-airsoft' ),
			'type'              => 'text',
		),
		's8_next_game_label'    => array(
			'default'           => esc_html__( 'Sunday Skirmish — Open Play', 'section8-airsoft' ),
			'sanitize_callback' => 'sanitize_text_field',
			'label'             => esc_html__( 'Next Game Label', 'section8-airsoft' ),
			'type'              => 'text',
		),
		's8_field_status'       => array(
			'default'           => 'open',
			'sanitize_callback' => 's8_sanitize_field_status',
			'label'             => esc_html__( 'Field Status', 'section8-airsoft' ),
			'type'              => 'select',
			'choices'           => array(
				'open'   => esc_html__( 'Open', 'section8-airsoft' ),
				'closed' => esc_html__( 'Closed', 'section8-airsoft' ),
			),
		),
		's8_fps_limits'         => array(
			'default'           => '350 FPS AEG / 500 FPS Bolt Action',
			'sanitize_callback' => 'sanitize_text_field',
			'label'             => esc_html__( 'FPS Limits', 'section8-airsoft' ),
			'type'              => 'text',
		),
		's8_hero_video_url'     => array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'label'             => esc_html__( 'Hero Background Video URL (MP4)', 'section8-airsoft' ),
			'type'              => 'url',
		),
		's8_booking_url'        => array(
			'default'           => '#book',
			'sanitize_callback' => 'esc_url_raw',
			'label'             => esc_html__( 'Booking URL', 'section8-airsoft' ),
			'type'              => 'url',
		),
		's8_first_timer_url'    => array(
			'default'           => '#first-timer',
			'sanitize_callback' => 'esc_url_raw',
			'label'             => esc_html__( 'First Timer Guide URL', 'section8-airsoft' ),
			'type'              => 'url',
		),
		's8_rental_booking_url' => array(
			'default'           => '#rentals',
			'sanitize_callback' => 'esc_url_raw',
			'label'             => esc_html__( 'Rental Booking URL', 'section8-airsoft' ),
			'type'              => 'url',
		),
		's8_private_events_url' => array(
			'default'           => '#private-events',
			'sanitize_callback' => 'esc_url_raw',
			'label'             => esc_html__( 'Private Events URL', 'section8-airsoft' ),
			'type'              => 'url',
		),
	);

	foreach ( $settings as $id => $args ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $args['default'],
				'sanitize_callback' => $args['sanitize_callback'],
				'transport'         => 'refresh',
			)
		);

		if ( 'select' === $args['type'] ) {
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $args['label'],
					'section' => 's8_game_intel',
					'type'    => 'select',
					'choices' => $args['choices'],
				)
			);
		} else {
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $args['label'],
					'section' => 's8_game_intel',
					'type'    => $args['type'],
				)
			);
		}
	}
}
add_action( 'customize_register', 's8_customize_register' );

/**
 * Sanitize field status value.
 *
 * @param string $value Raw status.
 * @return string
 */
function s8_sanitize_field_status( $value ) {
	return in_array( $value, array( 'open', 'closed' ), true ) ? $value : 'open';
}

/**
 * Get theme mod with fallback.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function s8_get_mod( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Get next game Unix timestamp for countdown JS.
 *
 * @return int
 */
function s8_get_next_game_timestamp() {
	$date_string = s8_get_mod( 's8_next_game_date', '2026-07-12 09:00:00' );
	$timezone    = wp_timezone();
	$datetime    = date_create_from_format( 'Y-m-d H:i:s', $date_string, $timezone );

	if ( false === $datetime ) {
		return 0;
	}

	return $datetime->getTimestamp();
}

/**
 * Format next game date for display.
 *
 * @return string
 */
function s8_get_formatted_game_date() {
	$date_string = s8_get_mod( 's8_next_game_date', '2026-07-12 09:00:00' );
	$timezone    = wp_timezone();
	$datetime    = date_create_from_format( 'Y-m-d H:i:s', $date_string, $timezone );

	if ( false === $datetime ) {
		return esc_html__( 'Date TBA', 'section8-airsoft' );
	}

	return wp_date( 'l, F j, Y — g:i A', $datetime->getTimestamp() );
}

/**
 * Render primary navigation fallback.
 */
function s8_primary_nav_fallback() {
	$links = array(
		array(
			'url'   => home_url( '/#player-path' ),
			'label' => esc_html__( 'Play', 'section8-airsoft' ),
		),
		array(
			'url'   => home_url( '/#field-intel' ),
			'label' => esc_html__( 'Field Intel', 'section8-airsoft' ),
		),
		array(
			'url'   => s8_get_mod( 's8_first_timer_url', '#first-timer' ),
			'label' => esc_html__( 'First Timer', 'section8-airsoft' ),
		),
	);

	echo '<ul class="s8-nav__list">';
	foreach ( $links as $link ) {
		printf(
			'<li><a class="s8-nav__link" href="%1$s">%2$s</a></li>',
			esc_url( $link['url'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Custom nav menu walker for semantic header markup.
 */
class S8_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Start element output.
	 *
	 * @param string   $output Output string.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 * @param int      $id     Item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes     = empty( $item->classes ) ? array() : (array) $item->classes;
		$is_current  = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true );
		$link_class  = 's8-nav__link' . ( $is_current ? ' s8-nav__link--active' : '' );
		$attributes  = ! empty( $item->url ) ? ' href="' . esc_url( $item->url ) . '"' : '';
		$attributes .= ' class="' . esc_attr( $link_class ) . '"';

		$output .= '<li>';
		$output .= '<a' . $attributes . '>';
		$output .= esc_html( $item->title );
		$output .= '</a>';
	}
}

/**
 * Field features for homepage grid.
 *
 * @return array<int, array<string, string>>
 */
function s8_get_field_features() {
	return array(
		array(
			'title'       => esc_html__( '15-Acre Woodland', 'section8-airsoft' ),
			'description' => esc_html__( 'Dense forest lanes, flanking routes, and long-range engagement zones.', 'section8-airsoft' ),
			'tag'         => esc_html__( 'Terrain', 'section8-airsoft' ),
			'image'       => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800&q=80',
			'wide'        => true,
		),
		array(
			'title'       => esc_html__( 'CQB Village', 'section8-airsoft' ),
			'description' => esc_html__( 'Close-quarters buildings, alleyways, and breach points for intense room clearing.', 'section8-airsoft' ),
			'tag'         => esc_html__( 'Urban', 'section8-airsoft' ),
			'image'       => 'https://images.unsplash.com/photo-1519501025264-65f15a35d769?w=800&q=80',
			'wide'        => false,
		),
		array(
			'title'       => esc_html__( 'Fortified Bunkers', 'section8-airsoft' ),
			'description' => esc_html__( 'Hardened positions and trench networks built for objective-based game modes.', 'section8-airsoft' ),
			'tag'         => esc_html__( 'Fortification', 'section8-airsoft' ),
			'image'       => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
			'wide'        => false,
		),
		array(
			'title'       => esc_html__( 'Staging & Safe Zone', 'section8-airsoft' ),
			'description' => esc_html__( 'Secure chrono station, briefing area, and pro-shop for game-day prep.', 'section8-airsoft' ),
			'tag'         => esc_html__( 'Facilities', 'section8-airsoft' ),
			'image'       => 'https://images.unsplash.com/photo-1551632811-9749ea2d5927?w=800&q=80',
			'wide'        => false,
		),
	);
}
