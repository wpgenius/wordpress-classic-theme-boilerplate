<?php
/**
 * Pre-submission check, step 1: switch to the theme in its own request and
 * record any output (WordPress shows "unexpected output" for it).
 * Writes /sp/runtime-<php>.txt.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

require_once '/wordpress/wp-load.php';

$presubmit_php = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

ob_start();
switch_theme( PRESUBMIT_THEME );
do_action( 'after_switch_theme', get_option( 'theme_switched' ), wp_get_theme( PRESUBMIT_THEME ) );
$presubmit_output = (string) ob_get_clean();

file_put_contents(
	"/sp/runtime-$presubmit_php.txt",
	'php=' . PHP_VERSION . ' wp=' . get_bloginfo( 'version' ) . "\n"
	. 'activate=' . ( get_stylesheet() === PRESUBMIT_THEME ? 'ok' : 'failed (active: ' . get_stylesheet() . ')' )
	. ' output_bytes=' . strlen( $presubmit_output ) . "\n"
);
