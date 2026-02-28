# AI Coding Assistant Instructions for Laravel "Course" Project

## Project Overview
This is a Laravel 12 web application with a simple listing feature. It uses Pest for testing, Vite for frontend asset compilation with Tailwind CSS, and Sanctum for API authentication. The app displays hardcoded listings via routes and views.

## Architecture
- **Framework**: Laravel 12 (MVC pattern).
- **Frontend**: Vite + Tailwind CSS; views in `resources/views/` (PHP-based, not Blade).
- **Backend**: Models in `app/Models/` with static methods (e.g., `Listing::all()` returns array of listings).
- **Routes**: Defined in `routes/web.php` and `routes/api.php`; web routes use closures for simplicity.
- **Database**: Migrations in `database/migrations/`; no dynamic models yet.
- **Testing**: Pest in `tests/`; run with `php artisan test`.
- **Build/Dev**: `composer setup` for initial setup; `npm run dev` for concurrent server/queue/Vite.

## Key Patterns
- **Models**: Static methods for data (e.g., `Listing::find($id)` loops through `all()` array).
- **Views**: Inline PHP in `.php` files; foreach loops for rendering (e.g., `resources/views/listing.php`).
- **Routes**: Simple closures; data passed as arrays (e.g., `'listings' => Listing::all()`).
- **Naming**: Classes capitalized (e.g., `Listing`); variables plural for arrays (e.g., `$listings`).
- **Error Handling**: Basic; no custom exceptions yet.
- **Dependencies**: Axios for API calls; no complex integrations.

## Workflows
- **Setup**: Run `composer setup` (installs deps, generates key, migrates, builds assets).
- **Development**: `php artisan serve` for server; `npm run dev` for Vite watch.
- **Testing**: `php artisan test` for Pest; focus on feature tests for routes.
- **Debugging**: Use `dd()` in routes/views; check logs in `storage/logs/`.
- **Linting**: `vendor/bin/pint` for code style (Laravel Pint).

## Conventions
- Use Pest syntax (e.g., `test('description', fn() => ...)`).
- Views: PHP echo/print; no Blade directives.
- Models: Static arrays for data; add Eloquent if needed.
- Routes: Keep simple; group API routes with middleware.
- Commit messages: Descriptive; use Git for version control.

## Examples
- **Route**: `Route::get('/', fn() => view('listing', ['listings' => Listing::all()]));`
- **View Loop**: `foreach ($listings as $listing) { echo $listing['title']; }`
- **Model Method**: `public static function find($id) { foreach (self::all() as $item) { if ($item['id'] == $id) return $item; } }`
- **Test**: `test('page loads', fn() => $this->get('/')->assertStatus(200));`

Focus on Laravel best practices; prefer static data for now; expand to database when adding CRUD.