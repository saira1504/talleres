<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TallerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Taller::activos()->futuros();

        // Filtros
        if ($request->filled('categoria')) {
            $query->porCategoria($request->categoria);
        }

        if ($request->filled('modalidad')) {
            $query->porModalidad($request->modalidad);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        if ($request->filled('fecha_inicio')) {
            $query->where('fecha_hora', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->where('fecha_hora', '<=', $request->fecha_fin);
        }

        $talleres = $query->orderBy('fecha_hora')->paginate(10);

        $categorias = [
            'Finanzas' => 'Finanzas',
            'Marketing' => 'Marketing',
            'Programación' => 'Programación',
            'Emprendimiento' => 'Emprendimiento',
            'Desarrollo Personal' => 'Desarrollo Personal',
            'Otros' => 'Otros'
        ];

        $modalidades = [
            'Virtual' => 'Virtual',
            'Presencial' => 'Presencial'
        ];

        return view('talleres.index', compact('talleres', 'categorias', 'modalidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Taller::class);

        $categorias = [
            'Finanzas' => 'Finanzas',
            'Marketing' => 'Marketing',
            'Programación' => 'Programación',
            'Emprendimiento' => 'Emprendimiento',
            'Desarrollo Personal' => 'Desarrollo Personal',
            'Otros' => 'Otros'
        ];

        $modalidades = [
            'Virtual' => 'Virtual',
            'Presencial' => 'Presencial'
        ];

        return view('talleres.create', compact('categorias', 'modalidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Taller::class);

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'modalidad' => 'required|in:Virtual,Presencial',
            'categoria' => 'required|in:Finanzas,Marketing,Programación,Emprendimiento,Desarrollo Personal,Otros',
            'fecha_hora' => 'required|date|after:now',
            'cupos_totales' => 'required|integer|min:1',
            'lugar' => 'nullable|string|max:255',
            'link_meet' => 'nullable|url',
            'material_apoyo' => 'nullable|string',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'modalidad.required' => 'La modalidad es obligatoria.',
            'categoria.required' => 'La categoría es obligatoria.',
            'fecha_hora.required' => 'La fecha y hora son obligatorias.',
            'fecha_hora.after' => 'La fecha y hora deben ser futuras.',
            'cupos_totales.required' => 'El número de cupos es obligatorio.',
            'cupos_totales.min' => 'Debe haber al menos 1 cupo disponible.',
            'link_meet.url' => 'El enlace de Meet debe ser una URL válida.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $taller = Taller::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'modalidad' => $request->modalidad,
            'categoria' => $request->categoria,
            'fecha_hora' => $request->fecha_hora,
            'cupos_disponibles' => $request->cupos_totales,
            'cupos_totales' => $request->cupos_totales,
            'lugar' => $request->lugar,
            'link_meet' => $request->link_meet,
            'material_apoyo' => $request->material_apoyo,
            'activo' => true,
        ]);

        return redirect()->route('talleres.index')
            ->with('success', 'Taller creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Taller $taller)
    {
        $user = Auth::user();
        $inscripcion = null;
        
        if ($user) {
            $inscripcion = $user->inscripciones()
                ->where('taller_id', $taller->id)
                ->first();
        }

        $inscripcionesCount = $taller->inscripciones()->count();

        return view('talleres.show', compact('taller', 'inscripcion', 'inscripcionesCount'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Taller $taller)
    {
        $this->authorize('update', $taller);

        $categorias = [
            'Finanzas' => 'Finanzas',
            'Marketing' => 'Marketing',
            'Programación' => 'Programación',
            'Emprendimiento' => 'Emprendimiento',
            'Desarrollo Personal' => 'Desarrollo Personal',
            'Otros' => 'Otros'
        ];

        $modalidades = [
            'Virtual' => 'Virtual',
            'Presencial' => 'Presencial'
        ];

        return view('talleres.edit', compact('taller', 'categorias', 'modalidades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Taller $taller)
    {
        $this->authorize('update', $taller);

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'modalidad' => 'required|in:Virtual,Presencial',
            'categoria' => 'required|in:Finanzas,Marketing,Programación,Emprendimiento,Desarrollo Personal,Otros',
            'fecha_hora' => 'required|date',
            'cupos_totales' => 'required|integer|min:1',
            'lugar' => 'nullable|string|max:255',
            'link_meet' => 'nullable|url',
            'material_apoyo' => 'nullable|string',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'modalidad.required' => 'La modalidad es obligatoria.',
            'categoria.required' => 'La categoría es obligatoria.',
            'fecha_hora.required' => 'La fecha y hora son obligatorias.',
            'cupos_totales.required' => 'El número de cupos es obligatorio.',
            'cupos_totales.min' => 'Debe haber al menos 1 cupo disponible.',
            'link_meet.url' => 'El enlace de Meet debe ser una URL válida.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Calcular cupos disponibles
        $inscripcionesActuales = $taller->inscripciones()->count();
        $nuevosCuposDisponibles = max(0, $request->cupos_totales - $inscripcionesActuales);

        $taller->update([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'modalidad' => $request->modalidad,
            'categoria' => $request->categoria,
            'fecha_hora' => $request->fecha_hora,
            'cupos_disponibles' => $nuevosCuposDisponibles,
            'cupos_totales' => $request->cupos_totales,
            'lugar' => $request->lugar,
            'link_meet' => $request->link_meet,
            'material_apoyo' => $request->material_apoyo,
        ]);

        return redirect()->route('talleres.index')
            ->with('success', 'Taller actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Taller $taller)
    {
        $this->authorize('delete', $taller);

        // Verificar si hay inscripciones
        if ($taller->inscripciones()->count() > 0) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el taller porque tiene inscripciones activas.');
        }

        $taller->delete();

        return redirect()->route('talleres.index')
            ->with('success', 'Taller eliminado exitosamente.');
    }

    /**
     * Inscribir usuario en taller
     */
    public function inscribir(Request $request, Taller $taller)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para inscribirte en talleres.');
        }

        // Verificar si ya está inscrita
        $inscripcionExistente = $user->inscripciones()
            ->where('taller_id', $taller->id)
            ->first();

        if ($inscripcionExistente) {
            return redirect()->back()
                ->with('error', 'Ya estás inscrita en este taller.');
        }

        // Verificar cupos disponibles
        if (!$taller->tieneCuposDisponibles()) {
            return redirect()->back()
                ->with('error', 'No hay cupos disponibles para este taller.');
        }

        // Crear inscripción
        $inscripcion = Inscripcion::create([
            'user_id' => $user->id,
            'taller_id' => $taller->id,
            'estado' => 'Inscrita',
        ]);

        // Actualizar cupos disponibles
        $taller->decrement('cupos_disponibles');

        return redirect()->back()
            ->with('success', '¡Inscripción exitosa! Te has registrado en el taller.');
    }

    /**
     * Cancelar inscripción
     */
    public function cancelarInscripcion(Request $request, Taller $taller)
    {
        $user = Auth::user();

        $inscripcion = $user->inscripciones()
            ->where('taller_id', $taller->id)
            ->where('estado', 'Inscrita')
            ->first();

        if (!$inscripcion) {
            return redirect()->back()
                ->with('error', 'No tienes una inscripción activa en este taller.');
        }

        $inscripcion->update(['estado' => 'Cancelada']);

        // Liberar cupo
        $taller->increment('cupos_disponibles');

        return redirect()->back()
            ->with('success', 'Inscripción cancelada exitosamente.');
    }
}
