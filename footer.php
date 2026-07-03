<?php
/**
 * Site footer template.
 *
 * @package Section8_Airsoft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$booking_url     = s8_get_mod( 's8_booking_url', '#book' );
$first_timer_url = s8_get_mod( 's8_first_timer_url', '#first-timer' );
?>
</main><!-- #main-content -->

<footer class="s8-footer" role="contentinfo">
	<div class="s8-container">

		<div class="s8-footer__grid">

			<div class="s8-footer__brand">
				<a class="s8-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="s8-logo__mark" aria-hidden="true"><i class="fa-solid fa-crosshairs"></i></span>
					<span><?php bloginfo( 'name' ); ?></span>
				</a>
				<p class="s8-footer__brand-desc">
					<?php
					$description = get_bloginfo( 'description', 'display' );
					if ( $description ) {
						echo esc_html( $description );
					} else {
						esc_html_e( 'Elite airsoft skirmish field. Immersive woodland combat, CQB zones, and a community built for operators.', 'section8-airsoft' );
					}
					?>
				</p>
				<div class="s8-footer__social" aria-label="<?php esc_attr_e( 'Social media links', 'section8-airsoft' ); ?>">
					<a class="s8-footer__social-link" href="#" aria-label="<?php esc_attr_e( 'Facebook', 'section8-airsoft' ); ?>">
						<i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
					</a>
					<a class="s8-footer__social-link" href="#" aria-label="<?php esc_attr_e( 'Instagram', 'section8-airsoft' ); ?>">
						<i class="fa-brands fa-instagram" aria-hidden="true"></i>
					</a>
					<a class="s8-footer__social-link" href="#" aria-label="<?php esc_attr_e( 'YouTube', 'section8-airsoft' ); ?>">
						<i class="fa-brands fa-youtube" aria-hidden="true"></i>
					</a>
					<a class="s8-footer__social-link" href="#" aria-label="<?php esc_attr_e( 'Discord', 'section8-airsoft' ); ?>">
						<i class="fa-brands fa-discord" aria-hidden="true"></i>
					</a>
				</div>
			</div>

			<div class="s8-footer__col">
				<h3 class="s8-footer__heading"><?php esc_html_e( 'Quick Intel', 'section8-airsoft' ); ?></h3>
				<ul class="s8-footer__links">
					<li><a class="s8-footer__link" href="<?php echo esc_url( $booking_url ); ?>"><?php esc_html_e( 'Book a Game', 'section8-airsoft' ); ?></a></li>
					<li><a class="s8-footer__link" href="<?php echo esc_url( $first_timer_url ); ?>"><?php esc_html_e( 'First Timer Guide', 'section8-airsoft' ); ?></a></li>
					<li><a class="s8-footer__link" href="<?php echo esc_url( home_url( '/#field-intel' ) ); ?>"><?php esc_html_e( 'Field Features', 'section8-airsoft' ); ?></a></li>
					<li><a class="s8-footer__link" href="<?php echo esc_url( home_url( '/#player-path' ) ); ?>"><?php esc_html_e( 'Rental Packages', 'section8-airsoft' ); ?></a></li>
				</ul>
			</div>

			<div class="s8-footer__col">
				<h3 class="s8-footer__heading"><?php esc_html_e( 'Field Rules', 'section8-airsoft' ); ?></h3>
				<ul class="s8-footer__links">
					<li><span class="s8-footer__link"><?php echo esc_html( s8_get_mod( 's8_fps_limits', '350 FPS AEG / 500 FPS Bolt Action' ) ); ?></span></li>
					<li><a class="s8-footer__link" href="#"><?php esc_html_e( 'Safety Briefing', 'section8-airsoft' ); ?></a></li>
					<li><a class="s8-footer__link" href="#"><?php esc_html_e( 'Chrono Policy', 'section8-airsoft' ); ?></a></li>
					<li><a class="s8-footer__link" href="#"><?php esc_html_e( 'Contact Field Ops', 'section8-airsoft' ); ?></a></li>
				</ul>
			</div>

		</div>

		<div class="s8-footer__bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'section8-airsoft' ); ?></p>
			<p><?php esc_html_e( 'Eye protection mandatory. Full-face protection required for under 18.', 'section8-airsoft' ); ?></p>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
