<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookIndexRequest;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class BookController extends Controller
{
    /**
     * Display a listing of books, optionally filtered by category.
     */
    public function index(BookIndexRequest $request): AnonymousResourceCollection
    {
        $books = Book::query()
            ->with('category')
            ->when(
                $request->filled('category'),
                fn ($query) => $query->where('category_id', $request->integer('category'))
            )
            ->orderBy('title')
            ->get();

        return BookResource::collection($books);
    }

    /**
     * Store a newly created book.
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        $book->load('category');

        return (new BookResource($book))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book): BookResource
    {
        return new BookResource($book->load('category'));
    }

    /**
     * Update the specified book.
     */
    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        $book->update($request->validated());
        $book->load('category');

        return new BookResource($book);
    }

    /**
     * Remove the specified book.
     */
    public function destroy(Book $book): Response
    {
        $book->delete();

        return response()->noContent();
    }
}
