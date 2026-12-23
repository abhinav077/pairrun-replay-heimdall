import { expect, test } from '@playwright/test';

test('item', async ({ page }) => {
  await page.goto('/items/207/edit');
  await expect(page.locator('input[name="title"]')).toHaveValue('Service 07');
});
