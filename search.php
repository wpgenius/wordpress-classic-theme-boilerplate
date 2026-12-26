<?php
/**
 * Search results.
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
