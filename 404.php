<?php
/**
 * The "page not found" view.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<section class="error-404 not-found">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Page not found', 'wordpress-classic-theme-boilerplate' ); ?></h1>
		</header>

		<div class="page-content">
			<p><?php esc_html_e( 'Nothing was found at this address. Try a search instead.', 'wordpress-classic-theme-boilerplate' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	</section>
</main>

<?php
get_footer();
