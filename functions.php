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

/*
 * Swaps the hard-coded Sunflower colours in the inherited block patterns for
 * the verdigado ones. Everything the patterns express as a preset slug is
 * already handled by theme.json.
 */
require_once __DIR__ . '/functions/block-patterns.php';

/**
 * Print the verdigado wordmark into the brand slot on the far left.
 *
 * This replaces the two skewed text lines the parent puts there, which carry
 * the site title and tagline. The image is the claim as verdigado draws it,
 * cropped to the glyphs; the surrounding canvas of the original file was
 * removed, see README.
 *
 * The anchor around it comes from the template, so only the image is printed.
 */
function sunflower26_verdigado_print_claim() {
	printf(
		'<img src="%s" class="brand-claim" alt="verdigado! IT_with_attitude" width="980" height="289">',
		esc_url( sunflower_parent_or_child( 'assets/img/claim-logo.png' ) )
	);
}

/**
 * Print the verdigado "V" into the logo slot of the menu bar.
 *
 * The parent puts the custom logo from the Customizer here and falls back to
 * the Sunflower mark. This theme ships its own logo instead, so no site using
 * it has to upload one. The markup matches what the_custom_logo() produces,
 * which is what the parent stylesheet sizes and repositions - in the sticky
 * header and in the mobile menu as well.
 */
function sunflower26_verdigado_print_logo() {
	printf(
		'<a href="%s" rel="home" class="custom-logo-link"><img src="%s" class="custom-logo" alt="%s"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( sunflower_parent_or_child( 'assets/img/verdigado_logo_square.svg' ) ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/**
 * Print the verdigado wordmark into the footer corner, bottom right.
 *
 * The parent shows the custom logo there and falls back to the logo of
 * BÜNDNIS 90/DIE GRÜNEN, which has no place on a verdigado site. The file is
 * logo-short.png from verdigado.com. It is sized in sass/_verdigado.scss,
 * because the parent's rules for that slot expect a near-square logo.
 */
function sunflower26_verdigado_print_footer_logo() {
	printf(
		'<img src="%s" class="img-fluid verdigado-footer-logo" alt="%s" width="1013" height="243">',
		esc_url( sunflower_parent_or_child( 'assets/img/logo-short.png' ) ),
		esc_attr( 'Logo verdigado eG' )
	);
}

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
