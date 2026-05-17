<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Book;
use App\Models\Category;
use App\Models\ExportLog;
use App\Models\ImportLog;
use App\Models\Order;
use App\Models\User;
use App\Support\AuditLogger;
use App\Exports\AuditLogsExport;
use App\Exports\BooksExport;
use App\Exports\FinancialReportsExport;
use App\Exports\OrdersExport;
use App\Exports\PersonalOrdersExport;
use App\Exports\UsersExport;
use App\Imports\BooksImport;
use App\Imports\UsersImport;
use App\Jobs\MarkExportLogCompleted;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ImportExportController extends Controller
{
    public const EXPORTABLE_BOOK_COLUMNS = [
        'id' => 'ID',
        'isbn' => 'ISBN',
        'title' => 'Title',
        'author' => 'Author',
        'publisher' => 'Publisher',
        'category' => 'Category',
        'price' => 'Price',
        'format' => 'Format',
        'stock_quantity' => 'Stock Quantity',
        'published_at' => 'Published At',
        'description' => 'Description',
        'created_at' => 'Created At',
    ];

    public function index(): View
    {
        return view('admin.import-export.index', [
            'imports' => Schema::hasTable('import_logs')
                ? ImportLog::latest()->paginate(10, ['*'], 'imports_page')
                : new LengthAwarePaginator([], 0, 10, LengthAwarePaginator::resolveCurrentPage('imports_page'), [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => 'imports_page',
                ]),
            'exports' => Schema::hasTable('export_logs')
                ? ExportLog::latest()->paginate(10, ['*'], 'exports_page')
                : new LengthAwarePaginator([], 0, 10, LengthAwarePaginator::resolveCurrentPage('exports_page'), [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => 'exports_page',
                ]),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'customers' => User::orderBy('name')->get(['id', 'name', 'email']),
            'books' => Book::query()
                ->with('category:id,name')
                ->orderBy('title')
                ->get(['id', 'category_id', 'title', 'author', 'isbn', 'price', 'stock_quantity']),
            'bookColumns' => self::EXPORTABLE_BOOK_COLUMNS,
        ]);
    }

    public function downloadBookTemplate()
    {
        $path = 'import-templates/books_import_template.csv';

        if (! Storage::disk('local')->exists($path)) {
            Storage::disk('local')->put($path, implode("\n", [
                'ISBN,Title,Author,Publisher,Price,Format,Stock,Category,Published_At,Description',
                '9780000000001,Sample Book,Sample Author,PageTurner Press,499.00,paperback,25,Fiction,2026-01-01,Short book description',
            ]));
        }

        return Storage::disk('local')->download($path, 'books_import_template.csv');
    }

    public function downloadUserTemplate()
    {
        $path = 'import-templates/users_import_template.csv';

        if (! Storage::disk('local')->exists($path)) {
            Storage::disk('local')->put($path, implode("\n", [
                'Name,Email,Role,Subscription_Tier,Password',
                'Corporate Buyer,corporate@example.com,customer,premium,Password123!',
                'Admin User,admin@example.com,admin,standard,Password123!',
            ]));
        }

        return Storage::disk('local')->download($path, 'users_import_template.csv');
    }


    public function importBooks(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls'],
            'duplicate_strategy' => ['required', Rule::in(['skip', 'update'])],
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('imports', 'local');
        $extension = strtolower((string) $uploadedFile->getClientOriginalExtension());
        $estimatedRows = $this->estimateCsvRowCount($uploadedFile);

        $importLog = ImportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'books',
            'filename' => $uploadedFile->getClientOriginalName(),
            'disk' => 'local',
            'path' => $path,
            'status' => $this->excelImportsAvailable() ? 'queued' : 'processing',
            'duplicate_strategy' => $validated['duplicate_strategy'],
            'started_at' => now(),
            'failure_report' => [],
            'meta' => [
                'extension' => $extension,
                'estimated_rows' => $estimatedRows,
                'chunk_size' => 1000,
                'queued' => $this->excelImportsAvailable(),
            ],
        ]);

        if ($this->excelImportsAvailable()) {
            $import = new BooksImport($importLog, $validated['duplicate_strategy']);

            if ($this->shouldQueueImport($uploadedFile, $estimatedRows)) {
                Excel::queueImport($import, $path, 'local');

                AuditLogger::custom('books_import_queued', [
                    'new_values' => ['import_log_id' => $importLog->id, 'filename' => $importLog->filename],
                ], ImportLog::class, $importLog->id);

                return back()->with('success', 'Book import was queued. Run php artisan queue:work to process large imports.');
            }

            Excel::import($import, $path, 'local');

            AuditLogger::custom('books_import_completed', [
                'new_values' => [
                    'import_log_id' => $importLog->id,
                    'filename' => $importLog->filename,
                    'rows_processed' => $importLog->fresh()->rows_processed,
                    'rows_succeeded' => $importLog->fresh()->rows_succeeded,
                    'rows_failed' => $importLog->fresh()->rows_failed,
                ],
            ], ImportLog::class, $importLog->id);

            return back()->with('success', 'Book import completed. Success: '.$importLog->fresh()->rows_succeeded.' | Failed: '.$importLog->fresh()->rows_failed);
        }

        if (! in_array($extension, ['csv', 'txt'], true)) {
            $importLog->update([
                'status' => 'failed',
                'completed_at' => now(),
                'meta' => array_merge($importLog->meta ?? [], [
                    'error' => 'Laravel Excel is required for XLS/XLSX imports. Run composer install.',
                ]),
            ]);

            return back()->with('error', 'XLS/XLSX import requires Laravel Excel. Run composer install, then retry.');
        }

        $this->processBooksCsvSynchronously($uploadedFile, $importLog, $validated['duplicate_strategy']);

        AuditLogger::custom('books_import_completed', [
            'new_values' => [
                'import_log_id' => $importLog->id,
                'filename' => $importLog->filename,
                'rows_processed' => $importLog->fresh()->rows_processed,
                'rows_succeeded' => $importLog->fresh()->rows_succeeded,
                'rows_failed' => $importLog->fresh()->rows_failed,
            ],
        ], ImportLog::class, $importLog->id);

        return back()->with('success', 'Book import completed. Success: '.$importLog->fresh()->rows_succeeded.' | Failed: '.$importLog->fresh()->rows_failed);
    }


    public function importUsers(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls'],
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('imports', 'local');
        $extension = strtolower((string) $uploadedFile->getClientOriginalExtension());
        $estimatedRows = $this->estimateCsvRowCount($uploadedFile);

        $importLog = ImportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'users',
            'filename' => $uploadedFile->getClientOriginalName(),
            'disk' => 'local',
            'path' => $path,
            'status' => $this->excelImportsAvailable() ? 'queued' : 'processing',
            'duplicate_strategy' => 'update',
            'started_at' => now(),
            'failure_report' => [],
            'meta' => [
                'extension' => $extension,
                'estimated_rows' => $estimatedRows,
                'chunk_size' => 1000,
                'queued' => $this->excelImportsAvailable(),
            ],
        ]);

        if ($this->excelImportsAvailable()) {
            $import = new UsersImport($importLog);

            if ($this->shouldQueueImport($uploadedFile, $estimatedRows)) {
                Excel::queueImport($import, $path, 'local');

                AuditLogger::custom('users_import_queued', [
                    'new_values' => ['import_log_id' => $importLog->id, 'filename' => $importLog->filename],
                ], ImportLog::class, $importLog->id);

                return back()->with('success', 'User import was queued. Run php artisan queue:work to process large imports.');
            }

            Excel::import($import, $path, 'local');

            AuditLogger::custom('users_import_completed', [
                'new_values' => [
                    'import_log_id' => $importLog->id,
                    'filename' => $importLog->filename,
                    'rows_processed' => $importLog->fresh()->rows_processed,
                    'rows_succeeded' => $importLog->fresh()->rows_succeeded,
                    'rows_failed' => $importLog->fresh()->rows_failed,
                ],
            ], ImportLog::class, $importLog->id);

            return back()->with('success', 'User import completed. Success: '.$importLog->fresh()->rows_succeeded.' | Failed: '.$importLog->fresh()->rows_failed);
        }

        if (! in_array($extension, ['csv', 'txt'], true)) {
            $importLog->update([
                'status' => 'failed',
                'completed_at' => now(),
                'meta' => array_merge($importLog->meta ?? [], [
                    'error' => 'Laravel Excel is required for XLS/XLSX imports. Run composer install.',
                ]),
            ]);

            return back()->with('error', 'XLS/XLSX import requires Laravel Excel. Run composer install, then retry.');
        }

        $this->processUsersCsvSynchronously($uploadedFile, $importLog);

        AuditLogger::custom('users_import_completed', [
            'new_values' => [
                'import_log_id' => $importLog->id,
                'filename' => $importLog->filename,
                'rows_processed' => $importLog->fresh()->rows_processed,
                'rows_succeeded' => $importLog->fresh()->rows_succeeded,
                'rows_failed' => $importLog->fresh()->rows_failed,
            ],
        ], ImportLog::class, $importLog->id);

        return back()->with('success', 'User import completed. Success: '.$importLog->fresh()->rows_succeeded.' | Failed: '.$importLog->fresh()->rows_failed);
    }

    public function exportBooks(Request $request)
    {
        $filters = $request->validate([
            'selected_book_ids' => ['nullable', 'array'],
            'selected_book_ids.*' => ['integer', 'exists:books,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'min_price' => ['nullable', 'numeric'],
            'max_price' => ['nullable', 'numeric'],
            'stock_status' => ['nullable', Rule::in(['in_stock', 'out_of_stock'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'format' => ['required', Rule::in(['csv', 'pdf', 'xlsx'])],
            'columns' => ['nullable', 'array'],
            'columns.*' => ['string', Rule::in(array_keys(self::EXPORTABLE_BOOK_COLUMNS))],
        ]);

        $columns = array_values(array_unique($filters['columns'] ?? []));
        $requestedFormat = $filters['format'];
        unset($filters['columns'], $filters['format']);

        if ($requestedFormat === 'pdf' && ! $this->pdfExportsAvailable()) {
            return back()->with('error', 'PDF export is unavailable (missing PDF renderer). Please choose CSV.');
        }

        $actualFormat = $this->resolveTabularExportFormat($requestedFormat);
        $filename = 'books_export_'.now()->format('Ymd_His').'.'.$actualFormat;
        $bookQuery = $this->buildBooksQuery($filters);
        $recordCount = (clone $bookQuery)->count();

        $exportLog = ExportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'books',
            'format' => $actualFormat,
            'filename' => $filename,
            'status' => 'processing',
            'filters' => $filters,
            'columns' => $columns,
            'started_at' => now(),
            'total_records' => $recordCount,
            'meta' => [
                'requested_format' => $requestedFormat,
                'selected_books_count' => count($filters['selected_book_ids'] ?? []),
            ],
        ]);

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            $path = 'exports/'.$filename;
            $selectedColumns = $columns !== [] ? $columns : array_keys(self::EXPORTABLE_BOOK_COLUMNS);

            if ($recordCount > 10000) {
                $exportLog->update(['status' => 'queued']);
                Excel::queue(new BooksExport($filters, $selectedColumns), $path, 'local')
                    ->chain([new MarkExportLogCompleted($exportLog->id, 'local', $path)]);

                AuditLogger::custom('books_export_queued', [
                    'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename, 'total_records' => $recordCount],
                ], ExportLog::class, $exportLog->id);

                return back()->with('success', 'Book export was queued. Run php artisan queue:work to complete it.');
            }

            Excel::store(new BooksExport($filters, $selectedColumns), $path, 'local');
        } elseif ($requestedFormat === 'pdf') {
            $books = $bookQuery->get();
            $pdf = Pdf::loadView('admin.import-export.books-pdf', [
                'books' => $books,
                'columns' => $columns !== [] ? $columns : array_keys(self::EXPORTABLE_BOOK_COLUMNS),
                'columnLabels' => self::EXPORTABLE_BOOK_COLUMNS,
                'filters' => $filters,
            ]);
            Storage::disk('local')->put('exports/'.$filename, $pdf->output());
        } else {
            $selectedColumns = $columns !== [] ? $columns : array_keys(self::EXPORTABLE_BOOK_COLUMNS);
            $headers = array_map(fn (string $column) => self::EXPORTABLE_BOOK_COLUMNS[$column] ?? Str::headline($column), $selectedColumns);
            $rows = $bookQuery->get()->map(function (Book $book) use ($selectedColumns) {
                $row = [
                    'id' => $book->id,
                    'isbn' => $book->isbn,
                    'title' => $book->title,
                    'author' => $book->author,
                    'publisher' => $book->publisher,
                    'category' => $book->category?->name,
                    'price' => $book->price,
                    'format' => $book->format,
                    'stock_quantity' => $book->stock_quantity,
                    'published_at' => optional($book->published_at)?->toDateString(),
                    'description' => $book->description,
                    'created_at' => optional($book->created_at)?->toDateTimeString(),
                ];

                return array_map(fn (string $column) => $row[$column] ?? null, $selectedColumns);
            })->all();

            Storage::disk('local')->put('exports/'.$filename, $this->buildCsvContent($headers, $rows));
        }

        $exportLog->update([
            'status' => 'completed',
            'download_disk' => 'local',
            'download_path' => 'exports/'.$filename,
            'completed_at' => now(),
        ]);

        AuditLogger::custom('books_export_completed', [
            'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename],
        ], ExportLog::class, $exportLog->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }

    public function exportOrders(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'processing', 'completed', 'cancelled'])],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'format' => ['required', Rule::in(['csv', 'pdf', 'xlsx'])],
        ]);

        $requestedFormat = $filters['format'];
        unset($filters['format']);

        if ($requestedFormat === 'pdf' && ! $this->pdfExportsAvailable()) {
            return back()->with('error', 'PDF export is unavailable (missing PDF renderer). Please choose CSV.');
        }

        $actualFormat = $this->resolveTabularExportFormat($requestedFormat);
        $filename = 'orders_export_'.now()->format('Ymd_His').'.'.$actualFormat;
        $query = $this->buildOrdersQuery($filters);
        $recordCount = (clone $query)->count();

        $exportLog = ExportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'orders',
            'format' => $actualFormat,
            'filename' => $filename,
            'status' => 'processing',
            'filters' => $filters,
            'started_at' => now(),
            'total_records' => $recordCount,
            'meta' => ['requested_format' => $requestedFormat],
        ]);

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            $path = 'exports/'.$filename;

            if ($recordCount > 10000) {
                $exportLog->update(['status' => 'queued']);
                Excel::queue(new OrdersExport($filters), $path, 'local')
                    ->chain([new MarkExportLogCompleted($exportLog->id, 'local', $path)]);

                AuditLogger::custom('orders_export_queued', [
                    'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename, 'total_records' => $recordCount],
                ], ExportLog::class, $exportLog->id);

                return back()->with('success', 'Order export was queued. Run php artisan queue:work to complete it.');
            }

            Excel::store(new OrdersExport($filters), $path, 'local');
        } elseif ($requestedFormat === 'pdf') {
            $orders = $query->get();
            $pdf = Pdf::loadView('admin.import-export.orders-pdf', ['orders' => $orders]);
            Storage::disk('local')->put('exports/'.$filename, $pdf->output());
        } else {
            $headers = ['Order ID', 'Customer', 'Email', 'Status', 'Items', 'Total Amount', 'Payment Method', 'Delivery Option', 'Created At'];
            $rows = $query->get()->map(function (Order $order) {
                return [
                    $order->id,
                    $order->customer_name ?: $order->user?->name,
                    $order->customer_email ?: $order->user?->email,
                    $order->status,
                    $order->orderItems->sum('quantity'),
                    $order->total_amount,
                    $order->payment_method_label,
                    $order->delivery_option_label,
                    optional($order->created_at)?->toDateTimeString(),
                ];
            })->all();

            Storage::disk('local')->put('exports/'.$filename, $this->buildCsvContent($headers, $rows));
        }

        $exportLog->update([
            'status' => 'completed',
            'download_disk' => 'local',
            'download_path' => 'exports/'.$filename,
            'completed_at' => now(),
        ]);

        AuditLogger::custom('orders_export_completed', [
            'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename],
        ], ExportLog::class, $exportLog->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }

    public function exportAuditLogs(Request $request)
    {
        $filters = $request->validate([
            'event' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'format' => ['required', Rule::in(['csv', 'pdf', 'xlsx'])],
        ]);

        $requestedFormat = $filters['format'];
        unset($filters['format']);

        if ($requestedFormat === 'pdf' && ! $this->pdfExportsAvailable()) {
            return back()->with('error', 'PDF export is unavailable (missing PDF renderer). Please choose CSV.');
        }

        $actualFormat = $this->resolveTabularExportFormat($requestedFormat);
        $filename = 'audit_logs_export_'.now()->format('Ymd_His').'.'.$actualFormat;
        $query = $this->buildAuditLogQuery($filters);
        $recordCount = (clone $query)->count();

        $exportLog = ExportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'audit_logs',
            'format' => $actualFormat,
            'filename' => $filename,
            'status' => 'processing',
            'filters' => $filters,
            'started_at' => now(),
            'total_records' => $recordCount,
            'meta' => ['requested_format' => $requestedFormat],
        ]);

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            $path = 'exports/'.$filename;

            if ($recordCount > 10000) {
                $exportLog->update(['status' => 'queued']);
                Excel::queue(new AuditLogsExport($filters), $path, 'local')
                    ->chain([new MarkExportLogCompleted($exportLog->id, 'local', $path)]);

                AuditLogger::custom('audit_logs_export_queued', [
                    'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename, 'total_records' => $recordCount],
                ], ExportLog::class, $exportLog->id);

                return back()->with('success', 'Audit log export was queued. Run php artisan queue:work to complete it.');
            }

            Excel::store(new AuditLogsExport($filters), $path, 'local');
        } elseif ($requestedFormat === 'pdf') {
            $logs = $query->get();
            $pdf = Pdf::loadView('admin.import-export.audit-logs-pdf', ['logs' => $logs]);
            Storage::disk('local')->put('exports/'.$filename, $pdf->output());
        } else {
            $headers = ['ID', 'User', 'Event', 'Auditable Type', 'Auditable ID', 'Old Values', 'New Values', 'Checksum', 'Created At'];
            $rows = $query->get()->map(function (AuditLog $log) {
                return [
                    $log->id,
                    $log->user?->email,
                    $log->event,
                    $log->auditable_type,
                    $log->auditable_id,
                    json_encode($log->old_values, JSON_UNESCAPED_UNICODE),
                    json_encode($log->new_values, JSON_UNESCAPED_UNICODE),
                    $log->checksum,
                    optional($log->created_at)?->toDateTimeString(),
                ];
            })->all();

            Storage::disk('local')->put('exports/'.$filename, $this->buildCsvContent($headers, $rows));
        }

        $exportLog->update([
            'status' => 'completed',
            'download_disk' => 'local',
            'download_path' => 'exports/'.$filename,
            'completed_at' => now(),
        ]);

        AuditLogger::custom('audit_logs_export_completed', [
            'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename],
        ], ExportLog::class, $exportLog->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }


    public function exportUsers(Request $request)
    {
        $validated = $request->validate([
            'redact_pii' => ['nullable', 'boolean'],
            'format' => ['nullable', Rule::in(['json', 'csv', 'xlsx'])],
        ]);

        $redact = filter_var($validated['redact_pii'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $requestedFormat = $validated['format'] ?? 'json';
        $actualFormat = $this->resolveTabularExportFormat($requestedFormat);
        $filename = 'users_export_'.now()->format('Ymd_His').'.'.$actualFormat;
        $recordCount = User::query()->count();

        $exportLog = ExportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'users',
            'format' => $actualFormat,
            'filename' => $filename,
            'status' => 'processing',
            'filters' => ['redact_pii' => $redact],
            'total_records' => $recordCount,
            'started_at' => now(),
            'meta' => ['requested_format' => $requestedFormat],
        ]);

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            $path = 'exports/'.$filename;

            if ($recordCount > 10000) {
                $exportLog->update(['status' => 'queued']);
                Excel::queue(new UsersExport($redact), $path, 'local')
                    ->chain([new MarkExportLogCompleted($exportLog->id, 'local', $path)]);

                return back()->with('success', 'User export was queued. Run php artisan queue:work to complete it.');
            }

            Excel::store(new UsersExport($redact), $path, 'local');
        } elseif ($actualFormat === 'csv') {
            $headers = ['ID', 'Name', 'Email', 'Role', 'Subscription Tier', 'Email Verified At', 'Created At'];
            $rows = User::query()->orderBy('id')->get()->map(fn (User $user) => [
                $user->id,
                $user->name,
                $redact ? $this->redactEmail((string) $user->email) : $user->email,
                $user->role,
                $user->subscription_tier,
                optional($user->email_verified_at)?->toDateTimeString(),
                optional($user->created_at)?->toDateTimeString(),
            ])->all();

            Storage::disk('local')->put('exports/'.$filename, $this->buildCsvContent($headers, $rows));
        } else {
            $users = User::query()->orderBy('id')->get()->map(function (User $user) use ($redact) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $redact ? $this->redactEmail((string) $user->email) : $user->email,
                    'role' => $user->role,
                    'subscription_tier' => $user->subscription_tier,
                    'email_verified_at' => optional($user->email_verified_at)?->toDateTimeString(),
                    'created_at' => optional($user->created_at)?->toDateTimeString(),
                ];
            });

            Storage::disk('local')->put('exports/'.$filename, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        $exportLog->update([
            'status' => 'completed',
            'download_disk' => 'local',
            'download_path' => 'exports/'.$filename,
            'completed_at' => now(),
        ]);

        AuditLogger::custom('users_export_completed', [
            'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename],
        ], ExportLog::class, $exportLog->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }

    public function exportFinancialReport(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'group_by' => ['nullable', Rule::in(['day', 'month'])],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'format' => ['required', Rule::in(['csv', 'pdf', 'xlsx'])],
        ]);

        $groupBy = $validated['group_by'] ?? 'day';
        $taxRate = (float) ($validated['tax_rate'] ?? 12);
        $requestedFormat = $validated['format'];
        unset($validated['format']);

        if ($requestedFormat === 'pdf' && ! $this->pdfExportsAvailable()) {
            return back()->with('error', 'PDF export is unavailable (missing PDF renderer). Please choose CSV.');
        }

        $actualFormat = $this->resolveTabularExportFormat($requestedFormat);
        $rows = $this->buildFinancialReportRows($validated['from'] ?? null, $validated['to'] ?? null, $groupBy, $taxRate);
        $filename = 'financial_report_'.now()->format('Ymd_His').'.'.$actualFormat;

        $exportLog = ExportLog::create([
            'user_id' => $request->user()->id,
            'type' => 'financial_report',
            'format' => $actualFormat,
            'filename' => $filename,
            'status' => 'processing',
            'filters' => array_merge($validated, ['group_by' => $groupBy, 'tax_rate' => $taxRate]),
            'started_at' => now(),
            'total_records' => $rows->count(),
            'meta' => ['requested_format' => $requestedFormat],
        ]);

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            Storage::disk('local')->makeDirectory('exports');
            Excel::store(new FinancialReportsExport($rows), 'exports/'.$filename, 'local');
        } elseif ($requestedFormat === 'pdf') {
            $pdf = Pdf::loadView('admin.import-export.financial-report-pdf', [
                'rows' => $rows,
                'groupBy' => $groupBy,
                'taxRate' => $taxRate,
                'totals' => [
                    'gross' => $rows->sum('gross_revenue'),
                    'tax' => $rows->sum('estimated_tax'),
                    'net' => $rows->sum('net_revenue'),
                ],
            ]);
            Storage::disk('local')->put('exports/'.$filename, $pdf->output());
        } else {
            $headers = ['Period', 'Completed Orders', 'Gross Revenue', 'Estimated Tax', 'Net Revenue'];
            $csvRows = $rows->map(fn (array $row) => [
                $row['period'] ?? null,
                $row['completed_orders'] ?? 0,
                $row['gross_revenue'] ?? 0,
                $row['estimated_tax'] ?? 0,
                $row['net_revenue'] ?? 0,
            ])->all();

            Storage::disk('local')->put('exports/'.$filename, $this->buildCsvContent($headers, $csvRows));
        }

        $exportLog->update([
            'status' => 'completed',
            'download_disk' => 'local',
            'download_path' => 'exports/'.$filename,
            'completed_at' => now(),
        ]);

        AuditLogger::custom('financial_report_export_completed', [
            'new_values' => ['export_log_id' => $exportLog->id, 'filename' => $filename],
        ], ExportLog::class, $exportLog->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }

    public function downloadExport(ExportLog $exportLog)
    {
        abort_unless($exportLog->download_disk && $exportLog->download_path, 404);

        return Storage::disk($exportLog->download_disk)->download($exportLog->download_path, $exportLog->filename);
    }

    public function exportMyOrders(Request $request)
    {
        $requestedFormat = $request->validate([
            'format' => ['nullable', Rule::in(['pdf', 'csv', 'xlsx'])],
        ])['format'] ?? 'pdf';

        if ($requestedFormat === 'pdf' && ! $this->pdfExportsAvailable()) {
            $requestedFormat = 'csv';
        }

        $actualFormat = $this->resolveTabularExportFormat($requestedFormat);
        $orders = $request->user()->orders()->with(['orderItems.book'])->where('status', '!=', 'pending')->latest()->get();
        $filename = 'my_orders_'.$request->user()->id.'_'.now()->format('Ymd_His').'.'.$actualFormat;

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            Excel::store(new PersonalOrdersExport($orders), 'exports/'.$filename, 'local');
        } elseif ($requestedFormat === 'pdf') {
            $pdf = Pdf::loadView('admin.import-export.orders-pdf', ['orders' => $orders]);
            Storage::disk('local')->put('exports/'.$filename, $pdf->output());
        } else {
            $headers = ['Order ID', 'Customer', 'Email', 'Status', 'Items', 'Total Amount', 'Payment Method', 'Delivery Option', 'Created At'];
            $rows = $orders->map(function (Order $order) {
                return [
                    $order->id,
                    $order->customer_name ?: $order->user?->name,
                    $order->customer_email ?: $order->user?->email,
                    $order->status,
                    $order->orderItems->sum('quantity'),
                    $order->total_amount,
                    $order->payment_method_label,
                    $order->delivery_option_label,
                    optional($order->created_at)?->toDateTimeString(),
                ];
            })->all();

            Storage::disk('local')->put('exports/'.$filename, $this->buildCsvContent($headers, $rows));
        }

        AuditLogger::custom('personal_orders_exported', [
            'new_values' => [
                'user_id' => $request->user()->id,
                'filename' => $filename,
                'requested_format' => $requestedFormat,
            ],
        ], User::class, $request->user()->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }

    public function exportMyData(Request $request)
    {
        $user = $request->user()->load(['orders.orderItems.book', 'reviews.book']);
        $filename = 'my_data_export_'.$user->id.'_'.now()->format('Ymd_His').'.json';

        $payload = [
            'profile' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'subscription_tier' => $user->subscription_tier,
            ],
            'orders' => $user->orders,
            'reviews' => $user->reviews,
            'exported_at' => now()->toIso8601String(),
        ];

        Storage::disk('local')->put('exports/'.$filename, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        AuditLogger::custom('personal_data_exported', [
            'new_values' => ['user_id' => $user->id, 'filename' => $filename],
        ], User::class, $user->id);

        return Storage::disk('local')->download('exports/'.$filename, $filename);
    }

    protected function buildBooksQuery(array $filters): Builder
    {
        return Book::query()
            ->select(['id', 'category_id', 'isbn', 'title', 'author', 'publisher', 'price', 'format', 'stock_quantity', 'description', 'published_at', 'created_at'])
            ->with('category:id,name')
            ->when(! empty($filters['selected_book_ids']), fn (Builder $query) => $query->whereIn('id', $filters['selected_book_ids']))
            ->when(($filters['category_id'] ?? null), fn (Builder $query, $value) => $query->where('category_id', $value))
            ->when(($filters['min_price'] ?? null) !== null, fn (Builder $query) => $query->where('price', '>=', $filters['min_price']))
            ->when(($filters['max_price'] ?? null) !== null, fn (Builder $query) => $query->where('price', '<=', $filters['max_price']))
            ->when(($filters['stock_status'] ?? null) === 'in_stock', fn (Builder $query) => $query->where('stock_quantity', '>', 0))
            ->when(($filters['stock_status'] ?? null) === 'out_of_stock', fn (Builder $query) => $query->where('stock_quantity', '<=', 0))
            ->when(($filters['from'] ?? null), fn (Builder $query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when(($filters['to'] ?? null), fn (Builder $query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderBy('id');
    }

    protected function buildOrdersQuery(array $filters): Builder
    {
        return Order::query()
            ->with(['user', 'orderItems.book'])
            ->when(($filters['status'] ?? null), fn (Builder $query, $value) => $query->where('status', $value))
            ->when(($filters['user_id'] ?? null), fn (Builder $query, $value) => $query->where('user_id', $value))
            ->when(($filters['from'] ?? null), fn (Builder $query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when(($filters['to'] ?? null), fn (Builder $query, $value) => $query->whereDate('created_at', '<=', $value))
            ->latest();
    }

    protected function buildAuditLogQuery(array $filters): Builder
    {
        return AuditLog::query()
            ->with('user')
            ->when(($filters['event'] ?? null), fn (Builder $query, $value) => $query->where('event', $value))
            ->when(($filters['user_id'] ?? null), fn (Builder $query, $value) => $query->where('user_id', $value))
            ->when(($filters['from'] ?? null), fn (Builder $query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when(($filters['to'] ?? null), fn (Builder $query, $value) => $query->whereDate('created_at', '<=', $value))
            ->latest();
    }

    protected function buildFinancialReportRows(?string $from, ?string $to, string $groupBy, float $taxRate): Collection
    {
        $orders = Order::query()
            ->where('status', 'completed')
            ->when($from, fn (Builder $query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when($to, fn (Builder $query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderBy('created_at')
            ->get(['id', 'total_amount', 'created_at']);

        $grouped = $orders->groupBy(function (Order $order) use ($groupBy) {
            return $groupBy === 'month'
                ? $order->created_at?->format('Y-m')
                : $order->created_at?->format('Y-m-d');
        });

        return $grouped->map(function (Collection $group, string $period) use ($taxRate) {
            $gross = (float) $group->sum('total_amount');
            $estimatedTax = round($gross * ($taxRate / 100), 2);
            $net = round($gross - $estimatedTax, 2);

            return [
                'period' => $period,
                'completed_orders' => $group->count(),
                'gross_revenue' => round($gross, 2),
                'estimated_tax' => $estimatedTax,
                'net_revenue' => $net,
            ];
        })->values();
    }


    protected function processBooksCsvSynchronously(UploadedFile $uploadedFile, ImportLog $importLog, string $duplicateStrategy): void
    {
        $rows = $this->readCsvRows($uploadedFile);
        $failures = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $normalized = $this->normalizeImportedRow($row);
            $normalized['isbn'] = $this->normalizeIsbn((string) ($normalized['isbn'] ?? ''));
            $normalized['stock_quantity'] = $normalized['stock_quantity'] ?? $normalized['stock'] ?? 0;

            $validator = Validator::make($normalized, [
                'isbn' => [
                    'required',
                    'string',
                    'max:255',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        if (! $this->isValidIsbn((string) $value)) {
                            $fail('The '.$attribute.' field must contain a valid ISBN-10 or ISBN-13 value.');
                        }
                    },
                ],
                'title' => ['required', 'string', 'max:255'],
                'author' => ['required', 'string', 'max:255'],
                'price' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
                'stock_quantity' => ['nullable', 'integer', 'min:0'],
                'category' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
            ]);

            $importLog->increment('rows_processed');

            if ($validator->fails()) {
                $importLog->increment('rows_failed');
                $failures[] = [
                    'type' => 'validation',
                    'key' => $normalized['isbn'] ?: 'row_'.$rowNumber,
                    'row' => $rowNumber,
                    'message' => $validator->errors()->first(),
                ];
                continue;
            }

            $category = Category::query()
                ->whereRaw('LOWER(name) = ?', [Str::lower(trim((string) $normalized['category']))])
                ->first();

            if (! $category) {
                $importLog->increment('rows_failed');
                $failures[] = [
                    'type' => 'category_missing',
                    'key' => (string) $normalized['category'],
                    'row' => $rowNumber,
                    'message' => 'Category does not exist in categories table.',
                ];
                continue;
            }

            $existing = Book::where('isbn', $normalized['isbn'])->first();

            if ($existing && $duplicateStrategy === 'skip') {
                $importLog->increment('rows_failed');
                $failures[] = [
                    'type' => 'duplicate',
                    'key' => $normalized['isbn'],
                    'row' => $rowNumber,
                    'message' => 'Duplicate ISBN skipped.',
                ];
                continue;
            }

            $payload = [
                'category_id' => $category->id,
                'title' => trim((string) $normalized['title']),
                'author' => trim((string) $normalized['author']),
                'isbn' => $normalized['isbn'],
                'price' => (float) $normalized['price'],
                'stock_quantity' => (int) $normalized['stock_quantity'],
                'description' => $normalized['description'] ?? null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Book::create($payload);
            }

            $importLog->increment('rows_succeeded');
        }

        $importLog->update([
            'status' => 'completed',
            'completed_at' => now(),
            'failure_report' => $failures,
        ]);
    }

    protected function processUsersCsvSynchronously(UploadedFile $uploadedFile, ImportLog $importLog): void
    {
        $rows = $this->readCsvRows($uploadedFile);
        $failures = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $normalized = $this->normalizeImportedRow($row);

            $validator = Validator::make($normalized, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'role' => ['nullable', 'in:customer,admin'],
                'subscription_tier' => ['nullable', 'in:standard,premium'],
                'password' => ['nullable', 'string', 'min:8'],
            ]);

            $importLog->increment('rows_processed');

            if ($validator->fails()) {
                $importLog->increment('rows_failed');
                $failures[] = [
                    'type' => 'validation',
                    'key' => $normalized['email'] ?? 'row_'.$rowNumber,
                    'row' => $rowNumber,
                    'message' => $validator->errors()->first(),
                ];
                continue;
            }

            User::updateOrCreate(
                ['email' => $normalized['email']],
                [
                    'name' => $normalized['name'],
                    'role' => $normalized['role'] ?? 'customer',
                    'subscription_tier' => $normalized['subscription_tier'] ?? 'standard',
                    'password' => $normalized['password'] ?: Str::password(12),
                    'is_admin' => ($normalized['role'] ?? 'customer') === 'admin',
                ]
            );

            $importLog->increment('rows_succeeded');
        }

        $importLog->update([
            'status' => 'completed',
            'completed_at' => now(),
            'failure_report' => $failures,
        ]);
    }

    protected function estimateCsvRowCount(UploadedFile $file): ?int
    {
        $extension = strtolower((string) $file->getClientOriginalExtension());

        if (! in_array($extension, ['csv', 'txt'], true)) {
            return null;
        }

        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return null;
        }

        $rows = 0;
        while (fgetcsv($handle) !== false) {
            $rows++;
        }
        fclose($handle);

        return max(0, $rows - 1);
    }

    protected function shouldQueueImport(UploadedFile $file, ?int $estimatedRows): bool
    {
        $extension = strtolower((string) $file->getClientOriginalExtension());

        return in_array($extension, ['xlsx', 'xls'], true)
            || ($estimatedRows !== null && $estimatedRows > 1000);
    }

    protected function excelImportsAvailable(): bool
    {
        return class_exists(Excel::class) && interface_exists(\Maatwebsite\Excel\Concerns\WithHeadingRow::class);
    }

    protected function excelExportsAvailable(): bool
    {
        return class_exists(Excel::class) && class_exists(ExcelFormat::class);
    }

    protected function redactEmail(string $email): string
    {
        return preg_replace('/(^.).*(@.*$)/', '$1***$2', $email) ?: '[redacted]';
    }

    protected function readCsvRows(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            return [];
        }

        $headers = null;
        $rows = [];

        while (($data = fgetcsv($handle)) !== false) {
            if ($data === [null] || $data === false) {
                continue;
            }

            if ($headers === null) {
                $headers = array_map(fn ($header) => $this->normalizeHeader((string) $header), $data);
                continue;
            }

            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = array_key_exists($index, $data) ? trim((string) $data[$index]) : null;
            }

            if (collect($row)->filter(fn ($value) => $value !== null && $value !== '')->isEmpty()) {
                continue;
            }

            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    protected function normalizeImportedRow(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {
            $normalized[$this->normalizeHeader((string) $key)] = $value === '' ? null : $value;
        }

        return $normalized;
    }

    protected function normalizeHeader(string $header): string
    {
        return Str::snake(trim($header));
    }

    protected function buildCsvContent(array $headers, array $rows): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);

        foreach ($rows as $row) {
            fputcsv($handle, array_map(function ($value) {
                if (is_array($value) || is_object($value)) {
                    return json_encode($value, JSON_UNESCAPED_UNICODE);
                }

                return $value;
            }, $row));
        }

        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $content;
    }


    protected function resolveTabularExportFormat(string $requestedFormat): string
    {
        if ($requestedFormat === 'pdf') {
            return 'pdf';
        }

        if ($requestedFormat === 'xlsx' && $this->excelExportsAvailable()) {
            return 'xlsx';
        }

        if ($requestedFormat === 'json') {
            return 'json';
        }

        return 'csv';
    }

    protected function pdfExportsAvailable(): bool
    {
        return class_exists(Pdf::class);
    }

    protected function isValidIsbn(string $value): bool
    {
        $isbn = $this->normalizeIsbn($value);

        if (preg_match('/^\d{13}$/', $isbn) === 1) {
            return true;
        }

        return preg_match('/^\d{9}[\dX]$/', $isbn) === 1;
    }

    protected function normalizeIsbn(string $value): string
    {
        return strtoupper(preg_replace('/[^0-9X]/i', '', $value) ?? '');
    }
}
