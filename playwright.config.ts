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
	// 375 and 1440 run everything. 768 and 1024 run only the smoke checks: layout breakpoints are
	// what changes there, and repeating axe/editor runs would double the slow Windows runtime.
	projects: [
		{ name: 'desktop-1440', use: { ...devices[ 'Desktop Chrome' ], viewport: { width: 1440, height: 900 } } },
		{ name: 'mobile-375', use: { ...devices[ 'Desktop Chrome' ], viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true } },
		{ name: 'tablet-768', testMatch: /smoke\.spec\.ts/, use: { ...devices[ 'Desktop Chrome' ], viewport: { width: 768, height: 1024 }, hasTouch: true } },
		{ name: 'laptop-1024', testMatch: /smoke\.spec\.ts/, use: { ...devices[ 'Desktop Chrome' ], viewport: { width: 1024, height: 768 } } },
	],
} );
