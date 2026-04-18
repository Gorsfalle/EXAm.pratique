<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class voiture extends Model
{
    protected $primaryKey = 'matricule';
    protected $table = 'voiture';
    public $incrementing = false;
    protected $fillable = ['matricule', 'marque', 'couleur', 'dateMiseEnCirculation'];

    public function salariés()
    {
        return $this->belongsToMany(salarie::class, 'utilisation', 'matricule', 'codeSal');
    }

    public function salariésUs()
    {
        return $this->belongsToMany(salarie::class, 'utilisation', 'matricule', 'codeSal')
            ->withPivot('dateDebutUtilisation', 'dateFinUtilisation');
    }
}
