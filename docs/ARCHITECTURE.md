# Architecture

Requests enter public/index.php, which selects a controller. Controllers handle HTTP forms and responses, services enforce data rules, DB wraps prepared PDO queries, and views render escaped plain text. Vanilla JavaScript enhances public pages and ordered recipe editing.

## Folder map

| Path | Responsibility |
|---|---|
| public/index.php, router.php | Front controller and local development routing |
| app/bootstrap.php | Private config, autoloading, sessions, security headers, errors |
| app/helpers.php | Escaping, URLs, CSRF, view helpers |
| app/DB.php | PDO connection and query helpers |
| app/Controllers/ | Public cookbook and owner request handlers |
| app/Services/Auth.php | Owner authorization, password checks, session regeneration, rate limiting |
| app/Services/Recipes.php | Validation, publication rules, queries, transactional saves |
| app/Services/Quantity.php | Fraction normalization and display |
| app/Services/Images.php | Decode validation, derivatives, visibility checks, cleanup |
| app/Views/ | PHP page templates and shared components |
| public/assets/core.js | Testable quantity, shopping merge and timer calculations |
| public/assets/app.js | Public interactions and browser-local persistence |
| public/assets/editor.js | Ordered ingredient/step form controls |
| resources/styles.css | Tailwind source and cookbook styling |
| database/ | MySQL schema and six recipe examples |
| bin/console.php | Private setup, seeds, diagnostics and account management |
| storage/ | Private images, logs and rate state |
| tests/ | Pure logic, service integration and HTTP security/CRUD checks |

## Relationships

| Table | Purpose |
|---|---|
| owners | Private owner account; unique email and password hash |
| recipes | Optional category/cover, unique slug, status, dates and content version |
| categories | One-to-many recipes; deletion sets recipe category to NULL |
| tags / recipe_tags | Many-to-many classification |
| ingredient_groups | Ordered children of a recipe |
| ingredients | Ordered group children; nullable numeric quantity or text amount |
| instruction_steps | Ordered children with optional timer/image |
| image_assets | Immutable image records shared by recipes, steps and homepage |
| site_settings | Editable introduction/About and optional homepage image ID |

Deleting recipes cascades through ingredient groups, ingredients, steps and tag links. Image foreign keys prevent deletion while recipe/step references remain. The homepage reference is checked explicitly during cleanup.

Recipe saves lock the current row, check its expected version, update fields, and replace ordered children/tag links within one transaction. Failed saves roll back everything. Versions prevent silent two-tab overwrites and invalidate outdated cooking progress.

Images are decoded before the recipe transaction to avoid holding database locks during image processing. A failed form may leave an unreferenced asset for later cleanup. Duplicates share immutable image records; replacements update only the edited recipe's reference.

## Boundaries

All owner paths require a valid owner session. Mutations/logout also require POST and CSRF. Public queries explicitly require published status. Draft guest URLs return 404; noindex supplements, but never replaces, access control.

The media route checks current published-recipe/step/homepage references. It serves only re-encoded derivatives, never originals. User text is escaped; embedded JSON uses JSON_HEX encoding.

Guests have no database accounts. A session flag displays the guest indicator; favorites, progress and shopping lists remain in localStorage with a timpla: prefix. Favorite IDs resolve through a published-only API.

## Scope choices

A single owner cookbook; no guest registration, invented nutrition/ratings/analytics, arbitrary HTML editor, runtime CDN, or client framework. Shopping merging stays conservative. PDF output uses browser printing.

Created by Franklin Oliveros.
