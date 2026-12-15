<?php
/**
 * The comments of a post or page, and the comment form.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

// A password-protected post shows its comments only after the password is entered.
if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$mytheme_comment_count = get_comments_number();
			printf(
				/* translators: 1: number of comments, 2: post title. */
				esc_html( _n( '%1$s comment on &ldquo;%2$s&rdquo;', '%1$s comments on &ldquo;%2$s&rdquo;', $mytheme_comment_count, 'wordpress-classic-theme-boilerplate' ) ),
				esc_html( number_format_i18n( $mytheme_comment_count ) ),
				'<span>' . wp_kses_post( get_the_title() ) . '</span>'
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'wordpress-classic-theme-boilerplate' ); ?></p>
			<?php
		endif;
	endif;

	comment_form();
	?>
</section>
