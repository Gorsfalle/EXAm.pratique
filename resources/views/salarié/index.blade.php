<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Salaries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Liste des Salaries</h1>
        
        <div class="text-center mb-4">
            <a href="{{ route('salarie.creer') }}" class="btn btn-primary">+ Ajouter un Salarie</a>
        </div>

        @if($data->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>Code</th>
                            <th>Nom</th>
                            <th>Prenom</th>
                            <th>Fonction</th>
                            <th>Service</th>
                            <th>Nombre de Voitures</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $salarie)
                            <tr>
                                <td>{{ $salarie->codeSal }}</td>
                                <td>{{ $salarie->nomSal }}</td>
                                <td>{{ $salarie->prenomSal }}</td>
                                <td>{{ $salarie->fonction }}</td>
                                <td>{{ $salarie->service?->nomSer ?? '-' }}</td>
                                <td>{{ $salarie->voitures_count }}</td>
                                <td>
                                    <a href="{{ route('salarie.rechercher', $salarie->codeSal) }}" class="btn btn-sm btn-info">Voir</a>
                                    <form action="{{ route('salarie.supprimer', $salarie->codeSal) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Etes-vous sur de vouloir supprimer ce salarie ?')">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center" role="alert">
                Aucun salarie disponible. <a href="{{ route('salarie.creer') }}">Ajouter le premier</a>
            </div>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
