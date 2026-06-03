<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';
    
    protected $fillable = ['nombre', 'email', 'telefono', 'direccion', 'rfc'];


    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_proveedor')
                    ->withPivot('precio_costo', 'ultima_compra')
                    ->withTimestamps();
    }


    public function valoraciones()
    {
        return $this->morphMany(Valoracion::class, 'valorizable');
    }
}
