<?php
/**
 * Three-path audience router template part.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="s8-section s8-section--alt" aria-labelledby="s8-audience-title">
	<div class="s8-container">
		<header class="s8-section__header">
			<h2 class="s8-section__title" id="s8-audience-title">
				<?php esc_html_e( 'Find what you need', 's8-housing' ); ?>
			</h2>
			<p class="s8-section__subtitle">
				<?php esc_html_e( 'Select your path below to access the resources and services most relevant to you.', 's8-housing' ); ?>
			</p>
		</header>

		<div class="s8-audience-grid">
			<article class="s8-audience-card" id="applicants">
				<div class="s8-audience-card__icon" aria-hidden="true">A</div>
				<h3 class="s8-audience-card__title">
					<?php esc_html_e( 'For Applicants', 's8-housing' ); ?>
				</h3>
				<p class="s8-audience-card__description">
					<?php esc_html_e( 'Learn about eligibility requirements, current waitlist status, and how to submit your application.', 's8-housing' ); ?>
				</p>
				<ul class="s8-audience-card__links">
					<li>
						<a href="<?php echo esc_url( home_url( '/eligibility/' ) ); ?>">
							<?php esc_html_e( 'Eligibility Requirements', 's8-housing' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/waitlist/' ) ); ?>">
							<?php esc_html_e( 'Waitlist Information', 's8-housing' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>">
							<?php esc_html_e( 'How to Apply', 's8-housing' ); ?>
						</a>
					</li>
				</ul>
			</article>

			<article class="s8-audience-card" id="tenants">
				<div class="s8-audience-card__icon" aria-hidden="true">T</div>
				<h3 class="s8-audience-card__title">
					<?php esc_html_e( 'For Current Tenants', 's8-housing' ); ?>
				</h3>
				<p class="s8-audience-card__description">
					<?php esc_html_e( 'Access your tenant portal, complete annual recertification, and find answers to common questions.', 's8-housing' ); ?>
				</p>
				<ul class="s8-audience-card__links">
					<li>
						<a href="<?php echo esc_url( home_url( '/myhousing-portal/' ) ); ?>">
							<?php esc_html_e( 'MyHousing Portal', 's8-housing' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/recertification/' ) ); ?>">
							<?php esc_html_e( 'Annual Recertification', 's8-housing' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/tenant-faq/' ) ); ?>">
							<?php esc_html_e( 'Tenant FAQ', 's8-housing' ); ?>
						</a>
					</li>
				</ul>
			</article>

			<article class="s8-audience-card" id="landlords">
				<div class="s8-audience-card__icon" aria-hidden="true">L</div>
				<h3 class="s8-audience-card__title">
					<?php esc_html_e( 'For Landlords', 's8-housing' ); ?>
				</h3>
				<p class="s8-audience-card__description">
					<?php esc_html_e( 'Discover program benefits, set up direct deposit, and access inspection and compliance resources.', 's8-housing' ); ?>
				</p>
				<ul class="s8-audience-card__links">
					<li>
						<a href="<?php echo esc_url( home_url( '/landlord-benefits/' ) ); ?>">
							<?php esc_html_e( 'Program Benefits', 's8-housing' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/direct-deposit/' ) ); ?>">
							<?php esc_html_e( 'Direct Deposit Forms', 's8-housing' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/inspections/' ) ); ?>">
							<?php esc_html_e( 'Inspection Portal', 's8-housing' ); ?>
						</a>
					</li>
				</ul>
			</article>
		</div>
	</div>
</section>
