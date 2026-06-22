<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personals', function (Blueprint $table) {
            $table->id();

            $table->string('dni', 8)->unique();
            $table->string('apellido');
            $table->string('nombre');

            $table->enum('cargo', [
                'Gerente',
                'Asistente',
                'Técnico'
            ]);

            $table->enum('tipo', [
                'Administrador',
                'Técnico Operación',
                'Técnico administrativo'
            ]);

            $table->enum('estado', ['activo', 'inactivo'])
                  ->default('activo');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personals');
    }
};