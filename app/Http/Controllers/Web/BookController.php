<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Display the books catalogue with an optional category filter.
     */
    public function index(Request $request): View
    {
        $selectedCategory = $request->filled('category')
            ? Category::find($request->integer('category'))
            : null;

        $books = Book::query()
            ->with('category')
            ->when(
                $selectedCategory,
                fn ($query) => $query->where('category_id', $selectedCategory->id)
            )
            ->orderBy('title')
            ->get();

        $categories = Category::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();

        return view('books.index', compact('books', 'categories', 'selectedCategory'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created book.
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        $book = Book::create($request->validated());

        return redirect()
            ->route('library.books.index')
            ->with('success', "El libro \"{$book->title}\" se creó correctamente.");
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified book.
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        return redirect()
            ->route('library.books.index')
            ->with('success', "El libro \"{$book->title}\" se actualizó correctamente.");
    }

    /**
     * Remove the specified book.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $title = $book->title;
        $book->delete();

        return redirect()
            ->route('library.books.index')
            ->with('success', "El libro \"{$title}\" se eliminó correctamente.");
    }
}
