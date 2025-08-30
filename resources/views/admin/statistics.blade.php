@extends('layouts.admin')

@section('title', 'Estadísticas - Panel de Administración')
@section('page-title', 'Estadísticas Detalladas')

@section('content')
<!-- Estadísticas Generales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #10B981, #34D399);">
                <i class="fas fa-users"></i>
            </div>
            <p class="stats-number">{{ $stats['total_usuarias'] }}</p>
            <p class="stats-label">Total de Usuarias</p>
            <small class="text-success">
                <i class="fas fa-arrow-up me-1"></i>
                +{{ $stats['usuarias_nuevas_mes'] }} este mes
            </small>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA);">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <p class="stats-number">{{ $stats['total_talleres'] }}</p>
            <p class="stats-label">Total de Talleres</p>
            <small class="text-primary">
                <i class="fas fa-arrow-up me-1"></i>
                +{{ $stats['talleres_este_mes'] }} este mes
            </small>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #F59E0B, #FBBF24);">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <p class="stats-number">{{ $stats['total_inscripciones'] }}</p>
            <p class="stats-label">Total Inscripciones</p>
            <small class="text-warning">
                <i class="fas fa-arrow-up me-1"></i>
                +{{ $stats['inscripciones_este_mes'] }} este mes
            </small>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #EF4444, #F87171);">
                <i class="fas fa-chart-line"></i>
            </div>
            <p class="stats-number">{{ number_format($stats['total_inscripciones'] > 0 ? ($stats['total_inscripciones'] / $stats['total_usuarias']) : 0, 1) }}</p>
            <p class="stats-label">Promedio Inscripciones</p>
            <small class="text-danger">por usuaria</small>
        </div>
    </div>
</div>

<!-- Gráficos y Análisis -->
<div class="row">
    <!-- Top Categorías -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Top Categorías de Talleres
                </h5>
            </div>
            <div class="card-body">
                @if($topCategorias->count() > 0)
                    <div class="row">
                        @foreach($topCategorias as $categoria)
                        <div class="col-12 mb-3">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <strong>{{ $categoria->categoria }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $categoria->total }} talleres</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-primary fs-6">{{ $categoria->total }}</span>
                                    <br>
                                    <small class="text-muted">
                                        {{ number_format(($categoria->total / $stats['total_talleres']) * 100, 1) }}%
                                    </small>
                                </div>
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

    <!-- Top Talleres -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-trophy me-2"></i>
                    Talleres Más Populares
                </h5>
            </div>
            <div class="card-body">
                @if($topTalleres->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($topTalleres as $index => $taller)
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center">
                                        @if($index < 3)
                                            <span class="badge bg-warning me-2">#{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary me-2">#{{ $index + 1 }}</span>
                                        @endif
                                        <strong>{{ $taller->titulo }}</strong>
                                    </div>
                                    <small class="text-muted">{{ $taller->categoria }} • {{ $taller->modalidad }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success">{{ $taller->inscripciones_count }} inscripciones</span>
                                </div>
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

<!-- Usuarias Más Activas -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-star me-2"></i>
                    Usuarias Más Activas
                </h5>
            </div>
            <div class="card-body">
                @if($usuariasActivas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Posición</th>
                                    <th>Usuaria</th>
                                    <th>Email</th>
                                    <th>Inscripciones</th>
                                    <th>Última Actividad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuariasActivas as $index => $user)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge bg-warning fs-6">#{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary fs-6">#{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-circle me-2" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                            <strong>{{ $user->nombre_completo }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-success fs-6">{{ $user->inscripciones_count }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Crecimiento Mensual -->
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    Crecimiento Mensual (Últimos 12 meses)
                </h5>
            </div>
            <div class="card-body">
                @if(count($crecimientoMensual) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Nuevas Usuarias</th>
                                    <th>Nuevos Talleres</th>
                                    <th>Nuevas Inscripciones</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($crecimientoMensual as $mes)
                                <tr>
                                    <td><strong>{{ $mes['mes'] }}</strong></td>
                                    <td>
                                        <span class="badge bg-success">{{ $mes['usuarias'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $mes['talleres'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">{{ $mes['inscripciones'] }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $mes['usuarias'] + $mes['talleres'] + $mes['inscripciones'] }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No hay datos disponibles</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Resumen de Rendimiento -->
<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-calendar-check me-2"></i>
                    Rendimiento del Mes
                </h6>
            </div>
            <div class="card-body text-center">
                <div class="row">
                    <div class="col-6">
                        <h4 class="text-success">{{ $stats['usuarias_nuevas_mes'] }}</h4>
                        <small class="text-muted">Nuevas usuarias</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-primary">{{ $stats['talleres_este_mes'] }}</h4>
                        <small class="text-muted">Nuevos talleres</small>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h4 class="text-warning">{{ $stats['inscripciones_este_mes'] }}</h4>
                        <small class="text-muted">Nuevas inscripciones</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-percentage me-2"></i>
                    Tasa de Participación
                </h6>
            </div>
            <div class="card-body text-center">
                @php
                    $tasaParticipacion = $stats['total_usuarias'] > 0 ? 
                        ($stats['total_inscripciones'] / $stats['total_usuarias']) * 100 : 0;
                @endphp
                <h2 class="text-primary">{{ number_format($tasaParticipacion, 1) }}%</h2>
                <p class="text-muted mb-0">Inscripciones por usuaria</p>
                <small class="text-muted">
                    {{ $stats['total_inscripciones'] }} inscripciones / {{ $stats['total_usuarias'] }} usuarias
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-trending-up me-2"></i>
                    Crecimiento
                </h6>
            </div>
            <div class="card-body text-center">
                <div class="row">
                    <div class="col-6">
                        <h5 class="text-success">
                            <i class="fas fa-arrow-up"></i>
                            {{ $stats['usuarias_nuevas_mes'] }}
                        </h5>
                        <small class="text-muted">Usuarias</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-primary">
                            <i class="fas fa-arrow-up"></i>
                            {{ $stats['talleres_este_mes'] }}
                        </h5>
                        <small class="text-muted">Talleres</small>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h5 class="text-warning">
                            <i class="fas fa-arrow-up"></i>
                            {{ $stats['inscripciones_este_mes'] }}
                        </h5>
                        <small class="text-muted">Inscripciones</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
