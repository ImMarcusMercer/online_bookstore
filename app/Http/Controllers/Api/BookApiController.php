<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Order;
use App\Repositories\BookRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookApiController extends Controller
{
    public function __construct(protected BookRepository $books)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = [
            'category_id' => $request->integer('category_id') ?: null,
            'stock_status' => $request->input('stock_status'),
            'min_price' => $request->filled('min_price') ? (float) $request->input('min_price') : null,
            'max_price' => $request->filled('max_price') ? (float) $request->input('max_price') : null,
            'sort' => (string) $request->input('sort', 'published_desc'),
            'cursor' => $request->input('cursor'),
        ];

        $perPage = $request->integer('per_page', 100);

        $paginator = $request->filled('search')
            ? $this->books->searchCatalog((string) $request->input('search'), $filters, $perPage)
            : $this->books->activeCatalog($filters, $perPage);

        return BookResource::collection($paginator);
    }

    public function show(Book $book): BookResource
    {
        $book->load(['category:id,name']);

        return new BookResource($book);
    }

    public function byIsbn(string $isbn): JsonResponse|BookResource
    {
        $book = $this->books->findByIsbn($isbn);

        if (! $book) {
            return response()->json(['message' => 'Book not found.'], 404);
        }

        return new BookResource($book);
    }

    public function myOrders(Request $request): JsonResponse
    {
        $orders = Order::query()
            ->with(['orderItems.book:id,title,isbn,price'])
            ->where('user_id', $request->user()->id)
            ->where('status', '!=', 'pending')
            ->orderByDesc('id')
            ->cursorPaginate($request->integer('per_page', 10));

        return response()->json($orders);
    }
}
