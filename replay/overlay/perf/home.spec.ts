import { expect, test } from '@playwright/test';

test('home', async ({ page }) => {
  await test.step('open', async () => {
    await page.goto('/');
    await expect(page.locator('#sortable .title', { hasText: 'Service 40' })).toBeVisible();
  });
});
