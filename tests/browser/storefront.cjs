const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright-core');
const assert = require('node:assert/strict');
const { randomUUID } = require('node:crypto');

async function checkWidth(page) {
    const widths = await page.evaluate(() => [document.documentElement.scrollWidth, innerWidth]);
    assert.ok(widths[0] <= widths[1], `Horizontal overflow at ${page.url()}: ${widths}`);
    assert.equal(await page.getByRole('heading', { level: 1 }).count(), 1);
}

async function run(browser, width) {
    const page = await browser.newPage({ viewport: { width, height: 850 }, isMobile: width < 500, hasTouch: width < 500 });
    const base = process.env.JIXPAY_TEST_URL || 'http://127.0.0.1:18742';
    assert.ok(['localhost', '127.0.0.1'].includes(new URL(base).hostname));
    const failures = [];
    page.on('pageerror', error => failures.push(error.message));
    page.on('response', response => { if (response.status() >= 500) failures.push(response.url()); });
    const click = async (role, name) => {
        const target = page.getByRole(role, { name, exact: true }).first();
        const navigation = page.waitForEvent('framenavigated', {
            predicate: frame => frame === page.mainFrame(), timeout: 30000,
        }).catch(error => error);
        await target.click({timeout:15000});
        const frame = await navigation;
        if (frame instanceof Error) throw new Error(name + ' did not navigate from ' + page.url());
        await page.waitForLoadState('domcontentloaded');
        await checkWidth(page);
    };
    await page.goto(base);
    await checkWidth(page);
    for (const path of ['/services','/services/web','/services/software','/services/seo','/services/wordpress','/services/crm','/services/hrms','/policies/delivery','/policies/cookies','/process','/pricing','/contact']) {
        const response = await page.goto(base + path);
        assert.equal(response.status(), 200);
        await checkWidth(page);
    }
    await page.goto(base);
    await page.getByLabel('Currency').selectOption('INR');
    await click('button', 'Apply');
    await click('button', 'Add to cart');
    await click('link', 'Continue shopping');
    await Promise.all([page.waitForNavigation(), page.getByRole('button', {name:'Add to cart'}).nth(1).click()]);
    assert.equal(await page.locator('.cart-row').count(), 2);
    await click('button', 'Remove');
    await click('link', 'Sign in to check out');
    await click('link', 'Create an account');
    const email = randomUUID() + '@example.test';
    const password = randomUUID();
    await page.getByLabel('Name', {exact:true}).fill('Flow Tester');
    await page.getByLabel('Email').fill(email);
    await page.getByLabel('Password', {exact:true}).fill(password);
    await page.getByLabel('Confirm password').fill(password);
    await click('button','Register');
    assert.equal(new URL(page.url()).pathname,'/cart');
    await page.getByLabel('Account type').selectOption('business');
    await page.getByLabel('Billing address').fill('Test address');
    await page.getByLabel('Country (2-letter code)').fill('IN');
    await click('button','Place unpaid order');
    assert.ok(await page.getByRole('alert').isVisible());
    assert.equal(await page.getByLabel('Billing address').inputValue(),'Test address');
    await page.getByLabel('GSTIN', {exact:false}).fill('27ABCDE1234F1Z5');
    await click('button','Place unpaid order');
    assert.match(new URL(page.url()).pathname,/^\/orders\/\d+$/);
    assert.ok((await page.locator('main').innerText()).includes('INR'));
    await click('link','Account');
    await click('button','Sign out');
    await click('button','Add to cart');
    await click('link','Sign in to check out');
    await page.getByLabel('Email').fill(email);
    await page.getByLabel('Password', {exact:true}).fill(password);
    await click('button','Login');
    assert.equal(new URL(page.url()).pathname,'/cart');
    for (const name of ['Contact','Privacy','Terms','Refunds']) await click('link',name);
    assert.deepEqual(failures,[]);
    await page.close();
    console.log(`PASS ${width}px registration, login, catalog, cart, checkout, account and policy navigation`);
}

(async () => {
    const browser = await chromium.launch({ channel: process.env.BROWSER_CHANNEL || 'msedge', headless:true });
    try {
        for (const width of [320,390,768,1440]) await run(browser,width);
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
