// Runs the Playwright suite once per theme (parent, then child), always restoring the parent,
// then fails if PHP logged any error during the run.
// Tests tagged @base run only on ALBOR Base, @child only on the client starter; untagged run on both.
import { spawnSync } from 'node:child_process';
import { existsSync, readFileSync, statSync } from 'node:fs';

const LOG = 'logs/debug.log'; // WP_DEBUG_LOG in .wp-env.json points here through the repo mount.
const PHP_ERROR = /PHP (Fatal|Parse|Warning|Notice|Deprecated)|WordPress database error/;

const run = ( cmd, args, env = {} ) =>
	spawnSync( cmd, args, { stdio: 'inherit', shell: process.platform === 'win32', env: { ...process.env, ...env } } ).status;
const themes = [
	[ 'albor', '@child' ],
	[ 'albor-client-starter', '@base' ],
];
const extra = process.argv.slice( 2 );
const logStart = existsSync( LOG ) ? statSync( LOG ).size : 0;
let failed = 0;

try {
	for ( const [ theme, skipTag ] of themes ) {
		console.log( `\n=== E2E against theme: ${ theme } ===` );
		if ( run( 'npx', [ 'wp-env', 'run', 'cli', 'wp', 'theme', 'activate', theme ] ) !== 0 ) {
			failed = 1;
			break;
		}
		const status = run(
			'npx',
			[ 'playwright', 'test', '--grep-invert', skipTag, '--output', `test-results-${ theme }`, ...extra ],
			{ PLAYWRIGHT_HTML_OUTPUT_DIR: `playwright-report-${ theme }` }
		);
		if ( status !== 0 ) {
			failed = 1;
		}
	}
} finally {
	run( 'npx', [ 'wp-env', 'run', 'cli', 'wp', 'theme', 'activate', 'albor' ] );
}

const newLog = existsSync( LOG ) ? readFileSync( LOG ).subarray( logStart ).toString( 'utf8' ) : '';
const phpErrors = newLog.split( '\n' ).filter( ( l ) => PHP_ERROR.test( l ) );
if ( phpErrors.length ) {
	console.error( `\n✘ ${ phpErrors.length } PHP error(s) logged during E2E:\n${ phpErrors.join( '\n' ) }` );
	failed = 1;
} else {
	console.log( '\n✔ No PHP errors logged during E2E.' );
}
process.exit( failed );
