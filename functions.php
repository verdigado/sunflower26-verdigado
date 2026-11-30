<?php
/**
 * Functions and definitions of the verdigado child theme.
 *
 * @package Sunflower26 verdigado
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Selects the .theme--verdigado block in the parent stylesheet, which styles
 * the top menu and the bloginfo bar. sunflower_theme_class() prints the class
 * on <html>; this file is loaded before the parent's functions.php, so the
 * constant is in place by then.
 */
if ( ! defined( 'SUNFLOWER_THEME' ) ) {
	define( 'SUNFLOWER_THEME', 'verdigado' );
}

/*
 * Update check for this theme. The parent's handler only answers for the
 * 'sunflower26' slug, and a child theme's functions.php is only loaded while
 * the child is active, so each Sunflower theme on the update server carries
 * its own handler - same pattern as the other child themes.
 */
require_once __DIR__ . '/functions/update.php';

/**
 * Serve the recoloured stylesheet in place of the parent's.
 *
 * Our style.css is a full rebuild of the parent's, not a set of overrides, so
 * enqueuing it on top would ship roughly 800 KB of CSS twice. Re-registering
 * the existing handle keeps every dependency on 'sunflower-style' intact.
 *
 * Runs at priority 20, after sunflower_scripts() has registered the original.
 */
function sunflower26_verdigado_replace_parent_style() {
	wp_deregister_style( 'sunflower-style' );
	wp_register_style(
		'sunflower-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_style( 'sunflower-style' );
}
add_action( 'wp_enqueue_scripts', 'sunflower26_verdigado_replace_parent_style', 20 );
