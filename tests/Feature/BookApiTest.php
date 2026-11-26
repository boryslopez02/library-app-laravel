<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Novela'): Category
    {
        return Category::create(['name' => $name]);
    }

    private function createBook(Category $category, array $overrides = []): Book
    {
        return Book::create(array_merge([
            'title' => 'Cien años de soledad',
            'author' => 'Gabriel García Márquez',
            'description' => 'Una saga familiar en Macondo.',
            'published_year' => 1967,
            'category_id' => $category->id,
        ], $overrides));
    }

    public function test_books_can_be_listed(): void
    {
        $book = $this->createBook($this->createCategory());

        $response = $this->getJson('/books');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $book->id)
            ->assertJsonPath('data.0.title', 'Cien años de soledad')
            ->assertJsonPath('data.0.category.name', 'Novela');
    }

    public function test_books_can_be_filtered_by_category(): void
    {
        $novela = $this->createCategory('Novela');
        $tecnologia = $this->createCategory('Tecnología');

        $this->createBook($novela);
        $this->createBook($tecnologia, [
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'published_year' => 2008,
        ]);

        $response = $this->getJson("/books?category={$novela->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Cien años de soledad')
            ->assertJsonPath('data.0.category_id', $novela->id);
    }

    public function test_filter_rejects_an_unknown_category(): void
    {
        $this->getJson('/books?category=999')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('category');
    }

    public function test_a_book_can_be_created(): void
    {
        $category = $this->createCategory();

        $response = $this->postJson('/books', [
            'title' => 'Dune',
            'author' => 'Frank Herbert',
            'description' => 'Una epopeya en el desierto.',
            'published_year' => 1965,
            'category_id' => $category->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Dune')
            ->assertJsonPath('data.category.id', $category->id);

        $this->assertDatabaseHas('books', [
            'title' => 'Dune',
            'author' => 'Frank Herbert',
            'category_id' => $category->id,
        ]);
    }

    public function test_book_creation_validates_required_fields_and_minimums(): void
    {
        $response = $this->postJson('/books', [
            'title' => 'Yo',
            'author' => '',
            'published_year' => 999,
            'category_id' => 999,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'author', 'published_year', 'category_id']);
    }

    public function test_a_book_can_be_updated(): void
    {
        $category = $this->createCategory();
        $newCategory = $this->createCategory('Ciencia Ficción');
        $book = $this->createBook($category);

        $response = $this->putJson("/books/{$book->id}", [
            'title' => 'Cien años de soledad (edición especial)',
            'author' => 'Gabriel García Márquez',
            'description' => 'Edición conmemorativa.',
            'published_year' => 1967,
            'category_id' => $newCategory->id,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.title', 'Cien años de soledad (edición especial)')
            ->assertJsonPath('data.category_id', $newCategory->id);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Cien años de soledad (edición especial)',
            'category_id' => $newCategory->id,
        ]);
    }

    public function test_a_book_can_be_deleted(): void
    {
        $book = $this->createBook($this->createCategory());

        $this->deleteJson("/books/{$book->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_a_missing_book_returns_a_json_404_response(): void
    {
        $this->deleteJson('/books/999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Libro no encontrado.');
    }

    public function test_a_missing_book_cannot_be_updated(): void
    {
        $category = $this->createCategory();

        $this->putJson('/books/999', [
            'title' => 'Libro inexistente',
            'author' => 'Autor',
            'published_year' => 2020,
            'category_id' => $category->id,
        ])->assertNotFound();
    }
}
