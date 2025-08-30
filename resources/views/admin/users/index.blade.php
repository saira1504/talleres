@extends('layouts.admin')

@section('title', 'Gestión de Usuarias - Panel de Administración')
@section('page-title', 'Gestión de Usuarias')

@section('content')
<!-- Filtros y Búsqueda -->
<div class="admin-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-search me-2"></i>
            Filtros y Búsqueda
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label fw-semibold">Buscar</label>
                <input type="text" 
                       class="form-control" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Nombre, email o identificación">
            </div>
            
            <div class="col-md-3">
                <label for="estado" class="form-label fw-semibold">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="activas" {{ request('estado') == 'activas' ? 'selected' : '' }}>Con inscripciones activas</option>
                    <option value="inactivas" {{ request('estado') == 'inactivas' ? 'selected' : '' }}>Sin inscripciones</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="role" class="form-label fw-semibold">Rol</label>
                <select class="form-select" id="role" name="role">
                    <option value="">Todos</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Usuaria</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administradora</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-admin flex-fill">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Usuarias -->
<div class="admin-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-users me-2"></i>
            Lista de Usuarias ({{ $users->total() }})
        </h5>
        <div class="d-flex gap-2">
            <span class="badge bg-primary">{{ $users->where('role', 'user')->count() }} Usuarias</span>
            <span class="badge bg-warning">{{ $users->where('role', 'admin')->count() }} Administradoras</span>
        </div>
    </div>
    <div class="card-body">
        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Usuaria</th>
                            <th>Contacto</th>
                            <th>Intereses</th>
                            <th>Inscripciones</th>
                            <th>Estado</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <i class="fas fa-user-circle" style="font-size: 2rem; color: var(--primary-color);"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $user->nombre_completo }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $user->tipo_identificacion }}: {{ $user->numero_identificacion }}
                                        </small>
                                        @if($user->role === 'admin')
                                            <br>
                                            <span class="badge bg-warning">Administradora</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-envelope me-1"></i>
                                        {{ $user->email }}
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-phone me-1"></i>
                                        {{ $user->celular }}
                                    </small>
                                </div>
                            </td>
                            <td>
                                @if($user->intereses && count($user->intereses) > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(array_slice($user->intereses, 0, 3) as $interes)
                                            <span class="badge bg-light text-dark small">{{ $interes }}</span>
                                        @endforeach
                                        @if(count($user->intereses) > 3)
                                            <span class="badge bg-secondary small">+{{ count($user->intereses) - 3 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">Sin intereses</span>
                                @endif
                            </td>
                                                         <td>
                                 <div class="text-center">
                                     <strong class="d-block">{{ $user->inscripciones_count }}</strong>
                                     <small class="text-muted">inscripciones</small>
                                     @if($user->inscripciones->count() > 0)
                                         <div class="mt-2">
                                             <button class="btn btn-sm btn-outline-info btn-toggle-inscripciones" 
                                                     type="button" 
                                                     data-bs-toggle="collapse" 
                                                     data-bs-target="#inscripciones-{{ $user->id }}" 
                                                     aria-expanded="false">
                                                 <i class="fas fa-eye me-1"></i>
                                                 Ver inscripciones
                                             </button>
                                         </div>
                                     @endif
                                 </div>
                             </td>
                            <td>
                                @if($user->inscripciones_count > 0)
                                    <span class="badge bg-success">Activa</span>
                                @else
                                    <span class="badge bg-secondary">Inactiva</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </small>
                                <small class="text-muted">
                                    {{ $user->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="btn btn-sm btn-outline-warning" 
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Eliminar"
                                                onclick="confirmDelete({{ $user->id }}, '{{ $user->nombre_completo }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                                                 </tr>
                         
                         <!-- Fila expandible con inscripciones -->
                         @if($user->inscripciones->count() > 0)
                         <tr>
                             <td colspan="7" class="p-0">
                                 <div class="collapse collapse-inscripciones" id="inscripciones-{{ $user->id }}">
                                     <div class="card card-body m-3 border-0 bg-light">
                                         <h6 class="mb-3">
                                             <i class="fas fa-clipboard-list me-2 text-primary"></i>
                                             Inscripciones de {{ $user->nombre_completo }}
                                         </h6>
                                         <div class="table-responsive">
                                             <table class="table table-sm table-hover mb-0">
                                                 <thead class="table-light">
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
                                                             </div>
                                                         </td>
                                                         <td>
                                                             <span class="badge bg-info">{{ $inscripcion->taller->categoria }}</span>
                                                         </td>
                                                         <td>
                                                             <small class="text-muted">
                                                                 {{ $inscripcion->taller->fecha_hora->format('d/m/Y H:i') }}
                                                             </small>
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
                                                                         <i class="fas fa-star {{ $i <= $inscripcion->calificacion ? 'text-warning' : 'text-muted' }}" style="font-size: 0.7rem;"></i>
                                                                     @endfor
                                                                     <span class="ms-1 small">({{ $inscripcion->calificacion }}/5)</span>
                                                                 </div>
                                                             @else
                                                                 <span class="text-muted small">Sin calificar</span>
                                                             @endif
                                                         </td>
                                                         <td>
                                                             <small class="text-muted">
                                                                 {{ $inscripcion->created_at->format('d/m/Y H:i') }}
                                                             </small>
                                                         </td>
                                                     </tr>
                                                     @endforeach
                                                 </tbody>
                                             </table>
                                         </div>
                                     </div>
                                 </div>
                             </td>
                         </tr>
                         @endif
                         @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $users->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="text-muted mb-3">No se encontraron usuarias</h4>
                <p class="text-muted mb-4">Intenta ajustar los filtros de búsqueda</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-admin">
                    <i class="fas fa-refresh me-2"></i>
                    Limpiar Filtros
                </a>
            </div>
        @endif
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

@push('styles')
<style>
.collapse-inscripciones {
    transition: all 0.3s ease;
}

.collapse-inscripciones .card {
    border-left: 4px solid var(--primary-color);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.table-sm th {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--dark-color);
}

.table-sm td {
    font-size: 0.875rem;
    vertical-align: middle;
}

.btn-toggle-inscripciones {
    transition: all 0.3s ease;
}

.btn-toggle-inscripciones:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(userId, userName) {
    document.getElementById('userName').textContent = userName;
    document.getElementById('deleteForm').action = `/admin/users/${userId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Mejorar la experiencia de expansión
document.addEventListener('DOMContentLoaded', function() {
    const collapseButtons = document.querySelectorAll('[data-bs-toggle="collapse"]');
    
    collapseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = this.getAttribute('data-bs-target');
            const collapseElement = document.querySelector(target);
            
            // Cambiar el texto del botón
            if (collapseElement.classList.contains('show')) {
                this.innerHTML = '<i class="fas fa-eye me-1"></i>Ver inscripciones';
            } else {
                this.innerHTML = '<i class="fas fa-eye-slash me-1"></i>Ocultar inscripciones';
            }
        });
    });
});
</script>
@endpush
