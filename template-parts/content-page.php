<?php
/**
 * A single page.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header>

	<?php mytheme_post_thumbnail(); ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'wordpress-classic-theme-boilerplate' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			edit_post_link(
				sprintf(
					/* translators: %s: post title, only visible to screen readers. */
					esc_html__( 'Edit %s', 'wordpress-classic-theme-boilerplate' ),
					the_title( '<span class="screen-reader-text">', '</span>', false )
				)
			);
			?>
		</footer>
	<?php endif; ?>
</article>
