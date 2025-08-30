<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Taller;
use App\Models\Inscripcion;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $talleres = Taller::all();

        if ($users->count() > 0 && $talleres->count() > 0) {
            foreach ($users as $user) {
                // Obtener talleres donde la usuaria no esté inscrita
                $talleresDisponibles = $talleres->whereNotIn('id', $user->inscripciones->pluck('taller_id'));
                
                if ($talleresDisponibles->count() > 0) {
                    // Crear 1-3 inscripciones por usuaria
                    $numInscripciones = min(rand(1, 3), $talleresDisponibles->count());
                    $talleresAleatorios = $talleresDisponibles->random($numInscripciones);

                    foreach ($talleresAleatorios as $taller) {
                        $estado = ['Inscrita', 'Finalizado', 'Cancelada'][rand(0, 2)];
                        $calificacion = null;

                        if ($estado === 'Finalizado') {
                            $calificacion = rand(3, 5); // Calificación entre 3-5 estrellas
                        }

                        Inscripcion::create([
                            'user_id' => $user->id,
                            'taller_id' => $taller->id,
                            'estado' => $estado,
                            'calificacion' => $calificacion,
                            'asistencia' => $estado === 'Finalizado' ? 1 : 0,
                            'created_at' => now()->subDays(rand(1, 30)),
                        ]);
                    }
                }
            }

            $this->command->info('Inscripciones de prueba creadas exitosamente!');
        } else {
            $this->command->warn('No hay usuarias o talleres para crear inscripciones.');
        }
    }
}
