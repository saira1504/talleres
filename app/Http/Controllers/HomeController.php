<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Página de bienvenida (pública)
     */
    public function welcome()
    {
        $talleresDestacados = Taller::activos()
            ->futuros()
            ->orderBy('fecha_hora')
            ->limit(6)
            ->get();

        $estadisticas = [
            'total_talleres' => Taller::activos()->count(),
            'talleres_virtuales' => Taller::activos()->porModalidad('Virtual')->count(),
            'talleres_presenciales' => Taller::activos()->porModalidad('Presencial')->count(),
            'total_usuarias' => User::where('role', 'user')->count(),
        ];

        return view('welcome', compact('talleresDestacados', 'estadisticas'));
    }

    /**
     * Página principal (después del login)
     */
    public function index()
    {
        $talleresDestacados = Taller::activos()
            ->futuros()
            ->orderBy('fecha_hora')
            ->limit(6)
            ->get();

        $estadisticas = [
            'total_talleres' => Taller::activos()->count(),
            'talleres_virtuales' => Taller::activos()->porModalidad('Virtual')->count(),
            'talleres_presenciales' => Taller::activos()->porModalidad('Presencial')->count(),
            'total_usuarias' => User::where('role', 'user')->count(),
        ];

        return view('home', compact('talleresDestacados', 'estadisticas'));
    }

    /**
     * Dashboard del usuario
     */
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $inscripcionesRecientes = $user->inscripciones()
            ->with('taller')
            ->latest()
            ->limit(5)
            ->get();

        $proximosTalleres = $user->talleres()
            ->where('fecha_hora', '>', now())
            ->where('estado', 'Inscrita')
            ->orderBy('fecha_hora')
            ->limit(3)
            ->get();

        $talleresRecomendados = Taller::activos()
            ->futuros()
            ->whereNotIn('id', $user->talleres->pluck('id'))
            ->orderBy('fecha_hora')
            ->limit(3)
            ->get();

        $estadisticasUsuario = [
            'total_inscripciones' => $user->inscripciones()->count(),
            'inscripciones_activas' => $user->inscripciones()->activas()->count(),
            'talleres_completados' => $user->inscripciones()->finalizadas()->count(),
            'promedio_calificacion' => $user->inscripciones()
                ->finalizadas()
                ->whereNotNull('calificacion')
                ->avg('calificacion'),
        ];

        return view('dashboard', compact(
            'inscripcionesRecientes',
            'proximosTalleres',
            'talleresRecomendados',
            'estadisticasUsuario'
        ));
    }

    /**
     * Dashboard de administrador
     */
    public function adminDashboard()
    {
        $this->authorize('viewAdminDashboard');

        $talleresRecientes = Taller::latest()->limit(5)->get();
        $usuariasRecientes = User::where('role', 'user')->latest()->limit(5)->get();

        $estadisticasAdmin = [
            'total_usuarias' => User::where('role', 'user')->count(),
            'total_talleres' => Taller::count(),
            'talleres_activos' => Taller::activos()->count(),
            'inscripciones_hoy' => \App\Models\Inscripcion::whereDate('created_at', today())->count(),
        ];

        $talleresPorCategoria = Taller::selectRaw('categoria, count(*) as total')
            ->groupBy('categoria')
            ->get();

        return view('admin.dashboard', compact(
            'talleresRecientes',
            'usuariasRecientes',
            'estadisticasAdmin',
            'talleresPorCategoria'
        ));
    }

    /**
     * Acerca de la plataforma
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Contacto
     */
    public function contact()
    {
        return view('contact');
    }
}
