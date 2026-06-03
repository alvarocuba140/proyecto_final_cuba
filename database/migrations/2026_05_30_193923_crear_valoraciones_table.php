<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('valoraciones', function (Blueprint $table) {
            $table->id();
            $table->integer('puntuacion');
            $table->text('comentario');
            $table->morphs('valorizable');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['valorizable_id', 'valorizable_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valoraciones');
    }
};