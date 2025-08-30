<?php

namespace Database\Seeders;

use App\Models\Taller;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TallerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $talleres = [
            [
                'titulo' => 'Fundamentos de Marketing Digital',
                'descripcion' => 'Aprende los conceptos básicos del marketing digital, incluyendo SEO, redes sociales y publicidad online. Ideal para emprendedoras que quieren dar a conocer su negocio en internet.',
                'modalidad' => 'Virtual',
                'categoria' => 'Marketing',
                'fecha_hora' => Carbon::now()->addDays(7)->setTime(14, 0),
                'cupos_totales' => 25,
                'cupos_disponibles' => 25,
                'link_meet' => 'https://meet.google.com/abc-defg-hij',
                'material_apoyo' => json_encode([
                    'Guía de Marketing Digital',
                    'Plantillas de planificación',
                    'Lista de herramientas gratuitas'
                ]),
            ],
            [
                'titulo' => 'Finanzas Personales para Emprendedoras',
                'descripcion' => 'Domina la gestión financiera personal y empresarial. Aprende a crear presupuestos, manejar el flujo de caja y planificar inversiones para tu emprendimiento.',
                'modalidad' => 'Presencial',
                'categoria' => 'Finanzas',
                'fecha_hora' => Carbon::now()->addDays(10)->setTime(16, 30),
                'cupos_totales' => 20,
                'cupos_disponibles' => 20,
                'lugar' => 'Centro de Emprendimiento Femenino - Calle 123 #45-67',
                'material_apoyo' => json_encode([
                    'Calculadora financiera',
                    'Plantillas de presupuesto',
                    'Guía de impuestos para emprendedoras'
                ]),
            ],
            [
                'titulo' => 'Introducción al Desarrollo Web',
                'descripcion' => 'Da tus primeros pasos en el mundo del desarrollo web. Aprende HTML, CSS básico y cómo crear tu primera página web para tu negocio.',
                'modalidad' => 'Virtual',
                'categoria' => 'Programación',
                'fecha_hora' => Carbon::now()->addDays(14)->setTime(15, 0),
                'cupos_totales' => 30,
                'cupos_disponibles' => 30,
                'link_meet' => 'https://meet.google.com/xyz-uvw-rst',
                'material_apoyo' => json_encode([
                    'Editor de código gratuito',
                    'Recursos de aprendizaje HTML/CSS',
                    'Plantillas de sitios web'
                ]),
            ],
            [
                'titulo' => 'Estrategias de Emprendimiento Exitoso',
                'descripcion' => 'Descubre las claves para crear y hacer crecer tu emprendimiento. Desde la idea hasta la ejecución, pasando por la validación de mercado y el escalamiento.',
                'modalidad' => 'Presencial',
                'categoria' => 'Emprendimiento',
                'fecha_hora' => Carbon::now()->addDays(21)->setTime(18, 0),
                'cupos_totales' => 15,
                'cupos_disponibles' => 15,
                'lugar' => 'Cámara de Comercio - Auditorio Principal',
                'material_apoyo' => json_encode([
                    'Canvas de modelo de negocio',
                    'Guía de validación de ideas',
                    'Casos de estudio de emprendedoras exitosas'
                ]),
            ],
            [
                'titulo' => 'Liderazgo y Empoderamiento Femenino',
                'descripcion' => 'Desarrolla tus habilidades de liderazgo y confianza personal. Aprende a romper barreras, establecer metas ambiciosas y liderar equipos efectivamente.',
                'modalidad' => 'Virtual',
                'categoria' => 'Desarrollo Personal',
                'fecha_hora' => Carbon::now()->addDays(28)->setTime(19, 0),
                'cupos_totales' => 40,
                'cupos_disponibles' => 40,
                'link_meet' => 'https://meet.google.com/mno-pqr-tuv',
                'material_apoyo' => json_encode([
                    'Ejercicios de autoconocimiento',
                    'Técnicas de comunicación asertiva',
                    'Plan de desarrollo personal'
                ]),
            ],
            [
                'titulo' => 'Gestión de Redes Sociales para Negocios',
                'descripcion' => 'Aprende a crear contenido atractivo, gestionar comunidades online y usar las redes sociales para hacer crecer tu negocio de manera orgánica.',
                'modalidad' => 'Virtual',
                'categoria' => 'Marketing',
                'fecha_hora' => Carbon::now()->addDays(35)->setTime(16, 0),
                'cupos_totales' => 35,
                'cupos_disponibles' => 35,
                'link_meet' => 'https://meet.google.com/def-ghi-jkl',
                'material_apoyo' => json_encode([
                    'Calendario de contenido',
                    'Guía de mejores prácticas',
                    'Herramientas de gestión gratuitas'
                ]),
            ],
            [
                'titulo' => 'Contabilidad Básica para Emprendedoras',
                'descripcion' => 'Aprende los fundamentos de la contabilidad empresarial. Desde el registro de transacciones hasta la interpretación de estados financieros básicos.',
                'modalidad' => 'Presencial',
                'categoria' => 'Finanzas',
                'fecha_hora' => Carbon::now()->addDays(42)->setTime(14, 30),
                'cupos_totales' => 18,
                'cupos_disponibles' => 18,
                'lugar' => 'Centro de Formación Empresarial',
                'material_apoyo' => json_encode([
                    'Software contable gratuito',
                    'Plantillas de registros contables',
                    'Glosario de términos financieros'
                ]),
            ],
            [
                'titulo' => 'Creación de Contenido Digital',
                'descripcion' => 'Desarrolla habilidades para crear contenido atractivo y profesional. Aprende fotografía básica, edición de video y diseño gráfico para tu marca.',
                'modalidad' => 'Virtual',
                'categoria' => 'Marketing',
                'fecha_hora' => Carbon::now()->addDays(49)->setTime(17, 0),
                'cupos_totales' => 25,
                'cupos_disponibles' => 25,
                'link_meet' => 'https://meet.google.com/uvw-xyz-abc',
                'material_apoyo' => json_encode([
                    'Aplicaciones de edición gratuitas',
                    'Recursos de imágenes libres',
                    'Guía de composición fotográfica'
                ]),
            ],
        ];

        foreach ($talleres as $taller) {
            Taller::create($taller);
        }
    }
}
