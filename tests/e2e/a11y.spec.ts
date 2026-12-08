import { test, expect, type Page } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

// Automated WCAG 2.0/2.1/2.2 A+AA scan (ADR 0009). Runs for both themes via scripts/e2e.mjs,
// at 375 and 1440 (see playwright.config.ts).
// Fails on critical, serious and moderate. Minor is attached as an annotation and logged.
// Automated checks find only part of real issues: keyboard, focus order and screen reader review
// stay manual.

const TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];
const BLOCKING = [ 'critical', 'serious', 'moderate' ];

// Known violations ALBOR cannot fix or mitigate (core/WooCommerce markup). Each entry needs a rule id,
// a precise selector, the reason, and the upstream version it was seen in. A node is ignored only
// when both the rule and the selector match. Keep this list empty unless an exclusion is proven
// upstream AND not fixable from Base CSS/markup.
const KNOWN: { rule: string; selector: string; why: string }[] = [];

type Violation = Awaited<ReturnType<AxeBuilder[ 'analyze' ]>>[ 'violations' ][ number ];

async function scan( page: Page, path: string, ready?: () => Promise<void> ) {
	const res = await page.goto( path );
	expect( res?.status(), `${ path } status` ).toBe( 200 );
	// Woo blocks hydrate after load; scanning before that reports stale markup.
	await page.waitForLoadState( 'networkidle' );
	await ready?.();

	const { violations } = await new AxeBuilder( { page } ).withTags( TAGS ).analyze();
	const remaining = violations
		.map( ( v ) => ( {
			...v,
			nodes: v.nodes.filter(
				( n ) => ! KNOWN.some( ( k ) => k.rule === v.id && n.target.join( ' ' ) === k.selector )
			),
		} ) )
		.filter( ( v ) => v.nodes.length );

	const fmt = ( v: Violation ) =>
		`[${ v.impact }] ${ v.id }: ${ v.help }\n${ v.nodes
			.map( ( n ) => `    ${ n.target.join( ' ' ) }\n      ${ ( n.failureSummary ?? '' ).replace( /\s*\n\s*/g, ' ' ) }` )
			.join( '\n' ) }`;
	const minor = remaining.filter( ( v ) => ! BLOCKING.includes( v.impact ?? '' ) );
	for ( const v of minor ) {
		test.info().annotations.push( { type: `a11y-${ v.impact }`, description: `${ path } ${ fmt( v ) }` } );
	}
	if ( minor.length ) {
		console.log( `a11y non-blocking on ${ path } (${ test.info().project.name }):\n${ minor.map( fmt ).join( '\n' ) }` );
	}
	const blocking = remaining.filter( ( v ) => BLOCKING.includes( v.impact ?? '' ) );
	expect( blocking.map( fmt ), `axe violations on ${ path }` ).toEqual( [] );
}

const PAGES: [ string, string ][] = [
	[ 'homepage', '/' ],
	[ 'shop archive', '/shop/' ],
	[ 'single product', '/product/cotton-tee/' ], // variable product: covers the select and the not-yet-selectable button
	[ 'regular page', '/sample-page/' ],
];

for ( const [ name, path ] of PAGES ) {
	test( `a11y: ${ name }`, async ( { page } ) => {
		await scan( page, path );
	} );
}

test( 'a11y: cart with an item', async ( { page } ) => {
	await page.goto( '/product/linen-overshirt/' );
	await page.getByRole( 'button', { name: 'Add to cart', exact: true } ).click();
	await expect( page.getByRole( 'button', { name: /items in the cart: [1-9]/ } ) ).toBeVisible();
	await scan( page, '/cart/', async () => {
		// The cart block shows a skeleton while the Store API loads; scan the rendered cart, not the skeleton.
		await expect( page.locator( '.wc-block-cart-items__row' ).first() ).toBeVisible();
		await expect( page.locator( '[aria-label^="Loading"]' ) ).toHaveCount( 0 );
	} );
} );
