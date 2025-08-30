<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Taller;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Dashboard principal del administrador
     */
    public function dashboard()
    {
        // Estadísticas generales
        $stats = [
            'total_usuarias' => User::where('role', 'user')->count(),
            'total_talleres' => Taller::count(),
            'talleres_activos' => Taller::where('fecha_hora', '>', now())->count(),
            'total_inscripciones' => Inscripcion::count(),
            'inscripciones_pendientes' => Inscripcion::where('estado', 'Inscrita')->count(),
        ];

        // Talleres recientes
        $talleresRecientes = Taller::withCount('inscripciones')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Usuarias recientes
        $usuariasRecientes = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Inscripciones recientes
        $inscripcionesRecientes = Inscripcion::with(['usuario', 'taller'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Gráfico de talleres por categoría
        $talleresPorCategoria = Taller::select('categoria', DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->get();

        // Gráfico de inscripciones por mes
        $inscripcionesPorMes = Inscripcion::select(
                DB::raw('MONTH(created_at) as mes'),
                DB::raw('count(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'talleresRecientes',
            'usuariasRecientes',
            'inscripcionesRecientes',
            'talleresPorCategoria',
            'inscripcionesPorMes'
        ));
    }

    /**
     * Gestión de usuarias
     */
    public function users(Request $request)
    {
        $query = User::where('role', 'user');

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_completo', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('numero_identificacion', 'like', "%{$search}%");
            });
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'activas') {
                $query->whereHas('inscripciones', function ($q) {
                    $q->where('estado', 'Inscrita');
                });
            } elseif ($request->estado === 'inactivas') {
                $query->whereDoesntHave('inscripciones');
            }
        }

        $users = $query->withCount('inscripciones')
            ->with(['inscripciones.taller' => function ($query) {
                $query->orderBy('fecha_hora', 'desc');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Ver perfil de usuaria
     */
    public function showUser(User $user)
    {
        $user->load(['inscripciones.taller']);
        
        $inscripcionesActivas = $user->inscripciones()->where('estado', 'Inscrita')->count();
        $inscripcionesFinalizadas = $user->inscripciones()->where('estado', 'Finalizado')->count();
        $promedioCalificacion = $user->inscripciones()->whereNotNull('calificacion')->avg('calificacion');

        return view('admin.users.show', compact('user', 'inscripcionesActivas', 'inscripcionesFinalizadas', 'promedioCalificacion'));
    }

    /**
     * Editar usuaria
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Actualizar usuaria
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'celular' => 'required|string|max:20',
            'intereses' => 'nullable|array',
            'role' => 'required|in:user,admin',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Usuaria actualizada exitosamente.');
    }

    /**
     * Eliminar usuaria
     */
    public function deleteUser(User $user)
    {
        // Verificar que no sea la última admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar la última administradora.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuaria eliminada exitosamente.');
    }

    /**
     * Gestión de talleres
     */
    public function workshops(Request $request)
    {
        $query = Taller::withCount('inscripciones');

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('modalidad')) {
            $query->where('modalidad', $request->modalidad);
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'futuros') {
                $query->where('fecha_hora', '>', now());
            } elseif ($request->estado === 'pasados') {
                $query->where('fecha_hora', '<', now());
            }
        }

        $talleres = $query->orderBy('fecha_hora', 'desc')->paginate(15);

        return view('admin.workshops.index', compact('talleres'));
    }

    /**
     * Crear taller
     */
    public function createWorkshop()
    {
        return view('admin.workshops.create');
    }

    /**
     * Guardar taller
     */
    public function storeWorkshop(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|string|max:100',
            'modalidad' => 'required|in:Virtual,Presencial',
            'fecha_hora' => 'required|date|after:now',
            'cupos_disponibles' => 'required|integer|min:1',
            'lugar' => 'nullable|string|max:255',
            'instructor' => 'nullable|string|max:255',
            'duracion' => 'nullable|string|max:100',
            'material_apoyo' => 'nullable|string',
        ]);

        Taller::create($request->all());

        return redirect()->route('admin.workshops.index')
            ->with('success', 'Taller creado exitosamente.');
    }

    /**
     * Editar taller
     */
    public function editWorkshop(Taller $taller)
    {
        return view('admin.workshops.edit', compact('taller'));
    }

    /**
     * Actualizar taller
     */
    public function updateWorkshop(Request $request, Taller $taller)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|string|max:100',
            'modalidad' => 'required|in:Virtual,Presencial',
            'fecha_hora' => 'required|date',
            'cupos_disponibles' => 'required|integer|min:1',
            'lugar' => 'nullable|string|max:255',
            'instructor' => 'nullable|string|max:255',
            'duracion' => 'nullable|string|max:100',
            'material_apoyo' => 'nullable|string',
        ]);

        $taller->update($request->all());

        return redirect()->route('admin.workshops.index')
            ->with('success', 'Taller actualizado exitosamente.');
    }

    /**
     * Eliminar taller
     */
    public function deleteWorkshop(Taller $taller)
    {
        // Verificar que no tenga inscripciones activas
        if ($taller->inscripciones()->where('estado', 'Inscrita')->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar un taller con inscripciones activas.');
        }

        $taller->delete();

        return redirect()->route('admin.workshops.index')
            ->with('success', 'Taller eliminado exitosamente.');
    }

    /**
     * Ver detalles del taller
     */
    public function showWorkshop(Taller $taller)
    {
        $taller->load(['inscripciones.usuario']);
        
        $inscripcionesActivas = $taller->inscripciones()->where('estado', 'Inscrita')->count();
        $inscripcionesFinalizadas = $taller->inscripciones()->where('estado', 'Finalizado')->count();
        $promedioCalificacion = $taller->inscripciones()->whereNotNull('calificacion')->avg('calificacion');

        return view('admin.workshops.show', compact('taller', 'inscripcionesActivas', 'inscripcionesFinalizadas', 'promedioCalificacion'));
    }

    /**
     * Finalizar taller
     */
    public function finalizarTaller(Taller $taller)
    {
        $taller->inscripciones()->where('estado', 'Inscrita')->update(['estado' => 'Finalizado']);

        return redirect()->back()
            ->with('success', 'Taller finalizado exitosamente. Todas las inscripciones han sido marcadas como finalizadas.');
    }

    /**
     * Estadísticas detalladas
     */
    public function statistics()
    {
        // Estadísticas generales
        $stats = [
            'total_usuarias' => User::where('role', 'user')->count(),
            'usuarias_nuevas_mes' => User::where('role', 'user')
                ->whereMonth('created_at', now()->month)
                ->count(),
            'total_talleres' => Taller::count(),
            'talleres_este_mes' => Taller::whereMonth('created_at', now()->month)->count(),
            'total_inscripciones' => Inscripcion::count(),
            'inscripciones_este_mes' => Inscripcion::whereMonth('created_at', now()->month)->count(),
        ];

        // Top categorías
        $topCategorias = Taller::select('categoria', DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // Top talleres
        $topTalleres = Taller::withCount('inscripciones')
            ->orderBy('inscripciones_count', 'desc')
            ->limit(10)
            ->get();

        // Usuarias más activas
        $usuariasActivas = User::where('role', 'user')
            ->withCount('inscripciones')
            ->orderBy('inscripciones_count', 'desc')
            ->limit(10)
            ->get();

        // Gráfico de crecimiento mensual
        $crecimientoMensual = [];
        for ($i = 11; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $crecimientoMensual[] = [
                'mes' => $fecha->format('M Y'),
                'usuarias' => User::where('role', 'user')
                    ->whereYear('created_at', $fecha->year)
                    ->whereMonth('created_at', $fecha->month)
                    ->count(),
                'talleres' => Taller::whereYear('created_at', $fecha->year)
                    ->whereMonth('created_at', $fecha->month)
                    ->count(),
                'inscripciones' => Inscripcion::whereYear('created_at', $fecha->year)
                    ->whereMonth('created_at', $fecha->month)
                    ->count(),
            ];
        }

        return view('admin.statistics', compact(
            'stats',
            'topCategorias',
            'topTalleres',
            'usuariasActivas',
            'crecimientoMensual'
        ));
    }

    /**
     * Reportes
     */
    public function reports(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio', now()->startOfMonth());
        $fechaFin = $request->get('fecha_fin', now()->endOfMonth());

        // Reporte de inscripciones
        $inscripcionesReport = Inscripcion::with(['usuario', 'taller'])
            ->whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->orderBy('created_at', 'desc')
            ->get();

        // Reporte de talleres
        $talleresReport = Taller::withCount('inscripciones')
            ->whereBetween('fecha_hora', [$fechaInicio, $fechaFin])
            ->orderBy('fecha_hora', 'desc')
            ->get();

        // Reporte de usuarias
        $usuariasReport = User::where('role', 'user')
            ->withCount('inscripciones')
            ->whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports', compact(
            'inscripcionesReport',
            'talleresReport',
            'usuariasReport',
            'fechaInicio',
            'fechaFin'
        ));
    }
}
