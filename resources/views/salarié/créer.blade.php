<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Salarie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1 class="text-center mb-4">Ajouter un Salarie</h1>
        
                <form action="{{ route('salarie.ajouter') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="codeSal" class="form-label">Code Salarie *</label>
                        <input type="text" class="form-control" id="codeSal" name="codeSal" required placeholder="Ex: SAL001">
                    </div>

                    <div class="mb-3">
                        <label for="nomSal" class="form-label">Nom *</label>
                        <input type="text" class="form-control" id="nomSal" name="nomSal" required placeholder="Ex: Dupont">
                    </div>

                    <div class="mb-3">
                        <label for="prenomSal" class="form-label">Prenom *</label>
                        <input type="text" class="form-control" id="prenomSal" name="prenomSal" required placeholder="Ex: Jean">
                    </div>

                    <div class="mb-3">
                        <label for="dateNaissance" class="form-label">Date de Naissance *</label>
                        <input type="date" class="form-control" id="dateNaissance" name="dateNaissance" required>
                    </div>

                    <div class="mb-3">
                        <label for="dateEmbauche" class="form-label">Date d Embauche *</label>
                        <input type="date" class="form-control" id="dateEmbauche" name="dateEmbauche" required>
                    </div>

                    <div class="mb-3">
                        <label for="fonction" class="form-label">Fonction *</label>
                        <input type="text" class="form-control" id="fonction" name="fonction" required placeholder="Ex: Chauffeur">
                    </div>

                    <div class="mb-3">
                        <label for="codeSer" class="form-label">Service *</label>
                        <select class="form-select" id="codeSer" name="codeSer" required>
                            <option value="">-- Selectionner un Service --</option>
                            @foreach(\App\Models\service::all() as $service)
                                <option value="{{ $service->codeSer }}">{{ $service->nomSer }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <a href="{{ route('salarie.afficher') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
