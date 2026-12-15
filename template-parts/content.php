<?php
/**
 * A post in a list (blog index and archives).
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry-header">
		<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="entry-meta"><?php mytheme_posted_on(); ?></div>
		<?php endif; ?>
	</header>

	<?php mytheme_post_thumbnail(); ?>

	<div class="entry-content">
		<?php
		the_content(
			sprintf(
				/* translators: %s: post title, only visible to screen readers. */
				esc_html__( 'Continue reading %s', 'wordpress-classic-theme-boilerplate' ),
				the_title( '<span class="screen-reader-text">', '</span>', false )
			)
		);

		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'wordpress-classic-theme-boilerplate' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<footer class="entry-footer"><?php mytheme_entry_footer(); ?></footer>
</article>
