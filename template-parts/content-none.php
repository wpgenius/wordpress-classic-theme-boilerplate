<?php
/**
 * Shown when a list or a search has no posts.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="no-results not-found">
	<header class="page-header">
		<h2 class="page-title"><?php esc_html_e( 'Nothing found', 'wordpress-classic-theme-boilerplate' ); ?></h2>
	</header>

	<div class="page-content">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p>
				<?php
				printf(
					wp_kses(
						/* translators: %s: link to the new post screen. */
						__( 'Ready to publish your first post? <a href="%s">Get started here</a>.', 'wordpress-classic-theme-boilerplate' ),
						array( 'a' => array( 'href' => array() ) )
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
		<?php elseif ( is_search() ) : ?>
			<p><?php esc_html_e( 'Nothing matched your search. Try different words.', 'wordpress-classic-theme-boilerplate' ); ?></p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'There is nothing here yet. A search may help.', 'wordpress-classic-theme-boilerplate' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
