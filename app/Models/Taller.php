<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Taller extends Model
{
    use HasFactory;

    protected $table = 'talleres';

    protected $fillable = [
        'titulo',
        'descripcion',
        'modalidad',
        'categoria',
        'fecha_hora',
        'cupos_disponibles',
        'cupos_totales',
        'lugar',
        'link_meet',
        'material_apoyo',
        'activo',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'activo' => 'boolean',
        'material_apoyo' => 'array',
    ];

    /**
     * Relación con inscripciones
     */
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    /**
     * Relación con usuarios a través de inscripciones
     */
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'inscripciones')
                    ->withPivot('estado', 'calificacion', 'asistencia', 'comentarios')
                    ->withTimestamps();
    }

    /**
     * Scope para talleres activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para talleres futuros
     */
    public function scopeFuturos($query)
    {
        return $query->where('fecha_hora', '>', now());
    }

    /**
     * Scope para talleres por categoría
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Scope para talleres por modalidad
     */
    public function scopePorModalidad($query, $modalidad)
    {
        return $query->where('modalidad', $modalidad);
    }

    /**
     * Verificar si hay cupos disponibles
     */
    public function tieneCuposDisponibles()
    {
        return $this->cupos_disponibles > 0;
    }

    /**
     * Obtener el porcentaje de ocupación
     */
    public function getPorcentajeOcupacionAttribute()
    {
        $ocupados = $this->cupos_totales - $this->cupos_disponibles;
        return round(($ocupados / $this->cupos_totales) * 100, 2);
    }

    /**
     * Obtener material de apoyo como array
     */
    public function getMaterialApoyoArrayAttribute()
    {
        return is_array($this->material_apoyo) ? $this->material_apoyo : json_decode($this->material_apoyo, true) ?? [];
    }
}
