# Fix It Now Garage Doors

A Laravel 12 site with Blade components, Vite, GSAP, locally bundled fonts, and a responsive architectural design. All 28 pages from the workbook's URL structure are routed: the homepage, two hubs, eleven service pages, ten location pages, and About, Contact, Blog, and FAQ. Source spreadsheets and the original text document remain untouched in the parent directory.

## Local preview

From this directory:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Open http://127.0.0.1:8000. Built assets are already present. No database is needed for the homepage; local sessions and cache use files.

For source asset changes:

```powershell
npm install
npm run build
```

Or run `npm run dev` alongside the Laravel server for live asset updates.

For a fresh checkout, install Composer dependencies, copy `.env.example` to `.env`, generate the app key, and set `SESSION_DRIVER=file`, `CACHE_STORE=file`, and `QUEUE_CONNECTION=sync`. This machine's PHP ZIP extension is available but disabled by default. A per-command installation is possible with:

```powershell
php -d extension=zip C:\Users\itsal\.config\herd-lite\bin\composer.phar install
php artisan key:generate
```

On other machines, use a normal PHP 8.2+ and Composer installation with the standard Laravel extensions.

## Structure

- `routes/web.php`: the homepage route plus one route per page in the site map.
- `config/business.php`: verified contacts, services, FAQs, service areas, the navigation tree, and every interior page's copy and metadata.
- `app/Support/SiteMap.php`: expands location pages, resolves navigation labels and breadcrumbs.
- `resources/views/layouts/app.blade.php`: shared document, dropdown navigation, entrance, footer sitemap, and structured data.
- `resources/views/home.blade.php`: homepage sections.
- `resources/views/page.blade.php`: every interior page, driven by the config entry for its path.
- `resources/views/components/`: reusable brand and garage-door icon.
- `resources/js/motion/doors.js`: reusable entrance, scroll reveals, warehouse shutters, and interactive hinged door.
- `resources/css/app.css`: responsive visual system and reduced-motion behavior.
- `public/images/garage-architecture.webp`: optimized illustrative hero asset.

## Motion behavior

The initial full-screen entrance lowers the metallic lever, swings the paneled door from its left hinge, and reveals the homepage with a gentle scale/translate entrance. It completes in approximately 2.7 seconds. Escape and the visible Skip intro control dismiss it. A five-second fallback prevents a stalled entrance. The footer can replay it.

On desktop, the hero is CSS-sticky and the following opaque section naturally scrolls over it. Mobile uses normal document flow to keep the tall hero readable. Service icons lift on hover or focus, warehouse shutters lift once on entering view, and the About section includes a keyboard-operable hinged door. Reduced-motion users skip the entrance and scroll reveals, with immediate interactive door state changes. No autoplay video or WebGL payload is needed.

## Verification

```powershell
php artisan test
php artisan view:cache
npm run build
npx playwright test
```

The browser suite uses installed Microsoft Edge by default. Set `PLAYWRIGHT_CHANNEL=chrome` to use Chrome. It verifies entrance order, sticky overlap, navigation, service disclosures, the keyboard door demo, responsive overflow, reduced motion, no-JavaScript content, missing assets, runtime errors, and serious WCAG A/AA accessibility findings.

## Navigation

The header carries three dropdown menus (Services, Commercial, Service areas) and four direct links (About, Blog, FAQs, Contact). A menu opens only from its trigger button; Escape, an outside click, or opening another menu closes it. Without JavaScript the triggers are hidden and every submenu is laid out inline, so all 28 pages stay reachable. The footer repeats the full sitemap as plain links on every page.

## Scope and content

Call, email, Google listing, and directions links are live links. Service and FAQ details expand in place. There is no simulated booking form or invented submission success. The architecture image is AI-generated inspiration, explicitly captioned, not a customer installation. `/blogs/` states that no posts are published rather than showing placeholder articles. See `CONTENT-SOURCES.md` for provenance and for the workbook URL defects reconciled here.

Redirects from the existing live URLs to these canonical paths are not yet defined. Nothing has been publicly deployed.
