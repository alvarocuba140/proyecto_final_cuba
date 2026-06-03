<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etiqueta extends Model
{
    use HasFactory;

    protected $table = 'etiquetas';
    
    protected $fillable = ['nombre', 'slug'];


    public function etiquetables()
    {
        return $this->morphToMany();
    }


    public function productos()
    {
        return $this->etiquetables()->where('etiquetable_type', Producto::class);
    }


    public function categorias()
    {
        return $this->etiquetables()->where('etiquetable_type', Categoria::class);
    }


    public function marcas()
    {
        return $this->etiquetables()->where('etiquetable_type', Marca::class);
    }
}
