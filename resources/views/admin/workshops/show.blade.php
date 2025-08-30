@extends('layouts.admin')

@section('title', $taller->titulo . ' - Panel de Administración')
@section('page-title', 'Detalles del Taller')

@section('content')
<div class="row">
    <!-- Información del Taller -->
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-chalkboard-teacher me-2"></i>
                    {{ $taller->titulo }}
                </h5>
                <div class="btn-group">
                    <a href="{{ route('admin.workshops.edit', $taller) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-edit me-1"></i>Editar
                    </a>
                    @if($taller->fecha_hora > now() && $inscripcionesActivas > 0)
                        <form method="POST" action="{{ route('admin.workshops.finalizar', $taller) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-success btn-sm" onclick="return confirm('¿Estás seguro de finalizar este taller?')">
                                <i class="fas fa-check me-1"></i>Finalizar
                            </button>
                        </form>
                    @endif
                    @if($inscripcionesActivas == 0)
                        <form method="POST" action="{{ route('admin.workshops.delete', $taller) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este taller?')">
                                <i class="fas fa-trash me-1"></i>Eliminar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted mb-2">
                            <i class="fas fa-align-left me-2"></i>
                            <strong>Descripción:</strong>
                        </p>
                        <p class="mb-3">{{ $taller->descripcion }}</p>
                        
                        <p class="text-muted mb-2">
                            <i class="fas fa-tags me-2"></i>
                            <strong>Categoría:</strong>
                        </p>
                        <span class="badge bg-info mb-3">{{ $taller->categoria }}</span>
                        
                        <p class="text-muted mb-2">
                            <i class="fas fa-video me-2"></i>
                            <strong>Modalidad:</strong>
                        </p>
                        @if($taller->modalidad == 'Virtual')
                            <span class="badge bg-success mb-3">
                                <i class="fas fa-video me-1"></i>Virtual
                            </span>
                        @else
                            <span class="badge bg-warning mb-3">
                                <i class="fas fa-map-marker-alt me-1"></i>Presencial
                            </span>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar me-2"></i>
                            <strong>Fecha y Hora:</strong>
                        </p>
                        <p class="mb-3">{{ $taller->fecha_hora->format('d/m/Y H:i') }}</p>
                        
                        <p class="text-muted mb-2">
                            <i class="fas fa-users me-2"></i>
                            <strong>Cupos:</strong>
                        </p>
                        <p class="mb-3">{{ $taller->cupos_disponibles }} disponibles</p>
                        
                        @if($taller->instructor)
                            <p class="text-muted mb-2">
                                <i class="fas fa-user-tie me-2"></i>
                                <strong>Instructor:</strong>
                            </p>
                            <p class="mb-3">{{ $taller->instructor }}</p>
                        @endif
                        
                        @if($taller->duracion)
                            <p class="text-muted mb-2">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Duración:</strong>
                            </p>
                            <p class="mb-3">{{ $taller->duracion }}</p>
                        @endif
                        
                        @if($taller->lugar)
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <strong>Lugar:</strong>
                            </p>
                            <p class="mb-3">{{ $taller->lugar }}</p>
                        @endif
                    </div>
                </div>
                
                @if($taller->material_apoyo)
                    <div class="mt-3">
                        <p class="text-muted mb-2">
                            <i class="fas fa-file-alt me-2"></i>
                            <strong>Material de Apoyo:</strong>
                        </p>
                        <p class="mb-0">{{ $taller->material_apoyo }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="col-lg-4">
        <div class="admin-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Estadísticas
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #10B981, #34D399);">
                                <i class="fas fa-users"></i>
                            </div>
                            <p class="stats-number">{{ $taller->inscripciones_count }}</p>
                            <p class="stats-label">Total Inscripciones</p>
                        </div>
                    </div>
                    
                    <div class="col-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #F59E0B, #FBBF24);">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <p class="stats-number">{{ $inscripcionesActivas }}</p>
                            <p class="stats-label">Inscripciones Activas</p>
                        </div>
                    </div>
                    
                    <div class="col-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <p class="stats-number">{{ $inscripcionesFinalizadas }}</p>
                            <p class="stats-label">Finalizadas</p>
                        </div>
                    </div>
                    
                    <div class="col-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #EF4444, #F87171);">
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="stats-number">{{ $promedioCalificacion ? number_format($promedioCalificacion, 1) : 'N/A' }}</p>
                            <p class="stats-label">Calificación Promedio</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estado del Taller -->
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Estado del Taller
                </h5>
            </div>
            <div class="card-body">
                @if($taller->fecha_hora > now())
                    <div class="alert alert-success">
                        <i class="fas fa-calendar-plus me-2"></i>
                        <strong>Taller Futuro</strong><br>
                        <small>Programado para {{ $taller->fecha_hora->diffForHumans() }}</small>
                    </div>
                @else
                    <div class="alert alert-secondary">
                        <i class="fas fa-calendar-check me-2"></i>
                        <strong>Taller Realizado</strong><br>
                        <small>Finalizó {{ $taller->fecha_hora->diffForHumans() }}</small>
                    </div>
                @endif
                
                <div class="mt-3">
                    <p class="text-muted small mb-1">
                        <i class="fas fa-calendar-plus me-1"></i>
                        Creado: {{ $taller->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-edit me-1"></i>
                        Última actualización: {{ $taller->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Inscripciones -->
<div class="admin-card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-clipboard-list me-2"></i>
            Inscripciones ({{ $taller->inscripciones->count() }})
        </h5>
    </div>
    <div class="card-body">
        @if($taller->inscripciones->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Usuaria</th>
                            <th>Estado</th>
                            <th>Calificación</th>
                            <th>Asistencia</th>
                            <th>Fecha Inscripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($taller->inscripciones as $inscripcion)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle me-2" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                    <div>
                                        <strong>{{ $inscripcion->usuario->nombre_completo }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $inscripcion->usuario->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($inscripcion->estado == 'Inscrita')
                                    <span class="badge bg-success">Inscrita</span>
                                @elseif($inscripcion->estado == 'Finalizado')
                                    <span class="badge bg-primary">Finalizado</span>
                                @else
                                    <span class="badge bg-secondary">Cancelada</span>
                                @endif
                            </td>
                            <td>
                                @if($inscripcion->calificacion)
                                    <div class="d-flex align-items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $inscripcion->calificacion ? 'text-warning' : 'text-muted' }}" style="font-size: 0.8rem;"></i>
                                        @endfor
                                        <span class="ms-2 small">({{ $inscripcion->calificacion }}/5)</span>
                                    </div>
                                @else
                                    <span class="text-muted small">Sin calificar</span>
                                @endif
                            </td>
                            <td>
                                @if($inscripcion->asistencia === null)
                                    <span class="text-muted small">Pendiente</span>
                                @elseif($inscripcion->asistencia)
                                    <span class="badge bg-success">Asistió</span>
                                @else
                                    <span class="badge bg-danger">No asistió</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    {{ $inscripcion->created_at->format('d/m/Y') }}
                                </small>
                                <small class="text-muted">
                                    {{ $inscripcion->created_at->format('H:i') }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('admin.users.show', $inscripcion->usuario) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-clipboard-list text-muted mb-3" style="font-size: 3rem;"></i>
                <h5 class="text-muted">No hay inscripciones para este taller</h5>
                <p class="text-muted">Las usuarias podrán inscribirse cuando el taller esté disponible.</p>
            </div>
        @endif
    </div>
</div>
@endsection
