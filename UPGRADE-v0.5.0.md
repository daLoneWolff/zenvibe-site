# Vibezen CMS v0.5.0

## Existing site

Use exactly one patch. The standard Vibezen-v0.5.0.patch updates the released v0.4.0. The alternative from-v0.3.0.patch includes v0.4.0 as well. Use the alternative only for an installation still running the released v0.3.0. If your application is customized, resolve any failed checks by reviewing the specific files. Never copy changed-files over a teammate's work without comparing them. That directory contains only changes since v0.4.0.

Stop the local server and export your active database from phpMyAdmin. Back up the project including .env and storage. Try the update with a copy of your database first. Keep the existing APP_KEY. Do not import database/vibezen.sql over existing tables. No fresh migration, reset or seeding is required.

Extract the update folder under C:\Projects. Run PowerShell commands individually. Check the branch and commit your existing reviewed work first if the working tree is not clean.

    Set-Location C:\Projects\zenvibe-site
    $env:Path = "C:\Cphp84;" + $env:Path
    git status
    git branch backup-main-before-v050
    php artisan migrate:status

For the released v0.4.0 the studio migration should show Ran. If it is missing, verify your source version in the CMS footer. Pick the patch by source version, not migration status alone.

    $patch = 'C:\Projects\Vibezen-Update-v0.5.0\Vibezen-v0.5.0.patch'
    git apply --check $patch

For v0.3.0 change the filename in that command to from-v0.3.0.patch before running the check. Continue only after a successful check. Stop on any error.

    git apply $patch
    php artisan config:clear
    php artisan view:clear
    php artisan migrate:status
    php artisan migrate
    php artisan migrate:status
    php artisan serve

Check that 000007_topics shows Ran. It imports the current FAQ sections and blog tags once. Questions shared at the same position with identical text are linked to multiple pages. Website development process steps remain separate. If you started on v0.3.0 also read UPGRADE-v0.4.0.md for its features, without applying a second patch.

## Chatbot

Sign in at http://127.0.0.1:8000/admin/login and open /admin/chatbot. Projects are under /admin/collections/Projects. The full package includes the existing chatbot, CMS, vendor folder and an empty-user SQL snapshot. For a new installation follow README.md.

- Automatic mode matches exact FAQ questions first. If no Gemini key exists, local mode handles partial question matches and unmatched replies. FAQ only never calls Gemini for replies. Off removes the chatbot and disables the chat API. The WhatsApp shortcut remains independent.
- Set the display name, introduction, quick questions and fallback. Use exact published FAQ questions for predictable shortcuts. Manage the avatar under Brand & fonts. Saved changes are visible after reloading the public site.
- The test box submits actual messages. Both test and visitor conversations are stored in MySQL. Review and delete threads under Conversations. Anyone with the existing administrator login can see them. Set appropriate privacy notices and a retention schedule before launch.
- For AI, enter GEMINI_API_KEY in your private server .env, then clear the configuration cache and restart Laravel. Optional GEMINI_MODEL and GEMINI_EMBEDDING_MODEL settings use your existing project's defaults if omitted. Choose models enabled for your account. Key presence is not a connectivity test. Never commit secrets.
- Knowledge base accepts text-based PDF, DOCX, TXT and MD up to 10 MB within PHP limits. Enable zip for DOCX. Indexing sends document text to Gemini. Only upload public material suitable for visitors. Do not upload private files. Re-index after site edits to refresh the CMS knowledge base. This synchronous operation may take time or hit provider or PHP limits. Failed indexing is transactional. Review your API quota. Delete unwanted documents in the dashboard. No private conversations are included in the distribution.
- Blog tags can be created, edited, ordered, assigned, hidden and deleted under /admin/tags. Select existing tags in the blog post form. A tag appears publicly once published and assigned to an article. Test filtering on /blog/.
- Manage questions in /admin/faqs. Assign one or more pages, adjust the order and publish or hide each item. Public questions can also be returned by the chatbot. Edit imported FAQs here. Older indexed text blocks in Page settings are superseded by the FAQ manager for those sections.
- Validate the website, admin pages, tags, FAQs, chatbot and your existing data before committing. No GitHub push is performed by the update. Restore matching backups of code, media and database if needed.

## Checks

PHP 8.4 and MariaDB were used for local verification. tests/chatbot.php uses fake provider responses. Run tests only on a spare local installation with the supplied SQL. Live Google credentials and Gemini quota are not included.
