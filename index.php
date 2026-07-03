<?php
/**
 * Main template fallback — blog / archive views.
 *
 * @package Section8_Airsoft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="s8-section s8-posts" aria-labelledby="posts-heading">
	<div class="s8-container">

		<header class="s8-section__header">
			<p class="s8-section__label"><?php esc_html_e( 'Field Reports', 'section8-airsoft' ); ?></p>
			<h1 id="posts-heading" class="s8-section__title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_archive() ) {
					the_archive_title();
				} elseif ( is_search() ) {
					printf(
						/* translators: %s: search query */
						esc_html__( 'Search: %s', 'section8-airsoft' ),
						esc_html( get_search_query() )
					);
				} else {
					esc_html_e( 'Latest Intel', 'section8-airsoft' );
				}
				?>
			</h1>
			<?php if ( is_archive() ) : ?>
				<div class="s8-section__subtitle"><?php the_archive_description(); ?></div>
			<?php endif; ?>
		</header>

		<?php if ( have_posts() ) : ?>

			<div class="s8-posts__grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 's8-post-card' ); ?>>

						<?php if ( has_post_thumbnail() ) : ?>
							<a class="s8-post-card__image-link" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
								<?php
								the_post_thumbnail(
									'medium_large',
									array(
										'class'   => 's8-post-card__image',
										'loading' => 'lazy',
										'alt'     => the_title_attribute( array( 'echo' => false ) ),
									)
								);
								?>
							</a>
						<?php endif; ?>

						<div class="s8-post-card__body">
							<p class="s8-post-card__meta">
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date() ); ?>
								</time>
							</p>
							<h2 class="s8-post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<div class="s8-post-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
						</div>

					</article>
				<?php endwhile; ?>
			</div>

			<nav class="s8-pagination" aria-label="<?php esc_attr_e( 'Posts pagination', 'section8-airsoft' ); ?>">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'prev_text' => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span class="sr-only">' . esc_html__( 'Previous', 'section8-airsoft' ) . '</span>',
							'next_text' => '<span class="sr-only">' . esc_html__( 'Next', 'section8-airsoft' ) . '</span><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
							'type'      => 'plain',
						)
					)
				);
				?>
			</nav>

		<?php else : ?>

			<div class="s8-container--narrow">
				<p><?php esc_html_e( 'No intel reports found. Check back after the next op.', 'section8-airsoft' ); ?></p>
				<?php get_search_form(); ?>
			</div>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
