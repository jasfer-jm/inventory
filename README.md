# Inventory — Secure Laravel Inventory System

Group project: lightweight inventory system built with **Laravel + Breeze (Blade)**, hardened (Blue Team)
and penetration-tested against peer systems (Red Team).

## Features
- Roles: **Admin** and **Standard User** (register / login)
- CRUD: users manage **their own** items, admins manage **all** items
- Attack surfaces: **search/filter bar** (items list) and **file upload** (item attachment)

## Seeded test accounts
| Role  | Email                  | Password         |
|-------|------------------------|------------------|
| Admin | admin@inventory.test   | Admin@12345678   |
| User  | user1@inventory.test   | User1@12345678   |
| User  | user2@inventory.test   | User2@12345678   |

## Local setup
```bash
git clone <repo-url> inventory && cd inventory
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve        # or open http://inventory.test with Laravel Herd
```

## Run tests
```bash
php artisan test --filter="PasswordPolicyTest|AccessControlTest|InputSecurityTest"
```

## Security controls (Blue Team checklist)
| Requirement | Implementation | File |
|---|---|---|
| Strong passwords | min 12, mixed case, numbers, symbols (+ breached check in production) | `app/Providers/AppServiceProvider.php` |
| RBAC | `role:admin` middleware on `/admin` | `app/Http/Middleware/EnsureRole.php`, `bootstrap/app.php`, `routes/web.php` |
| Ownership / IDOR | `ItemPolicy` + `Gate::authorize()` in every item action, query scoped to owner | `app/Policies/ItemPolicy.php`, `ItemController.php` |
| No mass-assigned role | `role`, `user_id`, `attachment_*` not in `$fillable` | `app/Models/*.php` |
| SQL injection | Eloquent parameter binding, validated `q`, LIKE wildcards escaped | `ItemController@index` |
| XSS | Blade `{{ }}` escaping only, CSP header | views, `SecurityHeaders.php` |
| CSRF | `@csrf` on all forms (VerifyCsrfToken is on by default) | views |
| Login rate limit | 5 attempts / minute per email+IP (Breeze `LoginRequest`) + `throttle:60,1` on app routes | Breeze, `routes/web.php` |
| File upload | whitelist jpg/png/pdf, MIME check, 2 MB max, random name, private disk, authorized download only | `ItemRequest.php`, `ItemController@attachment` |
| Debug off | `APP_DEBUG=false` | `.env.production.example` |
| Security logging | failed logins, lockouts, 403/419/429, rejected uploads, suspicious input | `app/Support/SecurityLog.php`, `app/Listeners/*` |
| Security headers | X-Frame-Options, nosniff, CSP, HSTS, Referrer-Policy | `SecurityHeaders.php` |

Security log files: `storage/logs/security-YYYY-MM-DD.log` (also visible to admins in `/admin`).

## Team
| Member | Responsibility |
|---|---|
| Jasfer Medillo | Database: migrations, models, seeders |
| Rhea Jean Valdez | Password policy, security logging, login listeners |
| John Pritz Gomez | RBAC middleware, ItemPolicy, security headers, admin controller |
| Adrian Carl Castro | Item controller, validation, secure upload, routes |
| Andrei Nexiel Martel | Views/UI, documentation, VAPT & patch-log templates |

## Reports
- `docs/VAPT_REPORT_TEMPLATE.md`
- `docs/DEFENSE_PATCH_LOG_TEMPLATE.md`
