@extends('layouts.admin')

@section('title', 'Dashboard - Panel de Administración')
@section('page-title', 'Dashboard')

@section('content')
<!-- Estadísticas Principales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #10B981, #34D399);">
                <i class="fas fa-users"></i>
            </div>
            <p class="stats-number">{{ $stats['total_usuarias'] }}</p>
            <p class="stats-label">Total de Usuarias</p>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA);">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <p class="stats-number">{{ $stats['total_talleres'] }}</p>
            <p class="stats-label">Total de Talleres</p>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #F59E0B, #FBBF24);">
                <i class="fas fa-calendar-check"></i>
            </div>
            <p class="stats-number">{{ $stats['talleres_activos'] }}</p>
            <p class="stats-label">Talleres Activos</p>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #EF4444, #F87171);">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <p class="stats-number">{{ $stats['total_inscripciones'] }}</p>
            <p class="stats-label">Total Inscripciones</p>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Acciones Rápidas
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.workshops.create') }}" class="btn btn-admin w-100">
                            <i class="fas fa-plus me-2"></i>
                            Crear Taller
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-users me-2"></i>
                            Gestionar Usuarias
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.statistics') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-chart-bar me-2"></i>
                            Ver Estadísticas
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.reports') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-file-alt me-2"></i>
                            Generar Reportes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contenido Principal -->
<div class="row">
    <!-- Talleres Recientes -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chalkboard-teacher me-2"></i>
                    Talleres Recientes
                </h5>
            </div>
            <div class="card-body">
                @if($talleresRecientes->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($talleresRecientes as $taller)
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $taller->titulo }}</h6>
                                    <p class="text-muted small mb-1">{{ $taller->categoria }} • {{ $taller->modalidad }}</p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $taller->fecha_hora->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-primary">{{ $taller->inscripciones_count }} inscripciones</span>
                                    <div class="mt-1">
                                        <a href="{{ route('admin.workshops.show', $taller) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.workshops.index') }}" class="btn btn-outline-primary">
                            Ver Todos los Talleres
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-chalkboard-teacher text-muted mb-3" style="font-size: 3rem;"></i>
                        <p class="text-muted">No hay talleres registrados</p>
                        <a href="{{ route('admin.workshops.create') }}" class="btn btn-admin">
                            <i class="fas fa-plus me-2"></i>
                            Crear Primer Taller
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Usuarias Recientes -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    Usuarias Recientes
                </h5>
            </div>
            <div class="card-body">
                @if($usuariasRecientes->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($usuariasRecientes as $user)
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $user->nombre_completo }}</h6>
                                    <p class="text-muted small mb-1">{{ $user->email }}</p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-clock me-1"></i>
                                        Registrada {{ $user->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="text-end">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
                            Ver Todas las Usuarias
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-users text-muted mb-3" style="font-size: 3rem;"></i>
                        <p class="text-muted">No hay usuarias registradas</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Inscripciones Recientes -->
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>
                    Inscripciones Recientes
                </h5>
            </div>
            <div class="card-body">
                @if($inscripcionesRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Usuaria</th>
                                    <th>Taller</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inscripcionesRecientes as $inscripcion)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $inscripcion->usuario->nombre_completo }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $inscripcion->usuario->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $inscripcion->taller->titulo }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $inscripcion->taller->categoria }}</small>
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
                                        <small>{{ $inscripcion->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.workshops.show', $inscripcion->taller) }}" class="btn btn-sm btn-outline-primary">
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
                        <p class="text-muted">No hay inscripciones recientes</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Gráficos -->
<div class="row mt-4">
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Talleres por Categoría
                </h5>
            </div>
            <div class="card-body">
                @if($talleresPorCategoria->count() > 0)
                    <div class="row">
                        @foreach($talleresPorCategoria as $categoria)
                        <div class="col-6 mb-3">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <span class="fw-semibold">{{ $categoria->categoria }}</span>
                                <span class="badge bg-primary">{{ $categoria->total }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    Inscripciones por Mes ({{ date('Y') }})
                </h5>
            </div>
            <div class="card-body">
                @if($inscripcionesPorMes->count() > 0)
                    <div class="row">
                        @foreach($inscripcionesPorMes as $mes)
                        <div class="col-6 mb-3">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <span class="fw-semibold">
                                    @php
                                        $meses = [
                                            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                                        ];
                                    @endphp
                                    {{ $meses[$mes->mes] ?? $mes->mes }}
                                </span>
                                <span class="badge bg-success">{{ $mes->total }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
