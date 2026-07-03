<?php
/**
 * Front page template — homepage with structured civic sections.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" role="main">
	<?php s8_housing_get_template_part( 'alert-banner' ); ?>
	<?php s8_housing_get_template_part( 'hero' ); ?>
	<?php s8_housing_get_template_part( 'audience-router' ); ?>
	<?php s8_housing_get_template_part( 'pre-eligibility' ); ?>
</main>

<?php
get_footer();
