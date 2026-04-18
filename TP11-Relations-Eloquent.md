# TP11 — Relations Eloquent

## Requêtes Eloquent

### a. Liste des plats d’une catégorie donnée
```php
$plats = $categorie->plats;
```

### b. Le titre de la catégorie d’un plat donné
```php
$titre = $plat->category->titre;
```

### c. La composition d’un plat donné
```php
$composition = $plat->composants;
```
```
### d. Blade : affichage de la composition d’un plat
```blade
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Libellé</th>
            <th>Quantité</th>
            <th>Unité</th>
        </tr>
    </thead>
    <tbody>
        @foreach($plat->composants as $composant)
            <tr>
                <td>{{ $composant->id }}</td>
                <td>{{ $composant->libelle }}</td>
                <td>{{ $composant->pivot->quantite }}</td>
                <td>{{ $composant->pivot->unite }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
```

### e. Les commandes « en cours » d’un serveur donné
```php
$commandes = $serveur->commandes()->where('etat', 'en cours')->get();
```

### f. Les plats d’une commande donnée
```php
$plats = $commande->plats;
```

### g. Les plats à préparer pour toutes les commandes « en cours »
```php
$plats = Plat::whereHas('commandes', function ($query) {
    $query->where('etat', 'en cours');
})->get();
```

### h. Les commandes en état « servi » et non payées
```php
$commandes = Commande::where('etat', 'servi')->where('paye', false)->get();
```

### i. Les commandes où on a demandé plus de 5 plats différents
```php
$commandes = Commande::has('plats', '>', 5)->get();
```

### j. Le montant total à payer pour une commande donnée
```php
$total = $commande->plats->sum(function ($plat) {
    return $plat->prix * $plat->pivot->nombre;
});
```

### k. Le nombre total des commandes affectées hier à un serveur donné
```php
$count = $serveur->commandes()
    ->whereDate('created_at', now()->subDay())
    ->count();
```
