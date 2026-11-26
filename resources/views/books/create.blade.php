@extends('layouts.app')

@section('title', 'Nuevo libro')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Catálogo</p>
            <h1>Nuevo libro</h1>
            <p class="page-subtitle">Completa la información para añadirlo a la biblioteca.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('library.books.index') }}">Volver al listado</a>
    </div>

    @include('books._form')
@endsection
