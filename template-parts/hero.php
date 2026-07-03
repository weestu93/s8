<?php
/**
 * Hero section template part.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$waitlist = s8_housing_get_waitlist_status();
$status_class = 'open' === $waitlist['status'] ? 's8-status-indicator--open' : 's8-status-indicator--closed';
?>

<section class="s8-hero" aria-labelledby="s8-hero-title">
	<div class="s8-container s8-hero__inner">
		<div class="s8-hero__content">
			<p class="s8-hero__eyebrow">
				<?php esc_html_e( 'Housing Choice Voucher Program', 's8-housing' ); ?>
			</p>

			<h1 class="s8-hero__title" id="s8-hero-title">
				<?php esc_html_e( 'Affordable housing assistance for families in our community', 's8-housing' ); ?>
			</h1>

			<p class="s8-hero__description">
				<?php esc_html_e( 'The Housing Choice Voucher program (Section 8) helps eligible low-income families, seniors, and people with disabilities afford safe, decent housing in the private market. We are here to guide you through every step.', 's8-housing' ); ?>
			</p>

			<div class="s8-hero__status" role="status" aria-live="polite">
				<span class="s8-status-indicator <?php echo esc_attr( $status_class ); ?>">
					<?php echo esc_html( $waitlist['label'] ); ?>
					<?php if ( ! empty( $waitlist['stamp'] ) ) : ?>
						<span class="s8-status-indicator__stamp">
							&mdash; <?php echo esc_html( $waitlist['stamp'] ); ?>
						</span>
					<?php endif; ?>
				</span>
			</div>

			<div class="s8-hero__actions">
				<a class="s8-btn s8-btn--primary" href="#applicants">
					<?php esc_html_e( 'How to Apply', 's8-housing' ); ?>
				</a>
				<a class="s8-btn s8-btn--secondary" href="#eligibility">
					<?php esc_html_e( 'Check Eligibility', 's8-housing' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
