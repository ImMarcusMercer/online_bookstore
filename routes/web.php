<?php

use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AIUsageController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DataManagementController;
use App\Http\Controllers\Admin\ImportExportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AI\BookAssistantController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileTwoFactorController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TwoFactorChallengeController;
use App\Http\Controllers\ViewController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', [ViewController::class, 'showHome'])->name('landing');
Route::get('/home', [ViewController::class, 'showHome'])->name('home');

Route::get('/books', [ViewController::class, 'showAllBooks'])->name('books.index');
Route::get('/books/{book}', [ViewController::class, 'showBook'])->name('books.show');

Route::get('/books/{book}/reviews', function (Book $book) {
    return response()->json([
        'reviews' => $book->reviews()
            ->with('user')
            ->latest()
            ->get()
            ->map(fn ($review) => [
                'user_name' => $review->user->name,
                'rating' => $review->rating,
                'comment' => $review->comment,
            ]),
    ]);
})->name('reviews.index');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/ai/book-assistant', [BookAssistantController::class, 'index'])->name('ai.book-assistant');
Route::get('/ai/book-assistant/history', [BookAssistantController::class, 'history'])
    ->middleware('throttle:30,1')
    ->name('ai.book-assistant.history');
Route::post('/ai/book-assistant/message', [BookAssistantController::class, 'message'])
    ->middleware('throttle:20,1')
    ->name('ai.book-assistant.message');
Route::post('/ai/book-assistant/reset', [BookAssistantController::class, 'reset'])
    ->middleware('throttle:10,1')
    ->name('ai.book-assistant.reset');

Route::middleware('auth')->group(function () {
    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])->name('two-factor.verify');
    Route::post('/two-factor-challenge/resend', [TwoFactorChallengeController::class, 'resend'])
        ->middleware('throttle:auth')
        ->name('two-factor.resend');

    Route::middleware('2fa')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::post('/profile/two-factor/enable', [ProfileTwoFactorController::class, 'enable'])->name('profile.two-factor.enable');
        Route::post('/profile/two-factor/disable', [ProfileTwoFactorController::class, 'disable'])->name('profile.two-factor.disable');
        Route::post('/profile/two-factor/recovery-codes', [ProfileTwoFactorController::class, 'regenerateRecoveryCodes'])->name('profile.two-factor.recovery-codes');
    });

    Route::middleware(['verified', '2fa'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{book}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/item/{item}', [CartController::class, 'updateItem'])->name('cart.item.update');
        Route::delete('/cart/item/{item}', [CartController::class, 'removeItem'])->name('cart.item.remove');
        Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

        Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/exports/my-data', [ImportExportController::class, 'exportMyData'])->name('exports.my-data');
        Route::get('/exports/my-orders', [ImportExportController::class, 'exportMyOrders'])->name('exports.my-orders');
    });
});

Route::middleware(['auth', 'verified', '2fa', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('books', AdminBookController::class);

        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('/data-management', [DataManagementController::class, 'index'])->name('data-management.index');
        Route::get('/import-export', [ImportExportController::class, 'index'])->name('import-export.index');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/ai-usage', [AIUsageController::class, 'index'])->name('ai-usage.index');
        Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/run', [BackupController::class, 'run'])->name('backups.run');

        Route::get('/import-export/template/books', [ImportExportController::class, 'downloadBookTemplate'])->name('import-export.template.books');
        Route::get('/import-export/template/users', [ImportExportController::class, 'downloadUserTemplate'])->name('import-export.template.users');
        Route::post('/import-export/books/import', [ImportExportController::class, 'importBooks'])->name('import-export.books.import');
        Route::post('/import-export/users/import', [ImportExportController::class, 'importUsers'])->name('import-export.users.import');
        Route::get('/import-export/books/export', [ImportExportController::class, 'exportBooks'])->name('import-export.books.export');
        Route::get('/import-export/orders/export', [ImportExportController::class, 'exportOrders'])->name('import-export.orders.export');
        Route::get('/import-export/users/export', [ImportExportController::class, 'exportUsers'])->name('import-export.users.export');
        Route::get('/import-export/audit-logs/export', [ImportExportController::class, 'exportAuditLogs'])->name('import-export.audit-logs.export');
        Route::get('/import-export/financial-report/export', [ImportExportController::class, 'exportFinancialReport'])->name('import-export.financial-report.export');
        Route::get('/import-export/download/{exportLog}', [ImportExportController::class, 'downloadExport'])->name('import-export.download');
    });

require __DIR__.'/auth.php';
