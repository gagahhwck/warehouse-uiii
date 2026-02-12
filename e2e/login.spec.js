import { test, expect } from '@playwright/test';

test('test', async ({ page }) => {
  await page.goto('https://sso.test/login?SAMLRequest=hVPbjtowEH3nK5DfQ0IohbUgUgq9IFGIINuHvlRee9i1lNipZ9Klf1%2FnsoVWW2pFijIz58w548kCRVlUPK3pyRzgew1Ig6E%2F57IwyNvkktXOcCtQIzeiBOQk%2BTH9vOXxKOKVs2SlLdhfsNsogQiOtDUdbLNesv3u%2FXb%2FcbP7BhM1h4dJPFNwgskcQIzvomgaz6ezafPINzMpQdx10C%2Fg0PMsmadlg44NsYaNQRKGfDyK3wZRHIyjPIp5PONx9LWDrr1ZbQS18CeiCnkYItoR%2BURY2Efdy8t6j%2B%2B0Udo83rb20BUh%2F5TnWZDtj3lHkr5YXlmDdQnuCO6HlnB%2F2F66N029KBnUWutORzPMUEhkSUuzaL55a9El%2F4OVQEIJEovwGnXhqfjO69%2BsM1to%2BbONN%2BeDdaWgf9scj8ZtRKvg1JZyKIUuUqUcILLfPGlR2OeVA0GwZORqYMPwj%2B79xoFq988PhuBMw5UtK%2BE0NtcCZyGpt36xf12%2BKvwyHeCU3Nw3yWVT58OZfz1bp5pLBel7504YrKyjfkqvkneqwxuyk8FL%2BvpnSn4B&RelayState=https%3A%2F%2Flogistic-uiii.test%2Flogin');
  await page.getByRole('textbox', { name: 'Username' }).click();
  await page.getByRole('textbox', { name: 'Username' }).fill('gagah.wicaksono');
  await page.getByRole('textbox', { name: 'Password' }).click();
  await page.getByRole('textbox', { name: 'Password' }).fill('27Oct1995!');
  await page.getByRole('button', { name: 'Login' }).click();
  await page.getByText('Welcome Back, Nur Alief Gagah').click();
});