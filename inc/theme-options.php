<?php
/**
 * Theme options, customizer settings, and data helpers.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings for program status and alerts.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function s8_housing_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		's8_housing_program',
		array(
			'title'    => esc_html__( 'Housing Program Settings', 's8-housing' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		's8_waitlist_status',
		array(
			'default'           => 'open',
			'sanitize_callback' => 's8_housing_sanitize_waitlist_status',
		)
	);

	$wp_customize->add_control(
		's8_waitlist_status',
		array(
			'label'   => esc_html__( 'Waitlist Status', 's8-housing' ),
			'section' => 's8_housing_program',
			'type'    => 'select',
			'choices' => array(
				'open'   => esc_html__( 'Waitlists Open', 's8-housing' ),
				'closed' => esc_html__( 'Waitlists Closed', 's8-housing' ),
			),
		)
	);

	$wp_customize->add_setting(
		's8_waitlist_stamp',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		's8_waitlist_stamp',
		array(
			'label'       => esc_html__( 'Status Stamp (e.g., locality name)', 's8-housing' ),
			'description' => esc_html__( 'Displayed alongside the waitlist status badge.', 's8-housing' ),
			'section'     => 's8_housing_program',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		's8_alert_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);

	$wp_customize->add_control(
		's8_alert_enabled',
		array(
			'label'   => esc_html__( 'Show Alert Banner', 's8-housing' ),
			'section' => 's8_housing_program',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		's8_alert_title',
		array(
			'default'           => esc_html__( 'Important Program Update', 's8-housing' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		's8_alert_title',
		array(
			'label'   => esc_html__( 'Alert Banner Title', 's8-housing' ),
			'section' => 's8_housing_program',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		's8_alert_message',
		array(
			'default'           => esc_html__( 'Emergency Housing Funding guidelines have been updated. Review the latest information before applying.', 's8-housing' ),
			'sanitize_callback' => 'wp_kses_post',
		)
	);

	$wp_customize->add_control(
		's8_alert_message',
		array(
			'label'   => esc_html__( 'Alert Banner Message', 's8-housing' ),
			'section' => 's8_housing_program',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		's8_locality_name',
		array(
			'default'           => esc_html__( 'Your Area', 's8-housing' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		's8_locality_name',
		array(
			'label'   => esc_html__( 'Locality Name', 's8-housing' ),
			'section' => 's8_housing_program',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 's8_housing_customize_register' );

/**
 * Sanitize waitlist status value.
 *
 * @param string $value Raw status value.
 * @return string
 */
function s8_housing_sanitize_waitlist_status( string $value ): string {
	return in_array( $value, array( 'open', 'closed' ), true ) ? $value : 'closed';
}

/**
 * Get current waitlist status configuration.
 *
 * @return array{status: string, label: string, stamp: string}
 */
function s8_housing_get_waitlist_status(): array {
	$status = get_theme_mod( 's8_waitlist_status', 'open' );
	$stamp  = get_theme_mod( 's8_waitlist_stamp', '' );

	$labels = array(
		'open'   => esc_html__( 'Waitlists Open', 's8-housing' ),
		'closed' => esc_html__( 'Waitlists Closed', 's8-housing' ),
	);

	return array(
		'status' => $status,
		'label'  => $labels[ $status ] ?? $labels['closed'],
		'stamp'  => $stamp,
	);
}

/**
 * Get alert banner configuration.
 *
 * @return array{enabled: bool, title: string, message: string}
 */
function s8_housing_get_alert_banner(): array {
	return array(
		'enabled' => (bool) get_theme_mod( 's8_alert_enabled', true ),
		'title'   => get_theme_mod( 's8_alert_title', esc_html__( 'Important Program Update', 's8-housing' ) ),
		'message' => get_theme_mod( 's8_alert_message', esc_html__( 'Emergency Housing Funding guidelines have been updated. Review the latest information before applying.', 's8-housing' ) ),
	);
}

/**
 * Get localized income eligibility thresholds for the pre-eligibility tool.
 *
 * Returns HUD-style example thresholds. Customize via filter for production.
 *
 * @return array{locality: string, year: int, thresholds: array<int, array{size: int, extremely_low: int, very_low: int, low: int}>}
 */
function s8_housing_get_eligibility_thresholds(): array {
	$locality = get_theme_mod( 's8_locality_name', esc_html__( 'Your Area', 's8-housing' ) );

	$thresholds = array(
		array( 'size' => 1, 'extremely_low' => 16500, 'very_low' => 27500, 'low' => 44000 ),
		array( 'size' => 2, 'extremely_low' => 18900, 'very_low' => 31400, 'low' => 50300 ),
		array( 'size' => 3, 'extremely_low' => 21250, 'very_low' => 35300, 'low' => 56500 ),
		array( 'size' => 4, 'extremely_low' => 23600, 'very_low' => 39200, 'low' => 62800 ),
		array( 'size' => 5, 'extremely_low' => 25500, 'very_low' => 42350, 'low' => 67800 ),
		array( 'size' => 6, 'extremely_low' => 27400, 'very_low' => 45500, 'low' => 72800 ),
		array( 'size' => 7, 'extremely_low' => 29300, 'very_low' => 48650, 'low' => 77800 ),
		array( 'size' => 8, 'extremely_low' => 31200, 'very_low' => 51800, 'low' => 82800 ),
	);

	/**
	 * Filter income eligibility thresholds.
	 *
	 * @param array  $thresholds Income threshold rows.
	 * @param string $locality   Locality name.
	 */
	$thresholds = apply_filters( 's8_housing_eligibility_thresholds', $thresholds, $locality );

	return array(
		'locality'   => $locality,
		'year'       => (int) gmdate( 'Y' ),
		'thresholds' => $thresholds,
	);
}

/**
 * Format currency for display.
 *
 * @param int $amount Dollar amount.
 * @return string
 */
function s8_housing_format_currency( int $amount ): string {
	return '$' . number_format_i18n( $amount );
}

/**
 * Fallback primary navigation menu.
 */
function s8_housing_fallback_menu(): void {
	$items = array(
		array(
			'label' => esc_html__( 'Home', 's8-housing' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => esc_html__( 'Apply', 's8-housing' ),
			'url'   => home_url( '/#applicants' ),
		),
		array(
			'label' => esc_html__( 'Tenants', 's8-housing' ),
			'url'   => home_url( '/#tenants' ),
		),
		array(
			'label' => esc_html__( 'Landlords', 's8-housing' ),
			'url'   => home_url( '/#landlords' ),
		),
		array(
			'label' => esc_html__( 'Contact', 's8-housing' ),
			'url'   => home_url( '/contact/' ),
		),
	);

	echo '<ul id="primary-menu" class="s8-primary-nav__menu">';
	foreach ( $items as $item ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Fallback footer navigation menu.
 */
function s8_housing_footer_fallback_menu(): void {
	$items = array(
		array(
			'label' => esc_html__( 'Privacy Policy', 's8-housing' ),
			'url'   => home_url( '/privacy-policy/' ),
		),
		array(
			'label' => esc_html__( 'Accessibility', 's8-housing' ),
			'url'   => home_url( '/accessibility/' ),
		),
		array(
			'label' => esc_html__( 'Fair Housing', 's8-housing' ),
			'url'   => home_url( '/fair-housing/' ),
		),
	);

	echo '<ul class="s8-site-footer__menu">';
	foreach ( $items as $item ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}
