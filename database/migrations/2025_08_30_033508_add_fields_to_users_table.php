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
        Schema::table('users', function (Blueprint $table) {
            $table->string('tipo_identificacion')->after('name');
            $table->string('numero_identificacion')->unique()->after('tipo_identificacion');
            $table->string('nombre_completo')->after('numero_identificacion');
            $table->string('celular')->after('email');
            $table->text('intereses')->nullable()->after('celular');
            $table->enum('role', ['user', 'admin'])->default('user')->after('intereses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_identificacion',
                'numero_identificacion',
                'nombre_completo',
                'celular',
                'intereses',
                'role'
            ]);
        });
    }
};
