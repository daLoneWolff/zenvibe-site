# Vibezen Technology CMS v0.6.0

For existing sites read UPGRADE-v0.6.0.md first. The importable SQL is for empty databases only.

## First run on localhost

Use PHP 8.4.1 or newer in the 8.4 series with pdo_mysql, DOM, mbstring, openssl, fileinfo, ctype, tokenizer, XML, curl, filter and session enabled. Check the CLI version with php -v and php -m. The bundled vendor folder is ready to use. Composer and Node builds are not required for this installation.

1. Extract the entire ZIP outside any publicly accessible web directory. In a terminal open the folder containing artisan.
2. Start your MySQL server. Use phpMyAdmin to create a new empty database named vibezen_local with utf8mb4_unicode_ci. Select it and import database/vibezen.sql. It contains 35 pages, 40 entries and 52 original media records and no users or private submissions. Alternatively, after step 4 use php artisan migrate --seed on an empty database instead of SQL import. Use only one method.
3. Windows Command Prompt or PowerShell users can run the following command. On macOS/Linux use cp instead of copy.

    copy .env.local.example .env

4. Check DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env. The local example assumes 127.0.0.1, port 3306, root and a blank password. Set the actual credentials of your local server. Quote values containing spaces or #. Run these commands individually.

    php artisan key:generate
    php artisan vibezen:admin info@vibezentechnology.com
    php artisan serve --host=127.0.0.1 --port=8000

Use your own admin email if preferred. Enter a 12–72 byte password twice. Keep the terminal running. Open http://127.0.0.1:8000/ and http://127.0.0.1:8000/admin. To stop use Ctrl+C. Later start only the serve command or double-click start-local.bat on Windows. Reset an admin password with php artisan vibezen:admin YOUR_EMAIL --reset. All accounts have full access.

Troubleshooting. If login returns 419 on local HTTP verify SESSION_SECURE_COOKIE=false, use one hostname consistently, run php artisan config:clear and reload. For database connection errors check the database name, username, password, MySQL service and port. If PHP is too old, switch the terminal to PHP 8.4.1+ first. Use the built-in server from the project root. Opening a subfolder under localhost/htdocs will break absolute asset URLs.

## Upgrade an existing v0.1.0 installation

Back up the old folder and database. Use a separate copy of the database for a trial upgrade. Extract this new package into a fresh folder, copy your existing .env including its APP_KEY, and set DB_DATABASE to the copy. For localhost set APP_ENV=local, APP_URL=http://127.0.0.1:8000 and SESSION_SECURE_COOKIE=false. Run php artisan migrate then php artisan serve. Production migration requires --force. Do not import the full SQL or re-seed an existing site. Keep your old admin credentials. The migration adds the entries table, links original detail pages and initializes list previews from the packaged templates. Review any custom v0.1 list text before editing shared previews.

## Editing

- Use Services, Solutions, Projects, Blog, Clients or Reviews in the sidebar. Add new publishes immediately. To delete, open Edit, scroll down and confirm permanent deletion. Deleting an item removes the linked page. Original template URLs are reserved and cannot be reused through Add new. Use a backup for recovery.
- The first four modules have detail pages. Page & SEO edits body text, metadata, canonical URL, robots and social previews. Edit controls the listing title, summary and category where applicable. Once edited, the shared listing title takes priority over the original H1. New URLs are fixed after publication. The SEO score is a seven-point editorial check. /sitemap.xml uses saved canonicals and excludes noindex pages.
- Original pages retain their custom layouts and demos. New detail pages use the site's shared styling and a standard title, summary, optional image, body and applicable call to action. New solutions link to the general demo form. Unique interactive applications require development.
- Use Media Library, an image URL or a path under /assets/. Clients and reviews are cards, with a Sample checkbox. Review sample data before publishing. The original menu, selected homepage items and footer are curated. Custom links embedded in editorial text, fixed illustrations and hard-coded demo content are not automatically rewritten.
- Contact and demo submissions go to the database inbox. No email transport is configured. Global colors override five light theme tokens.

## Hosting and verification

Only expose public/ as document root. Use HTTPS, production .env.example settings, your own database user, APP_DEBUG=false, secure cookies and a stable secret APP_KEY. Allow the web process to write storage/ and bootstrap/cache/. Enable mod_rewrite with AllowOverride All on Apache. Use PHP-FPM and try_files $uri $uri/ /index.php?$query_string on Nginx. Never expose .env, vendor, database dumps or the project root. Keep frontend/dist in place. It supplies original templates at runtime. The archived Python sources are for design reference. To reinstall dependencies run composer install --no-dev -o.

Tested on PHP 8.4.27 with MariaDB 11.8 through PDO MySQL. Test Oracle MySQL separately before deployment. The supplied URLs target vibezentechnology.com. Update canonicals, social URLs and public/robots.txt for the live domain and review any localhost URLs created while testing. On a disposable freshly seeded local database php tests/catalog.php runs a transaction-based check of original edits and link removal. It rolls back at the end.
