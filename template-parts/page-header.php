<?php
/**
 * The title above a list of posts: the posts page, an archive or search
 * results. MyTheme_Loop prints it on mytheme_primary_content_top.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( is_home() && ! is_front_page() ) : ?>
	<header class="page-header">
		<h1 class="page-title"><?php single_post_title(); ?></h1>
	</header>
<?php elseif ( is_search() ) : ?>
	<header class="page-header">
		<h1 class="page-title">
			<?php
			printf(
				/* translators: %s: the search query. */
				esc_html__( 'Search results for: %s', 'wordpress-classic-theme-boilerplate' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	</header>
<?php elseif ( is_archive() && have_posts() ) : ?>
	<header class="page-header">
		<?php
		the_archive_title( '<h1 class="page-title">', '</h1>' );
		the_archive_description( '<div class="archive-description">', '</div>' );
		?>
	</header>
	<?php
endif;
