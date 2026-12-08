import { test, expect } from '@playwright/test';

// Local wp-env credentials only (see CLAUDE.md). Never use these anywhere else.
test( 'Site Editor opens and renders the active theme', async ( { page } ) => {
	test.setTimeout( 120_000 );
	test.skip( test.info().project.name !== 'desktop-1440', 'Editor check runs on desktop only.' );

	await page.goto( '/wp-login.php' );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );

	const errors: string[] = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	await page.goto( '/wp-admin/site-editor.php' );

	// The editor canvas iframe renders the theme's front-page template.
	const canvas = page.frameLocator( 'iframe[name="editor-canvas"]' );
	await expect( canvas.locator( '.albor-header' ).first() ).toBeVisible( { timeout: 90_000 } );
	await expect( canvas.locator( 'footer' ).last() ).toBeVisible();
	expect( errors ).toEqual( [] );
} );
