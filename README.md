# Timpla — Recipes Worth Sharing

**Created by Franklin Oliveros**

A personal recipe builder and public cookbook using PHP 8.2+, MySQL 8, PDO, compiled Tailwind CSS, and vanilla JavaScript. No public registration, default password, framework runtime, or Node server is required.

## Included

Public recipe search/filtering/pagination; owner authentication and dashboard; ordered ingredient groups and instructions; image uploads; draft preview and publishing; categories/tags; editable homepage/About content; guest favorites; serving adjustment; shopping lists; cooking mode and timers; printing/sharing; themes; metadata and sitemap.

Read `docs/TEST-REPORT.md` for actual verification results and limitations.

## Requirements

- PHP 8.2+, with `pdo_mysql`, `gd` (JPEG/PNG/WebP), `fileinfo`, `mbstring`, `iconv`, and `session`.
- MySQL 8, InnoDB, utf8mb4. XAMPP supplies PHP/Apache; use MySQL 8 separately if it bundles MariaDB. MariaDB compatibility has not been certified.
- Writable PHP `session.save_path` and the app's storage folders.
- Apache/mod_rewrite or PHP's development server.
- Node 18+ and npm only for rebuilding styles. Compiled CSS is included.
- Python 3 only for optional HTTP tests.

Recommended PHP configuration:

```ini
upload_max_filesize = 8M
post_max_size = 64M
max_file_uploads = 30
memory_limit = 256M
```

App limits default to 8 MiB/image, 6000px/side, 20 million pixels, 30 groups, 250 ingredient rows and 100 steps. Upload many step images over multiple saves if server upload-count limits are lower.

## Local setup

1. Extract the ZIP and open a terminal inside `Timpla`.
2. Create an empty database and a dedicated user:

```sql
CREATE DATABASE timpla CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'timpla'@'localhost' IDENTIFIED BY 'CHOOSE_YOUR_OWN_PASSWORD';
GRANT ALL PRIVILEGES ON timpla.* TO 'timpla'@'localhost';
```

The password above is a placeholder. Choose your own. Schema privileges are needed for setup; restrict the runtime account to SELECT/INSERT/UPDATE/DELETE afterward.

3. Copy `config/config.example.php` to `config/config.php`. Set database credentials, `base_url` to `http://localhost:8000`, and `environment` to `development` locally. Never commit the private config.
4. Run:

```bash
php bin/console.php doctor
php bin/console.php migrate
```

Migration is initial-schema setup, not an upgrade framework. It refuses an existing recipes table. If initial migration partially fails, inspect the log and recreate the dedicated empty database before rerunning.

5. Create the initial owner with a password of 12–72 bytes. There is one owner account; additional recipe contributors are created by the owner from the dashboard's User management page. There is no default password or public setup endpoint.

Bash hidden prompt:

```bash
read -rs -p "Owner password: " TIMPLA_OWNER_PASSWORD
export TIMPLA_OWNER_PASSWORD
php bin/console.php owner:create you@example.com
unset TIMPLA_OWNER_PASSWORD
```

Windows PowerShell hidden prompt:

```powershell
$secret = Read-Host "Owner password" -AsSecureString
$env:TIMPLA_OWNER_PASSWORD = [System.Net.NetworkCredential]::new("", $secret).Password
php bin/console.php owner:create you@example.com
Remove-Item Env:TIMPLA_OWNER_PASSWORD
Remove-Variable secret
```

Use `C:\xampp\php\php.exe` if PHP is not on PATH. Save the credentials in your password manager. Automation can use `--password-stdin` instead; never put the password in command arguments.

6. Optionally add six editable sample recipes:

```bash
php bin/console.php seed
```

Samples are **drafts by default**, explicitly labeled pending owner review. They are not Franklin's tested original recipes. Rerunning skips existing slugs.

For a new development-only demo database:

```bash
php bin/console.php seed --publish-demo
```

Demo publishing is refused outside development. It does not republish previously seeded drafts; publish those through the editor or use a fresh demo database.

7. Start the application:

```bash
php -S localhost:8000 -t public public/router.php
```

Open `http://localhost:8000`; account sign-in is `/login`. Guests need no account. The owner creates contributor accounts from **My kitchen → User management**.

## XAMPP and hosting

Serve **only `public/`**, never the project root. Example Apache virtual host:

```apache
<VirtualHost *:80>
    ServerName timpla.local
    DocumentRoot "C:/sites/Timpla/public"
    <Directory "C:/sites/Timpla/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Enable mod_rewrite and the virtual-host configuration, add `127.0.0.1 timpla.local` to your hosts file, set `base_url` to `http://timpla.local`, and restart Apache.

For shared hosting, use a subdomain with its document root mapped to `public/`. If the host cannot do that, ask it to configure the mapping. Do not expose the entire app in public_html. The root .htaccess denies direct requests; public/.htaccess permits the front controller and assets.

A subdirectory base URL such as `https://example.com/cookbook` is supported when Apache maps it to public/. The development router is intended for a root URL.


## Updating an existing database

Before updating an already-migrated local database, export a backup in phpMyAdmin.
Then select the existing `timpla` database, open **Import**, and import
`database/migrations/2026-11-23-contributors.sql` exactly once. This adds contributor
accounts and the nullable recipe creator link without deleting existing recipes.
Do not run the initial `php bin/console.php migrate` command again on this database.

## Contributor accounts

The owner can create contributor accounts from **My kitchen → User management**.
There is no public registration. Contributors sign in through `/login`, can create
and edit only their own recipes, and can save drafts. Only the owner can publish
recipes or access **Categories & tags**, **Cookbook content**, and **User management**.
The owner can still view and manage every recipe.

For an existing installation, back up the database, then run the one-time SQL
migration in `database/migrations/2026-11-23-contributors.sql` against the
Timpla database. Do not run it more than once. New installations receive the
contributors table and `recipes.created_by` column through `database/schema.sql`.

## Images and sample content

The bundled image is an original, clearly labeled **text placeholder**, not a food photograph. No third-party photo licensing is implied. Replace sample covers, step images and the homepage hero with photography you own or have permission to use.

- Original bytes: `storage/originals/`, never served.
- Re-encoded 480px/1200px JPEGs: `storage/images/`, served through `/media/{id}/{width}` only after visibility checks.
- JPEG/PNG/WebP only; Fileinfo, dimension and GD decoding checks reject unsupported or malformed uploads.
- Delivered images discard original metadata; transparency is flattened on white. Rotate camera photographs upright before upload if they depend on an orientation tag.
- Cover focal position and alt text are editable; step photos have alt text.
- Draft photos are private unless the same asset is intentionally referenced by a public recipe or homepage.
- Text survives validation errors. Browsers cannot repopulate file inputs; reselect files after errors.
- Duplicate drafts share immutable assets. Replacing/deleting a recipe does not immediately remove image bytes.

After stopping web writes and backing up storage:

```bash
php bin/console.php images:cleanup --maintenance-confirmed
```

Cleanup removes only unreferenced database-tracked assets older than one day. Do not run while editing. A crash between file writing and asset insertion may leave disk-only orphans; reconcile these manually against image_assets with backups.

## Guest tools

Favorites keep recipe IDs only, then load current published details from the server. Missing or unpublished recipes are omitted. Maximum: 100 favorites.

Serving changes always scale original quantities, retain text amounts, and leave cooking times unchanged. Fractional whole items are not silently rounded. Printing uses the selected serving count.

Cooking progress is stored by recipe ID and content version. Recipe edits offer a reset or retention of ingredient checks; steps and timers restart for the new version. Timers use end timestamps and support pause/resume/cancel. Closed or suspended pages may not alert; sound requires interaction.

Shopping lists preserve selected serving amounts and source names. Matching ingredient names, units and preparation notes may merge. Grams/kilograms and milliliters/liters convert within their own categories. No cup/spoon/piece-to-weight assumptions are made; text amounts remain separate. Maximum: 1000 rows.

Everything is browser-local and does not sync. **Clear My Saved Data** removes Timpla favorites, list, progress and theme preference. If storage is unavailable, browsing continues with temporary in-memory actions for the current page. Incognito data may disappear when closed.

## Frontend build

Included compiled assets work without npm. To change styles:

```bash
npm ci
npm run build
```

Edit `resources/styles.css`, templates and `tailwind.config.cjs`. Output is `public/assets/app.css`. JavaScript needs no bundler. Do not deploy node_modules.

## Testing

Database-free tests:

```bash
php tests/unit.php
npm test
```

Create a separate disposable MySQL test database, install its schema, and point a separate private config at it:

```bash
TIMPLA_CONFIG=/absolute/path/test-config.php php tests/integration.php
```

Never run integration tests against your real cookbook. They check public/private visibility, ordering, image access, duplication, rollback and stale-version rejection, and remove their own temporary recipes.

Start an application instance on that test database and create a test owner. Set the password through a hidden prompt first, then:

```bash
TIMPLA_TEST_URL=http://localhost:8000 \
TIMPLA_TEST_EMAIL=you@example.com \
TIMPLA_TEST_PASSWORD="$TIMPLA_OWNER_PASSWORD" \
python3 tests/http_smoke.py
```

Unset password variables afterward. HTTP tests create/delete a temporary recipe and check auth, CRUD, CSRF, uploads and public visibility. Orphan test image assets can be removed during later maintenance. See the manual checklist and test report for actual coverage.

## Production deployment

1. Use a private production MySQL config, `environment=production`, and the correct HTTPS base URL. This controls canonical URLs, redirects and Secure cookies.
2. Map the web root to public/. Keep config, SQL, originals, logs, tests and CLI files outside it.
3. Give the PHP process write access only to storage/{originals,images,logs,rate} and its session path. Use restrictive owner/group permissions rather than world-write access.
4. Deploy compiled assets, not development dependencies, test accounts or logs.
5. Run setup by private CLI. If the host has no CLI, prepare and transfer database schema/data securely; do not add a public setup endpoint.
6. Keep display_errors off; review and rotate storage/logs/php.log privately.
7. Run tests against MySQL 8 in staging and complete docs/MANUAL-CHECKLIST.md.
8. Review sample content and replace placeholders before presenting the public cookbook.

Login limiting allows eight attempts per remote IP in 15 minutes using locked local files. It does not trust arbitrary forwarded headers. Behind a reverse proxy, configure trusted remote-IP handling at the web-server level. A single PHP host with persistent local storage is intended; multiple hosts need shared sessions and rate state.

Every owner mutation/logout requires POST, authorization and CSRF. Draft guest URLs return 404. Media delivery uses no-store; unpublishing blocks subsequent requests but cannot recall already downloaded public images.

## Backups and password recovery

Back up the database and complete private image storage as a matching set, with protected config and source. Stop editing while taking the matching storage snapshot. Keep encrypted backups outside public/ and test restoration into a new database.

```bash
mysqldump -u timpla -p --single-transaction --default-character-set=utf8mb4 timpla > timpla-backup.sql
```

Guest localStorage is not part of server backups.

Reset the owner password privately using the same environment/stdin password input:

```bash
php bin/console.php owner:password you@example.com
```

Sign out existing browser sessions, or revoke this app's sessions on the host. Do not clear sessions belonging to other hosted applications.

See `docs/ARCHITECTURE.md` for relationships and `docs/PORTFOLIO.md` for a project description.

**Created by Franklin Oliveros**
