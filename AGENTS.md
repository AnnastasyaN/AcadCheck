# AcadCheck AI — AGENTS.md

## Quick start
```bash
composer install
cp .env.example .env      # set DB credentials + AI_API_KEY
php artisan key:generate
php artisan migrate --seed
npm install ; npm run build
composer run dev           # runs server + queue + logs + Vite concurrently
```

## Commands
| Action | Command |
|--------|---------|
| Dev all-in-one | `composer run dev` (server + queue + logs + Vite) |
| Run all tests | `composer run test` (runs `config:clear` then `php artisan test`) |
| Single test | `php artisan test --filter=DocumentApiTest` |
| Single suite | `php artisan test --testsuite=Feature` |
| With coverage | `php artisan test --coverage` |
| Queue worker | `php artisan queue:work` |
| Format code | `./vendor/bin/pint` (Laravel Pint) |
| First-time setup | `composer run setup` |

## Architecture

**Semi-SPA**: Blade views serve HTML shells; `resources/js/app.js` (~3338 lines) handles all dynamic behavior via `fetch()` to `/api/*`. Web routes (`routes/web.php`) have **no server-side auth middleware** — protection is client-side JS only (`localStorage` token).

**API auth**: Laravel Sanctum token-based. Token stored in `localStorage` as `acadcheck_token`. Users register with password confirmation, login returns a plain bearer token.

**Auth flow**: login → save token to localStorage → redirect based on role. No email verification, no rate limiting.

**Service layer**: Business logic in `app/Services/` (7 services). Controllers are thin — delegate to services.

**Standardized API responses**: `ApiResponse` trait provides consistent JSON shape (`message`, `data`, `errors`).

**File storage**: Documents on `storage/app/private/` (local disk, not publicly accessible). Allowed: PDF/DOCX, max 10 MB.

**Queue / Cache / Session**: All use `database` driver.

## AI provider
Configured via `.env` → `config/services.php`:
```
AI_PROVIDER=opencode  # or groq
AI_API_KEY=sk-...
AI_BASE_URL=https://opencode.ai/zen/v1
AI_MODEL=deepseek-v4-flash-free
```
Falls back to `GROQ_*` env vars. Character limits: document 60K, reviewer comment 8K, author response 4K, revision 4K.

## Testing quirks
- All AI calls are **mocked** in tests — no real API calls.
- Tests use `RefreshDatabase` trait + `Sanctum::actingAs($user)`.
- File upload tests use `Storage::fake('local')` + `UploadedFile::fake()`.
- `TextExtractionService` is mocked for document upload tests.
- API responses are in **Indonesian**.
- `phpunit.xml` expects MySQL `academycheck_testing` DB on `127.0.0.1:3306` (root, no password).
- 93 tests / 480 assertions across 4 Unit + 18 Feature test files.

## Key conventions
- **Code style**: Laravel Pint (PSR-12), spaces/4-indent, LF endings (`.editorconfig`).
- **NPM**: `.npmrc` has `ignore-scripts=true` — npm install skips build scripts.
- **API paths**: all under `/api/*`, authenticated by `auth:sanctum` middleware; admin sub-routes under `/api/admin/*` with custom `admin` alias middleware.
- **Model fillable**: using PHP 8 `#[Fillable]` attributes (Laravel 13).
- **Status enums** (not DB-enforced — plain strings):
  - Document: `uploaded`, `analyzed`, `need_revision`, `revised`, `ready`, `archived`
  - Comment priority: `minor`, `major`, `critical`
  - Comment status: `pending`, `in_progress`, `done`, `rejected_with_reason`
- **User roles**: `user` (default) / `admin` — `is_active` flag gates login.
- **Known gaps** (from audit): web routes lack server-side auth; no update/delete document endpoints initially; admin journal tests were incomplete; `documents.latest_version_id` is not a FK; journals lack unique constraints.

## Key files
| Purpose | Path |
|---------|------|
| API routes | `routes/api.php` |
| Web (Blade) routes | `routes/web.php` |
| Frontend JS | `resources/js/app.js` |
| App layout | `resources/views/layouts/app.blade.php` |
| Middleware registration | `bootstrap/app.php` |
| AI config | `config/services.php` |
| Models | `app/Models/` (13 models) |
| Services | `app/Services/` (7 services) |
| Migrations | `database/migrations/` (22 files) |
