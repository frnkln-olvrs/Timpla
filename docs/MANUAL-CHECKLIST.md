# Deployment acceptance checklist

Run on the actual PHP/MySQL host. Actual automated results are listed in TEST-REPORT.md.

## Setup and security

- [ ] Migration succeeds on MySQL 8; doctor checks pass.
- [ ] Owner setup has no public endpoint or default credential.
- [ ] HTTPS cookies use HttpOnly, Secure and SameSite=Lax.
- [ ] Guests cannot access owner routes, draft URLs or private images.
- [ ] Search, related results, API and sitemap exclude drafts.
- [ ] Missing/changed CSRF tokens fail on mutations and logout.
- [ ] Nine rapid login attempts trigger the limiter; use disposable test state.
- [ ] Private config, SQL, originals, logs, tests and CLI files cannot be requested.
- [ ] Stored HTML-like text displays as text everywhere.

## Owner workflow

- [ ] Create/reopen incomplete drafts; fields and row order persist.
- [ ] Add/remove/reorder ingredient groups, rows and instruction steps.
- [ ] Fractions, decimals and text amounts save correctly.
- [ ] Validation errors preserve entered text and explain file reselection.
- [ ] JPEG/PNG/WebP cover/step uploads work; SVG, malformed and excessive files fail.
- [ ] Image replacement/removal, alt text and focal position work.
- [ ] Duplicated drafts keep shared photos after the original is deleted.
- [ ] Publication requirements are enforced.
- [ ] Title edits preserve slugs; explicit slug edits change public links.
- [ ] Stale two-tab saves are rejected.
- [ ] Category/tag creation, rename and deletion retain recipes.
- [ ] Homepage/About editing and hero upload work.

## Guest workflow

- [ ] Direct links work; Continue as Guest requires no credentials.
- [ ] Search/filter/sort/pagination retain selected filters.
- [ ] Favorites survive reload and tolerate unpublished/deleted recipes.
- [ ] Repeated serving changes do not drift or alter text amounts/cooking times.
- [ ] Printing shows adjusted servings/ingredients, recipe URL and author credit.
- [ ] Ingredient checks, steps and progress survive reload.
- [ ] Recipe updates offer outdated-progress handling.
- [ ] Timers pause/resume/cancel and recover across background tabs/reloads.
- [ ] Sound requires interaction; check actual mobile browser behavior.
- [ ] Shopping merging respects units, names and preparation notes.
- [ ] Manual items, quantities, checkboxes, removal, copy and printing work.
- [ ] Sharing works through native share or copy fallback.
- [ ] Clear My Saved Data removes Timpla storage; blocked storage is handled.

## Layout and operations

- [ ] Test approximately 375px, 768px and 1440px widths.
- [ ] Check keyboard navigation/focus, labels, dialog close/Escape, and mobile menu.
- [ ] Check 200% zoom, reduced motion, light/dark/system themes and image fallback.
- [ ] Verify print/save-as-PDF on target browsers.
- [ ] Production URLs, JSON-LD and sitemap match public content.
- [ ] Database/images restore successfully together; backups and logs remain private.
- [ ] Cleanup during maintenance retains referenced assets.
- [ ] Sample text and image placeholders are reviewed/replaced before launch.
