<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Operacao extends Model
{
    use HasFactory;
    protected $table = 'operacoes';

    protected $fillable = ['nome'];
    public function gestores()
{
    return $this->hasMany(Gestor::class);
}
    public function operadores()
    {
        return $this->hasMany(Operador::class);
    }
}
