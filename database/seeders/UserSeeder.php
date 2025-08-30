<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear administrador
        User::create([
            'name' => 'Administradora',
            'nombre_completo' => 'María González',
            'tipo_identificacion' => 'CC',
            'numero_identificacion' => '12345678',
            'email' => 'admin@talleres.com',
            'celular' => '3001234567',
            'intereses' => ['Emprendimiento', 'Finanzas', 'Marketing'],
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
        ]);

        // Crear usuarias de prueba
        $usuarias = [
            [
                'name' => 'Ana Rodríguez',
                'nombre_completo' => 'Ana María Rodríguez López',
                'tipo_identificacion' => 'CC',
                'numero_identificacion' => '87654321',
                'email' => 'ana@example.com',
                'celular' => '3001111111',
                'intereses' => ['Marketing digital', 'Emprendimiento'],
            ],
            [
                'name' => 'Carmen Silva',
                'nombre_completo' => 'Carmen Elena Silva Pérez',
                'tipo_identificacion' => 'CC',
                'numero_identificacion' => '11223344',
                'email' => 'carmen@example.com',
                'celular' => '3002222222',
                'intereses' => ['Finanzas', 'Desarrollo Personal'],
            ],
            [
                'name' => 'Laura Torres',
                'nombre_completo' => 'Laura Patricia Torres Mendoza',
                'tipo_identificacion' => 'CC',
                'numero_identificacion' => '55667788',
                'email' => 'laura@example.com',
                'celular' => '3003333333',
                'intereses' => ['Programación', 'Desarrollo web'],
            ],
            [
                'name' => 'Sofia Herrera',
                'nombre_completo' => 'Sofia Alejandra Herrera Ruiz',
                'tipo_identificacion' => 'CC',
                'numero_identificacion' => '99887766',
                'email' => 'sofia@example.com',
                'celular' => '3004444444',
                'intereses' => ['Emprendimiento', 'Marketing'],
            ],
            [
                'name' => 'Patricia Vargas',
                'nombre_completo' => 'Patricia Isabel Vargas Castro',
                'tipo_identificacion' => 'CC',
                'numero_identificacion' => '55443322',
                'email' => 'patricia@example.com',
                'celular' => '3005555555',
                'intereses' => ['Finanzas', 'Desarrollo Personal'],
            ],
        ];

        foreach ($usuarias as $usuaria) {
            User::create([
                'name' => $usuaria['name'],
                'nombre_completo' => $usuaria['nombre_completo'],
                'tipo_identificacion' => $usuaria['tipo_identificacion'],
                'numero_identificacion' => $usuaria['numero_identificacion'],
                'email' => $usuaria['email'],
                'celular' => $usuaria['celular'],
                'intereses' => $usuaria['intereses'],
                'password' => Hash::make('Password123!'),
                'role' => 'user',
            ]);
        }
    }
}
