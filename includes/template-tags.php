<?php
/**
 * Small template functions used by the templates in template-parts/.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints the post date and author.
 *
 * @return void
 */
function mytheme_posted_on() {
	$time = sprintf(
		'<time class="entry-date published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	printf(
		/* translators: 1: post date, 2: post author. */
		esc_html__( 'Posted on %1$s by %2$s', 'wordpress-classic-theme-boilerplate' ),
		'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time . '</a>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $time is escaped above.
		'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
	);
}

/**
 * Prints the categories, tags, comments link and edit link of a post.
 *
 * @return void
 */
function mytheme_entry_footer() {
	if ( 'post' === get_post_type() ) {
		/* translators: Used between list items; there is a space after the comma. */
		$separator = esc_html__( ', ', 'wordpress-classic-theme-boilerplate' );

		$categories = get_the_category_list( $separator );
		if ( $categories ) {
			/* translators: %s: list of categories. */
			printf( '<span class="cat-links">' . esc_html__( 'Posted in %s', 'wordpress-classic-theme-boilerplate' ) . '</span>', $categories ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core builds the links and escapes them.
		}

		$tags = get_the_tag_list( '', $separator );
		if ( $tags && ! is_wp_error( $tags ) ) {
			/* translators: %s: list of tags. */
			printf( '<span class="tags-links">' . esc_html__( 'Tagged %s', 'wordpress-classic-theme-boilerplate' ) . '</span>', $tags ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core builds the links and escapes them.
		}
	}

	if ( ! is_singular() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="comments-link">';
		comments_popup_link(
			sprintf(
				/* translators: %s: post title, only visible to screen readers. */
				esc_html__( 'Leave a comment on %s', 'wordpress-classic-theme-boilerplate' ),
				the_title( '<span class="screen-reader-text">', '</span>', false )
			)
		);
		echo '</span>';
	}

	edit_post_link(
		sprintf(
			/* translators: %s: post title, only visible to screen readers. */
			esc_html__( 'Edit %s', 'wordpress-classic-theme-boilerplate' ),
			the_title( '<span class="screen-reader-text">', '</span>', false )
		),
		'<span class="edit-link">',
		'</span>'
	);
}

/**
 * Prints the featured image: linked to the post in lists, plain on its own page.
 *
 * @return void
 */
function mytheme_post_thumbnail() {
	if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
		return;
	}

	if ( is_singular() ) {
		echo '<figure class="post-thumbnail">';
		the_post_thumbnail();
		echo '</figure>';
		return;
	}

	// The title link already names the post, so this link is hidden from screen readers.
	echo '<a class="post-thumbnail" href="' . esc_url( get_permalink() ) . '" aria-hidden="true" tabindex="-1">';
	the_post_thumbnail( 'post-thumbnail', array( 'alt' => '' ) );
	echo '</a>';
}
