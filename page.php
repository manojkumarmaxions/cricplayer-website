<?php
/**
 * Standard page template.
 *
 * @package CricPlayer
 */
get_header();
?>
<?php
while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero">
		<div class="container"><h1><?php the_title(); ?></h1></div>
	</section>
	<div class="container content-wrap">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry__thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry__content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
<?php endwhile; ?>
<?php
get_footer();
