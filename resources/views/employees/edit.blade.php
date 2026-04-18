@extends('layouts.app')

@section('content')

<h2>Modifier un employé</h2>

<div class="card p-4 mt-3 shadow-sm">

<form method="POST" action="{{ route('employees.update', $employee->id) }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6">
            <label class="form-label">Nom complet</label>
            <input type="text" name="nom" class="form-control"
                   value="{{ $employee->nom }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Email professionnel</label>
            <input type="email" name="email" class="form-control"
                   value="{{ $employee->email }}">
        </div>
    </div>

    <div class="mt-3">
        <label class="form-label">Poste occupé</label>
        <input type="text" name="poste" class="form-control"
               value="{{ $employee->poste }}">
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <label class="form-label">Salaire (DH)</label>
            <input type="number" name="salaire" class="form-control"
                   value="{{ $employee->salaire }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Statut contractuel</label>
            <select name="statut" class="form-control">
                <option value="actif" {{ $employee->statut == 'actif' ? 'selected' : '' }}>
                    Actif
                </option>
                <option value="inactif" {{ $employee->statut == 'inactif' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
            Retour à la liste
        </a>

        <button class="btn btn-primary">
             Modifier l'employé
        </button>
    </div>

</form>

</div>

@endsection