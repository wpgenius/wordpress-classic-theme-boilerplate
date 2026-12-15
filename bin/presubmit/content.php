<?php
/**
 * Pre-submission check, step 2, in a new request (the theme is now loaded, so
 * its menus and widget areas are registered): adds the content the render
 * check opens, a post with a comment, a tag, a category and two pages of
 * content, a page, a menu in every menu location and a widget in the first
 * widget area. Writes /sp/urls-<php>.txt ("name path" lines).
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

require_once '/wordpress/wp-load.php';

$presubmit_php = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

wp_set_current_user( 1 );

$presubmit_category = wp_insert_term( 'Presubmit category', 'category' );
$presubmit_cat_id   = is_wp_error( $presubmit_category ) ? 1 : (int) $presubmit_category['term_id'];

$presubmit_post = wp_insert_post(
	array(
		'post_title'    => 'Presubmit post',
		'post_content'  => "<!-- wp:paragraph -->\n<p>A post with a <a href=\"#\">link</a>, a tag and a comment.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote {\"className\":\"is-style-mytheme-highlight\"} -->\n<blockquote class=\"wp-block-quote is-style-mytheme-highlight\"><p>A quote.</p></blockquote>\n<!-- /wp:quote -->\n\n<!--nextpage-->\n\n<p>Page two.</p>",
		'post_status'   => 'publish',
		'post_category' => array( $presubmit_cat_id ),
		'tags_input'    => array( 'presubmit' ),
	)
);
wp_insert_comment(
	array(
		'comment_post_ID'      => $presubmit_post,
		'comment_content'      => 'A comment.',
		'comment_author'       => 'Reader',
		'comment_author_email' => 'reader@example.com',
		'comment_approved'     => 1,
	)
);

$presubmit_page = wp_insert_post(
	array(
		'post_title'   => 'Presubmit page',
		'post_content' => '<!-- wp:paragraph --><p>A page.</p><!-- /wp:paragraph -->',
		'post_status'  => 'publish',
		'post_type'    => 'page',
	)
);

// A primary menu, so the navigation and its toggle button are rendered.
$presubmit_menu = wp_create_nav_menu( 'Presubmit menu' );
if ( ! is_wp_error( $presubmit_menu ) ) {
	wp_update_nav_menu_item(
		$presubmit_menu,
		0,
		array(
			'menu-item-title'     => 'Presubmit page',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $presubmit_page,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		)
	);
	$presubmit_locations = array();
	foreach ( array_keys( get_registered_nav_menus() ) as $presubmit_location ) {
		$presubmit_locations[ $presubmit_location ] = $presubmit_menu;
	}
	set_theme_mod( 'nav_menu_locations', $presubmit_locations );
}

// A Search widget in the first widget area, so the sidebar is rendered.
global $wp_registered_sidebars;
$presubmit_sidebars = array_keys( (array) $wp_registered_sidebars );
if ( $presubmit_sidebars ) {
	update_option( 'widget_search', array( 2 => array( 'title' => '' ), '_multiwidget' => 1 ) );
	$presubmit_widgets                            = (array) get_option( 'sidebars_widgets', array() );
	$presubmit_widgets[ $presubmit_sidebars[0] ] = array( 'search-2' );
	update_option( 'sidebars_widgets', $presubmit_widgets );
}

// Real permalinks (Playground uses pretty ones), as paths below the home URL.
$presubmit_path = static function ( $url ) {
	return '/' . ltrim( (string) substr( (string) $url, strlen( untrailingslashit( home_url() ) ) ), '/' );
};
$presubmit_tag  = get_term_by( 'slug', 'presubmit', 'post_tag' );

file_put_contents(
	"/sp/urls-$presubmit_php.txt",
	implode(
		"\n",
		array(
			'home /',
			'single ' . $presubmit_path( get_permalink( $presubmit_post ) ),
			'single-page-2 ' . $presubmit_path( add_query_arg( 'page', 2, get_permalink( $presubmit_post ) ) ),
			'page ' . $presubmit_path( get_permalink( $presubmit_page ) ),
			'archive ' . $presubmit_path( get_category_link( $presubmit_cat_id ) ),
			'tag ' . $presubmit_path( $presubmit_tag ? get_tag_link( $presubmit_tag ) : home_url( '/?tag=presubmit' ) ),
			'author ' . $presubmit_path( get_author_posts_url( 1 ) ),
			'search /?s=presubmit',
			'search-empty /?s=nothing-matches-this',
			'404 /this-page-does-not-exist-' . wp_rand() . '/',
			'feed ' . $presubmit_path( get_feed_link() ),
		)
	) . "\n"
);
