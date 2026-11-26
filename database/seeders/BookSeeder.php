<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seed the books table.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $books = [
            [
                'title' => 'Cien años de soledad',
                'author' => 'Gabriel García Márquez',
                'description' => 'La historia de la familia Buendía a lo largo de siete generaciones en Macondo.',
                'published_year' => 1967,
                'category' => 'Novela',
            ],
            [
                'title' => 'Don Quijote de la Mancha',
                'author' => 'Miguel de Cervantes',
                'description' => 'Las aventuras del ingenioso hidalgo y su fiel escudero Sancho Panza.',
                'published_year' => 1605,
                'category' => 'Novela',
            ],
            [
                'title' => 'La sombra del viento',
                'author' => 'Carlos Ruiz Zafón',
                'description' => 'Un joven descubre un libro maldito en la Barcelona de posguerra.',
                'published_year' => 2001,
                'category' => 'Novela',
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'description' => 'Una epopeya sobre política, religión y ecología en el planeta desértico Arrakis.',
                'published_year' => 1965,
                'category' => 'Ciencia Ficción',
            ],
            [
                'title' => 'Fundación',
                'author' => 'Isaac Asimov',
                'description' => 'Un matemático predice la caída del Imperio Galáctico y crea una fundación para preservar el conocimiento.',
                'published_year' => 1951,
                'category' => 'Ciencia Ficción',
            ],
            [
                'title' => 'Neuromante',
                'author' => 'William Gibson',
                'description' => 'El nacimiento del cyberpunk: hackers, inteligencia artificial y corporaciones.',
                'published_year' => 1984,
                'category' => 'Ciencia Ficción',
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'description' => 'Una breve historia de la humanidad, desde el Paleolítico hasta la actualidad.',
                'published_year' => 2011,
                'category' => 'Historia',
            ],
            [
                'title' => 'Historia de Roma',
                'author' => 'Indro Montanelli',
                'description' => 'Un recorrido ameno por los acontecimientos que marcaron la civilización romana.',
                'published_year' => 1957,
                'category' => 'Historia',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'Principios y prácticas para escribir código limpio, legible y mantenible.',
                'published_year' => 2008,
                'category' => 'Tecnología',
            ],
            [
                'title' => 'El programador pragmático',
                'author' => 'Andrew Hunt y David Thomas',
                'description' => 'Consejos prácticos para convertirse en un desarrollador más efectivo.',
                'published_year' => 1999,
                'category' => 'Tecnología',
            ],
            [
                'title' => 'Veinte poemas de amor y una canción desesperada',
                'author' => 'Pablo Neruda',
                'description' => 'Una de las obras más representativas de la poesía amorosa del siglo XX.',
                'published_year' => 1924,
                'category' => 'Poesía',
            ],
            [
                'title' => 'El Principito',
                'author' => 'Antoine de Saint-Exupéry',
                'description' => 'La historia de un pequeño príncipe que descubre el mundo y el valor de la amistad.',
                'published_year' => 1943,
                'category' => 'Infantil',
            ],
            [
                'title' => 'Charlie y la fábrica de chocolate',
                'author' => 'Roald Dahl',
                'description' => 'Charlie Bucket gana la oportunidad de visitar la misteriosa fábrica de Willy Wonka.',
                'published_year' => 1964,
                'category' => 'Infantil',
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(
                ['title' => $book['title']],
                [
                    'author' => $book['author'],
                    'description' => $book['description'],
                    'published_year' => $book['published_year'],
                    'category_id' => $categories[$book['category']],
                ],
            );
        }
    }
}
