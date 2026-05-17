# PageTurner Online Bookstore Management System v1.8

PageTurner is a Laravel-based online bookstore system with storefront browsing, cart/order workflows, admin management, customer reviews, Lab 4 security features, Lab 6 production-style data management features, and Lab 7 scalability engineering features.

## Main Existing Features Preserved

- Customer storefront and book browsing
- Cart and checkout workflow
- Customer order history
- Admin book, category, order, and user management
- Customer reviews for purchased books
- Email verification
- Password reset
- Optional email-based two-factor authentication with recovery codes
- Admin and customer dashboards
- Email notifications for orders, reviews, and security events
- Policies and middleware for role-based security

## New v1.7 / Lab 6 Features

- Book imports from CSV, XLS, and XLSX
- User imports from CSV, XLS, and XLSX
- Required template/header validation for imports
- Chunked import processing with 1000-row chunks
- Queue support for large imports and Excel imports
- Import logs with success/failure counts and failure reports
- Duplicate book handling: skip or update existing ISBNs
- Book exports with category, price, stock, date, selected-book, and column filters
- Order exports with status, date, and customer filters
- User exports with JSON, CSV, XLSX, and PII redaction
- Customer personal-data export
- Customer order-history export
- Financial revenue/tax reports
- Audit log export
- Manual backup trigger
- Automated backup configuration using Spatie Laravel Backup
- Scheduled tasks for backups, cleanup, reports, notifications, logs, sessions, orders, and audit archiving
- Custom audit logs with sensitive-field redaction and checksum validation
- Audit dashboard with filtering and integrity status
- API rate limiting by user tier
- API rate-limit hit logging
- API response camelCase transformation
- API field filtering with `?fields=id,title,price`
- API ETag support
- Optional MySQL read/write splitting settings
- Admin data-management dashboard widgets


## New v1.8 / Lab 7 Features

- Optimized `BookFactory` with valid ISBN-13 generation
- `MassBookSeeder` for up to 1,000,000 realistic book records
- Chunked batch inserts with memory-conscious garbage collection
- Book scalability fields: publisher, format, active flag, publication date
- Composite, covering-style, cursor, ISBN, and full-text indexes
- `BookRepository` with cursor pagination and optimized select/eager-load patterns
- `BookCacheService` with Redis tag support and safe file/database fallback
- `BookObserver` cache invalidation on save/delete
- API `BookResource` and `CategoryResource` for lean JSON responses
- Exact ISBN API lookup at `/api/books/isbn/{isbn}`
- Laravel Scout configuration with database driver default and Meilisearch option
- Batch indexing command: `php artisan books:index-batch`
- Simulated materialized view table: `mv_bestseller_stats`
- Refresh command: `php artisan app:refresh-materialized-views`
- Query benchmark command and `query_performance_logs` table
- Data Management dashboard scalability widgets
- Redis cache/session/queue environment template
- Optional read/write splitting, shard connection templates, and `Shardable` trait
- Optional documented partitioning migration guarded by `LAB7_ENABLE_PARTITIONING`

## Setup

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

On macOS/Linux, replace the copy command with:

```bash
cp .env.example .env
```

Run the queue worker in another terminal when testing imports/exports:

```bash
php artisan queue:work
```

## Default Seeder Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@pageturner.com | password |
| Customer | john@example.com | password |
| Customer | jane@example.com | password |
| Customer | aira@example.com | password |

## Gmail SMTP Configuration

Update `.env` with a Gmail App Password, not your normal Gmail password:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourgmail@gmail.com
MAIL_PASSWORD=your_gmail_app_password_without_spaces
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=yourgmail@gmail.com
MAIL_FROM_NAME="PageTurner Bookstore"
```

Then clear and rebuild the configuration cache:

```bash
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

To test mail sending:

```bash
php artisan tinker
```

```php
Mail::raw('Gmail SMTP Test Successful', function ($message) {
    $message->to('yourpersonalemail@example.com')
        ->subject('Laravel Gmail SMTP Test');
});
```

## Lab 6 Backup Configuration

The project uses `spatie/laravel-backup`. For local testing, the local disk is enough. Optional S3-compatible backup settings are included in `.env.example`.

Useful commands:

```bash
php artisan backup:run
php artisan backup:clean
php artisan backup:monitor
```

On Windows/XAMPP, backup commands may require `mysqldump` to be available in PATH. Common XAMPP path:

```text
C:\xampp\mysql\bin
```

## Scheduler Setup

To test scheduled tasks manually:

```bash
php artisan schedule:run
```

For production-style scheduling, add this cron entry on the server:

```bash
* * * * * cd /path/to/pageturner && php artisan schedule:run >> /dev/null 2>&1
```

Scheduled Lab 6 tasks include:

- Daily backup at 02:00
- Weekly full backup every Sunday
- Backup cleanup
- Backup health monitoring
- Pending order cleanup
- Session cleanup
- Log rotation
- Daily sales report generation
- Notification pruning
- Audit log archiving


## Lab 7 Scalability Commands

Run a small local seed test first:

```bash
LAB7_MASS_BOOK_TOTAL=10000 php artisan db:seed --class=MassBookSeeder --no-interaction
```

Run the full 1M book seeder:

```bash
php artisan db:seed --class=MassBookSeeder --no-interaction
```

Refresh materialized bestseller/inventory stats:

```bash
php artisan app:refresh-materialized-views
```

Run query benchmarks:

```bash
php artisan benchmark:books --iterations=100
```

Run strict benchmark mode:

```bash
php artisan benchmark:books --iterations=100 --strict
```

Run batch search indexing:

```bash
php artisan books:index-batch --chunk=2000
```

## Useful Routes

| Route | Purpose |
|---|---|
| `/` or `/home` | Storefront home |
| `/books` | Browse books |
| `/login` | Login/register interface |
| `/forgot-password` | Password reset request |
| `/verify-email` | Email verification notice |
| `/two-factor-challenge` | 2FA OTP challenge |
| `/dashboard` | Customer dashboard |
| `/profile` | Profile and security settings |
| `/exports/my-data` | Customer personal data export |
| `/exports/my-orders` | Customer order history export |
| `/admin` | Admin dashboard |
| `/admin/books` | Book management |
| `/admin/categories` | Category management |
| `/admin/orders` | Order management |
| `/admin/users` | User management |
| `/admin/data-management` | Lab 6 data-management and Lab 7 scalability dashboard |
| `/admin/import-export` | Import/export center |
| `/admin/audit-logs` | Audit dashboard |
| `/admin/backups` | Backup dashboard |
| `/api/books` | Rate-limited, cursor-paginated optimized book API |
| `/api/books/isbn/{isbn}` | Cached exact ISBN lookup API |

## Validation Checklist

```bash
php artisan route:list
php artisan migrate:fresh --seed
php artisan queue:work
php artisan schedule:run
php artisan test
```

Manual checks:

1. Register a new customer and confirm that the email verification notice appears.
2. Confirm that an unverified customer cannot place orders or submit reviews.
3. Request a password reset email from `/forgot-password`.
4. Enable 2FA from `/profile`, log out, log back in, and verify the OTP challenge.
5. Place a customer order and confirm customer/admin notifications.
6. Update an order status as admin and confirm customer notification.
7. Submit a review as a verified purchaser and confirm admin notification.
8. Confirm admin-only routes return 403 for non-admin users.
9. Import a valid book CSV from `/admin/import-export?section=imports`.
10. Import a malformed book CSV and confirm the failure report appears in logs.
11. Export books as CSV, XLSX, and PDF.
12. Export users with PII redaction enabled.
13. Run `php artisan backup:run` or trigger manual backup from `/admin/backups`.
14. Open `/admin/audit-logs` and confirm changes generate audit entries.
15. Repeatedly call `/api/books` and confirm rate limiting eventually returns 429.

16. Run `php artisan db:seed --class=MassBookSeeder --no-interaction` or a smaller `LAB7_MASS_BOOK_TOTAL=10000` dry run.
17. Run `php artisan app:refresh-materialized-views` and confirm `/admin/data-management` shows bestseller stats.
18. Run `php artisan benchmark:books --iterations=100` and save the terminal output as Lab 7 evidence.
19. Test `/api/books?per_page=100` and `/api/books/isbn/{isbn}`.
20. Update any book and confirm cached catalog/ISBN results are invalidated.
