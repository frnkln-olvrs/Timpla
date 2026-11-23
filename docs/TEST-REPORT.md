# Verification report

Checked during the initial source build. This is a source delivery, not a deployed production site.

## Checks actually run

| Check | Result | Environment |
|---|---|---|
| PHP syntax | 32 files passed | PHP 8.5 WebAssembly CLI |
| PHP quantity/publication/escaping/CSRF unit checks | 15 passed | PHP WebAssembly CLI, no database |
| JavaScript calculation tests | 5 test groups passed | Node built-in test runner |
| JavaScript syntax | app.js and editor.js passed | Node syntax checker |
| Tailwind production build | Passed; compiled CSS included | Tailwind 3.4.17 |
| Service integration checks | 22 passed | PHP with a temporary SQLite SQL adapter |
| HTTP request checks | 23 passed | PHP 8.2 WebAssembly behind a local test HTTP adapter, SQLite test database |
| Browser visual/UI suite | Not completed | Browser download/launch failed in this environment |

The SQLite adapter existed only in the build-time test workspace. It is not included in, or required by, the delivered application. The delivered database implementation targets MySQL 8. These adapter-based tests do **not** certify MySQL SQL modes, migrations, locking semantics, MySQL concurrency or a production Apache configuration.

## Tested behavior

**PHP unit checks:** mixed fractions, Unicode fractions, thirds, empty/non-numeric quantity handling, rejected negative/invalid fractions, readable output, publication requirements, escaped text and CSRF matching.

**JavaScript calculation groups:** fraction parsing, repeatable scaling from original quantities, text quantity preservation, conservative shopping-list merging, metric conversion, incompatible-unit/note separation, source attribution preservation, and timestamp timer pause/resume/catch-up.

**Service integration:** absent/nonexistent-owner authorization state; private draft lookup/search/API; ordered groups/steps; fractional persistence; draft/public image access; publishing; duplication as draft; shared-image references; stale version rejection; failed child-save rollback; unpublish privacy; related-results privacy; unsupported/malformed-image rejection.

**HTTP checks:** anonymous browsing; denied owner dashboard/editor/settings/taxonomy routes; login CSRF; successful owner login; draft creation; guest draft 404; draft exclusion from search/API/sitemap; stored-text escaping; SVG rejection; valid cover upload and publishing; public detail/sitemap visibility; unauthorized delete; mutation CSRF rejection; unpublishing; logout; post-logout denial; Continue as Guest.

## Not yet certified

- Real MySQL 8 migration and integration run.
- Actual Apache/XAMPP/shared-hosting configuration, HTTPS cookies and reverse-proxy behavior.
- Visual layout at 375px, 768px and 1440px; 200% zoom; keyboard/screen-reader and contrast review.
- Browser-level localStorage reload behavior, cooking dialog interactions, actual background-tab timing/audio, native sharing, clipboard fallback and print preview.
- Full owner editor interaction with multi-file uploads and user-driven row reordering.
- Real mobile Safari/Chrome compatibility.
- Long-term backup/restore and maintenance cleanup under the target host's permissions.

Responsive CSS, accessible controls, persistence and handlers are implemented. The entries above are verification gaps, not claims of completed browser testing. Run the supplied tests on your configured MySQL staging installation and complete MANUAL-CHECKLIST.md before launch.

## Content state

Six editable recipe examples are included. They seed as drafts unless explicitly published with the development-demo flag. Food photographs are clearly labeled placeholders; replace them with licensed/original photography. No actual owner credentials, production database, runtime test adapter, test account, session files or logs are included in the ZIP.
