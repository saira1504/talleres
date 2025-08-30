@extends('layouts.admin')

@section('title', 'Editar Usuaria - Panel de Administración')
@section('page-title', 'Editar Usuaria')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Información de Usuaria
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre_completo" class="form-label fw-semibold">
                                <i class="fas fa-user me-1"></i>
                                Nombre Completo
                            </label>
                            <input type="text" 
                                   class="form-control @error('nombre_completo') is-invalid @enderror" 
                                   id="nombre_completo" 
                                   name="nombre_completo" 
                                   value="{{ old('nombre_completo', $user->nombre_completo) }}" 
                                   required>
                            @error('nombre_completo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fas fa-envelope me-1"></i>
                                Correo Electrónico
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="celular" class="form-label fw-semibold">
                                <i class="fas fa-phone me-1"></i>
                                Número de Celular
                            </label>
                            <input type="text" 
                                   class="form-control @error('celular') is-invalid @enderror" 
                                   id="celular" 
                                   name="celular" 
                                   value="{{ old('celular', $user->celular) }}" 
                                   required>
                            @error('celular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label fw-semibold">
                                <i class="fas fa-user-tag me-1"></i>
                                Rol
                            </label>
                            <select class="form-select @error('role') is-invalid @enderror" 
                                    id="role" 
                                    name="role" 
                                    required>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>
                                    Usuaria
                                </option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                    Administradora
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-heart me-1"></i>
                            Intereses
                        </label>
                        <div class="row">
                            @php
                                $intereses = [
                                    'Marketing digital' => 'Marketing Digital',
                                    'Finanzas' => 'Finanzas',
                                    'Desarrollo web' => 'Desarrollo Web',
                                    'Emprendimiento' => 'Emprendimiento',
                                    'Desarrollo Personal' => 'Desarrollo Personal',
                                    'Otros' => 'Otros'
                                ];
                            @endphp
                            @foreach($intereses as $value => $label)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="intereses[]" 
                                           value="{{ $value }}" 
                                           id="interes_{{ $loop->index }}"
                                           {{ in_array($value, old('intereses', $user->intereses ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="interes_{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @error('intereses')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin">
                            <i class="fas fa-save me-2"></i>
                            Guardar Cambios
                        </button>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-eye me-2"></i>
                            Ver Detalles
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Volver a la Lista
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Información de la Usuaria -->
        <div class="admin-card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Información de la Usuaria
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--primary-color);"></i>
                    <h5 class="mt-2">{{ $user->nombre_completo }}</h5>
                    <span class="badge bg-{{ $user->role === 'admin' ? 'warning' : 'primary' }}">
                        {{ $user->role === 'admin' ? 'Administradora' : 'Usuaria' }}
                    </span>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted d-block">Identificación</small>
                        <strong>{{ $user->tipo_identificacion }}: {{ $user->numero_identificacion }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Fecha Registro</small>
                        <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted d-block">Inscripciones</small>
                        <strong>{{ $user->inscripciones_count }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Estado</small>
                        <span class="badge bg-{{ $user->inscripciones_count > 0 ? 'success' : 'secondary' }}">
                            {{ $user->inscripciones_count > 0 ? 'Activa' : 'Inactiva' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Acciones Rápidas -->
        <div class="admin-card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Acciones Rápidas
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-2"></i>
                        Ver Perfil Completo
                    </a>
                    @if($user->id !== auth()->id())
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm" 
                                onclick="confirmDelete({{ $user->id }}, '{{ $user->nombre_completo }}')">
                            <i class="fas fa-trash me-2"></i>
                            Eliminar Usuaria
                        </button>
                    @else
                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled>
                            <i class="fas fa-ban me-2"></i>
                            No puedes eliminarte a ti misma
                        </button>
                    @endif
                </div>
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
