<?php
/**
 * The search form, used by get_search_form() and the Search widget.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

// Unique per form, so the label stays tied to its field when a page has two forms.
$mytheme_search_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $mytheme_search_id ); ?>"><?php esc_html_e( 'Search for:', 'wordpress-classic-theme-boilerplate' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $mytheme_search_id ); ?>" class="search-field" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-submit"><?php echo esc_html_x( 'Search', 'submit button', 'wordpress-classic-theme-boilerplate' ); ?></button>
</form>
