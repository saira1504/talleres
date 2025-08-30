<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class InscripcionController extends Controller
{
    /**
     * Mostrar inscripciones del usuario
     */
    public function misInscripciones(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->inscripciones()->with('taller');

        // Aplicar filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('categoria')) {
            $query->whereHas('taller', function ($q) use ($request) {
                $q->where('categoria', $request->categoria);
            });
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereHas('taller', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '>=', $request->fecha_inicio);
            });
        }

        if ($request->filled('fecha_fin')) {
            $query->whereHas('taller', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '<=', $request->fecha_fin);
            });
        }

        $inscripciones = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('inscripciones.mis-inscripciones', compact('inscripciones'));
    }

    /**
     * Calificar taller
     */
    public function calificar(Request $request, Inscripcion $inscripcion)
    {
        $user = Auth::user();

        // Verificar que la inscripción pertenece al usuario
        if ($inscripcion->user_id !== $user->id) {
            return redirect()->back()
                ->with('error', 'No tienes permisos para calificar esta inscripción.');
        }

        // Verificar que el taller ya finalizó
        if ($inscripcion->taller->fecha_hora > now()) {
            return redirect()->back()
                ->with('error', 'No puedes calificar un taller que aún no ha finalizado.');
        }

        $validator = Validator::make($request->all(), [
            'calificacion' => 'required|integer|between:1,5',
            'comentarios' => 'nullable|string|max:500',
        ], [
            'calificacion.required' => 'La calificación es obligatoria.',
            'calificacion.between' => 'La calificación debe estar entre 1 y 5.',
            'comentarios.max' => 'Los comentarios no pueden exceder 500 caracteres.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $inscripcion->update([
            'calificacion' => $request->calificacion,
            'comentarios' => $request->comentarios,
        ]);

        return redirect()->back()
            ->with('success', 'Calificación enviada exitosamente.');
    }

    /**
     * Registrar asistencia
     */
    public function registrarAsistencia(Request $request, Inscripcion $inscripcion)
    {
        $user = Auth::user();

        // Verificar que la inscripción pertenece al usuario
        if ($inscripcion->user_id !== $user->id) {
            return redirect()->back()
                ->with('error', 'No tienes permisos para registrar asistencia en esta inscripción.');
        }

        // Verificar que el taller ya finalizó
        if ($inscripcion->taller->fecha_hora > now()) {
            return redirect()->back()
                ->with('error', 'No puedes registrar asistencia en un taller que aún no ha finalizado.');
        }

        $validator = Validator::make($request->all(), [
            'asistencia' => 'required|boolean',
        ], [
            'asistencia.required' => 'Debes indicar si asististe o no.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $inscripcion->update([
            'asistencia' => $request->asistencia,
        ]);

        $mensaje = $request->asistencia 
            ? 'Asistencia registrada exitosamente.' 
            : 'Se registró que no asististe al taller.';

        return redirect()->back()
            ->with('success', $mensaje);
    }

    /**
     * Finalizar taller (solo para administradores)
     */
    public function finalizarTaller(Request $request, Taller $taller)
    {
        $this->authorize('finalizar', $taller);

        // Verificar que el taller ya pasó
        if ($taller->fecha_hora > now()) {
            return redirect()->back()
                ->with('error', 'No puedes finalizar un taller que aún no ha comenzado.');
        }

        // Marcar todas las inscripciones como finalizadas
        $taller->inscripciones()
            ->where('estado', 'Inscrita')
            ->update(['estado' => 'Finalizado']);

        return redirect()->back()
            ->with('success', 'Taller finalizado exitosamente. Todas las inscripciones han sido marcadas como finalizadas.');
    }

    /**
     * Ver estadísticas de inscripciones (solo para administradores)
     */
    public function estadisticas()
    {
        $this->authorize('viewStats');

        $totalInscripciones = Inscripcion::count();
        $inscripcionesActivas = Inscripcion::activas()->count();
        $inscripcionesFinalizadas = Inscripcion::finalizadas()->count();
        $inscripcionesCanceladas = Inscripcion::canceladas()->count();

        $promedioCalificacion = Inscripcion::finalizadas()
            ->whereNotNull('calificacion')
            ->avg('calificacion');

        $asistenciaTotal = Inscripcion::finalizadas()
            ->whereNotNull('asistencia')
            ->count();

        $asistenciaPositiva = Inscripcion::finalizadas()
            ->where('asistencia', true)
            ->count();

        $porcentajeAsistencia = $asistenciaTotal > 0 
            ? round(($asistenciaPositiva / $asistenciaTotal) * 100, 2)
            : 0;

        $talleresMasPopulares = Taller::withCount('inscripciones')
            ->orderBy('inscripciones_count', 'desc')
            ->limit(5)
            ->get();

        return view('inscripciones.estadisticas', compact(
            'totalInscripciones',
            'inscripcionesActivas',
            'inscripcionesFinalizadas',
            'inscripcionesCanceladas',
            'promedioCalificacion',
            'porcentajeAsistencia',
            'talleresMasPopulares'
        ));
    }
}
