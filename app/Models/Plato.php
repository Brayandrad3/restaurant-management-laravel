<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plato extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'calorias',
        'tiempo_preparacion',
        'categoria_id',
        'disponibilidad'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
