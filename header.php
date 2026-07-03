<?php
/**
 * Site header template.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="s8-skip-link" href="#main-content">
	<?php esc_html_e( 'Skip to main content', 's8-housing' ); ?>
</a>

<header class="s8-site-header" role="banner">
	<div class="s8-container s8-site-header__inner">
		<div class="s8-site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<div class="s8-site-logo">
					<?php the_custom_logo(); ?>
				</div>
			<?php else : ?>
				<p class="s8-site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php bloginfo( 'name' ); ?>
					</a>
				</p>
			<?php endif; ?>

			<?php
			$description = get_bloginfo( 'description', 'display' );
			if ( $description || is_customize_preview() ) :
				?>
				<p class="s8-site-description"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<nav class="s8-primary-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 's8-housing' ); ?>">
			<button
				type="button"
				class="s8-primary-nav__toggle"
				aria-expanded="false"
				aria-controls="primary-menu"
			>
				<span aria-hidden="true">☰</span>
				<?php esc_html_e( 'Menu', 's8-housing' ); ?>
			</button>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 's8-primary-nav__menu',
					'container'      => false,
					'fallback_cb'    => 's8_housing_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>
