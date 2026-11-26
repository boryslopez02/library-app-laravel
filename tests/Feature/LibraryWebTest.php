<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryWebTest extends TestCase
{
    use RefreshDatabase;

    private function createBook(Category $category, array $overrides = []): Book
    {
        return Book::create(array_merge([
            'title' => 'El Principito',
            'author' => 'Antoine de Saint-Exupéry',
            'description' => 'Un clásico de la literatura infantil.',
            'published_year' => 1943,
            'category_id' => $category->id,
        ], $overrides));
    }

    public function test_the_home_page_redirects_to_the_catalogue(): void
    {
        $this->get('/')->assertRedirect('/library');
    }

    public function test_the_catalogue_lists_books_and_can_be_filtered(): void
    {
        $infantil = Category::create(['name' => 'Infantil']);
        $novela = Category::create(['name' => 'Novela']);

        $this->createBook($infantil);
        $this->createBook($novela, ['title' => 'La sombra del viento']);

        $this->get('/library')
            ->assertOk()
            ->assertSee('El Principito')
            ->assertSee('La sombra del viento');

        $this->get("/library?category={$infantil->id}")
            ->assertOk()
            ->assertSee('El Principito')
            ->assertDontSee('La sombra del viento');
    }

    public function test_the_create_book_form_is_available(): void
    {
        Category::create(['name' => 'Infantil']);

        $this->get('/library/books/create')
            ->assertOk()
            ->assertSee('Nuevo libro')
            ->assertSee('Infantil');
    }

    public function test_a_book_can_be_created_from_the_web_form(): void
    {
        $category = Category::create(['name' => 'Infantil']);

        $response = $this->post('/library/books', [
            'title' => 'Charlie y la fábrica de chocolate',
            'author' => 'Roald Dahl',
            'description' => 'Una visita muy especial.',
            'published_year' => 1964,
            'category_id' => $category->id,
        ]);

        $response->assertRedirect(route('library.books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'title' => 'Charlie y la fábrica de chocolate',
            'category_id' => $category->id,
        ]);
    }

    public function test_book_validation_errors_are_shown_in_the_web_form(): void
    {
        $response = $this->from('/library/books/create')->post('/library/books', [
            'title' => 'Yo',
            'author' => '',
            'published_year' => 999,
            'category_id' => 999,
        ]);

        $response->assertRedirect('/library/books/create')
            ->assertSessionHasErrors(['title', 'author', 'published_year', 'category_id']);
    }

    public function test_a_book_can_be_updated_from_the_web_form(): void
    {
        $category = Category::create(['name' => 'Infantil']);
        $book = $this->createBook($category);

        $this->get("/library/books/{$book->id}/edit")
            ->assertOk()
            ->assertSee('El Principito');

        $response = $this->put("/library/books/{$book->id}", [
            'title' => 'El Principito (edición ilustrada)',
            'author' => 'Antoine de Saint-Exupéry',
            'description' => 'Edición ilustrada.',
            'published_year' => 1943,
            'category_id' => $category->id,
        ]);

        $response->assertRedirect(route('library.books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'El Principito (edición ilustrada)',
        ]);
    }

    public function test_a_book_can_be_deleted_from_the_web_form(): void
    {
        $book = $this->createBook(Category::create(['name' => 'Infantil']));

        $this->delete("/library/books/{$book->id}")
            ->assertRedirect(route('library.books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_categories_can_be_created_from_the_web_page(): void
    {
        $this->get('/library/categories')
            ->assertOk()
            ->assertSee('Nueva categoría');

        $this->post('/library/categories', ['name' => 'Ensayo'])
            ->assertRedirect(route('library.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Ensayo']);
    }

    public function test_duplicate_category_names_are_rejected_in_the_web_page(): void
    {
        Category::create(['name' => 'Ensayo']);

        $this->from('/library/categories')
            ->post('/library/categories', ['name' => 'Ensayo'])
            ->assertRedirect('/library/categories')
            ->assertSessionHasErrors('name');
    }

    public function test_a_category_with_books_cannot_be_deleted_from_the_web_page(): void
    {
        $category = Category::create(['name' => 'Infantil']);
        $this->createBook($category);

        $this->delete("/library/categories/{$category->id}")
            ->assertRedirect(route('library.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_a_category_without_books_can_be_deleted_from_the_web_page(): void
    {
        $category = Category::create(['name' => 'Teatro']);

        $this->delete("/library/categories/{$category->id}")
            ->assertRedirect(route('library.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
