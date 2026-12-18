
@extends('layouts.app')

@section('content')

    <h1 class="h3">Categories</h1>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Categoria</th>
            <th>Nombre de productes</th>
        </tr>
        </thead>

        <tbody>
        @forelse ($categories as $categoria)
            <tr>
                <td>
                    {{ $categoria->nom }}
                </td>
                <td>
                    {{ $categoria->productes_count }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="2">No hi ha cap categoria.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
