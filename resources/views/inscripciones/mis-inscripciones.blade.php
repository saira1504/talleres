@extends('layouts.app')

@section('title', 'Mis Inscripciones - Plataforma de Talleres')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">Mis Inscripciones</h1>
            <p class="text-muted">Gestiona tus talleres inscritos y revisa tu progreso</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('inscripciones.mis-inscripciones') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="estado" class="form-label fw-semibold">Estado</label>
                    <select class="form-select" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="Inscrita" {{ request('estado') == 'Inscrita' ? 'selected' : '' }}>Inscrita</option>
                        <option value="Finalizado" {{ request('estado') == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                        <option value="Cancelada" {{ request('estado') == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                </div>
                
                <div class="col-md-3">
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
                
                <div class="col-md-3">
                    <label for="fecha_inicio" class="form-label fw-semibold">Desde</label>
                    <input type="date" 
                           class="form-control" 
                           id="fecha_inicio" 
                           name="fecha_inicio" 
                           value="{{ request('fecha_inicio') }}">
                </div>
                
                <div class="col-md-3">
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
                    <a href="{{ route('inscripciones.mis-inscripciones') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Inscripciones -->
    <div class="row">
        @if($inscripciones->count() > 0)
            @foreach($inscripciones as $inscripcion)
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h5 class="card-title fw-bold mb-1">{{ $inscripcion->taller->titulo }}</h5>
                                <div class="d-flex gap-2 mb-2">
                                    <span class="badge-categoria">{{ $inscripcion->taller->categoria }}</span>
                                    <span class="badge-modalidad">{{ $inscripcion->taller->modalidad }}</span>
                                </div>
                            </div>
                            <div class="text-end">
                                @if($inscripcion->estado == 'Inscrita')
                                    <span class="badge bg-success">Inscrita</span>
                                @elseif($inscripcion->estado == 'Finalizado')
                                    <span class="badge bg-primary">Finalizado</span>
                                @else
                                    <span class="badge bg-secondary">Cancelada</span>
                                @endif
                            </div>
                        </div>

                        <p class="card-text text-muted mb-3">
                            {{ Str::limit($inscripcion->taller->descripcion, 150) }}
                        </p>

                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $inscripcion->taller->fecha_hora->format('d/m/Y') }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $inscripcion->taller->fecha_hora->format('H:i') }}
                                </small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $inscripcion->taller->modalidad == 'Virtual' ? 'Online' : $inscripcion->taller->lugar }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $inscripcion->taller->cupos_disponibles }} cupos disponibles
                                </small>
                            </div>
                        </div>

                        @if($inscripcion->estado == 'Finalizado')
                            <div class="mb-3">
                                @if($inscripcion->calificacion)
                                    <div class="d-flex align-items-center mb-2">
                                        <strong class="me-2">Tu calificación:</strong>
                                        <div>
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $inscripcion->calificacion ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <span class="ms-2 text-muted">({{ $inscripcion->calificacion }}/5)</span>
                                        </div>
                                    </div>
                                    @if($inscripcion->comentarios)
                                        <div class="mb-2">
                                            <strong>Tu comentario:</strong>
                                            <p class="text-muted mb-0 small">{{ $inscripcion->comentarios }}</p>
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info small mb-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Puedes calificar este taller para ayudar a otras participantes
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            <a href="{{ route('talleres.show', $inscripcion->taller) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>Ver Detalles
                            </a>
                            
                            @if($inscripcion->estado == 'Inscrita' && $inscripcion->taller->fecha_hora > now())
                                <form method="POST" action="{{ route('talleres.cancelar-inscripcion', $inscripcion->taller) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro de cancelar tu inscripción?')">
                                        <i class="fas fa-times me-1"></i>Cancelar
                                    </button>
                                </form>
                            @endif
                            
                            @if($inscripcion->estado == 'Finalizado' && !$inscripcion->calificacion)
                                <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#calificarModal{{ $inscripcion->id }}">
                                    <i class="fas fa-star me-1"></i>Calificar
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal para Calificar -->
            @if($inscripcion->estado == 'Finalizado' && !$inscripcion->calificacion)
            <div class="modal fade" id="calificarModal{{ $inscripcion->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Calificar Taller: {{ $inscripcion->taller->titulo }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="{{ route('inscripciones.calificar', $inscripcion) }}">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Calificación</label>
                                    <div class="d-flex gap-2">
                                        @for($i = 1; $i <= 5; $i++)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="calificacion" value="{{ $i }}" id="star{{ $inscripcion->id }}_{{ $i }}" required>
                                            <label class="form-check-label" for="star{{ $inscripcion->id }}_{{ $i }}">
                                                <i class="fas fa-star text-warning"></i>
                                            </label>
                                        </div>
                                        @endfor
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="comentarios{{ $inscripcion->id }}" class="form-label fw-semibold">Comentarios (opcional)</label>
                                    <textarea class="form-control" id="comentarios{{ $inscripcion->id }}" name="comentarios" rows="3" placeholder="Comparte tu experiencia..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Enviar Calificación</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mb-3">No tienes inscripciones</h4>
                    <p class="text-muted mb-4">Explora nuestros talleres disponibles y comienza tu aprendizaje</p>
                    <a href="{{ route('talleres.index') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Explorar Talleres
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Paginación -->
    @if($inscripciones->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $inscripciones->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
