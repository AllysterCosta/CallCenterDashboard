<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    protected $fillable = [
        'operador_id',
        'indicador',
        'basica',
        'meta',
        'super'
    ];

    public function operador()
    {
        return $this->belongsTo(Operador::class);
    }
}
