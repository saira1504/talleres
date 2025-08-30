@extends('layouts.app')

@section('title', 'Talleres - Plataforma de Talleres')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">Talleres Disponibles</h1>
            <p class="text-muted">Encuentra el taller perfecto para desarrollar tus habilidades</p>
        </div>
        @auth
            @if(auth()->user()->isAdmin())
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.talleres.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Crear Taller
                    </a>
                </div>
            @endif
        @endauth
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('talleres.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label fw-semibold">Buscar</label>
                    <input type="text" 
                           class="form-control" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Buscar por título o descripción...">
                </div>
                
                <div class="col-md-2">
                    <label for="categoria" class="form-label fw-semibold">Categoría</label>
                    <select class="form-select" id="categoria" name="categoria">
                        <option value="">Todas</option>
                        @foreach($categorias as $key => $categoria)
                            <option value="{{ $key }}" {{ request('categoria') == $key ? 'selected' : '' }}>
                                {{ $categoria }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="modalidad" class="form-label fw-semibold">Modalidad</label>
                    <select class="form-select" id="modalidad" name="modalidad">
                        <option value="">Todas</option>
                        @foreach($modalidades as $key => $modalidad)
                            <option value="{{ $key }}" {{ request('modalidad') == $key ? 'selected' : '' }}>
                                {{ $modalidad }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="fecha_inicio" class="form-label fw-semibold">Desde</label>
                    <input type="date" 
                           class="form-control" 
                           id="fecha_inicio" 
                           name="fecha_inicio" 
                           value="{{ request('fecha_inicio') }}">
                </div>
                
                <div class="col-md-2">
                    <label for="fecha_fin" class="form-label fw-semibold">Hasta</label>
                    <input type="date" 
                           class="form-control" 
                           id="fecha_fin" 
                           name="fecha_fin" 
                           value="{{ request('fecha_fin') }}">
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>Filtrar
                    </button>
                    <a href="{{ route('talleres.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="row">
        @if($talleres->count() > 0)
            @foreach($talleres as $taller)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge-categoria">{{ $taller->categoria }}</span>
                            <span class="badge-modalidad">{{ $taller->modalidad }}</span>
                        </div>
                        
                        <h5 class="card-title fw-bold">{{ $taller->titulo }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($taller->descripcion, 120) }}</p>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $taller->fecha_hora->format('d/m/Y') }}
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $taller->fecha_hora->format('H:i') }}
                                </small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $taller->cupos_disponibles }} cupos disponibles
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $taller->modalidad == 'Virtual' ? 'Online' : $taller->lugar }}
                                </small>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <a href="{{ route('talleres.show', $taller) }}" class="btn btn-primary">
                                <i class="fas fa-eye me-2"></i>Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mb-3">No se encontraron talleres</h4>
                    <p class="text-muted mb-4">Intenta ajustar los filtros de búsqueda</p>
                    <a href="{{ route('talleres.index') }}" class="btn btn-primary">
                        <i class="fas fa-refresh me-2"></i>Ver Todos los Talleres
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Paginación -->
    @if($talleres->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $talleres->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
