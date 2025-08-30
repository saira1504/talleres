<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@talleres.com',
            'password' => Hash::make('admin123'),
            'tipo_identificacion' => 'CC',
            'numero_identificacion' => '12345678',
            'nombre_completo' => 'Administradora del Sistema',
            'celular' => '3001234567',
            'intereses' => ['Marketing digital', 'Finanzas', 'Emprendimiento'],
            'role' => 'admin',
        ]);

        $this->command->info('Usuario administrador creado exitosamente!');
        $this->command->info('Email: admin@talleres.com');
        $this->command->info('Contraseña: admin123');
    }
}
