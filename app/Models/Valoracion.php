<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Valoracion extends Model
{
    use HasFactory;

    protected $table = 'valoraciones';
    
    protected $fillable = ['puntuacion', 'comentario', 'valorizable_id', 'valorizable_type', 'user_id'];

    protected $casts = [
        'puntuacion' => 'integer'
    ];


    public function valorizable()
    {
        return $this->morphTo();
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function getEstrellasAttribute()
    {
        return str_repeat('★', $this->puntuacion) . str_repeat('☆', 5 - $this->puntuacion);
    }
}
