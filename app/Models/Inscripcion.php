<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones';

    protected $fillable = [
        'user_id',
        'taller_id',
        'estado',
        'calificacion',
        'asistencia',
        'comentarios',
    ];

    protected $casts = [
        'asistencia' => 'boolean',
        'calificacion' => 'integer',
    ];

    /**
     * Relación con usuario
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación con taller
     */
    public function taller()
    {
        return $this->belongsTo(Taller::class, 'taller_id');
    }

    /**
     * Scope para inscripciones activas
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', 'Inscrita');
    }

    /**
     * Scope para inscripciones finalizadas
     */
    public function scopeFinalizadas($query)
    {
        return $query->where('estado', 'Finalizado');
    }

    /**
     * Scope para inscripciones canceladas
     */
    public function scopeCanceladas($query)
    {
        return $query->where('estado', 'Cancelada');
    }

    /**
     * Verificar si la inscripción está activa
     */
    public function estaActiva()
    {
        return $this->estado === 'Inscrita';
    }

    /**
     * Verificar si la inscripción está finalizada
     */
    public function estaFinalizada()
    {
        return $this->estado === 'Finalizado';
    }

    /**
     * Verificar si la inscripción está cancelada
     */
    public function estaCancelada()
    {
        return $this->estado === 'Cancelada';
    }

    /**
     * Obtener el estado con formato
     */
    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'Inscrita' => 'Inscrita',
            'Finalizado' => 'Finalizado',
            'Cancelada' => 'Cancelada',
        ];

        return $estados[$this->estado] ?? $this->estado;
    }

    /**
     * Obtener la asistencia con formato
     */
    public function getAsistenciaFormateadaAttribute()
    {
        if ($this->asistencia === null) {
            return 'Pendiente';
        }

        return $this->asistencia ? 'Asistió' : 'No asistió';
    }
}
