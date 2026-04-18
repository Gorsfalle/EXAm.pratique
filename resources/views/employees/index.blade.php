@extends('layouts.app')

@section('content')

<h2>Liste des employés</h2>

<table class="table table-bordered mt-3">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Poste</th>
            <th>Salaire</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($employees as $emp)
        <tr>
            <td>{{ $emp->nom }}</td>
            <td>{{ $emp->poste }}</td>
            <td>{{ $emp->salaire }} DH</td>
            <td>
                <span class="badge bg-{{ $emp->statut == 'actif' ? 'success' : 'secondary' }}">
                    {{ strtoupper($emp->statut) }}
                </span>
            </td>
            <td>
                <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-warning btn-sm">modifier</a>

                <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection