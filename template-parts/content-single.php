<?php
/**
 * A single post.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		<div class="entry-meta"><?php mytheme_posted_on(); ?></div>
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

	<footer class="entry-footer"><?php mytheme_entry_footer(); ?></footer>
</article>
