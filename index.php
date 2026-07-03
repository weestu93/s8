<?php
/**
 * Main template — blog listing and fallback.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="s8-content-area" role="main">
	<div class="s8-container">
		<?php if ( have_posts() ) : ?>
			<header class="s8-section__header">
				<h1 class="s8-section__title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} elseif ( is_archive() ) {
						the_archive_title();
					} elseif ( is_search() ) {
						printf(
							/* translators: %s: search query */
							esc_html__( 'Search Results for: %s', 's8-housing' ),
							esc_html( get_search_query() )
						);
					} else {
						esc_html_e( 'News & Updates', 's8-housing' );
					}
					?>
				</h1>
				<?php the_archive_description( '<p class="s8-section__subtitle">', '</p>' ); ?>
			</header>

			<div class="s8-post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 's8-post-card' ); ?> id="post-<?php the_ID(); ?>">
						<h2 class="s8-post-card__title">
							<a href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a>
						</h2>
						<p class="s8-post-card__meta">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</p>
						<div class="s8-post-card__excerpt">
							<?php the_excerpt(); ?>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<nav class="s8-pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 's8-housing' ); ?>">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => esc_html__( '&larr; Previous', 's8-housing' ),
						'next_text' => esc_html__( 'Next &rarr;', 's8-housing' ),
					)
				);
				?>
			</nav>

		<?php else : ?>
			<section class="s8-section__header" aria-labelledby="no-results-title">
				<h1 class="s8-section__title" id="no-results-title">
					<?php esc_html_e( 'Nothing Found', 's8-housing' ); ?>
				</h1>
				<p class="s8-section__subtitle">
					<?php esc_html_e( 'It looks like nothing was found at this location. Try searching or return to the homepage.', 's8-housing' ); ?>
				</p>
				<p>
					<a class="s8-btn s8-btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Return Home', 's8-housing' ); ?>
					</a>
				</p>
			</section>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
