import { test, expect, type Page } from '@playwright/test';

// Requires `npm run demo:init`. Run via `npm run test:e2e` (scripts/e2e.mjs), which runs this suite
// against ALBOR Base and against the client starter child theme. Untagged tests must pass on both.
// PHP errors are checked by scripts/e2e.mjs from logs/debug.log (WP_DEBUG_DISPLAY is off).

function trackErrors( page: Page ) {
	const errors: string[] = [];
	page.on( 'console', ( m ) => m.type() === 'error' && errors.push( m.text() ) );
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	return errors;
}


test( 'homepage renders the storefront shell', async ( { page } ) => {
	const errors = trackErrors( page );
	const res = await page.goto( '/' );
	expect( res?.status() ).toBe( 200 );

	await expect( page.locator( 'link#albor-css' ) ).toHaveCount( 1 );
	await expect( page.locator( 'header' ).first() ).toBeVisible();
	await expect( page.locator( 'main' ) ).toBeVisible();
	await expect( page.locator( 'footer' ).last() ).toBeVisible();
	await expect( page.getByRole( 'heading', { level: 1 } ) ).toBeVisible();
	await expect( page.locator( '.wc-block-mini-cart' ) ).toHaveCount( 1 );
	await expect( page.locator( '.wp-block-woocommerce-customer-account' ) ).toHaveCount( 1 );
	// Header must not overflow the viewport (375px regression).
	expect( await page.evaluate( () => document.documentElement.scrollWidth <= window.innerWidth ) ).toBe( true );
	// Phase 1 shell: announcement bar (Base pattern, reused by the child) and category list.
	await expect( page.locator( '.albor-announcement' ) ).toHaveCount( 1 );
	await expect( page.getByRole( 'heading', { name: 'Shop by category' } ) ).toBeVisible();
	// Site title stays on one line at every viewport (375px wrap regression). Inline links get one rect per line.
	const titleLines = await page.locator( 'header .wp-block-site-title a' ).first().evaluate( ( el ) => el.getClientRects().length );
	expect( titleLines ).toBe( 1 );
	// Featured products from the demo store.
	await expect( page.locator( 'main .wc-block-product' ).first() ).toBeVisible();
	expect( errors ).toEqual( [] );
} );

test( 'dropdown navigation works with the keyboard', async ( { page } ) => {
	test.skip( ( page.viewportSize()?.width ?? 0 ) < 600, 'Below 600px the menu lives in the overlay (covered below).' );
	await page.goto( '/' );
	const nav = page.getByRole( 'navigation', { name: 'Main' } );
	const toggle = nav.getByRole( 'button', { name: 'Collections submenu' } );
	const first = nav.getByRole( 'link', { name: 'Apparel' } );

	await toggle.focus();
	await page.keyboard.press( 'Enter' );
	await expect( toggle ).toHaveAttribute( 'aria-expanded', 'true' );
	await expect( first ).toBeVisible();

	await page.keyboard.press( 'Tab' );
	await expect( first ).toBeFocused();
	await page.keyboard.press( 'Escape' );
	await expect( toggle ).toHaveAttribute( 'aria-expanded', 'false' );
	await expect( toggle ).toBeFocused();
} );

test( 'mobile menu overlay follows the theme palette', async ( { page } ) => {
	test.skip( ( page.viewportSize()?.width ?? 0 ) >= 600, 'Overlay menu is used below 600px only.' );
	await page.goto( '/' );
	await page.getByRole( 'button', { name: 'Open menu' } ).first().click();
	const overlay = page.locator( '.wp-block-navigation__responsive-container.is-menu-open' ).first();
	await expect( overlay ).toBeVisible();
	await expect( overlay.getByRole( 'link', { name: 'Apparel' } ) ).toBeVisible();
	const colours = await overlay.evaluate( ( el ) => {
		const probe = ( v: string ) => {
			const d = document.createElement( 'div' );
			d.style.color = `var(${ v })`;
			document.body.append( d );
			const c = getComputedStyle( d ).color;
			d.remove();
			return c;
		};
		const cs = getComputedStyle( el );
		return { bg: cs.backgroundColor, fg: cs.color, base: probe( '--wp--preset--color--base' ), contrast: probe( '--wp--preset--color--contrast' ) };
	} );
	expect( colours.bg ).toBe( colours.base );
	expect( colours.fg ).toBe( colours.contrast );
} );

test( 'shop lists demo products and leads to a product page', async ( { page } ) => {
	const errors = trackErrors( page );
	await page.goto( '/shop/' );
	await expect( page.getByRole( 'link', { name: 'Wool Scarf' } ).first() ).toBeVisible();
	await expect( page.getByRole( 'link', { name: 'Cotton Tee' } ).first() ).toBeVisible();

	await page.getByRole( 'link', { name: 'Linen Overshirt' } ).first().click();
	await expect( page.getByRole( 'heading', { level: 1, name: 'Linen Overshirt' } ) ).toBeVisible();
	await expect( page.getByRole( 'button', { name: 'Add to cart', exact: true } ) ).toBeVisible();
	expect( errors ).toEqual( [] );
} );

test( 'variable, sale and out-of-stock products render correctly', async ( { page } ) => {
	await page.goto( '/product/cotton-tee/' );
	await expect( page.locator( 'select[name="attribute_pa_size"]' ) ).toBeVisible();

	await page.goto( '/product/wool-scarf/' );
	await expect( page.locator( 'del' ).first() ).toBeVisible(); // regular price struck through

	await page.goto( '/product/leather-card-holder/' );
	await expect( page.getByText( /out of stock/i ).first() ).toBeVisible();
	await expect( page.getByRole( 'button', { name: 'Add to cart', exact: true } ) ).toHaveCount( 0 );
} );

test( 'product category archive renders', async ( { page } ) => {
	const res = await page.goto( '/product-category/accessories/' );
	expect( res?.status() ).toBe( 200 );
	await expect( page.getByRole( 'link', { name: 'Wool Scarf' } ).first() ).toBeVisible();
} );

test( 'base theme homepage uses ALBOR Base patterns @base', async ( { page } ) => {
	await page.goto( '/' );
	await expect( page.getByRole( 'link', { name: 'Shop all' } ) ).toBeVisible();
	await expect( page.locator( 'link#albor-client-starter-css' ) ).toHaveCount( 0 );
	// Base bundles Instrument Sans locally.
	expect( await page.evaluate( () => [ ...document.fonts ].some( ( f ) => f.family.includes( 'Instrument Sans' ) ) ) ).toBe( true );
} );

test( 'child theme overrides tokens, header, homepage and CSS without breaking the parent @child', async ( { page } ) => {
	await page.goto( '/' );
	// Child stylesheet loads after the parent's.
	const order = await page.evaluate( () => [ ...document.querySelectorAll( 'link[rel=stylesheet]' ) ].map( ( l ) => l.id ) );
	expect( order.indexOf( 'albor-css' ) ).toBeGreaterThan( -1 );
	expect( order.indexOf( 'albor-client-starter-css' ) ).toBeGreaterThan( order.indexOf( 'albor-css' ) );
	// Child theme.json tokens win over the parent's.
	const tokens = await page.evaluate( () => {
		const cs = getComputedStyle( document.body );
		return { base: cs.getPropertyValue( '--wp--preset--color--base' ).trim().toLowerCase(), accent: cs.getPropertyValue( '--wp--preset--color--accent' ).trim() };
	} );
	expect( tokens.base ).toBe( '#14120f' );
	expect( tokens.accent.toLowerCase() ).toBe( '#c8a96a' );
	const h1Font = await page.locator( 'h1' ).first().evaluate( ( el ) => getComputedStyle( el ).fontFamily );
	expect( h1Font ).toContain( 'Didot' );
	// Child homepage template + client pattern, parent pattern still reused.
	await expect( page.getByRole( 'link', { name: 'Discover the collection' } ) ).toBeVisible();
	await expect( page.getByRole( 'link', { name: 'Shop all' } ) ).toHaveCount( 0 );
	await expect( page.getByRole( 'heading', { name: 'Featured products' } ) ).toBeVisible();
	// Redefining fontFamilies drops the parent's bundled font (contract: Fonts).
	expect( await page.evaluate( () => [ ...document.fonts ].some( ( f ) => f.family.includes( 'Instrument Sans' ) ) ) ).toBe( false );
	// Sticky block style on the child's header group pins the header template part.
	expect( await page.locator( 'header.wp-block-template-part' ).first().evaluate( ( el ) => getComputedStyle( el ).position ) ).toBe( 'sticky' );
	// Child CSS overrides a Base contract class.
	expect( await page.locator( '.albor-announcement' ).evaluate( ( el ) => getComputedStyle( el ).textTransform ) ).toBe( 'uppercase' );
} );
