<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'sku' => $this->sku,
            'descripcion' => $this->descripcion,
            'precio' => $this->precio,
            'precio_formateado' => '$' . number_format($this->precio, 2),
            'stock' => $this->stock,
            'estado' => $this->estado,
            'estado_texto' => $this->estado_texto,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'marca' => new MarcaResource($this->whenLoaded('marca')),
            'etiquetas' => EtiquetaResource::collection($this->whenLoaded('etiquetas')),
            'proveedores' => ProveedorResource::collection($this->whenLoaded('proveedores')),
            'valoraciones' => ValoracionResource::collection($this->whenLoaded('valoraciones')),
            'promedio_valoracion' => $this->whenLoaded('valoraciones', function() {
                return round($this->valoraciones->avg('puntuacion'), 1);
            }),
            'created_at' => $this->created_at->format('d/m/Y H:i:s'),
            'updated_at' => $this->updated_at->format('d/m/Y H:i:s'),
        ];
    }
}
