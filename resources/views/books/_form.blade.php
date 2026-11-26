@php($editing = isset($book))

<form method="POST"
      action="{{ $editing ? route('library.books.update', $book) : route('library.books.store') }}"
      class="card form-card">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field field--full">
            <label for="title">Título <span class="required">*</span></label>
            <input type="text"
                   name="title"
                   id="title"
                   value="{{ old('title', $book->title ?? '') }}"
                   minlength="3"
                   maxlength="255"
                   required
                   class="@error('title') is-invalid @enderror">
            @error('title')
                <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="author">Autor <span class="required">*</span></label>
            <input type="text"
                   name="author"
                   id="author"
                   value="{{ old('author', $book->author ?? '') }}"
                   maxlength="255"
                   required
                   class="@error('author') is-invalid @enderror">
            @error('author')
                <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="published_year">Año de publicación <span class="required">*</span></label>
            <input type="number"
                   name="published_year"
                   id="published_year"
                   value="{{ old('published_year', $book->published_year ?? '') }}"
                   min="1000"
                   max="{{ date('Y') }}"
                   required
                   class="@error('published_year') is-invalid @enderror">
            @error('published_year')
                <p class="field__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field--full">
            <label for="category_id">Categoría <span class="required">*</span></label>
            <select name="category_id"
                    id="category_id"
                    required
                    class="@error('category_id') is-invalid @enderror">
                <option value="">Selecciona una categoría</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $book->category_id ?? 0) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="field__error">{{ $message }}</p>
            @enderror
            @if ($categories->isEmpty())
                <p class="field__hint">
                    No hay categorías registradas.
                    <a href="{{ route('library.categories.index') }}">Crea una primero</a>.
                </p>
            @endif
        </div>

        <div class="field field--full">
            <label for="description">Descripción <span class="optional">(opcional)</span></label>
            <textarea name="description"
                      id="description"
                      rows="5"
                      class="@error('description') is-invalid @enderror"
                      placeholder="Una breve sinopsis del libro...">{{ old('description', $book->description ?? '') }}</textarea>
            @error('description')
                <p class="field__error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn--ghost" href="{{ route('library.books.index') }}">Cancelar</a>
        <button class="btn btn--primary" type="submit">
            {{ $editing ? 'Guardar cambios' : 'Crear libro' }}
        </button>
    </div>
</form>
