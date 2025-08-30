@extends('layouts.admin')

@section('title', 'Reportes - Panel de Administración')
@section('page-title', 'Reportes')

@section('content')
<!-- Filtros de Fecha -->
<div class="admin-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-calendar-alt me-2"></i>
            Filtros de Fecha
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports') }}" class="row g-3">
            <div class="col-md-4">
                <label for="fecha_inicio" class="form-label fw-semibold">Fecha de Inicio</label>
                <input type="date" 
                       class="form-control" 
                       id="fecha_inicio" 
                       name="fecha_inicio" 
                       value="{{ $fechaInicio->format('Y-m-d') }}">
            </div>
            
            <div class="col-md-4">
                <label for="fecha_fin" class="form-label fw-semibold">Fecha de Fin</label>
                <input type="date" 
                       class="form-control" 
                       id="fecha_fin" 
                       name="fecha_fin" 
                       value="{{ $fechaFin->format('Y-m-d') }}">
            </div>
            
            <div class="col-md-4 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-admin flex-fill">
                        <i class="fas fa-search me-2"></i>
                        Generar Reporte
                    </button>
                    <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Resumen del Período -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #10B981, #34D399);">
                <i class="fas fa-users"></i>
            </div>
            <p class="stats-number">{{ $usuariasReport->count() }}</p>
            <p class="stats-label">Nuevas Usuarias</p>
            <small class="text-muted">En el período seleccionado</small>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA);">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <p class="stats-number">{{ $talleresReport->count() }}</p>
            <p class="stats-label">Talleres Realizados</p>
            <small class="text-muted">En el período seleccionado</small>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #F59E0B, #FBBF24);">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <p class="stats-number">{{ $inscripcionesReport->count() }}</p>
            <p class="stats-label">Inscripciones</p>
            <small class="text-muted">En el período seleccionado</small>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #EF4444, #F87171);">
                <i class="fas fa-chart-line"></i>
            </div>
            <p class="stats-number">{{ $inscripcionesReport->count() > 0 ? number_format($inscripcionesReport->count() / $usuariasReport->count(), 1) : 0 }}</p>
            <p class="stats-label">Promedio Inscripciones</p>
            <small class="text-muted">Por usuaria</small>
        </div>
    </div>
</div>

<!-- Reporte de Inscripciones -->
<div class="admin-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-clipboard-list me-2"></i>
            Reporte de Inscripciones ({{ $inscripcionesReport->count() }})
        </h5>
    </div>
    <div class="card-body">
        @if($inscripcionesReport->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Usuaria</th>
                            <th>Taller</th>
                            <th>Categoría</th>
                            <th>Estado</th>
                            <th>Calificación</th>
                            <th>Fecha Inscripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inscripcionesReport as $inscripcion)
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
                                    <small class="text-muted">{{ $inscripcion->taller->modalidad }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $inscripcion->taller->categoria }}</span>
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
            <div class="text-center py-4">
                <i class="fas fa-clipboard-list text-muted mb-3" style="font-size: 3rem;"></i>
                <h5 class="text-muted">No hay inscripciones en el período seleccionado</h5>
            </div>
        @endif
    </div>
</div>

<!-- Reporte de Talleres -->
<div class="admin-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-chalkboard-teacher me-2"></i>
            Reporte de Talleres ({{ $talleresReport->count() }})
        </h5>
    </div>
    <div class="card-body">
        @if($talleresReport->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Taller</th>
                            <th>Categoría</th>
                            <th>Modalidad</th>
                            <th>Fecha</th>
                            <th>Inscripciones</th>
                            <th>Promedio Calificación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($talleresReport as $taller)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ $taller->titulo }}</strong>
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
                                    <small class="text-muted">{{ $taller->fecha_hora->format('H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="text-center">
                                    <strong class="d-block">{{ $taller->inscripciones_count }}</strong>
                                    <small class="text-muted">inscritas</small>
                                </div>
                            </td>
                            <td>
                                @php
                                    $promedio = $taller->inscripciones()->whereNotNull('calificacion')->avg('calificacion');
                                @endphp
                                @if($promedio)
                                    <div class="d-flex align-items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $promedio ? 'text-warning' : 'text-muted' }}" style="font-size: 0.8rem;"></i>
                                        @endfor
                                        <span class="ms-2 small">({{ number_format($promedio, 1) }}/5)</span>
                                    </div>
                                @else
                                    <span class="text-muted small">Sin calificaciones</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-chalkboard-teacher text-muted mb-3" style="font-size: 3rem;"></i>
                <h5 class="text-muted">No hay talleres en el período seleccionado</h5>
            </div>
        @endif
    </div>
</div>

<!-- Reporte de Usuarias -->
<div class="admin-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-users me-2"></i>
            Reporte de Usuarias ({{ $usuariasReport->count() }})
        </h5>
    </div>
    <div class="card-body">
        @if($usuariasReport->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Usuaria</th>
                            <th>Contacto</th>
                            <th>Intereses</th>
                            <th>Inscripciones</th>
                            <th>Fecha Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuariasReport as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle me-2" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                    <div>
                                        <strong>{{ $user->nombre_completo }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $user->tipo_identificacion }}: {{ $user->numero_identificacion }}
                                        </small>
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
                                </div>
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </small>
                                <small class="text-muted">
                                    {{ $user->created_at->format('H:i') }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-users text-muted mb-3" style="font-size: 3rem;"></i>
                <h5 class="text-muted">No hay usuarias registradas en el período seleccionado</h5>
            </div>
        @endif
    </div>
</div>

<!-- Acciones de Exportación -->
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-download me-2"></i>
                    Exportar Reportes
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-outline-primary w-100" onclick="exportToPDF()">
                            <i class="fas fa-file-pdf me-2"></i>
                            Exportar a PDF
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-outline-success w-100" onclick="exportToExcel()">
                            <i class="fas fa-file-excel me-2"></i>
                            Exportar a Excel
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-outline-info w-100" onclick="printReport()">
                            <i class="fas fa-print me-2"></i>
                            Imprimir Reporte
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function exportToPDF() {
    alert('Función de exportación a PDF - Implementar con librería como jsPDF');
}

function exportToExcel() {
    alert('Función de exportación a Excel - Implementar con librería como SheetJS');
}

function printReport() {
    window.print();
}
</script>
@endpush
