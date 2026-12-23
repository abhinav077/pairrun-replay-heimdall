import { expect, test } from '@playwright/test';

test('item', async ({ page }) => {
  await test.step('open', async () => {
    await page.goto('/items/207/edit');
    await expect(page.locator('input[name="title"]')).toHaveValue('Service 07');
  });
});
