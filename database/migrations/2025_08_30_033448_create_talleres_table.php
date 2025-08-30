<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('talleres', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->enum('modalidad', ['Virtual', 'Presencial']);
            $table->enum('categoria', ['Finanzas', 'Marketing', 'Programación', 'Emprendimiento', 'Desarrollo Personal', 'Otros']);
            $table->dateTime('fecha_hora');
            $table->integer('cupos_disponibles');
            $table->integer('cupos_totales');
            $table->string('lugar')->nullable(); // Para talleres presenciales
            $table->string('link_meet')->nullable(); // Para talleres virtuales
            $table->text('material_apoyo')->nullable(); // URLs o descripción del material
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talleres');
    }
};
