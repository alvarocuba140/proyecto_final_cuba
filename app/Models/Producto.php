<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    
    protected $fillable = [
        'nombre', 'sku', 'descripcion', 'precio', 'stock', 
        'estado', 'categoria_id', 'marca_id', 'user_id'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];


    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }


    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function proveedores()
    {
        return $this->belongsToMany(Proveedor::class, 'producto_proveedor')
                    ->withPivot('precio_costo', 'ultima_compra')
                    ->withTimestamps();
    }


    public function etiquetas()
    {
        return $this->morphToMany(Etiqueta::class, 'etiquetable');
    }


    public function valoraciones()
    {
        return $this->morphMany(Valoracion::class, 'valorizable');
    }


    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeStockBajo($query, $limite = 10)
    {
        return $query->where('stock', '<', $limite);
    }

  
    public function getPrecioFormateadoAttribute()
    {
        return '$' . number_format($this->precio, 2);
    }

  
    public function getEstadoTextoAttribute()
    {
        return match($this->estado) {
            'activo' => 'Activo',
            'inactivo' => 'Inactivo',
            'discontinuado' => 'Discontinuado',
            default => 'Desconocido'
        };
    }
}
