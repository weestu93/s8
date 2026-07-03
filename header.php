<?php
/**
 * Site header template.
 *
 * @package Section8_Airsoft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$booking_url = s8_get_mod( 's8_booking_url', '#book' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only" href="#main-content"><?php esc_html_e( 'Skip to content', 'section8-airsoft' ); ?></a>

<header class="s8-header" role="banner">
	<div class="s8-container s8-header__inner">

		<a class="s8-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="s8-logo__mark" aria-hidden="true"><i class="fa-solid fa-crosshairs"></i></span>
				<span><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="s8-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'section8-airsoft' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 's8-nav__list',
					'fallback_cb'    => 's8_primary_nav_fallback',
					'walker'         => new S8_Nav_Walker(),
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<a class="s8-btn s8-btn--primary s8-header__cta" href="<?php echo esc_url( $booking_url ); ?>">
			<i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
			<?php esc_html_e( 'Book Next Game', 'section8-airsoft' ); ?>
		</a>

		<button
			class="s8-menu-toggle"
			type="button"
			aria-expanded="false"
			aria-controls="s8-mobile-nav"
			aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'section8-airsoft' ); ?>"
		>
			<i class="fa-solid fa-bars" aria-hidden="true"></i>
		</button>

	</div>
</header>

<nav
	id="s8-mobile-nav"
	class="s8-mobile-nav"
	role="navigation"
	aria-label="<?php esc_attr_e( 'Mobile navigation', 'section8-airsoft' ); ?>"
	hidden
>
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 's8-mobile-nav__list',
			'fallback_cb'    => function () {
				$links = array(
					array( 'url' => home_url( '/#player-path' ), 'label' => esc_html__( 'Play', 'section8-airsoft' ) ),
					array( 'url' => home_url( '/#field-intel' ), 'label' => esc_html__( 'Field Intel', 'section8-airsoft' ) ),
					array( 'url' => s8_get_mod( 's8_first_timer_url', '#first-timer' ), 'label' => esc_html__( 'First Timer', 'section8-airsoft' ) ),
					array( 'url' => s8_get_mod( 's8_booking_url', '#book' ), 'label' => esc_html__( 'Book Next Game', 'section8-airsoft' ) ),
				);
				echo '<ul class="s8-mobile-nav__list">';
				foreach ( $links as $link ) {
					printf(
						'<li><a class="s8-mobile-nav__link" href="%1$s">%2$s</a></li>',
						esc_url( $link['url'] ),
						esc_html( $link['label'] )
					);
				}
				echo '</ul>';
			},
			'depth'          => 1,
		)
	);
	?>
</nav>

<main id="main-content" role="main">
