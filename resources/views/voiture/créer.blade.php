<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Voiture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1 class="text-center mb-4">Ajouter une Voiture</h1>
                
                <form action="{{ route('voiture.ajouter') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="matricule" class="form-label">Matricule *</label>
                        <input type="text" class="form-control" id="matricule" name="matricule" required placeholder="Ex: AB-123-CD">
                    </div>

                    <div class="mb-3">
                        <label for="marque" class="form-label">Marque *</label>
                        <input type="text" class="form-control" id="marque" name="marque" required placeholder="Ex: Toyota">
                    </div>

                    <div class="mb-3">
                        <label for="couleur" class="form-label">Couleur *</label>
                        <input type="text" class="form-control" id="couleur" name="couleur" required placeholder="Ex: Bleu">
                    </div>

                    <div class="mb-3">
                        <label for="dateMiseEnCirculation" class="form-label">Date de Mise en Circulation *</label>
                        <input type="date" class="form-control" id="dateMiseEnCirculation" name="dateMiseEnCirculation" required>
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <a href="{{ route('voiture.afficher') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
