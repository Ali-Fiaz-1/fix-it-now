import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

async function enter(page) {
    await page.goto('/');
    await expect(page.locator('#door-loader')).toBeHidden({ timeout: 6000 });
}

test('handle lowers before the hinged door opens, then the page reveals', async ({ page }) => {
    await page.addInitScript(() => {
        window.motionSamples = [];
        const sampler = setInterval(() => {
            const handle = document.querySelector('.entry-handle');
            const door = document.querySelector('.entry-door');
            if (!handle || !door) return;
            const matrix = new DOMMatrix(getComputedStyle(handle).transform);
            const hinge = new DOMMatrix(getComputedStyle(door).transform);
            window.motionSamples.push({ time: performance.now(), lever: Math.atan2(matrix.b, matrix.a) * 180 / Math.PI, hinge: hinge.m13, pageOpacity: Number(getComputedStyle(document.querySelector('.hero-copy')).opacity) });
            if (document.documentElement.classList.contains('entrance-finished')) clearInterval(sampler);
        }, 16);
    });
    await enter(page);
    const samples = await page.evaluate(() => window.motionSamples);
    const lowered = samples.find(s => s.lever < -25);
    const opened = samples.find(s => Math.abs(s.hinge) > .03);
    expect(lowered).toBeTruthy(); expect(opened).toBeTruthy();
    expect(lowered.time).toBeLessThan(opened.time);
    expect(samples.some(s => Math.abs(s.hinge) > .7)).toBeTruthy();
    await expect(page.locator('.hero-copy')).toHaveCSS('opacity', '1');
    await expect(page.locator('main')).not.toHaveAttribute('inert');
});

test('hero stays pinned while the next section covers it', async ({ page }) => {
    await enter(page);
    const before = await page.locator('.hero').boundingBox();
    await page.evaluate(() => window.scrollTo({ top: 600, behavior: 'instant' }));
    const after = await page.locator('.hero').boundingBox();
    const next = await page.locator('.page-sections').boundingBox();
    expect(Math.abs(after.y - before.y)).toBeLessThan(2);
    expect(next.y).toBeLessThan(after.y + after.height);
    expect(await page.evaluate(y => document.elementFromPoint(20, y)?.closest('.page-sections') !== null, next.y + 20)).toBe(true);
});

test('all in-page destinations and contact links work without placeholder routes', async ({ page }) => {
    await enter(page);
    const missing = await page.locator('a[href^="#"]').evaluateAll(links => links.map(a => a.getAttribute('href')).filter(href => !document.getElementById(href.slice(1))));
    expect(missing).toEqual([]);
    await expect(page.locator('.hero-actions a').first()).toHaveAttribute('href', 'tel:+14808580170');
    await expect(page.locator('a[href^="mailto:"]')).toHaveAttribute('href', 'mailto:fixitnowgaragedoors@gmail.com');
    await page.locator('.service-details summary').first().click();
    await expect(page.locator('.service-details').first()).toHaveAttribute('open', '');
    await page.locator('.faq-list summary').first().click();
    await expect(page.locator('.faq-list details').first()).toHaveAttribute('open', '');
});

test('door demo opens and closes with keyboard activation', async ({ page }) => {
    await enter(page);
    const button = page.locator('.door-demo-button');
    await button.focus(); await page.keyboard.press('Enter');
    await expect(button).toHaveAttribute('aria-expanded', 'true');
    await page.waitForTimeout(1500);
    expect(await page.locator('.mini-door').evaluate(el => Math.abs(new DOMMatrix(getComputedStyle(el).transform).m13))).toBeGreaterThan(.8);
    await page.keyboard.press('Enter');
    await expect(button).toHaveAttribute('aria-expanded', 'false');
    await page.waitForTimeout(1400);
    expect(await page.locator('.mini-door').evaluate(el => Math.abs(new DOMMatrix(getComputedStyle(el).transform).m13))).toBeLessThan(.01);
});

test('mobile navigation, Escape, and layouts at 320, 390, 768 and 1024 pixels', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    for (const width of [320, 390, 768, 1024]) {
        await page.setViewportSize({ width, height: 844 });
        await enter(page);
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `Overflow at ${width}px`).toBe(true);
    }
    await page.setViewportSize({ width: 390, height: 844 });
    await page.locator('.menu-toggle').click();
    await expect(page.locator('#main-navigation')).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(page.locator('#main-navigation')).toBeHidden();
    await page.locator('.menu-toggle').click();
    await page.locator('#main-navigation a[href="/contact-us/"]').click();
    await expect(page.locator('#main-navigation')).toBeHidden();
    await expect(page.locator('.mobile-call')).toBeVisible();
});

test('submenus open from their trigger and close on Escape and outside click', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await enter(page);
    const trigger = page.locator('.nav-trigger').first();
    const menu = page.locator('#nav-menu-0');

    await expect(menu).toBeHidden();
    await trigger.click();
    await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    await expect(menu).toBeVisible();

    await page.keyboard.press('Escape');
    await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    await expect(menu).toBeHidden();

    await trigger.click();
    await expect(menu).toBeVisible();
    await page.locator('h1').click();
    await expect(menu).toBeHidden();
});

test('only one submenu is open at a time', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await enter(page);
    await page.locator('.nav-trigger').nth(0).click();
    await expect(page.locator('#nav-menu-0')).toBeVisible();
    await page.locator('.nav-trigger').nth(1).click();
    await expect(page.locator('#nav-menu-0')).toBeHidden();
    await expect(page.locator('#nav-menu-1')).toBeVisible();
});

test('every header and footer navigation link resolves', async ({ page, request }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await enter(page);
    const links = await page.locator('#main-navigation a, .footer-nav a')
        .evaluateAll(anchors => [...new Set(anchors.map(a => a.getAttribute('href')))]);

    expect(links.length).toBeGreaterThanOrEqual(27);
    for (const href of links) {
        expect((await request.get(href)).status(), `${href} should resolve`).toBe(200);
    }
});

test('an interior page renders its own content, breadcrumbs and metadata', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.goto('/services/garage-door-spring-repair/');
    await expect(page.locator('#door-loader')).toBeHidden({ timeout: 6000 });
    await expect(page.locator('h1')).toHaveText('Garage door spring repair in Tempe, AZ');
    await expect(page).toHaveTitle(/Garage Door Spring Repair in Tempe, AZ/);
    await expect(page.locator('.breadcrumbs a[href="/services/"]')).toBeVisible();
    await expect(page.locator('.breadcrumbs [aria-current="page"]')).toHaveText('Spring repair');
    await expect(page.locator('.page-points li')).toHaveCount(4);
});

test('interior pages fit 320, 390, 768 and 1024 pixels without overflow', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    const paths = ['/services/', '/service-areas/', '/mesa-az/', '/contact-us/', '/blogs/', '/commercial-services/welding-service/'];

    for (const width of [320, 390, 768, 1024]) {
        await page.setViewportSize({ width, height: 844 });
        for (const path of paths) {
            await page.goto(path);
            await expect(page.locator('#door-loader')).toBeHidden({ timeout: 6000 });
            expect(
                await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth),
                `Overflow on ${path} at ${width}px`,
            ).toBe(true);
        }
    }
});

/*
 * Structural accessibility on an interior page. Colour contrast is excluded
 * here because the homepage test above already covers it for the shared
 * palette; this test exists to catch landmark, heading and naming regressions.
 */
test('interior pages have no serious structural accessibility violations', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    for (const path of ['/services/', '/mesa-az/', '/contact-us/']) {
        await page.goto(path);
        await expect(page.locator('#door-loader')).toBeHidden({ timeout: 6000 });
        const results = await new AxeBuilder({ page })
            .withTags(['wcag2a', 'wcag2aa', 'wcag21aa'])
            .disableRules(['color-contrast'])
            .analyze();
        expect(results.violations.filter(v => ['critical', 'serious'].includes(v.impact)), `on ${path}`).toEqual([]);
    }
});

test('hub pages link onward to their children', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.goto('/service-areas/');
    await expect(page.locator('#door-loader')).toBeHidden({ timeout: 6000 });
    await expect(page.locator('.index-card')).toHaveCount(10);
    await page.locator('.index-card[href="/mesa-az/"]').click();
    await expect(page.locator('h1')).toHaveText('Garage door service in Mesa, AZ');
});

test('reduced motion skips the entrance and preserves visible content', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await enter(page);
    await expect(page.locator('.hero')).toHaveCSS('position', 'relative');
    await expect(page.locator('.hero-copy')).toHaveCSS('opacity', '1');
    await page.locator('#replay-entrance').click();
    await expect(page.locator('#door-loader')).toBeHidden();
});

test('page stays usable without JavaScript', async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await page.goto('http://127.0.0.1:8000');
    await expect(page.locator('#door-loader')).toBeHidden();
    await expect(page.locator('h1')).toBeVisible();
    await page.locator('.service-details summary').first().click();
    await expect(page.locator('.service-details').first()).toHaveAttribute('open', '');
    await context.close();
});

test('no browser errors, broken local assets, or serious accessibility violations', async ({ page }) => {
    const errors = []; const broken = [];
    page.on('pageerror', error => errors.push(error.message));
    page.on('response', response => { if (response.status() >= 400 && response.url().startsWith('http://127.0.0.1')) broken.push(response.url()); });
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await enter(page);
    const results = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa']).analyze();
    expect(errors).toEqual([]); expect(broken).toEqual([]);
    expect(results.violations.filter(v => ['critical', 'serious'].includes(v.impact))).toEqual([]);
});
