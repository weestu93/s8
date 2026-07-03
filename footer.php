<?php
/**
 * Site footer template.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<footer class="s8-site-footer" role="contentinfo">
	<div class="s8-container">
		<div class="s8-site-footer__inner">
			<div class="s8-site-footer__col">
				<h2 class="s8-site-footer__heading"><?php esc_html_e( 'Housing Choice Voucher Program', 's8-housing' ); ?></h2>
				<p><?php esc_html_e( 'Helping families access safe, affordable housing in our community.', 's8-housing' ); ?></p>
			</div>

			<div class="s8-site-footer__col">
				<h2 class="s8-site-footer__heading"><?php esc_html_e( 'Quick Links', 's8-housing' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 's8-site-footer__menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 's8_housing_footer_fallback_menu',
					)
				);
				?>
			</div>

			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<div class="s8-site-footer__col">
					<?php dynamic_sidebar( 'footer-1' ); ?>
				</div>
			<?php else : ?>
				<div class="s8-site-footer__col">
					<h2 class="s8-site-footer__heading"><?php esc_html_e( 'Contact', 's8-housing' ); ?></h2>
					<p>
						<?php esc_html_e( 'Phone:', 's8-housing' ); ?>
						<a href="tel:+18005551234">(800) 555-1234</a>
					</p>
					<p>
						<?php esc_html_e( 'Email:', 's8-housing' ); ?>
						<a href="mailto:housing@s8airsoft.com">housing@s8airsoft.com</a>
					</p>
				</div>
			<?php endif; ?>
		</div>

		<div class="s8-site-footer__bottom">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
				<?php esc_html_e( 'All rights reserved.', 's8-housing' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
