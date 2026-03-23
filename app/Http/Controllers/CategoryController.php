<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('books')->orderBy('name')->paginate(12);

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $books = $category->books()->with('category')->latest()->paginate(12);

        return view('categories.show', compact('category', 'books'));
    }
}
