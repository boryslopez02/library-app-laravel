@extends('layouts.app')

@section('title', 'Libros')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Catálogo</p>
            <h1>Libros</h1>
            <p class="page-subtitle">
                {{ $books->count() }} {{ $books->count() === 1 ? 'libro registrado' : 'libros registrados' }}
                @if ($selectedCategory)
                    en <strong>{{ $selectedCategory->name }}</strong>
                @endif
            </p>
        </div>
        <a class="btn btn--primary" href="{{ route('library.books.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14"/>
                <path d="M5 12h14"/>
            </svg>
            Nuevo libro
        </a>
    </div>

    <form method="GET" action="{{ route('library.books.index') }}" class="filter-bar" role="search">
        <div class="filter-bar__field">
            <label for="category">Filtrar por categoría</label>
            <select name="category" id="category">
                <option value="">Todas las categorías</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategory?->id === $category->id)>
                        {{ $category->name }} ({{ $category->books_count }})
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn--secondary" type="submit">Filtrar</button>
        @if ($selectedCategory)
            <a class="btn btn--ghost" href="{{ route('library.books.index') }}">Limpiar filtro</a>
        @endif
    </form>

    <div class="table-card">
        @if ($books->isEmpty())
            <div class="empty-state">
                <span class="empty-state__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                    </svg>
                </span>
                <h2>No hay libros para mostrar</h2>
                <p>
                    @if ($selectedCategory)
                        Esta categoría todavía no tiene libros. Puedes crear uno nuevo o cambiar el filtro.
                    @else
                        El catálogo está vacío. Registra el primer libro para empezar.
                    @endif
                </p>
                <a class="btn btn--primary" href="{{ route('library.books.create') }}">Crear un libro</a>
            </div>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Año</th>
                            <th>Categoría</th>
                            <th class="cell-actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>
                                    <div class="book-title">{{ $book->title }}</div>
                                    @if ($book->description)
                                        <div class="book-description">{{ \Illuminate\Support\Str::limit($book->description, 90) }}</div>
                                    @endif
                                </td>
                                <td class="nowrap">{{ $book->author }}</td>
                                <td class="nowrap">{{ $book->published_year }}</td>
                                <td><span class="badge">{{ $book->category->name }}</span></td>
                                <td class="cell-actions">
                                    <div class="row-actions">
                                        <a class="btn btn--small btn--secondary" href="{{ route('library.books.edit', $book) }}">Editar</a>
                                        <form method="POST"
                                              action="{{ route('library.books.destroy', $book) }}"
                                              data-confirm="¿Eliminar «{{ $book->title }}»? Esta acción no se puede deshacer.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--small btn--danger" type="submit">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
