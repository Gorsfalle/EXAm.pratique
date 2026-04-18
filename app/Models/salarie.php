<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class salarie extends Model
{
    use HasFactory;
    protected $primaryKey = 'codeSal';
    protected $table = 'salarie';
    protected $fillable = ['codeSal', 'nomSal', 'prenomSal', 'dateEmbauche', 'dateNaissance', 'fonction', 'codeSer'];

    public function service()
    {
        return $this->belongsTo(service::class, 'codeSer');
    }

    public function voitures()
    {
        return $this->belongsToMany(voiture::class, 'utilisation', 'codeSal', 'matricule')
            ->withPivot('dateDebutUtilisation', 'dateFinUtilisation');
    }
}
