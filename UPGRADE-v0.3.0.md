# Vibezen CMS v0.3.0

Base repository daLoneWolff/zenvibe-site at f2c1ddfc4da7c7c380b7b5e297e8145ee76d17d5. The uploaded working copy also contained untracked sessions and cache migrations dated 2026_12_29. Both are included. No automatic pushes or credentials are included.

## Existing localhost installation

1. Export the active database from phpMyAdmin and back up the old directory including .env and storage. Keep the old folder. Stop the old Laravel process with Ctrl+C. Start MySQL.
2. Extract the full project into a new directory. Copy your current .env including APP_KEY and Gemini settings. Keep the database name used by that installation. The name of the exported SQL file does not determine DB_DATABASE. For a staging test import your own backup into a separate empty database and point the new .env at it. Use SESSION_DRIVER=file and CACHE_STORE=file during the upgrade.
3. In CMD in the new folder containing artisan run the following commands individually.

    set "PATH=C:\Cphp84;%PATH%"
    php artisan config:clear
    php artisan migrate:status
    php artisan migrate
    php artisan serve

4. Visit http://127.0.0.1:8000/admin/media and sign in with your existing account. Check your content and chatbot. Never import the bundled fresh-install SQL over live data or regenerate an existing app key. For recovery restore the original database backup and application together. Back up storage/app/media with the database for future moves.

## Working with a teammate

The update ZIP has a changed-files directory and a unified Git patch. Choose one. Keep uncommitted edits safe. From a clean checkout of the base revision create a feature branch and check the patch first.

    git switch -c feature/media-v030
    git apply --check ../Vibezen-v0.3.0.patch
    git apply ../Vibezen-v0.3.0.patch
    git status --short

If the check fails, compare affected files with changed-files manually, especially the two migrations that may already exist locally. Avoid overwriting a teammate's work. Run the migration on a test database, review changes including new files and open a pull request when ready. A fresh Git clone needs composer install --no-dev -o and writable bootstrap/cache, storage/framework/views, storage/framework/sessions, storage/framework/cache/data and storage/logs directories. The full ZIP includes vendor and the necessary folders. Keep .env, uploaded media, private SQL backups and logs out of Git.

## Media

- Media Library indexes 52 bundled files, including logos, favicon, technology masks, photos and backgrounds. Use Upload images, select one or more files, then Upload selected. Limits are 10 images, 5 MB per file, 8000 pixels per dimension and the active PHP limits. Use JPEG, PNG, WebP or GIF. Keep uploaded images public-safe. Uploaded SVG is disabled. The bundled SVG files are trusted originals.
- Open a site original, select Entire website or a specific page that already uses it, choose an image and Apply image. Page overrides win. Reset a replacement to fall back. Substitution uses the original asset path, including repeated uses of that path within the selected scope. Use similar image proportions for logos and artwork. Inline SVG drawings are part of the templates.
- Use Choose from library in all six content editors and the SEO social image field. After uploading in a separate tab choose Refresh in the picker. Save the record. Set meaningful alt text on the image details page. Uploaded files referenced by a placement, an entry or a social image are protected from normal deletion.
- Home and About count published entries. Dashboard totals come from the database. The extra client and three additional reviews previously embedded in Blade are registered as samples. Review counts include samples and the displayed mean uses rated entries. Remove or replace sample data before going live.
- The existing Gemini routes, retrieval service, document tables and chat UI are preserved. Keep GEMINI_API_KEY in your existing .env. Do not share it. The original integration reads env() directly, so avoid config:cache. No external AI request was made during testing.
- For a new empty installation only import database/vibezen.sql OR use php artisan migrate --seed. See README.md. The included SQL has no customer messages, admin accounts, chat history, private documents or embedding data. Run tests/catalog.php and tests/media.php with PHP only on disposable fresh local installations.
