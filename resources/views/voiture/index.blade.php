<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Voitures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Liste des Voitures</h1>
        
        <div class="text-center mb-4">
            <a href="{{ route('voiture.creer') }}" class="btn btn-primary">+ Ajouter une Voiture</a>
        </div>

        @if($data->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>Matricule</th>
                            <th>Marque</th>
                            <th>Couleur</th>
                            <th>Date de Mise en Circulation</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $voiture)
                            <tr>
                                <td>{{ $voiture->matricule }}</td>
                                <td>{{ $voiture->marque }}</td>
                                <td>{{ $voiture->couleur }}</td>
                                <td>{{ $voiture->dateMiseEnCirculation }}</td>
                                <td>
                                    <form action="{{ route('voiture.supprimer', $voiture->matricule) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture ?')">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center" role="alert">
                Aucune voiture disponible. <a href="{{ route('voiture.creer') }}">Ajouter la première</a>
            </div>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
