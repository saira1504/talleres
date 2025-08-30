<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_identificacion',
        'numero_identificacion',
        'nombre_completo',
        'celular',
        'intereses',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'intereses' => 'array',
        ];
    }

    /**
     * Relación con inscripciones
     */
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    /**
     * Relación con talleres a través de inscripciones
     */
    public function talleres()
    {
        return $this->belongsToMany(Taller::class, 'inscripciones')
                    ->withPivot('estado', 'calificacion', 'asistencia', 'comentarios')
                    ->withTimestamps();
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Obtener intereses como array
     */
    public function getInteresesArrayAttribute()
    {
        return is_array($this->intereses) ? $this->intereses : json_decode($this->intereses, true) ?? [];
    }
}
