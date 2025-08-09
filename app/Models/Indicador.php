<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Indicador extends Model
{
    use HasFactory;

    protected $table = 'indicadores';
    protected $fillable = [
        'operador_id',
        'tma',
        'tmia',
        'qualidade',
        'retencao',
        'nps',
        'upgrade'
    ];

    public function operador()
    {
        return $this->belongsTo(Operador::class);
    }
}
