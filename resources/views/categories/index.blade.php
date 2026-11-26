@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Organización</p>
            <h1>Categorías</h1>
            <p class="page-subtitle">
                {{ $categories->count() }} {{ $categories->count() === 1 ? 'categoría registrada' : 'categorías registradas' }}.
                El nombre debe ser único y solo se pueden eliminar categorías sin libros.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert--error" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>
            </svg>
            <div>
                <strong>Revisa el formulario:</strong>
                <ul class="alert__list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="split">
        <section class="card form-card">
            <h2>Nueva categoría</h2>
            <p class="muted">Agrupa los libros por temática o género.</p>

            <form method="POST" action="{{ route('library.categories.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nombre <span class="required">*</span></label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           maxlength="255"
                           required
                           placeholder="Ej. Ensayo"
                           class="@error('name') is-invalid @enderror">
                </div>
                <button class="btn btn--primary btn--block" type="submit" style="margin-top: 16px;">
                    Crear categoría
                </button>
            </form>
        </section>

        <section class="table-card">
            @if ($categories->isEmpty())
                <div class="empty-state">
                    <span class="empty-state__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/>
                        </svg>
                    </span>
                    <h2>Sin categorías</h2>
                    <p>Crea la primera categoría con el formulario de la izquierda.</p>
                </div>
            @else
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th>Libros</th>
                                <th class="cell-actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>
                                        <form method="POST"
                                              action="{{ route('library.categories.update', $category) }}"
                                              class="inline-form">
                                            @csrf
                                            @method('PUT')
                                            <input type="text"
                                                   name="name"
                                                   value="{{ $category->name }}"
                                                   maxlength="255"
                                                   required
                                                   class="inline-form__input"
                                                   aria-label="Nombre de la categoría {{ $category->name }}">
                                            <button class="btn btn--small btn--secondary" type="submit">Guardar</button>
                                        </form>
                                    </td>
                                    <td>
                                        <span class="count-pill">{{ $category->books_count }}</span>
                                    </td>
                                    <td class="cell-actions">
                                        @if ($category->books_count > 0)
                                            <button type="button"
                                                    class="btn btn--small btn--danger"
                                                    disabled
                                                    title="No se puede eliminar: tiene libros asociados">
                                                Eliminar
                                            </button>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('library.categories.destroy', $category) }}"
                                                  data-confirm="¿Eliminar la categoría «{{ $category->name }}»?">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn--small btn--danger" type="submit">Eliminar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
