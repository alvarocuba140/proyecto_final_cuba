<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    use HasFactory;

    protected $table = 'marcas';
    
    protected $fillable = ['nombre', 'slug', 'pais'];


    public function productos()
    {
        return $this->hasMany(Producto::class, 'marca_id');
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
