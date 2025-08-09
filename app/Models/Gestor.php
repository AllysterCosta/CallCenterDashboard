<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gestor extends Model
{
    use HasFactory;

    protected $table = 'gestores';

    public function operadores()
    {
        return $this->hasMany(Operador::class);
    }

    public function operacao()
    {
        return $this->belongsTo(Operacao::class);
    }
}
