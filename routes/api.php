<?php

use App\Http\Controllers\Api\BookApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:public-api', 'api.transform', 'api.etag'])->group(function () {
    Route::get('/books', [BookApiController::class, 'index']);
    Route::get('/books/isbn/{isbn}', [BookApiController::class, 'byIsbn']);
    Route::get('/books/{book}', [BookApiController::class, 'show']);

    Route::middleware('auth')->group(function () {
        Route::get('/orders/my', [BookApiController::class, 'myOrders']);
    });
});
