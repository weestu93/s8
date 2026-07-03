<?php
/**
 * Front page template — immersive homepage.
 *
 * @package Section8_Airsoft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$booking_url         = s8_get_mod( 's8_booking_url', '#book' );
$first_timer_url     = s8_get_mod( 's8_first_timer_url', '#first-timer' );
$rental_booking_url  = s8_get_mod( 's8_rental_booking_url', '#rentals' );
$private_events_url  = s8_get_mod( 's8_private_events_url', '#private-events' );
$hero_video_url      = s8_get_mod( 's8_hero_video_url', '' );
$field_status        = s8_get_mod( 's8_field_status', 'open' );
$fps_limits          = s8_get_mod( 's8_fps_limits', '350 FPS AEG / 500 FPS Bolt Action' );
$next_game_label     = s8_get_mod( 's8_next_game_label', esc_html__( 'Sunday Skirmish — Open Play', 'section8-airsoft' ) );
$is_field_open       = ( 'open' === $field_status );
$field_features      = s8_get_field_features();
?>

<!-- ============================================================
     1. IMMERSIVE HERO
     ============================================================ -->
<section class="s8-hero" aria-labelledby="hero-heading">
	<div class="s8-hero__media" aria-hidden="true">
		<?php if ( ! empty( $hero_video_url ) ) : ?>
			<video
				class="s8-hero__video"
				autoplay
				muted
				loop
				playsinline
				poster="<?php echo esc_url( 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?w=1920&q=80' ); ?>"
			>
				<source src="<?php echo esc_url( $hero_video_url ); ?>" type="video/mp4">
			</video>
		<?php else : ?>
			<img
				class="s8-hero__image"
				src="<?php echo esc_url( 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?w=1920&q=80' ); ?>"
				alt=""
				loading="eager"
				fetchpriority="high"
				width="1920"
				height="1080"
			>
		<?php endif; ?>
		<div class="s8-hero__overlay"></div>
	</div>

	<div class="s8-container s8-hero__content">
		<p class="s8-hero__badge">
			<i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
			<?php esc_html_e( 'Elite Skirmish Field', 'section8-airsoft' ); ?>
		</p>

		<h1 id="hero-heading" class="s8-hero__title">
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %s: accent word */
					__( 'Lock. Load. <span>Deploy.</span>', 'section8-airsoft' )
				)
			);
			?>
		</h1>

		<p class="s8-hero__desc">
			<?php esc_html_e( '15 acres of woodland warfare, CQB zones, and fortified objectives. Whether you\'re a seasoned operator or gearing up for your first mission — Section 8 delivers premium airsoft combat.', 'section8-airsoft' ); ?>
		</p>

		<div class="s8-btn-group">
			<a class="s8-btn s8-btn--primary" href="<?php echo esc_url( $booking_url ); ?>" id="book">
				<i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
				<?php esc_html_e( 'Book Next Game', 'section8-airsoft' ); ?>
			</a>
			<a class="s8-btn s8-btn--outline" href="<?php echo esc_url( $first_timer_url ); ?>" id="first-timer">
				<i class="fa-solid fa-book-open" aria-hidden="true"></i>
				<?php esc_html_e( 'First Timer Guide', 'section8-airsoft' ); ?>
			</a>
		</div>
	</div>
</section>

<!-- ============================================================
     2. NEXT GAME DAY COUNTDOWN & INTEL BANNER
     ============================================================ -->
<section class="s8-intel" aria-labelledby="intel-heading">
	<div class="s8-container">
		<h2 id="intel-heading" class="sr-only"><?php esc_html_e( 'Next Game Day Intel', 'section8-airsoft' ); ?></h2>

		<div class="s8-intel__grid">

			<div class="s8-intel__event">
				<span class="s8-intel__event-label"><?php esc_html_e( 'Next Op', 'section8-airsoft' ); ?></span>
				<p class="s8-intel__event-date"><?php echo esc_html( $next_game_label ); ?></p>
				<time datetime="<?php echo esc_attr( s8_get_mod( 's8_next_game_date', '2026-07-12 09:00:00' ) ); ?>">
					<?php echo esc_html( s8_get_formatted_game_date() ); ?>
				</time>
			</div>

			<div class="s8-intel__countdown" id="s8-countdown" aria-live="polite" aria-atomic="true">
				<div class="s8-countdown__unit">
					<span class="s8-countdown__value" data-unit="days">--</span>
					<span class="s8-countdown__label"><?php esc_html_e( 'Days', 'section8-airsoft' ); ?></span>
				</div>
				<div class="s8-countdown__unit">
					<span class="s8-countdown__value" data-unit="hours">--</span>
					<span class="s8-countdown__label"><?php esc_html_e( 'Hrs', 'section8-airsoft' ); ?></span>
				</div>
				<div class="s8-countdown__unit">
					<span class="s8-countdown__value" data-unit="minutes">--</span>
					<span class="s8-countdown__label"><?php esc_html_e( 'Min', 'section8-airsoft' ); ?></span>
				</div>
				<div class="s8-countdown__unit">
					<span class="s8-countdown__value" data-unit="seconds">--</span>
					<span class="s8-countdown__label"><?php esc_html_e( 'Sec', 'section8-airsoft' ); ?></span>
				</div>
			</div>

			<div class="s8-intel__status">
				<div class="s8-status-indicator">
					<span
						class="s8-status-indicator__dot<?php echo $is_field_open ? '' : ' s8-status-indicator__dot--closed'; ?>"
						aria-hidden="true"
					></span>
					<span class="s8-status-indicator__text">
						<?php if ( $is_field_open ) : ?>
							<strong><?php esc_html_e( 'Field Open', 'section8-airsoft' ); ?></strong>
							<?php esc_html_e( '— Walk-ons welcome', 'section8-airsoft' ); ?>
						<?php else : ?>
							<strong><?php esc_html_e( 'Field Closed', 'section8-airsoft' ); ?></strong>
							<?php esc_html_e( '— Check back for updates', 'section8-airsoft' ); ?>
						<?php endif; ?>
					</span>
				</div>
				<p class="s8-intel__fps">
					<strong><?php esc_html_e( 'FPS Limits:', 'section8-airsoft' ); ?></strong>
					<?php echo esc_html( $fps_limits ); ?>
				</p>
			</div>

		</div>
	</div>
</section>

<!-- ============================================================
     3. PLAYER PATH ROUTER
     ============================================================ -->
<section class="s8-section s8-player-path" id="player-path" aria-labelledby="player-path-heading">
	<div class="s8-container">

		<header class="s8-section__header">
			<p class="s8-section__label"><?php esc_html_e( 'Mission Brief', 'section8-airsoft' ); ?></p>
			<h2 id="player-path-heading" class="s8-section__title"><?php esc_html_e( 'Choose Your Path', 'section8-airsoft' ); ?></h2>
			<p class="s8-section__subtitle">
				<?php esc_html_e( 'Regular operator, first-time rental, or private squad — we\'ve got your insertion route mapped.', 'section8-airsoft' ); ?>
			</p>
		</header>

		<div class="s8-path-grid">

			<!-- The Regulars -->
			<article class="s8-path-card">
				<div class="s8-path-card__icon" aria-hidden="true">
					<i class="fa-solid fa-person-rifle"></i>
				</div>
				<h3 class="s8-path-card__title"><?php esc_html_e( 'The Regulars', 'section8-airsoft' ); ?></h3>
				<p class="s8-path-card__desc">
					<?php esc_html_e( 'Bring your kit, chrono in, and deploy. Open-play skirmishes every weekend with rotating game modes and objectives.', 'section8-airsoft' ); ?>
				</p>
				<ul class="s8-path-card__links">
					<li>
						<a class="s8-path-card__link" href="<?php echo esc_url( $booking_url ); ?>">
							<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
							<?php esc_html_e( 'Walk-On Pricing — from £25/day', 'section8-airsoft' ); ?>
						</a>
					</li>
					<li>
						<a class="s8-path-card__link" href="<?php echo esc_url( home_url( '/#intel-heading' ) ); ?>">
							<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
							<?php esc_html_e( 'Event Schedule & Game Modes', 'section8-airsoft' ); ?>
						</a>
					</li>
					<li>
						<a class="s8-path-card__link" href="#">
							<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
							<?php
							printf(
								/* translators: %s: FPS limits */
								esc_html__( 'FPS Rules — %s', 'section8-airsoft' ),
								esc_html( $fps_limits )
							);
							?>
						</a>
					</li>
				</ul>
				<a class="s8-btn s8-btn--outline s8-btn--block" href="<?php echo esc_url( $booking_url ); ?>">
					<?php esc_html_e( 'View Schedule', 'section8-airsoft' ); ?>
				</a>
			</article>

			<!-- The Rentals -->
			<article class="s8-path-card" id="rentals">
				<div class="s8-path-card__icon" aria-hidden="true">
					<i class="fa-solid fa-vest-patches"></i>
				</div>
				<h3 class="s8-path-card__title"><?php esc_html_e( 'The Rentals', 'section8-airsoft' ); ?></h3>
				<p class="s8-path-card__desc">
					<?php esc_html_e( 'No gear? No problem. Full rental packages get you field-ready in minutes — everything you need for a complete mission.', 'section8-airsoft' ); ?>
				</p>
				<ul class="s8-rental-list">
					<li class="s8-rental-list__item">
						<i class="fa-solid fa-check" aria-hidden="true"></i>
						<?php esc_html_e( 'AEG Rifle (full-auto capable)', 'section8-airsoft' ); ?>
					</li>
					<li class="s8-rental-list__item">
						<i class="fa-solid fa-check" aria-hidden="true"></i>
						<?php esc_html_e( 'Full-Face Mask & Eye Protection', 'section8-airsoft' ); ?>
					</li>
					<li class="s8-rental-list__item">
						<i class="fa-solid fa-check" aria-hidden="true"></i>
						<?php esc_html_e( 'BBs & Hi-Cap Magazine', 'section8-airsoft' ); ?>
					</li>
					<li class="s8-rental-list__item">
						<i class="fa-solid fa-check" aria-hidden="true"></i>
						<?php esc_html_e( 'Camo Coveralls', 'section8-airsoft' ); ?>
					</li>
				</ul>
				<a class="s8-btn s8-btn--primary s8-btn--block" href="<?php echo esc_url( $rental_booking_url ); ?>">
					<i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
					<?php esc_html_e( 'Book Rental Package', 'section8-airsoft' ); ?>
				</a>
			</article>

			<!-- Private Events -->
			<article class="s8-path-card" id="private-events">
				<div class="s8-path-card__icon" aria-hidden="true">
					<i class="fa-solid fa-users-gear"></i>
				</div>
				<h3 class="s8-path-card__title"><?php esc_html_e( 'Private Events', 'section8-airsoft' ); ?></h3>
				<p class="s8-path-card__desc">
					<?php esc_html_e( 'Corporate team building, birthday ops, bachelor parties — book the entire field for your squad with custom scenarios and dedicated marshals.', 'section8-airsoft' ); ?>
				</p>
				<ul class="s8-path-card__links">
					<li>
						<span class="s8-path-card__link">
							<i class="fa-solid fa-building" aria-hidden="true"></i>
							<?php esc_html_e( 'Corporate & Team Building', 'section8-airsoft' ); ?>
						</span>
					</li>
					<li>
						<span class="s8-path-card__link">
							<i class="fa-solid fa-cake-candles" aria-hidden="true"></i>
							<?php esc_html_e( 'Birthday & Celebration Ops', 'section8-airsoft' ); ?>
						</span>
					</li>
					<li>
						<span class="s8-path-card__link">
							<i class="fa-solid fa-champagne-glasses" aria-hidden="true"></i>
							<?php esc_html_e( 'Stag & Private Group Bookings', 'section8-airsoft' ); ?>
						</span>
					</li>
				</ul>
				<a class="s8-btn s8-btn--outline s8-btn--block" href="<?php echo esc_url( $private_events_url ); ?>">
					<?php esc_html_e( 'Enquire Private Booking', 'section8-airsoft' ); ?>
				</a>
			</article>

		</div>
	</div>
</section>

<!-- ============================================================
     4. FIELD INTEL & MEDIA GRID
     ============================================================ -->
<section class="s8-section s8-field-grid" id="field-intel" aria-labelledby="field-intel-heading">
	<div class="s8-container">

		<header class="s8-section__header">
			<p class="s8-section__label"><?php esc_html_e( 'Terrain Intel', 'section8-airsoft' ); ?></p>
			<h2 id="field-intel-heading" class="s8-section__title"><?php esc_html_e( 'Know The Battlefield', 'section8-airsoft' ); ?></h2>
			<p class="s8-section__subtitle">
				<?php esc_html_e( 'Multi-zone terrain designed for every play style — from long-range woodland flanks to brutal CQB room clears.', 'section8-airsoft' ); ?>
			</p>
		</header>

		<div class="s8-features">
			<?php foreach ( $field_features as $feature ) : ?>
				<article class="s8-feature-card<?php echo ! empty( $feature['wide'] ) ? ' s8-feature-card--wide' : ''; ?>">
					<img
						class="s8-feature-card__image"
						src="<?php echo esc_url( $feature['image'] ); ?>"
						alt="<?php echo esc_attr( $feature['title'] ); ?>"
						loading="lazy"
						width="800"
						height="600"
					>
					<div class="s8-feature-card__overlay" aria-hidden="true"></div>
					<div class="s8-feature-card__content">
						<span class="s8-feature-card__tag"><?php echo esc_html( $feature['tag'] ); ?></span>
						<h3 class="s8-feature-card__title"><?php echo esc_html( $feature['title'] ); ?></h3>
						<p class="s8-feature-card__desc"><?php echo esc_html( $feature['description'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

	</div>
</section>

<?php
get_footer();
