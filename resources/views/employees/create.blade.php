@extends('layouts.app')

@section('content')

<h2>Ajouter un employé</h2>

<div class="card p-4 mt-3">

<form method="POST" action="{{ route('employees.store') }}">
    @csrf

    <div class="row">
        <div class="col-md-6">
            <label>Nom complet</label>
            <input type="text" name="nom" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
    </div>

    <div class="mt-3">
        <label>Poste</label>
        <input type="text" name="poste" class="form-control">
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <label>Salaire</label>
            <input type="number" name="salaire" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Statut</label>
            <select name="statut" class="form-control">
                <option value="actif">Actif</option>
                <option value="inactif">Inactif</option>
            </select>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Retour</a>
    </div>

</form>

</div>

@endsection