# Vibezen Technology CMS v0.8.0

The ZIP contains the Laravel app and its locked PHP dependencies. Extract Vibezen-Release beside your checkout. Your existing project and its database are separate from this package. No Git history, private uploads, login, API key, .env or SQL dump is bundled. The PHP updater works against the supplied zenvibe-site v0.6 source snapshot. Read section A for your existing branch. Section B is exclusively for a new empty database.

## Requirements

Use PHP 8.4.1 or later in the 8.4 series for both CLI and the web server. Enable PDO MySQL, DOM, XML, mbstring, fileinfo, OpenSSL, cURL, intl, zip, tokenizer and session. Use MySQL with utf8mb4, a separate database user, InnoDB and backups. Use Composer 2 on the development machine. Run composer check-platform-reqs where supported. Node.js, npm, Vite, Python and a persistent queue worker are unnecessary. Serve the app at the domain root. Include frontend/dist in the deployment because the CMS reads those original templates.

## A. Update the existing branch in PowerShell

1. Export the complete current database with phpMyAdmin including structure and data. Verify a restore in a separate staging database such as vibezen_staging. Back up all code, .env, storage/app, existing media, any custom public uploads and private documents outside the web root. Keep APP_KEY unchanged. Use the correct branch, synchronize your team's work, and commit or stash local changes before continuing. Check that no credentials, database dumps or uploads are tracked.
2. Extract the ZIP into C:\Projects so C:\Projects\Vibezen-Release\UPDATE-BRANCH.php exists. Keep C:\Projects\zenvibe-site as the existing checkout. The two directories must be separate.
3. Open PowerShell in your existing checkout and inspect the branch.

~~~powershell
Set-Location C:\Projects\zenvibe-site
$env:Path = "C:\Cphp84;" + $env:Path
php -v
git branch --show-current
git status --short
php C:\Projects\Vibezen-Release\UPDATE-BRANCH.php --check
~~~

4. Continue only after a clean preflight. On a conflict the updater lists paths and stops before copying. Compare each conflicting file with your branch and merge manually in a separate working copy. Do not force an overwrite. The check covers release changes only. Review unrelated teammate changes for compatibility. If a disk or permission error interrupts copying, inspect git status and rerun the check once the problem is fixed.

~~~powershell
php C:\Projects\Vibezen-Release\UPDATE-BRANCH.php --apply
git status --short
git diff --stat
composer install --no-dev --optimize-autoloader
composer check-platform-reqs
~~~

5. The updater only applies changed source and empty-directory placeholders. It does not touch .env, passwords, vendor, existing uploads or the database. Keep your APP_KEY. Add missing settings from .env.example individually. Point the local checkout to the restored staging copy before running migrations. Use APP_ENV=local, APP_URL=http://127.0.0.1:8000, APP_DEBUG=false and SESSION_SECURE_COOKIE=false only for local HTTP. Empty MAIL_HOST and API credentials for tests on copied data. Use the MySQL account and database name of the copy. Never publish the staging environment.

~~~powershell
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate:status
php artisan migrate
php artisan serve
~~~

6. On a v0.6 database expect five additional migrations numbered 000008 to 000012. If the earlier tables exist but their migrations show Pending, stop and check the migration history. Do not import the old SQL file, reseed an existing site, reset the application key or run migrate:fresh, refresh or a blanket rollback. Existing legacy projects become Live and legacy users become administrators because the previous CMS used one admin role. Review users, project visibility, branding and menu order before launch. New project expiry dates hide projects from the start of that date in Kathmandu time.
7. Visit http://127.0.0.1:8000 and /admin/login with the existing administrator. Check previous records and uploads, then complete section D. After successful testing review tracked and new files, stage only intended paths, run git diff --cached --stat and inspect the diff before committing to your own branch. Keep vendor out of Git. Run composer install from composer.lock on each fresh checkout. Do not commit .env, database exports, CVs, logs, private keys or uploads. If an earlier branch already tracks secrets, remove them from tracking and rotate them.

## B. Fresh installation with an EMPTY database only

Create an empty MySQL database in phpMyAdmin, for example vibezen_local. Give a dedicated user access to that database. In the new, extracted Vibezen-Release directory run the following once.

~~~powershell
Copy-Item .env.local.example .env
~~~

Set DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in that local .env. Check the database is empty. The ZIP includes vendor. On a Git checkout run composer install --no-dev --optimize-autoloader first.

~~~powershell
php artisan key:generate
php artisan migrate --seed
php artisan vibezen:admin vibezentechnology@gmail.com
php artisan serve
~~~

Choose a unique password when prompted. No default credentials are set. The seed imports design examples including sample projects, testimonials and clients. Replace or remove examples and confirm phone numbers, social profiles, map pin, pricing and legal copy before the site is public.

## C. Production configuration

- Keep the app outside the web root. Set the domain document root to Vibezen-Release/public or your deployed project's public directory. Keep public/.htaccess and Apache rewrite support. Do not put the entire Laravel root under public_html. If your host cannot isolate public/, have the hosting provider configure the document root before proceeding.
- Require HTTPS, APP_ENV=production, APP_DEBUG=false, APP_URL=https://vibezentechnology.com, SESSION_SECURE_COOKIE=true, and a private persistent .env. Keep storage/app persistent across releases. Permit server writes to storage and bootstrap/cache only where needed. Avoid world-writable permissions. Keep private files out of public storage links. Allow PHP uploads of at least 5 MB and a larger post_max_size for attachments and multiple files.
- Mail uses authenticated SMTP. Set MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD and a verified MAIL_FROM_ADDRESS. Use MAIL_SCHEME=smtps with port 465 or smtp with port 587 and STARTTLS as supported by your provider. VZ_COMPANY_INBOX defaults to vibezentechnology@gmail.com. Test delivery to both mailboxes. A submission remains in the database if SMTP fails. Inspect Admin → Form email and retry failed entries after correcting SMTP. The CV stays private and is accessed through the admin panel.
- Revoke any shared Gemini key. Use a fresh restricted key only in GEMINI_API_KEY on the server. Confirm your account supports the configured generation and embedding model IDs, then run php artisan chatbot:index and test a question. Only index content you are authorized to send to the provider. Review chat logs and training documents from admin. Handling of analytics, job data and chat logs should match your published privacy notice and retention procedures.
- For Google reports, use an absolute path outside public/ in GOOGLE_SERVICE_ACCOUNT_FILE. Grant the service account read access to your GA4 property and Search Console site. Enable Analytics Data and Search Console APIs. Complete Admin → SEO & Google with the corresponding numeric GA4 property ID, measurement ID and exact Search Console property. Search terms are aggregate reports. They cannot identify the search query of each visitor. Local reports use a country header only when a trusted proxy at COUNTRY_PROXY_IP overwrites X-Country-Code. Set VISITOR_REPORTS=false to disable local traffic logging.
- After staging approval take another verified backup. Put the existing site into maintenance mode with php artisan down before changing live code. Deploy the reviewed code and locked dependencies. If Composer is unavailable on hosting, build vendor locally against this lockfile and upload it with the release. Keep the production .env and mounted uploads. Do not upload local bootstrap cache PHP files, logs, sessions or compiled views.

~~~sh
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate:status
php artisan migrate --force
php artisan config:cache
php artisan view:cache
php artisan up
~~~

Check each command before moving on. If deployment fails, keep maintenance mode enabled, restore the previous code, vendor, .env, files and matching verified database backup, clear generated caches and check the site before bringing it back online. Some migrations intentionally refuse destructive rollback.

## D. Acceptance checks

- Review Admin → Users and test least-privilege accounts. Only administrators may access private applications and inboxes. Verify a logged-out browser cannot view CV links or /.env.
- In Careers create a vacancy and leave Apply URL blank to use the built-in form. Apply from /careers/ with a real test PDF up to 5 MB. Under Job applications use View CV, Download CV and Save status. Browsers configured to download PDFs may download instead of opening a viewer. Use a current PDF viewer and treat uploads as untrusted. File format checks do not replace malware scanning.
- Confirm every demo CTA reaches /request-demo/ and contact links reach /contact-us/#enquiry. Test company and customer mail and verify the stored submission and delivery records.
- In Menus update labels, links and order. Keep /services/, /our-solutions/ and #company for their built-in dropdowns. Check both desktop and mobile navigation. Use Homepage sections for visibility and order, Homepage hero for the banner, Brand & fonts for logos and Media for image replacements. Use the page editor for editable content, links and SEO. Layout templates, decorative icons and some fixed interface labels remain code.
- Create a draft page, upload an image with alt text, title and caption, test the visual editor, check SEO, then publish and inspect the public URL and /sitemap.xml. Verify that projects appear only when Live and within their dates. Blog and project archives paginate in the browser after 20 entries. Check mobile, tablet and desktop, light and dark themes and any long custom menu titles.
- Test on your actual host before routing public traffic. The PHP scripts in tests/ are for disposable, locally seeded test databases only. They must never be run on production.
