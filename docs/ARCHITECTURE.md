# Architecture

Requests enter public/index.php, which selects a controller. Controllers handle HTTP forms and responses, services enforce data rules, DB wraps prepared PDO queries, and views render escaped plain text.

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

Created by Franklin Oliveros.
