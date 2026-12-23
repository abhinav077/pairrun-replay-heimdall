import { expect, test } from '@playwright/test';

test('items', async ({ page }) => {
  await test.step('open', async () => {
    await page.goto('/items');
    await expect(page.getByRole('cell', { name: 'Service 40', exact: true })).toBeVisible();
  });
});
