<?php
/**
 * Recolour the block patterns inherited from Sunflower 26.
 *
 * Most colours in the patterns are preset slugs - "klee", "tanne", "sand" -
 * and those already come out in verdigado colours, because theme.json points
 * the slugs at this palette. A handful of places write the hex value instead,
 * either on its own or next to the slug the way the block editor serialises
 * it, and those stay Sunflower green no matter what theme.json says.
 *
 * The parent registers its patterns while functions.php is loaded, so they
 * are all in the registry by 'init'. This reads the same files again, swaps
 * the hard-coded values and registers the result under the same names, which
 * replaces the green originals.
 *
 * @package Sunflower26 verdigado
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hex values of the Sunflower palette and their verdigado counterparts.
 *
 * The full palette is listed, not only the values a pattern happens to use
 * today, so that patterns added by a later parent release are covered too.
 * Three values are left alone: "gray" (#374951) and white are identical in
 * both palettes, and #b6bbbf is the neutral tone the Kuppel header dims its
 * photo with, which is not a palette colour at all.
 */
const SUNFLOWER26_VERDIGADO_PATTERN_COLOURS = array(
	'#002216' => '#00354e', // black / schwarzwald.
	'#005538' => '#a00057', // tanne.
	'#005437' => '#a00057', // tanne, as the social links block wrote it.
	'#006e2e' => '#a00057', // klee-700, a slug no palette carries any more.
	'#008939' => '#e50064', // klee.
	'#8abd24' => '#e50064', // grashalm.
	'#fff17a' => '#f2f2f2', // sonne.
	'#f5f1e9' => '#f2f2f2', // sand.
	'#e8eae9' => '#d3d3d3', // kalk.
	'#f3faf6' => '#fbf4f7', // gruener-sand.
	'#0ba1dd' => '#00354e', // himmel.
);

/**
 * Register every inherited pattern again, with the hex values replaced.
 */
function sunflower26_verdigado_recolour_patterns() {
	$registry = WP_Block_Patterns_Registry::get_instance();

	// Loaded by the parent's functions/block-patterns.php on every request.
	$filesystem = new WP_Filesystem_Direct( true );

	$dirs = glob( get_template_directory() . '/functions/block-patterns/*', GLOB_ONLYDIR );
	foreach ( $dirs as $dir ) {
		foreach ( glob( $dir . '/*.html' ) as $file ) {
			$slug = basename( $file, '.html' );
			$name = 'sunflower/' . $slug;

			// Anything the parent did not register is none of our business.
			if ( ! $registry->is_registered( $name ) ) {
				continue;
			}

			$content = $filesystem->get_contents( $file );
			$content = str_replace( '{{theme_url}}', get_template_directory_uri(), $content );

			// Case insensitive: the files mix #008939 and #006E2E.
			$recoloured = str_ireplace(
				array_keys( SUNFLOWER26_VERDIGADO_PATTERN_COLOURS ),
				array_values( SUNFLOWER26_VERDIGADO_PATTERN_COLOURS ),
				$content
			);

			if ( $recoloured === $content ) {
				continue;
			}

			unregister_block_pattern( $name );
			register_block_pattern(
				$name,
				array(
					'title'      => ucfirst( $slug ),
					'categories' => array( 'sunflower-' . basename( $dir ) ),
					'content'    => $recoloured,
				)
			);
		}
	}
}
add_action( 'init', 'sunflower26_verdigado_recolour_patterns', 20 );
