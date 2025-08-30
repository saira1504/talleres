@extends('layouts.app')

@section('title', 'Dashboard - Plataforma de Talleres')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">Mi Dashboard</h1>
            <p class="text-muted">Bienvenida de vuelta, {{ auth()->user()->nombre_completo }}</p>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-list text-primary mb-3" style="font-size: 2.5rem;"></i>
                    <h3 class="fw-bold">{{ $estadisticasUsuario['total_inscripciones'] }}</h3>
                    <p class="text-muted mb-0">Total Inscripciones</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar-check text-success mb-3" style="font-size: 2.5rem;"></i>
                    <h3 class="fw-bold">{{ $estadisticasUsuario['inscripciones_activas'] }}</h3>
                    <p class="text-muted mb-0">Inscripciones Activas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-graduation-cap text-warning mb-3" style="font-size: 2.5rem;"></i>
                    <h3 class="fw-bold">{{ $estadisticasUsuario['talleres_completados'] }}</h3>
                    <p class="text-muted mb-0">Talleres Completados</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-star text-info mb-3" style="font-size: 2.5rem;"></i>
                    <h3 class="fw-bold">{{ number_format($estadisticasUsuario['promedio_calificacion'], 1) }}</h3>
                    <p class="text-muted mb-0">Promedio Calificación</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Próximos Talleres -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Próximos Talleres</h5>
                </div>
                <div class="card-body">
                    @if($proximosTalleres->count() > 0)
                        @foreach($proximosTalleres as $taller)
                        <div class="d-flex align-items-center mb-3 p-3 border rounded">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-chalkboard-teacher text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $taller->titulo }}</h6>
                                <p class="text-muted mb-1 small">{{ $taller->categoria }} • {{ $taller->modalidad }}</p>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $taller->fecha_hora->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="{{ route('talleres.show', $taller) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 3rem;"></i>
                            <h6 class="text-muted">No tienes talleres próximos</h6>
                            <p class="text-muted small">Explora nuestros talleres disponibles</p>
                            <a href="{{ route('talleres.index') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-search me-2"></i>Explorar Talleres
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Talleres Recomendados -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Talleres Recomendados</h5>
                </div>
                <div class="card-body">
                    @if($talleresRecomendados->count() > 0)
                        @foreach($talleresRecomendados as $taller)
                        <div class="d-flex align-items-center mb-3 p-3 border rounded">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-star text-warning" style="font-size: 2rem;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $taller->titulo }}</h6>
                                <p class="text-muted mb-1 small">{{ $taller->categoria }} • {{ $taller->modalidad }}</p>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $taller->cupos_disponibles }} cupos disponibles
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="{{ route('talleres.show', $taller) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i>Ver
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                            <h6 class="text-success">¡Excelente!</h6>
                            <p class="text-muted small">Ya estás inscrita en todos los talleres disponibles</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Inscripciones Recientes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Inscripciones Recientes</h5>
                    <a href="{{ route('inscripciones.mis-inscripciones') }}" class="btn btn-sm btn-outline-primary">
                        Ver Todas
                    </a>
                </div>
                <div class="card-body">
                    @if($inscripcionesRecientes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Taller</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Calificación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inscripcionesRecientes as $inscripcion)
                                    <tr>
                                        <td>
                                            <strong>{{ $inscripcion->taller->titulo }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $inscripcion->taller->categoria }}</small>
                                        </td>
                                        <td>
                                            {{ $inscripcion->taller->fecha_hora->format('d/m/Y H:i') }}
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
                                                <div>
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star {{ $i <= $inscripcion->calificacion ? 'text-warning' : 'text-muted' }}" style="font-size: 0.8rem;"></i>
                                                    @endfor
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('talleres.show', $inscripcion->taller) }}" class="btn btn-sm btn-outline-primary">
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
                            <h6 class="text-muted">No tienes inscripciones aún</h6>
                            <p class="text-muted small">Comienza explorando nuestros talleres</p>
                            <a href="{{ route('talleres.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Explorar Talleres
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
