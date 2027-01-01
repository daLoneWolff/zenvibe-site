# Vibezen Technology CMS v0.4.0

## Existing v0.3.0 on Windows

The update targets the supplied v0.3.0 source, including the existing chatbot routes. It does not fetch or push Git commits. Use your team's existing main checkout. Make a separate folder backup including .env and storage/app/media. Export the active database in phpMyAdmin and verify that the SQL file was saved. A Git branch does not back up MySQL or ignored files.

Stop the development server. Confirm the correct database in .env. Your last error showed zentech. Keep your existing APP_KEY. Use a database copy for the first trial. If previous work is uncommitted, inspect it and commit only the intended source files before the following steps. Never commit .env, private documents or database exports containing user data.

Extract the update ZIP into C:\Projects so that the patch is directly under Vibezen-Update-v0.4.0. Run PowerShell lines one at a time. Stop on any error. If git status shows changes, resolve those first.

    Set-Location C:\Projects\zenvibe-site
    $env:Path = "C:\Cphp84;" + $env:Path
    git status --short --branch
    git branch backup-main-before-v040
    $patch = 'C:\Projects\Vibezen-Update-v0.4.0\Vibezen-v0.4.0.patch'
    git apply --check $patch

Only after the check succeeds, continue. If it fails, compare the named files against changed-files in your editor. Do not overwrite your teammate's work. Use either the patch or a manual comparison, never both.

    git apply $patch
    php artisan config:clear
    php artisan view:clear
    php artisan migrate:status

Review pending migrations. The expected ones are 000006_studio and, if v0.3 was applied without migrating, 000004_media and 000005_review_totals. If your database is missing other application tables or shows unexpected pending work, check the database name first. The snapshot database/vibezen.sql is for a new empty database only. Do not import it over zentech. Do not use migrate:fresh, refresh, rollback or db:seed on this installation.

    php artisan migrate
    php artisan migrate:status
    php artisan serve

Check http://127.0.0.1:8000/admin, /request-demo/, /our-team/, /careers/, your chatbot and the existing content. Use a signed-out private window for local traffic tests. Try /?utm_source=preview and visit a second page. Check Visitor reports. Test a demo form and look for it in Demo requests. Existing logins continue to work. Stop the server with Ctrl+C.

For a new install use the complete package and its README instead. No new Composer or Node dependencies are required for this upgrade.

## Admin map

- Homepage hero controls the background, opening, handwritten word, rotating headlines and two calls to action. Keep each headline short for mobile. The partner strip uses Clients. Review all sample logos, pricing and reviews before launch.
- Brand & fonts includes header, footer, large footer artwork, favicon, admin and chatbot logo overrides. Media Library handles original image placements and uploads. Uploaded dates use Nepal time. Indexed dates represent the original file import, not the date the photograph was taken. Uploaded assets are public. The extra mailbox is vibezentechnnlogy@gmail.com as supplied. Verify it before publishing.
- Team, Careers and Social links support ordering, editing and deletion. Team profiles take one Name | https://example.org per line. For custom social networks choose an icon from Media Library. The floating WhatsApp link follows the WhatsApp social entry. The phone line uses the phone field.
- Open a service, solution, project or blog entry and choose Page studio. Other pages are accessible through SEO checker then Edit visible content. Expand a section, save it, then edit the next section. These edits override the shared content on this page. Related links accept a label and URL separated by | on each line. Incoming links show other pages using this tool and a relative path. Publishing a link on an independent website requires that site's owner.
- Additional sections can include images, alternative text, paragraphs and links. Add one per save, order or remove them. Reset page overrides also removes additional sections and related links. Back up before resetting. Original design, JS calculators, scripted preview data and template structure stay in source. Review positional overrides after major layout or content-order changes.
- SEO & Google sets shared keywords. SEO checker manages per-page metadata, canonical URL, social preview and indexing. Check your production domain and public/robots.txt before launch. Admin responses have noindex directives and dashboard pages require login. No search ranking or removal date is guaranteed.
- The demo form saves to the database. No automated email delivery is provided.

## Reports and Google configuration

Visitor reports count public GET page views and estimate visitors by session. Referrers can be hidden and campaign tags are user supplied. Known bots and logged-in administrators are excluded. Reports use a random session ID, date, page path, device class, campaign source or referrer host and optional country. No raw IP is written to the traffic table. Cleanup runs periodically on traffic and targets records older than 90 days. Other server logs or database sessions may contain separate identifiers. To disable built-in reporting set VISITOR_REPORTS=false in .env.

Leave COUNTRY_PROXY_IP empty unless you have a trusted reverse proxy that overwrites X-Country-Code with a two-letter country code and prevents direct client spoofing. Set the exact proxy IP only in that configuration. Otherwise local countries display Unknown. Google reports can show aggregate countries separately.

For optional Google reports, enable the Analytics Data API and Search Console API in your own Google Cloud project. Grant your service account read access to the relevant properties. Place its private JSON file outside the repository and web root, with restricted filesystem access. In .env set GOOGLE_SERVICE_ACCOUNT_FILE=C:/Private/vibezen-reports.json using your actual path. Never upload this file to Media Library. Run php artisan config:clear and restart the server. Configure the numeric GA4 property ID and/or exact Search Console property in SEO & Google. Use sc-domain:vibezentechnology.com or your verified URL prefix with its trailing slash. Only enter the content value of the Google verification meta tag. Reports show the top 25 results over the last 28 completed days with 15-minute caching.

A G- measurement ID enables Google tracking on public pages. Leave it blank when another tag is installed or until your privacy and consent setup is ready. External fonts may load from Google Fonts. Review privacy disclosures before launch. Google credentials, consent tooling and live property data are not included.

## Review and rollback

Review git status and git diff, including any changes to shared routes. Stage only reviewed project files. Coordinate with your teammate before pushing to main. If restoring after database changes, stop the server and restore matching code, uploads and the database backup together. A database rollback may erase records created after the backup.
