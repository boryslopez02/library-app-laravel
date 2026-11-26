<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display the categories management page.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()
            ->route('library.categories.index')
            ->with('success', "La categoría \"{$category->name}\" se creó correctamente.");
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('library.categories.index')
            ->with('success', "La categoría se actualizó a \"{$category->name}\".");
    }

    /**
     * Remove the specified category when it has no associated books.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $booksCount = $category->books()->count();

        if ($booksCount > 0) {
            return redirect()
                ->route('library.categories.index')
                ->with('error', "No se puede eliminar \"{$category->name}\" porque tiene {$booksCount} libro(s) asociado(s).");
        }

        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('library.categories.index')
            ->with('success', "La categoría \"{$name}\" se eliminó correctamente.");
    }
}
