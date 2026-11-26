@extends('layouts.app')

@section('title', 'Editar libro')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Catálogo</p>
            <h1>Editar libro</h1>
            <p class="page-subtitle">Actualiza los datos de «{{ $book->title }}».</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('library.books.index') }}">Volver al listado</a>
    </div>

    @include('books._form', ['book' => $book])
@endsection
