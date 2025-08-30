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
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('taller_id')->constrained('talleres')->onDelete('cascade');
            $table->enum('estado', ['Inscrita', 'Finalizado', 'Cancelada'])->default('Inscrita');
            $table->integer('calificacion')->nullable(); // 1-5
            $table->boolean('asistencia')->nullable(); // true = asistió, false = no asistió
            $table->text('comentarios')->nullable();
            $table->timestamps();
            
            // Evitar inscripciones duplicadas
            $table->unique(['user_id', 'taller_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
