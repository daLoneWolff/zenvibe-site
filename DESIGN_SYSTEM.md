# Vibezen Technology CMS — Redesign Playbook & Design System

This document captures the visual language, engineering lessons (**The Good, The Bad, The Ugly**), and reusable rules established while porting the `laravel-blade` design & feel into `Vibezen-Technology-CMS-v0.2.0` (Homepage + Global Shell). Read this before redesigning any remaining public page.

> **Scope rule:** Public pages only (`resources/views/layouts/public.blade.php`, `resources/views/components/site/*`, `resources/views/pages/*`, `public/assets/*`). **Never modify `/admin` views or `public/cms/*`.**

---

## 1. Design Tokens & Visual Contract

### Palette
| Token | Value | Usage |
| :--- | :--- | :--- |
| `--cobalt` | `#1b48d3` | Primary buttons, links, eyebrows, active tabs, icons |
| `--cobalt-deep` | `#1338a4` | Primary button hover |
| `--ink` | `#0c1934` | Primary text on light surfaces |
| `--navy` | `#0b1d3f` | Dark hero & dark highlight cards (`#glance`) |
| `--midnight` | `#050b16` | Footer background & page overscroll background |
| `--mint` | `#5de8d1` | Accents on dark surfaces, `::selection`, focus rings on dark |
| `--tint` | `#eef3ff` | Alternating soft section bands (`Our Solutions`, `Technologies`, `Testimonials`) |
| `--lavender` | `#e9e6ff` | Subtle showcase accent surface |
| `--white` | `#ffffff` | Default page & card base |

### Typography (Self-Hosted in `public/assets/fonts/`)
- **Body (`--font-sans`):** `Instrument Sans` (`instrument-sans.woff2`)
- **Display (`--font-display`):** `Special Gothic Expanded` (`special-gothic-expanded-one.woff2`) — `h1`, `h2`, process `h3`, brand wordmark
- **Editorial Serif (`--font-serif`):** `Instrument Serif` Italic (`instrument-serif-italic.woff2`) — testimonial blockquotes
- **Brush Accent (`--font-brush`):** `Comforter Brush` (`comforter-brush.ttf`) — homepage hero `vibe` accent
- **Mono (`--font-mono`):** `JetBrains Mono` (`jetbrains-mono.woff2`) — step numbers / technical labels

### Layout & Motion
- **Container:** `width: min(100% - 2 * var(--gutter), 78rem); margin-inline: auto;` with `--gutter: clamp(1.25rem, 4vw, 3.5rem)`
- **Header height:** `--nav-h: 5rem` (inner pages always render with `.vz-header.is-compact` and must reserve top padding `calc(var(--nav-h) + 3.5rem)` on their first hero/intro section)
- **Easing:** `--ease-out-soft: cubic-bezier(0.22, 1, 0.36, 1)`
- **Smooth scroll & cursor:** `public/assets/lenis.min.js` + `public/assets/vibezen-feel.js` (glass bubble cursor with SVG `feDisplacementMap`, gated to `(hover: hover) and (pointer: fine)` and `prefers-reduced-motion: no-preference`).

### Confirmed UI Rules
1. **Buttons:** All primary & section action buttons use the solid cobalt pill style (`background: var(--cobalt); color: #fff; border-radius: 999px; hover: var(--cobalt-deep); active: scale(0.98)`). Do **not** use white-background standalone action buttons on light sections.
2. **Arrows:** Do **not** place decorative arrows (`→`, `↗`, `↓`) on buttons, cards, submenu items, or text links.
3. **Section eyebrows (`.label`):** Always uppercase tracked cobalt (`font-size: 0.82rem; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; color: var(--cobalt)`).
4. **White-on-white card elevation formula:** Any white card sitting on a `#ffffff` section **must** use all three layers so cards stay clearly distinct:
   ```css
   border: 1px solid rgba(12, 25, 52, 0.14);
   background: linear-gradient(180deg, #ffffff 0%, #f8faff 100%);
   box-shadow:
     0 1px 3px rgba(12, 25, 52, 0.07),
     0 10px 24px -6px rgba(12, 25, 52, 0.11),
     0 20px 40px -16px rgba(12, 25, 52, 0.08);
   ```
   On hover: `border-color: rgba(27, 72, 211, 0.35)` + deeper lift shadow.
5. **No nested cards:** Interactive panels inside cards (e.g., `.tryCard .pxPanel`) must be borderless hairline-separated interior blocks (`border-top` / `border-bottom`), never a rounded bordered card inside another card.
6. **Imagery:** Never repeat the same photo twice on a page. Store page-specific verified, watermark-free photos locally under `public/assets/<page>/`. Keep `/assets/kathmandu-team.jpg` exclusive to the Homepage hero.
7. **Theme toggle:** Kept hidden (`hidden aria-hidden="true"`) on public pages; public layout forces `data-theme="light"`.
8. **Brand logo:** Trimmed transparent PNG at `/assets/vibezen-logo.png` (`256×160`), used in header, footer, and favicon.

---

## 2. The Good (Reuse Directly)

- **Zero-build deployment preserved:** Everything runs from `public/assets/vibezen-redesign.css`, `public/assets/vibezen-feel.js`, `public/assets/lenis.min.js`, and `public/assets/fonts/`—zero Vite/Node build required.
- **Global shell is already done:**
  - `resources/views/layouts/public.blade.php` — font preloads, light-mode lock, `vibezen-redesign.css` loaded last, cursor mount, Lenis + feel JS.
  - `resources/views/components/site/header.blade.php` — floating glass pill with synchronized `0.45s var(--ease-out-soft)` transitions across all 6 links & chevrons, hover-open mega-menus (`#mega-services`, `#mega-our-solutions`) and `Company` dropdown (with invisible hover bridge), mobile glass drawer.
  - `resources/views/components/site/footer.blade.php` — midnight `#050b16`, 4 top-aligned columns (`Brand/Contact`, `Services`, `Solutions`, `Company`), full-width animated `"Vibezen"` display wordmark, clean legal bar.
- **Scoped page styling:** Scoping page overrides with a body class (e.g., `body.is-home`, or adding `data-page="..."` / `body.page-<slug>` in `public.blade.php`) lets us redesign one page at a time without breaking unmigrated pages.

---

## 3. The Bad (Pitfalls We Hit & Fixed — Don’t Repeat)

1. **Non-interpolatable CSS gradients in transitions:** Animating `background-color` while `.is-compact` used `background: linear-gradient(...)` caused a harsh snap during header shrink/unshrink. **Fix:** Always use `background-color: rgba(255, 255, 255, 0.86)` + `backdrop-filter` for smooth transitions.
2. **Mismatched link transition timings in the header:** `.text-link` (`0.2s`), `.vz-header` (`0.3s`), and `.header-pill` (`0.45s`) caused `Home / Projects / Blog` to animate differently from `Services / Our Solutions / Company`. **Fix:** Lock all nav items and chevrons to the exact same `0.45s var(--ease-out-soft)` curve.
3. **Doubled padding between adjacent same-color sections:** Two consecutive white sections each carrying `7.5rem` vertical padding created `15rem` (240px) gaps (seen around `#glance` and between FAQ & Blog). **Fix:** Pair bottom/top padding intentionally whenever two adjacent sections share a surface color.
4. **Weak white-on-white shadows:** Negative-spread shadows (`-18px`) with `0.1` borders made cards invisible against `#ffffff`. **Fix:** Use the 3-layer elevation formula in Section 1.
5. **Mobile grid & marquee overflow:** CSS Grid children containing wide marquees or fixed-width inputs can push the mobile viewport horizontally. **Fix:** Always set `body { overflow-x: clip; }`, `min-width: 0` on grid children, and test `375px` and `768px`.
6. **Impeccable anti-slop checks:** Avoid cyan AI gradients, repeating-radial-gradient decorative stripes (`.folioArt:before`), `background-clip: text` gradient text, and nested cards.

---

## 4. The Ugly (CMS Landmines & Hard Rules)

### Landmine A — `Site::copy()` Sequential Text-Node Indexing (`app/Site.php`)
- **How it works:** `Site::copy()` matches every text-only element inside `<main>` matching `<(h[1-6]|p|blockquote|summary|strong|li|b|figcaption|small|span|em)>` and maps saved DB overrides in `pages.content` by **0-based sequential index**.
- **What broke on Homepage:** Deleting `<section class="sector">` shifted every index after `#49`, causing the DB’s `"Solutions by industry"` text to overwrite the `Pause` button!
- **Hard Rules:**
  1. **Never delete, add, or reorder text-bearing tags inside `<main>`** on existing CMS pages.
  2. To visually remove a section or caption, hide it via `hidden aria-hidden="true"` and `display: none !important;` in CSS.
  3. To replace static text so old DB values don't overwrite it, keep the original indexed nodes inside `<div hidden aria-hidden="true">` and render the new text in non-indexed tags (`div`, `i`).
  4. **Always run the `Site::copy()` index diff check** after editing any page’s Blade template:
     ```powershell
     @'
     <?php
     require 'vendor/autoload.php';
     $app = require 'bootstrap/app.php';
     $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
     $path = 'REPLACE_WITH_PAGE_PATH'; // e.g. 'about-us' or 'our-solutions'
     $dist = App\Site::document($path);
     [, $distTexts] = App\Site::copy($dist);
     $page = new App\Models\Page(['path' => $path, 'label' => $path, 'seo' => ['title'=>'','description'=>'','robots'=>'index,follow','canonical'=>'','og_title'=>'','og_description'=>'','image'=>'','keywords'=>'']]);
     $view = 'pages.' . ($path === '' ? 'home' : str_replace('/', '.', $path));
     $blade = view($view, ['page'=>$page,'seo'=>$page->seo,'ogType'=>'website','schema'=>[],'themeCss'=>'','services'=>collect(),'solutions'=>collect(),'projects'=>collect(),'posts'=>collect(),'clients'=>collect(),'reviews'=>collect()])->render();
     [, $bladeTexts] = App\Site::copy($blade);
     echo "DIST:" . count($distTexts) . " BLADE:" . count($bladeTexts) . "\n";
     '@ | php
     ```

### Landmine B — `Catalog.php` Dynamic DOM Selectors (`app/Catalog.php`)
- `Catalog.php` uses PHP 8.4’s HTML5 DOM API to inject/update/delete CMS collection entries across pages.
- **Preserve these hooks whenever restyling:**
  - Services: `#group0..3 .svcList`, `#filters + .grid`, `.specSet`, `.tile[data-cat]`
  - Solutions: `.vzChooser:not(.serviceChoose)`, `.compare .grid`, `.trySet`, `.tryCard`, `.offer`
  - Projects: `.foliogrid`, `.worktabs`, `.selection .grid`, `.case`, `.choice`
  - Blog: `.postgrid`, `.readShelf`, `.railbox .widget`, `.catlink`, `.choice`
  - Clients & Reviews: `.vzClients`, `.logoWall > div` (13 slots; keep any extra trailing element as non-`div`, e.g. `<figure>`), `.vzReviews`, `.vzSlide`, `.vzHead .more`
  - Sitemap: `main .mapindex`

### Landmine C — Legacy Stylesheet Leaks (`style.css`, `motion.css`) & `main.js`
1. **`style.css` hides ALL `<nav>` tags below `1060px`:** Any `<nav>` you add (mobile drawer, footer columns, pagination) MUST explicitly set `display: block !important` or `display: flex !important` in `vibezen-redesign.css`.
2. **`style.css` sets `summary:after { color: #6283bb; font-size: 24px; content: '+'; }`:** Any custom `<details>/<summary>` (dropdowns, FAQs) MUST explicitly reset `content`, `color`, `border`, and positioning on `summary:after`.
3. **`main#content > section` specificity:** Using `#content` (ID selector) beats class-only overrides like `body.is-home .vzAbout`. Always match `#content` specificity when overriding section padding.
4. **`main.js` DOM assumptions:** `main.js` expects `#theme` and `#menu` to exist in the header—keep both rendered as `hidden aria-hidden="true" tabindex="-1"`.

---

## 5. Page-by-Page Rollout Order & Checklist

### Remaining Pages
1. **Services Hub + 10 Service Detail Pages** (`/services/`, `/services/*`) — align existing `svc-page` styles with final tokens, shadows, buttons, and mobile polish.
2. **Our Solutions Hub + 3 Solution Detail Pages** (`/our-solutions/`, `construction-management`, `billing`, `ai`) — flatten nested demo cards, restyle interactive demos & pricing/demo request forms.
3. **Projects Hub + 3 Case Studies** (`/projects/`, `travel`, `craft`, `retail`) — unify filter tabs, cards, and case-study reading layout.
4. **Blog Hub + 4 Article Pages** (`/blog/`, `mobile-enquiry`, `tourism-website`, `online-store`, `billing-workflow`) — clean editorial grid, sidebar search/categories, article typography.
5. **Company Pages:** `about-us`, `our-team`, `our-clients`, `testimonials`, `careers`, `faq`, `contact-us`.
6. **Utility & Dynamic Pages:** `sitemap`, `privacy-policy`, `terms-and-conditions`, and `resources/views/detail.blade.php` (used for newly created CMS entries).

### Per-Page Verification Checklist
- [ ] Zero changes to `/admin` or `public/cms/*`.
- [ ] `Site::copy()` text-node count matches `frontend/dist/<path>/index.html` (`DIFFS: 0`).
- [ ] All `Catalog.php` selectors and interactive JS controls (filters, search, demos, forms) still work.
- [ ] First section clears the fixed compact header (`--nav-h`).
- [ ] All white-on-white cards use the 3-layer elevation formula; zero nested cards.
- [ ] All standalone action buttons are solid cobalt pills; zero decorative arrows.
- [ ] Zero repeated images on the page.
- [ ] Checked at mobile (`375px`), tablet (`768px`), and desktop (`1280px+`) with zero horizontal overflow.
- [ ] `php artisan view:clear` run after Blade edits.
