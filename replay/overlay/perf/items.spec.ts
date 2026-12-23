import { expect, test } from '@playwright/test';

test('items', async ({ page }) => {
  await page.goto('/items');
  await expect(page.getByRole('cell', { name: 'Service 40', exact: true })).toBeVisible();
});
