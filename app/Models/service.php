<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    use HasFactory;
    protected $table = 'service';
    protected $primaryKey = 'codeSer';
    protected $fillable = ['codeSer', 'nomSer'];

    public function salariés()
    {
        return $this->hasMany(salarie::class, 'codeSer');
    }
}
