# Vibezen CMS v0.6.0

## Upgrade the shared Windows checkout

Stop the local development server. Back up .env, uploads and the entire project outside the checkout. Export your actual MySQL database from phpMyAdmin. Use a copy for the first trial. Select one patch by the version in the CMS footer.

- v0.5.0 uses Vibezen-v0.6.0.patch
- v0.4.0 uses from-v0.4.0.patch
- v0.3.0 uses from-v0.3.0.patch

Extract the update under C:\Projects. In PowerShell run each command separately. If the working tree is dirty, review and save existing work first. If any check fails, stop and compare the files. Never replace the entire project over a teammate's changes. The changed-files directory contains only the differences from v0.5.0.

    Set-Location C:\Projects\zenvibe-site
    $env:Path = "C:\Cphp84;" + $env:Path
    git status
    git branch backup-main-before-v060
    $patch = 'C:\Projects\Vibezen-Update-v0.6.0\Vibezen-v0.6.0.patch'
    git apply --check $patch

Substitute the correct patch filename above before running the check. Only after it passes continue with the same patch.

    git apply $patch
    New-Item -ItemType Directory -Force storage\app\chatbot-docs
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    php artisan migrate:status

No schema changes since v0.5.0. If upgrading from an older version, review pending migrations and run php artisan migrate on your backed-up test database. Retain APP_KEY and all original keys. Do not import database/vibezen.sql into the existing database. It is for a fresh installation with the full ZIP only. Never run migrate:fresh on your existing data.

    php artisan serve

## Training and chat records

Sign in and visit http://127.0.0.1:8000/admin/chatbot/documents. The sidebar item is Training & chats. Open Chatbot for assistant settings and the test box. API consumers can request the original JSON list with Accept: application/json.

1. For indexing, set GEMINI_API_KEY in the private .env, clear the configuration cache and restart Laravel. The key indicator only checks presence. Verify model names and quota on your account. Local FAQ replies and chat history work without a key. This indexes text for retrieval, without fine-tuning the model.
2. Put public PDF, DOCX, TXT or MD documents directly in storage/app/chatbot-docs. Refresh the page. Index all sources processes the company profile, eligible CMS pages and the local files, just like php artisan chatbot:index. Pages marked noindex stay excluded. Keep the browser open. Stop after current source pauses the run by ending it after the current item. Completed updates remain. A failed source retains its previous entry. A full run cleans obsolete CMS records.
3. Choose a single file and optional title for the equivalent of php artisan chatbot:index --file="storage/app/chatbot-docs/doc.pdf" --title="Company Pricing". For safety the dropdown only shows files inside the folder. You can also upload one file directly from the computer. Uploaded text remains in the database and the original upload is not copied into the folder. Index all does not re-read one-off uploads. CLI paths outside the folder are also one-off uploads.
4. Indexing sends public website content and selected document text to Gemini and may incur provider costs. The inherited extractor limits plain text input to 2 MB and the index to 200 chunks per source. Split larger files. Browser uploads have a 10 MB maximum within PHP limits. Scanned PDFs require selectable text. Never upload confidential content. Local files are ignored by Git. Delete an obsolete index explicitly after removing its file. Older CLI records classified as uploads remain separate.
5. Chat records show stored conversations including assistant tests. Search message text and click a conversation to read both sides and timestamps. Deletion permanently removes that thread. No historical messages are invented or included in the ZIP.
6. Visit Blog, then Add new or Edit. The Tags field is directly below Category. Type comma-separated names or toggle suggestions. Save the post. Removing a tag leaves other articles intact. Published tags with assigned articles show counts and filter the blog. Pre-existing draft tags remain unpublished. There is no separate tag post type or sidebar manager.

Review git status, check the frontend and existing features, and coordinate any push with your teammate. Use the matching database, files and uploads backup if you need to restore.

Local checks use PHP 8.4 and MariaDB. Run tests/training.php only on a disposable test installation with no private folder contents. Its provider responses are simulated.
