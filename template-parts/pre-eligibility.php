<?php
/**
 * Pre-eligibility checklist template part.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$data       = s8_housing_get_eligibility_thresholds();
$locality   = $data['locality'];
$year       = $data['year'];
$thresholds = $data['thresholds'];
?>

<section class="s8-section s8-eligibility" id="eligibility" aria-labelledby="s8-eligibility-title">
	<div class="s8-container s8-container--narrow">
		<header class="s8-section__header">
			<h2 class="s8-section__title" id="s8-eligibility-title">
				<?php esc_html_e( 'Pre-Eligibility Income Check', 's8-housing' ); ?>
			</h2>
			<p class="s8-section__subtitle">
				<?php
				printf(
					/* translators: %s: locality name */
					esc_html__( 'Review income limits for %s. This tool provides a preliminary estimate only — final eligibility is determined during your application review.', 's8-housing' ),
					esc_html( $locality )
				);
				?>
			</p>
		</header>

		<div class="s8-eligibility__panel">
			<div class="s8-eligibility__controls">
				<div class="s8-eligibility__field">
					<label class="s8-eligibility__label" for="s8-family-size">
						<?php esc_html_e( 'Household Size', 's8-housing' ); ?>
					</label>
					<select
						class="s8-eligibility__select"
						id="s8-family-size"
						aria-describedby="s8-eligibility-note"
					>
						<?php foreach ( $thresholds as $row ) : ?>
							<option value="<?php echo esc_attr( (string) $row['size'] ); ?>">
								<?php
								printf(
									/* translators: %d: household size number */
									esc_html( _n( '%d person', '%d people', $row['size'], 's8-housing' ) ),
									(int) $row['size']
								);
								?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<p class="s8-eligibility__note" id="s8-eligibility-note">
				<?php
				printf(
					/* translators: 1: year, 2: locality name */
					esc_html__( 'Income limits for %1$d in %2$s. Select your household size to highlight applicable thresholds.', 's8-housing' ),
					(int) $year,
					esc_html( $locality )
				);
				?>
			</p>

			<div class="s8-eligibility__table-wrapper">
				<table class="s8-eligibility__table" id="s8-eligibility-table">
					<caption>
						<?php
						printf(
							/* translators: 1: year, 2: locality name */
							esc_html__( '%1$d Income Limits — %2$s', 's8-housing' ),
							(int) $year,
							esc_html( $locality )
						);
						?>
					</caption>
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Household Size', 's8-housing' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Extremely Low (30%)', 's8-housing' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Very Low (50%)', 's8-housing' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Low (80%)', 's8-housing' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $thresholds as $row ) : ?>
							<tr data-size="<?php echo esc_attr( (string) $row['size'] ); ?>">
								<th scope="row">
									<?php
									printf(
										/* translators: %d: household size number */
										esc_html( _n( '%d person', '%d people', $row['size'], 's8-housing' ) ),
										(int) $row['size']
									);
									?>
								</th>
								<td><?php echo esc_html( s8_housing_format_currency( $row['extremely_low'] ) ); ?></td>
								<td><?php echo esc_html( s8_housing_format_currency( $row['very_low'] ) ); ?></td>
								<td><?php echo esc_html( s8_housing_format_currency( $row['low'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<p class="s8-eligibility__disclaimer" role="note">
				<?php esc_html_e( 'This checklist does not store your information. Income limits are updated annually and may vary by program. Contact our office for an official eligibility determination.', 's8-housing' ); ?>
			</p>
		</div>
	</div>
</section>

<!-- Server-rendered data for no-JS fallback; enhanced by pre-eligibility.js -->
<noscript>
	<p class="s8-eligibility__note">
		<?php esc_html_e( 'Enable JavaScript to highlight income limits by household size.', 's8-housing' ); ?>
	</p>
</noscript>
