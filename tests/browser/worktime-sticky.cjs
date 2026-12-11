const assert = require("node:assert/strict");
const { chromium } = require("playwright-core");

async function main() {
    const compiledCss = process.env.FIXIE_BROWSER_CSS;
    assert.ok(compiledCss, "FIXIE_BROWSER_CSS must point to the compiled SCSS bundle");
    const browser = await chromium.launch({
        executablePath: process.env.CHROMIUM_BIN || "/usr/bin/chromium",
    });

    try {
        const page = await browser.newPage({ viewport: { width: 1150, height: 640 } });
        await page.route(/\/assets\/css\/style(?:\.min)?\.css(?:\?|$)/, route =>
            route.fulfill({ path: compiledCss }));
        const vendor = {
            "/assets/vendor/bs5.3/css/bootstrap.min.css": "bootstrap/dist/css/bootstrap.min.css",
            "/assets/vendor/bs5.3/js/bootstrap.bundle.min.js": "bootstrap/dist/js/bootstrap.bundle.min.js",
            "/assets/vendor/flatpickr/flatpickr.4.6.13.min.css": "flatpickr/dist/flatpickr.min.css",
            "/assets/vendor/flatpickr/flatpickr.4.6.13.min.js": "flatpickr/dist/flatpickr.min.js",
            "/assets/vendor/flatpickr/l10n/ja.js": "flatpickr/dist/l10n/ja.js",
        };
        // Deployment supplies these assets separately. This fixture uses pinned npm versions.
        await page.route("**/assets/vendor/**", route => {
            const path = vendor[new URL(route.request().url()).pathname];
            return path ? route.fulfill({ path: require.resolve(path) }) : route.continue();
        });
        const errors = [];
        page.on("pageerror", error => errors.push(error.message));
        const open = async (rows, months) => {
            await page.goto(`http://localhost:8312/worktime-fixture?rows=${rows}&months=${months}`);
            assert.equal(await page.locator(".result-list tbody tr").count(), rows);
        };
        const measure = async (x, y) => {
            await page.evaluate(({ x, y }) => window.scrollTo(x, y), { x, y });
            return page.evaluate(async () => {
                await new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));
                const rect = selector => document.querySelector(selector).getBoundingClientRect();
                const head = rect(".result-list thead");
                const month = rect(".result-list thead .cell-month");
                const detail = rect(".result-list thead .cell-worktime");
                const body = rect(".result-list tbody .cell-worktime");
                return {
                    top: head.top,
                    titleBottom: rect("#page-title-block").bottom,
                    headerBottom: rect("#header").bottom,
                    rowGap: Math.abs(month.bottom - detail.top),
                    columnGap: Math.max(Math.abs(month.left - body.left), Math.abs(detail.width - body.width)),
                    scrollX: window.scrollX,
                    bottom: head.bottom,
                    lastRowBottom: rect(".result-list tbody tr:last-child").bottom,
                };
            });
        };

        await open(45, 3);
        for (const y of [330, 600]) {
            const geometry = await measure(0, y);
            assert.ok(Math.abs(geometry.top - geometry.titleBottom) < 2, JSON.stringify(geometry));
            assert.ok(geometry.top >= geometry.headerBottom - 1 && geometry.rowGap <= 2 && geometry.columnGap < 2);
        }
        const monthHeadings = page.locator(".result-list thead .cell-month");
        assert.equal(await monthHeadings.count(), 3);
        for (const monthHeading of await monthHeadings.all()) {
            const divider = await monthHeading.evaluate(cell => getComputedStyle(cell).boxShadow);
            assert.match(divider, /rgba\(0, 0, 0, 0\.3\) 0px -2px 0px 0px inset/);
        }
        const detailHeading = page.locator(".result-list thead .cell-worktime").first();
        assert.equal(await detailHeading.evaluate(cell => getComputedStyle(cell).borderTopColor), "rgba(0, 0, 0, 0)");
        const end = await measure(0, 10000);
        assert.ok(end.lastRowBottom > end.bottom, JSON.stringify(end));
        assert.match(await page.locator(".result-list tbody .over").first().getAttribute("href"), /worktime\/daily\/2027\/01\/1$/);
        console.log("TEST-005: two sticky rows and final body row verified");

        await page.setViewportSize({ width: 690, height: 640 });
        await open(45, 12);
        const narrow = await measure(260, 430);
        assert.ok(narrow.scrollX > 0 && narrow.columnGap < 2 && narrow.rowGap <= 2, JSON.stringify(narrow));
        assert.ok(Math.abs(narrow.top - narrow.titleBottom) < 2, JSON.stringify(narrow));
        await page.evaluate(() => { document.body.style.zoom = "1.25"; });
        const zoomed = await measure(250, 480);
        assert.ok(zoomed.columnGap < 2 && Math.abs(zoomed.top - zoomed.titleBottom) < 2, JSON.stringify(zoomed));
        await open(1, 3);
        assert.equal(await page.locator(".result-list thead tr").count(), 2);
        await open(0, 3);
        assert.equal(await page.locator(".no-result").count(), 1);
        assert.deepEqual(errors, []);
        console.log("TEST-006: horizontal alignment, zoom, zero/one row and warning links verified");
    } finally {
        await browser.close();
    }
}

main().catch(error => {
    console.error(error);
    process.exitCode = 1;
});
