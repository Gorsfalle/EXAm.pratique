<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail du Salarie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Detail du Salarie</h1>

        <div class="card mb-3">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Code Salarie</p>
                        <p class="fs-5">{{ $data->codeSal }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Service</p>
                        <p class="fs-5">{{ $data->service?->nomSer ?? 'Non assigne' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Nom</p>
                        <p class="fs-5">{{ $data->nomSal }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Prenom</p>
                        <p class="fs-5">{{ $data->prenomSal }}</p>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Date de Naissance</p>
                        <p class="fs-5">{{ $data->dateNaissance }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Date d Embauche</p>
                        <p class="fs-5">{{ $data->dateEmbauche }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted small text-uppercase">Fonction</p>
                        <p class="fs-5">{{ $data->fonction }}</p>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="mt-4 mb-3">Voitures Utilisees</h3>
        @php
            $voitures = $data->voitures()->get();
        @endphp
        
        @if($voitures->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Matricule</th>
                            <th>Marque</th>
                            <th>Couleur</th>
                            <th>Date Debut Utilisation</th>
                            <th>Date Fin Utilisation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($voitures as $voiture)
                            <tr>
                                <td>{{ $voiture->matricule }}</td>
                                <td>{{ $voiture->marque }}</td>
                                <td>{{ $voiture->couleur }}</td>
                                <td>{{ $voiture->pivot->dateDebutUtilisation }}</td>
                                <td>{{ $voiture->pivot->dateFinUtilisation }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info" role="alert">
                Aucune voiture assignee a ce salarie.
            </div>
        @endif

        <div class="d-flex justify-content-center mt-4">
            <a href="{{ route('salarie.afficher') }}" class="btn btn-secondary">Retour a la Liste</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
