<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Operador extends Model
{
    use HasFactory;

    protected $table = 'operadores';

    public function gestor()
    {
        return $this->belongsTo(Gestor::class);
    }

    public function operacao()
    {
        return $this->belongsTo(Operacao::class);
    }

    public function indicadores()
    {
        return $this->hasMany(Indicador::class);
    }

    public function metas()
    {
        return $this->hasMany(Meta::class);
    }
}
