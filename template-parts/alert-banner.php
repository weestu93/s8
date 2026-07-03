<?php
/**
 * Alert banner template part.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$alert = s8_housing_get_alert_banner();

if ( ! $alert['enabled'] ) {
	return;
}
?>

<aside
	class="s8-alert-banner"
	id="s8-alert-banner"
	role="alert"
	aria-labelledby="s8-alert-title"
>
	<div class="s8-container s8-alert-banner__inner">
		<svg class="s8-alert-banner__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
			<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
		</svg>

		<div class="s8-alert-banner__content">
			<h2 class="s8-alert-banner__title" id="s8-alert-title">
				<?php echo esc_html( $alert['title'] ); ?>
			</h2>
			<p class="s8-alert-banner__message">
				<?php echo wp_kses_post( $alert['message'] ); ?>
			</p>
		</div>

		<button
			type="button"
			class="s8-alert-banner__dismiss"
			id="s8-alert-dismiss"
			aria-label="<?php esc_attr_e( 'Dismiss alert', 's8-housing' ); ?>"
		>
			<?php esc_html_e( 'Dismiss', 's8-housing' ); ?>
		</button>
	</div>
</aside>
