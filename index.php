<?php
/**
 * The main template: the blog index, and the fallback for every view that
 * has no template of its own.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	mytheme_primary_content_top();
	mytheme_content_loop();
	mytheme_pagination();
	mytheme_primary_content_bottom();
	?>
</main>

<?php
get_sidebar();
get_footer();
