<?php
/**
 * Pre-submission check: Theme Check (the plugin WordPress.org's theme review
 * uses) on the packaged theme. Writes /sp/theme-check.txt: one line per
 * finding ("REQUIRED ...", "WARNING ...", "RECOMMENDED ...", "INFO ..."), then
 * "required=N warnings=N recommended=N info=N".
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

require_once '/wordpress/wp-load.php';

$presubmit_lines  = array();
$presubmit_counts = array(
	'REQUIRED'    => 0,
	'WARNING'     => 0,
	'RECOMMENDED' => 0,
	'INFO'        => 0,
);
try {
	if ( ! function_exists( 'run_themechecks_against_theme' ) ) {
		require_once WP_PLUGIN_DIR . '/theme-check/checkbase.php';
	}
	$presubmit_theme = wp_get_theme( PRESUBMIT_THEME );
	if ( ! $presubmit_theme->exists() ) {
		throw new RuntimeException( 'Theme ' . PRESUBMIT_THEME . ' not found' );
	}
	run_themechecks_against_theme( $presubmit_theme, PRESUBMIT_THEME );

	global $themechecks;
	foreach ( $themechecks as $presubmit_check ) {
		if ( ! $presubmit_check instanceof themecheck ) {
			continue;
		}
		foreach ( (array) $presubmit_check->getError() as $presubmit_message ) {
			$presubmit_type = 'INFO';
			if ( preg_match( '/<span[^>]*class="[^"]*tc-(required|warning|recommended|info)/i', $presubmit_message, $presubmit_m ) ) {
				$presubmit_type = strtoupper( $presubmit_m[1] );
			}
			++$presubmit_counts[ $presubmit_type ];
			$presubmit_text = html_entity_decode( wp_strip_all_tags( $presubmit_message ), ENT_QUOTES, 'UTF-8' );
			// Drop the "REQUIRED:" lead, the type is the first word of the line already.
			$presubmit_text    = preg_replace( '/^\s*(REQUIRED|WARNING|RECOMMENDED|INFO)\s*:?\s*/i', '', $presubmit_text );
			$presubmit_text    = preg_replace( '/\s+/', ' ', $presubmit_text );
			$presubmit_lines[] = $presubmit_type . ' ' . get_class( $presubmit_check ) . ' ' . trim( str_replace( WP_CONTENT_DIR . '/themes/', '', $presubmit_text ) );
		}
	}
	$presubmit_lines[] = sprintf(
		'required=%d warnings=%d recommended=%d info=%d',
		$presubmit_counts['REQUIRED'],
		$presubmit_counts['WARNING'],
		$presubmit_counts['RECOMMENDED'],
		$presubmit_counts['INFO']
	);
} catch ( Throwable $presubmit_e ) {
	$presubmit_lines[] = 'FATAL ' . get_class( $presubmit_e ) . ': ' . $presubmit_e->getMessage() . ' @ ' . $presubmit_e->getFile() . ':' . $presubmit_e->getLine();
}

file_put_contents( '/sp/theme-check.txt', implode( "\n", $presubmit_lines ) . "\n" );
