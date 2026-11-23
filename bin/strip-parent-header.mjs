#!/usr/bin/env node
/**
 * Remove the parent theme header from the compiled stylesheet.
 *
 * Sass preserves every `/*!` comment, so importing sunflower26/sass/style
 * copies its theme header into our style.css, right below our own. WordPress
 * reads the first value it finds per field, so any field we do not declare
 * ourselves leaks from the parent block. `Update URI` is the dangerous one: it
 * would point the theme updater at the sunflower26 update server and let it
 * overwrite this child theme with the parent.
 *
 * Rule: drop every preserved comment that carries a "Theme Name:" line except
 * the first one, which is ours. Matching on that line rather than on position
 * keeps the vendor licence headers (Bootstrap, Font Awesome, Leaflet) intact -
 * stripping those would remove attribution we are required to ship.
 */

import { readFileSync, writeFileSync } from 'node:fs';

const file = process.argv[ 2 ];

if ( ! file ) {
	console.error( 'Usage: strip-parent-header.mjs <style.css>' );
	process.exit( 1 );
}

const css = readFileSync( file, 'utf8' );

let seen = 0;
let dropped = 0;

const stripped = css.replace( /\/\*![\s\S]*?\*\//g, ( match ) => {
	if ( ! /^[\s*]*Theme Name:/m.test( match ) ) {
		return match;
	}

	seen += 1;

	if ( 1 === seen ) {
		return match;
	}

	dropped += 1;
	return '';
} );

if ( 0 === seen ) {
	console.error( `No theme header found in ${ file } - did the build run?` );
	process.exit( 1 );
}

if ( 0 === dropped ) {
	console.log( `No inherited theme header in ${ file }, nothing to strip.` );
	process.exit( 0 );
}

writeFileSync( file, stripped.replace( /\n{3,}/g, '\n\n' ) );
console.log( `Stripped ${ dropped } inherited theme header(s) from ${ file }.` );
