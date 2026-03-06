<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo_comida',
        'codigo',
        'estado'
    ];
    // Agregar esta relación
    public function platos()
    {
        return $this->hasMany(Plato::class, 'categoria_id');
    }
}
