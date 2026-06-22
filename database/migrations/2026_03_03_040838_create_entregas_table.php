<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();

            // Relación con personal
            $table->foreignId('personal_id')
                  ->constrained('personals')
                  ->cascadeOnDelete();

            // Relación con artículos
            $table->foreignId('articulo_id')
                  ->constrained('articulos')
                  ->cascadeOnDelete();

            $table->date('fecha_entrega');
            $table->unsignedInteger('cantidad')->default(1);
            $table->string('observacion')->nullable();

            $table->timestamps();

            // Índice para búsquedas rápidas
            $table->index(['personal_id', 'articulo_id', 'fecha_entrega']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};