@extends('layouts.admin')

@section('title', 'Detalles de Usuaria - Panel de Administración')
@section('page-title', 'Detalles de Usuaria')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <!-- Perfil de la Usuaria -->
        <div class="admin-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle me-2"></i>
                    Perfil de la Usuaria
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                </div>
                
                <h4 class="mb-2">{{ $user->nombre_completo }}</h4>
                <span class="badge bg-{{ $user->role === 'admin' ? 'warning' : 'primary' }} fs-6 mb-3">
                    {{ $user->role === 'admin' ? 'Administradora' : 'Usuaria' }}
                </span>
                
                <div class="row text-start">
                    <div class="col-12 mb-2">
                        <small class="text-muted d-block">Identificación</small>
                        <strong>{{ $user->tipo_identificacion }}: {{ $user->numero_identificacion }}</strong>
                    </div>
                    
                    <div class="col-12 mb-2">
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    
                    <div class="col-12 mb-2">
                        <small class="text-muted d-block">Celular</small>
                        <strong>{{ $user->celular }}</strong>
                    </div>
                    
                    <div class="col-12 mb-2">
                        <small class="text-muted d-block">Fecha de Registro</small>
                        <strong>{{ $user->created_at->format('d/m/Y H:i') }}</strong>
                        <br>
                        <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                
                <hr>
                
                <!-- Intereses -->
                <div class="text-start">
                    <h6 class="mb-2">
                        <i class="fas fa-heart me-1"></i>
                        Intereses
                    </h6>
                    @if($user->intereses && count($user->intereses) > 0)
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($user->intereses as $interes)
                                <span class="badge bg-light text-dark">{{ $interes }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small">Sin intereses registrados</p>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Estadísticas -->
        <div class="admin-card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Estadísticas
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #10B981, #34D399);">
                                <i class="fas fa-clipboard-list"></i>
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
                            <p class="stats-label">Talleres Finalizados</p>
                        </div>
                    </div>
                </div>
                
                @if($promedioCalificacion)
                <div class="text-center">
                    <h6 class="mb-2">Promedio de Calificación</h6>
                    <div class="d-flex justify-content-center align-items-center mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $promedioCalificacion ? 'text-warning' : 'text-muted' }}" style="font-size: 1.2rem;"></i>
                        @endfor
                        <span class="ms-2 fw-bold">({{ number_format($promedioCalificacion, 1) }}/5)</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="admin-card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-cogs me-2"></i>
                    Acciones
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-admin">
                        <i class="fas fa-edit me-2"></i>
                        Editar Usuaria
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Volver a la Lista
                    </a>
                    @if($user->id !== auth()->id())
                        <button type="button" 
                                class="btn btn-outline-danger" 
                                onclick="confirmDelete({{ $user->id }}, '{{ $user->nombre_completo }}')">
                            <i class="fas fa-trash me-2"></i>
                            Eliminar Usuaria
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Inscripciones de la Usuaria -->
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>
                    Inscripciones de {{ $user->nombre_completo }}
                </h5>
            </div>
            <div class="card-body">
                @if($user->inscripciones->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Taller</th>
                                    <th>Categoría</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Calificación</th>
                                    <th>Fecha Inscripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->inscripciones as $inscripcion)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $inscripcion->taller->titulo }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-{{ $inscripcion->taller->modalidad == 'Virtual' ? 'video' : 'map-marker-alt' }} me-1"></i>
                                                {{ $inscripcion->taller->modalidad }}
                                            </small>
                                            @if($inscripcion->taller->instructor)
                                                <br>
                                                <small class="text-info">
                                                    <i class="fas fa-user-tie me-1"></i>
                                                    {{ $inscripcion->taller->instructor }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $inscripcion->taller->categoria }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $inscripcion->taller->fecha_hora->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $inscripcion->taller->fecha_hora->format('H:i') }}</small>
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
                                                <span class="ms-1 small">({{ $inscripcion->calificacion }}/5)</span>
                                            </div>
                                        @else
                                            <span class="text-muted small">Sin calificar</span>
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
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-list text-muted mb-3" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mb-3">No tiene inscripciones</h5>
                        <p class="text-muted">Esta usuaria aún no se ha inscrito en ningún taller.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación de Eliminación -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que quieres eliminar a la usuaria <strong id="userName"></strong>?</p>
                <p class="text-danger small">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Esta acción no se puede deshacer y eliminará todas las inscripciones asociadas.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(userId, userName) {
    document.getElementById('userName').textContent = userName;
    document.getElementById('deleteForm').action = `/admin/users/${userId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
