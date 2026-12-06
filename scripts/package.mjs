// Usage: node scripts/package.mjs <source-dir> <slug>
// Builds dist/<slug>-<version>.zip with "<slug>/" as the archive root, then verifies the structure.
import AdmZip from 'adm-zip';
import { mkdirSync, readFileSync } from 'node:fs';

const [ src = 'theme', slug = 'albor' ] = process.argv.slice( 2 );
const header = readFileSync( `${ src }/style.css`, 'utf8' );
const version = header.match( /^Version:\s*(.+)$/m )[ 1 ].trim();
const out = `dist/${ slug }-${ version }.zip`;
const exclude = /(^|\/)(\.|node_modules\/|.*\.map$)/; // dotfiles, deps, source maps

mkdirSync( 'dist', { recursive: true } );
const zip = new AdmZip();
zip.addLocalFolder( src, slug, ( p ) => ! exclude.test( p.replaceAll( '\\', '/' ) ) );
zip.writeZip( out );

// Verify: every entry under <slug>/, required files present, nothing dev-only.
const names = new AdmZip( out ).getEntries().map( ( e ) => e.entryName );
const required = [ 'style.css', 'functions.php', 'theme.json', 'screenshot.png', 'LICENSE' ];
const problems = [
	...names.filter( ( n ) => ! n.startsWith( `${ slug }/` ) ).map( ( n ) => `outside root: ${ n }` ),
	...required.filter( ( f ) => ! names.includes( `${ slug }/${ f }` ) ).map( ( f ) => `missing: ${ f }` ),
	...names.filter( ( n ) => /(node_modules|\.git|tests?\/|\.claude|vendor)\//.test( n ) ).map( ( n ) => `dev file: ${ n }` ),
];
const isChild = /^Template:\s*\S+/m.test( header );
if ( ! isChild && ! names.includes( `${ slug }/templates/index.html` ) ) {
	problems.push( 'missing: templates/index.html (required for a standalone block theme)' );
}
if ( problems.length ) {
	console.error( problems.join( '\n' ) );
	process.exit( 1 );
}
console.log( `${ out } — ${ names.length } entries, structure OK${ isChild ? ' (child theme)' : '' }` );
