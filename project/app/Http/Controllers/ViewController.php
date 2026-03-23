<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ViewController extends Controller
{
    public function showHome(): View
    {
        $books = Book::with(['category', 'reviews.user'])
            ->withAvg('reviews as ratings_avg', 'rating')
            ->latest()
            ->take(12)
            ->get();

        $selectedBook = $books->first();

        return view('bookstore.home', compact('books', 'selectedBook'));
    }

    public function showAllBooks(Request $request): View
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);

        $booksQuery = Book::with('category')
            ->withAvg('reviews as ratings_avg', 'rating')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category'));
            })
            ->when($request->filled('min_price'), function ($query) use ($request) {
                $query->where('price', '>=', (float) $request->input('min_price'));
            })
            ->when($request->filled('max_price'), function ($query) use ($request) {
                $query->where('price', '<=', (float) $request->input('max_price'));
            })
            ->when($request->boolean('in_stock'), function ($query) {
                $query->where('stock_quantity', '>', 0);
            });

        $sort = (string) $request->input('sort', 'latest');

        match ($sort) {
            'price_asc' => $booksQuery->orderBy('price'),
            'price_desc' => $booksQuery->orderByDesc('price'),
            'title_asc' => $booksQuery->orderBy('title'),
            'title_desc' => $booksQuery->orderByDesc('title'),
            'rating_desc' => $booksQuery->orderByDesc('ratings_avg')->orderByDesc('created_at'),
            'stock_desc' => $booksQuery->orderByDesc('stock_quantity')->orderByDesc('created_at'),
            default => $booksQuery->latest(),
        };

        $books = $booksQuery->paginate(12)->withQueryString();

        $activeFilterCount = collect([
            $request->filled('search'),
            $request->filled('category'),
            $request->filled('min_price'),
            $request->filled('max_price'),
            $request->boolean('in_stock'),
            $request->filled('sort') && $sort !== 'latest',
        ])->filter()->count();

        return view('bookstore.all', compact('books', 'categories', 'activeFilterCount'));
    }

    public function showBook(Book $book): View
    {
        $book->load(['reviews.user', 'category']);

        return view('bookstore.show', compact('book'));
    }
}
