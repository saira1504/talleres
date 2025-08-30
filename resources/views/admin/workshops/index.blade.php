@extends('layouts.admin')

@section('title', 'Gestión de Talleres - Panel de Administración')
@section('page-title', 'Gestión de Talleres')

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
        <form method="GET" action="{{ route('admin.workshops.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label fw-semibold">Buscar</label>
                <input type="text" 
                       class="form-control" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Título o descripción">
            </div>
            
            <div class="col-md-2">
                <label for="categoria" class="form-label fw-semibold">Categoría</label>
                <select class="form-select" id="categoria" name="categoria">
                    <option value="">Todas</option>
                    <option value="Marketing digital" {{ request('categoria') == 'Marketing digital' ? 'selected' : '' }}>Marketing Digital</option>
                    <option value="Finanzas" {{ request('categoria') == 'Finanzas' ? 'selected' : '' }}>Finanzas</option>
                    <option value="Desarrollo web" {{ request('categoria') == 'Desarrollo web' ? 'selected' : '' }}>Desarrollo Web</option>
                    <option value="Emprendimiento" {{ request('categoria') == 'Emprendimiento' ? 'selected' : '' }}>Emprendimiento</option>
                    <option value="Desarrollo Personal" {{ request('categoria') == 'Desarrollo Personal' ? 'selected' : '' }}>Desarrollo Personal</option>
                    <option value="Otros" {{ request('categoria') == 'Otros' ? 'selected' : '' }}>Otros</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="modalidad" class="form-label fw-semibold">Modalidad</label>
                <select class="form-select" id="modalidad" name="modalidad">
                    <option value="">Todas</option>
                    <option value="Virtual" {{ request('modalidad') == 'Virtual' ? 'selected' : '' }}>Virtual</option>
                    <option value="Presencial" {{ request('modalidad') == 'Presencial' ? 'selected' : '' }}>Presencial</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="estado" class="form-label fw-semibold">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="futuros" {{ request('estado') == 'futuros' ? 'selected' : '' }}>Futuros</option>
                    <option value="pasados" {{ request('estado') == 'pasados' ? 'selected' : '' }}>Pasados</option>
                </select>
            </div>
            
            <div class="col-md-3 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-admin flex-fill">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.workshops.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                    <a href="{{ route('admin.workshops.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Talleres -->
<div class="admin-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-chalkboard-teacher me-2"></i>
            Lista de Talleres ({{ $talleres->total() }})
        </h5>
        <div class="d-flex gap-2">
            <span class="badge bg-primary">{{ $talleres->where('fecha_hora', '>', now())->count() }} Futuros</span>
            <span class="badge bg-secondary">{{ $talleres->where('fecha_hora', '<', now())->count() }} Pasados</span>
        </div>
    </div>
    <div class="card-body">
        @if($talleres->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Taller</th>
                            <th>Categoría</th>
                            <th>Modalidad</th>
                            <th>Fecha y Hora</th>
                            <th>Inscripciones</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($talleres as $taller)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ $taller->titulo }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ Str::limit($taller->descripcion, 100) }}
                                    </small>
                                    @if($taller->instructor)
                                        <br>
                                        <small class="text-info">
                                            <i class="fas fa-user-tie me-1"></i>
                                            {{ $taller->instructor }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $taller->categoria }}</span>
                            </td>
                            <td>
                                @if($taller->modalidad == 'Virtual')
                                    <span class="badge bg-success">
                                        <i class="fas fa-video me-1"></i>
                                        Virtual
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        Presencial
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $taller->fecha_hora->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $taller->fecha_hora->format('H:i') }}
                                    </small>
                                    @if($taller->duracion)
                                        <br>
                                        <small class="text-info">{{ $taller->duracion }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-center">
                                    <strong class="d-block">{{ $taller->inscripciones_count }}</strong>
                                    <small class="text-muted">inscritas</small>
                                    <br>
                                    <small class="text-muted">
                                        {{ $taller->cupos_disponibles }} cupos
                                    </small>
                                </div>
                            </td>
                            <td>
                                @if($taller->fecha_hora > now())
                                    <span class="badge bg-success">Próximo</span>
                                @else
                                    <span class="badge bg-secondary">Finalizado</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.workshops.show', $taller) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.workshops.edit', $taller) }}" 
                                       class="btn btn-sm btn-outline-warning" 
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($taller->fecha_hora > now() && $taller->inscripciones_count == 0)
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Eliminar"
                                                onclick="confirmDelete({{ $taller->id }}, '{{ $taller->titulo }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $talleres->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-chalkboard-teacher text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="text-muted mb-3">No se encontraron talleres</h4>
                <p class="text-muted mb-4">Intenta ajustar los filtros de búsqueda o crear un nuevo taller</p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('admin.workshops.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-refresh me-2"></i>
                        Limpiar Filtros
                    </a>
                    <a href="{{ route('admin.workshops.create') }}" class="btn btn-admin">
                        <i class="fas fa-plus me-2"></i>
                        Crear Taller
                    </a>
                </div>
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
                <p>¿Estás seguro de que quieres eliminar el taller <strong id="tallerName"></strong>?</p>
                <p class="text-danger small">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Esta acción no se puede deshacer.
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
function confirmDelete(tallerId, tallerName) {
    document.getElementById('tallerName').textContent = tallerName;
    document.getElementById('deleteForm').action = `/admin/workshops/${tallerId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
