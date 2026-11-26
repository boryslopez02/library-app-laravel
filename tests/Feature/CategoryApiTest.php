<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_can_be_listed_with_their_books_count(): void
    {
        $category = Category::create(['name' => 'Novela']);
        Category::create(['name' => 'Poesía']);

        Book::create([
            'title' => 'Cien años de soledad',
            'author' => 'Gabriel García Márquez',
            'description' => null,
            'published_year' => 1967,
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/categories');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Novela')
            ->assertJsonPath('data.0.books_count', 1)
            ->assertJsonPath('data.1.books_count', 0);
    }

    public function test_a_category_can_be_created(): void
    {
        $response = $this->postJson('/categories', ['name' => 'Ensayo']);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Ensayo');

        $this->assertDatabaseHas('categories', ['name' => 'Ensayo']);
    }

    public function test_category_names_must_be_unique(): void
    {
        Category::create(['name' => 'Novela']);

        $this->postJson('/categories', ['name' => 'Novela'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_a_category_name_must_be_provided(): void
    {
        $this->postJson('/categories', ['name' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_a_category_can_be_updated_keeping_its_own_name(): void
    {
        $category = Category::create(['name' => 'Novela']);

        $this->putJson("/categories/{$category->id}", ['name' => 'Novela'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Novela');

        $this->putJson("/categories/{$category->id}", ['name' => 'Teatro'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Teatro');
    }

    public function test_a_category_cannot_be_renamed_to_an_existing_name(): void
    {
        Category::create(['name' => 'Novela']);
        $category = Category::create(['name' => 'Poesía']);

        $this->putJson("/categories/{$category->id}", ['name' => 'Novela'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_a_category_without_books_can_be_deleted(): void
    {
        $category = Category::create(['name' => 'Teatro']);

        $this->deleteJson("/categories/{$category->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_a_category_with_books_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Novela']);

        Book::create([
            'title' => 'Cien años de soledad',
            'author' => 'Gabriel García Márquez',
            'description' => null,
            'published_year' => 1967,
            'category_id' => $category->id,
        ]);

        $response = $this->deleteJson("/categories/{$category->id}");

        $response->assertStatus(409)
            ->assertJsonPath('message', 'No se puede eliminar la categoría "Novela" porque tiene 1 libro(s) asociado(s).');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_a_missing_category_returns_a_json_404_response(): void
    {
        $this->getJson('/categories/999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Categoría no encontrada.');
    }
}
