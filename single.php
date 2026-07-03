<?php
/**
 * Single post template.
 *
 * @package S8_Housing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="s8-content-area" role="main">
	<div class="s8-container s8-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 's8-post-card' ); ?> id="post-<?php the_ID(); ?>">
				<header>
					<h1 class="s8-section__title"><?php the_title(); ?></h1>
					<p class="s8-post-card__meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</p>
				</header>
				<div class="s8-post-card__content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
