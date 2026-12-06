import { defineConfig, devices } from '@playwright/test';

export default defineConfig( {
	testDir: 'tests/e2e',
	fullyParallel: true,
	// ponytail: one PHP container serves all workers; raise when the env is faster (e.g. repo inside WSL2).
	workers: 2,
	timeout: 60_000,
	forbidOnly: !! process.env.CI,
	retries: process.env.CI ? 1 : 0,
	reporter: process.env.CI ? [ [ 'list' ], [ 'html', { open: 'never' } ] ] : 'list',
	use: {
		baseURL: process.env.WP_BASE_URL ?? 'http://localhost:8888',
		trace: 'retain-on-failure',
	},
	projects: [
		{ name: 'desktop-1440', use: { ...devices[ 'Desktop Chrome' ], viewport: { width: 1440, height: 900 } } },
		{ name: 'mobile-375', use: { ...devices[ 'Desktop Chrome' ], viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true } },
	],
} );
