# BookStack AI Coding Guide

## Project Overview
BookStack is a Laravel-based documentation platform with a PHP backend and minimal JavaScript frontend. The codebase emphasizes simplicity, server-side rendering, and a hierarchical content structure: **Shelf → Book → Chapter → Page**.

## Architecture & Data Flow

### Entity Hierarchy
- **Core models** (`app/Entities/Models/`): `Bookshelf`, `Book`, `Chapter`, `Page` all extend `Entity` abstract class
- **Unified entity system**: All entities stored in single `entities` table (polymorphic), with type-specific data in `entity_container_data` (shelves/books/chapters) and `entity_page_data` (pages)
- **Permissions cascade**: Book permissions auto-cascade to chapters/pages unless overridden; Shelf permissions do NOT auto-cascade to books

### Permission System (`app/Permissions/`)
- Uses **joint permissions** table for efficient permission checks via `PermissionApplicator`
- Always check permissions via `userCan($permission, $entity)` helper (defined in `app/App/helpers.php`)
- Controllers use `checkPermission()`, `checkOwnablePermission()`, `preventGuestAccess()` methods from base `Controller`
- Permission format: `{entity}-{action}-{scope}` (e.g., `page-create-all`, `book-update-own`)

### Service Architecture
- **Repos** (`app/Entities/Repos/`): Handle CRUD operations, use `DatabaseTransaction` for multi-step operations
- **Queries** (`app/Entities/Queries/`): Build filtered entity queries with visibility/permission scopes
- **Tools** (`app/Entities/Tools/`): Reusable logic (e.g., `Cloner`, `TrashCan`, `HierarchyTransformer`)
- Services are constructor-injected, not facade-based (except `Activity`, `Theme`)

## Development Workflows

### Build & Test Commands
```bash
# Frontend assets (SASS + esbuild)
npm run build              # Dev build with sourcemaps
npm run production         # Minified production build
npm run dev                # Watch + livereload

# PHP testing (requires mysql_testing database)
composer test              # Run PHPUnit
composer refresh-test-database  # Migrate & seed test DB

# Code quality
composer lint              # PHP_CodeSniffer (show issues)
composer format            # Auto-fix PHP formatting
composer check-static      # PHPStan static analysis
npm run lint               # ESLint for JavaScript
npm run ts:lint            # TypeScript type checking
```

### Testing Patterns
- All tests extend `Tests\TestCase` with helpers: `$this->entities`, `$this->users`, `$this->permissions`, `$this->files`
- Use `$this->asAdmin()`, `$this->asEditor()`, `$this->asViewer()` for auth context
- Mock external HTTP via `$this->mockHttpClient($responses)`
- Assert HTML with `$this->withHtml($resp)->assertElementContains($selector, $text)`
- Tests use **database transactions** (auto rollback), targeting `mysql_testing` connection

## Code Conventions

### PHP Patterns
- **Namespace follows folder structure**: `BookStack\Entities\Models\Book` → `app/Entities/Models/Book.php`
- **Autoloaded helpers**: `app/App/helpers.php` provides `user()`, `userCan()`, `setting()`, `theme_path()`, `versioned_asset()`
- **Controller notifications**: Use `showSuccessNotification()`, `showErrorNotification()`, `showWarningNotification()` instead of direct session flash
- **Activity logging**: `$this->logActivity($type, $entity)` or `Activity::add($type, $entity)` facade
- **Model interfaces**: `Loggable`, `Favouritable`, `Viewable`, `OwnableInterface`, `SluggableInterface` indicate entity capabilities

### JavaScript Component System
- Components in `resources/js/components/` extend `Component` class
- Register in `resources/js/components/index.js` componentMapping
- HTML usage: `<div component="dropdown" refs="dropdown@toggle dropdown@menu" option:dropdown:speed="500">`
- Access via: `this.$el` (root), `this.$refs.toggle`, `this.$manyRefs.button`, `this.$opts.speed`
- Global helpers: `window.$http`, `window.$events`, `window.$components`, `window.$trans`

### Theme System
- **Visual customization**: Place overrides in `themes/<APP_THEME>/` to override `resources/views/`, `resources/icons/`, `lang/`
- **Logical hooks** (`app/Theming/ThemeService.php`): Listen to `ThemeEvents` in custom `functions.php` placed in theme folder
- Access configured theme: `Theme::getTheme()` facade or `theme_path($path)` helper

## Key Files & Patterns

### Routing
- Web routes: `routes/web.php` (Blade views)
- API routes: `routes/api.php` (all prefixed `/api`, use `ApiController` base)
- API controllers return JSON, web controllers return views or redirects

### Database Migrations
- Entity data migration from separate tables to unified `entities` table completed in `2025_09_15_134701_migrate_entity_data.php`
- Use `DatabaseTransaction` class (not Laravel's DB::transaction) for entity operations

### View Structure
- Layouts: `resources/views/layouts/` (`tri.blade.php` for 3-column, `simple.blade.php` for centered)
- Partials: Common UI in `resources/views/common/`, entity-specific in `resources/views/{entities}/parts/`
- Blade directives: `@icon('name')`, `{!! $entity->descriptionInfo()->getHtml() !!}`, `{{ trans('entities.books') }}`

## Common Pitfalls

1. **Don't use `DB::transaction()`** for entity operations — use `new DatabaseTransaction(function() {...})`
2. **Shelf permissions don't cascade** — must explicitly copy to books via `shelves_copy_permissions_to_books` action
3. **Test with less privileged users** — avoid `asAdmin()` unless testing admin-only features
4. **Always rebuild permissions** after entity permission changes: `$entity->rebuildPermissions()`
5. **Asset changes require rebuild** — run `npm run build` or `npm run dev` after editing SASS/JS
6. **Mock external calls in tests** — use `$this->mockHttpClient()` for HTTP, never make real external requests

## Reference Documentation
- Development setup: `dev/docs/development.md`
- PHP testing guide: `dev/docs/php-testing.md`
- JavaScript system: `dev/docs/javascript-code.md`
- Theme system: `dev/docs/visual-theme-system.md`, `dev/docs/logical-theme-system.md`
