<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';
    
    protected $fillable = ['nombre', 'slug', 'descripcion', 'icono'];


    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }


    public function etiquetas()
    {
        return $this->morphToMany(Etiqueta::class, 'etiquetable');
    }


    public function valoraciones()
    {
        return $this->morphMany(Valoracion::class, 'valorizable');
    }
}
