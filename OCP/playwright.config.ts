import { defineConfig, devices } from '@playwright/test';

/**
 * Tests run against the static export in ./out (build first:
 *   NEXT_PUBLIC_FORM_ENDPOINT=http://localhost:8787/ NEXT_PUBLIC_GTM_ID= npm run build
 * ), served the way Hostinger serves it, plus the contact-form worker running locally.
 * Set BASE_URL (e.g. https://staging.occamscapital.com) to run the same checks against a deployment;
 * no local servers are started then, and the test that needs the local form outbox is skipped.
 */
const BASE_URL = process.env.BASE_URL;
export default defineConfig({
  testDir: './tests',
  testMatch: /.*\.spec\.ts/,
  timeout: 120_000,
  fullyParallel: true,
  workers: 4,
  reporter: [['list'], ['html', { open: 'never', outputFolder: 'playwright-report' }]],
  use: { baseURL: BASE_URL || 'http://localhost:4173', trace: 'retain-on-failure' },
  projects: [
    { name: 'desktop', use: { ...devices['Desktop Chrome'], viewport: { width: 1440, height: 900 } } },
    { name: 'mobile', use: { ...devices['Pixel 7'], viewport: { width: 390, height: 844 } } },
  ],
  webServer: BASE_URL
    ? undefined
    : [
        { command: 'node scripts/serve-out.mjs 4173', url: 'http://localhost:4173/', reuseExistingServer: true },
        { command: 'node scripts/local-form-service.mjs 8787', url: 'http://localhost:8787/__outbox', reuseExistingServer: true },
      ],
});
