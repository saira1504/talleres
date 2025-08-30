@extends('layouts.app')

@section('title', $taller->titulo . ' - Plataforma de Talleres')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Información del Taller -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="fw-bold mb-2">{{ $taller->titulo }}</h1>
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge-categoria">{{ $taller->categoria }}</span>
                                <span class="badge-modalidad">{{ $taller->modalidad }}</span>
                            </div>
                        </div>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('admin.talleres.edit', $taller) }}">
                                            <i class="fas fa-edit me-2"></i>Editar
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.talleres.destroy', $taller) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('¿Estás seguro de eliminar este taller?')">
                                                    <i class="fas fa-trash me-2"></i>Eliminar
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                        @endauth
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar text-primary me-2"></i>
                                <strong>Fecha y Hora:</strong>
                            </div>
                            <p class="text-muted">{{ $taller->fecha_hora->format('l, d \d\e F \d\e Y \a \l\a\s H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-users text-primary me-2"></i>
                                <strong>Cupos:</strong>
                            </div>
                            <p class="text-muted">{{ $taller->cupos_disponibles }} disponibles de {{ $taller->cupos_totales }}</p>
                        </div>
                    </div>

                    @if($taller->modalidad == 'Presencial' && $taller->lugar)
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <strong>Lugar:</strong>
                        </div>
                        <p class="text-muted">{{ $taller->lugar }}</p>
                    </div>
                    @endif

                    @if($taller->modalidad == 'Virtual' && $taller->link_meet)
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-video text-primary me-2"></i>
                            <strong>Enlace de Meet:</strong>
                        </div>
                        <a href="{{ $taller->link_meet }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt me-2"></i>Unirse a la reunión
                        </a>
                    </div>
                    @endif

                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Descripción</h5>
                        <p class="text-muted">{{ $taller->descripcion }}</p>
                    </div>

                    @if($taller->material_apoyo_array && count($taller->material_apoyo_array) > 0)
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Material de Apoyo</h5>
                        <ul class="list-unstyled">
                            @foreach($taller->material_apoyo_array as $material)
                            <li class="mb-2">
                                <i class="fas fa-file-alt text-primary me-2"></i>
                                {{ $material }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Estado de Inscripción -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    @auth
                        @if($inscripcion)
                            @if($inscripcion->estado == 'Inscrita')
                                <div class="mb-3">
                                    <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                                    <h5 class="text-success">¡Ya estás inscrita!</h5>
                                    <p class="text-muted">Te esperamos en el taller</p>
                                </div>
                                
                                @if($taller->fecha_hora > now())
                                    <form method="POST" action="{{ route('talleres.cancelar-inscripcion', $taller) }}" class="d-grid">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Estás seguro de cancelar tu inscripción?')">
                                            <i class="fas fa-times me-2"></i>Cancelar Inscripción
                                        </button>
                                    </form>
                                @endif
                            @elseif($inscripcion->estado == 'Finalizado')
                                <div class="mb-3">
                                    <i class="fas fa-graduation-cap text-primary mb-3" style="font-size: 3rem;"></i>
                                    <h5 class="text-primary">Taller Completado</h5>
                                    <p class="text-muted">¡Felicitaciones por completar el taller!</p>
                                </div>
                                
                                @if($inscripcion->calificacion)
                                    <div class="mb-3">
                                        <strong>Tu calificación:</strong>
                                        <div class="mt-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $inscripcion->calificacion ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                @else
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#calificarModal">
                                        <i class="fas fa-star me-2"></i>Calificar Taller
                                    </button>
                                @endif
                            @else
                                <div class="mb-3">
                                    <i class="fas fa-times-circle text-secondary mb-3" style="font-size: 3rem;"></i>
                                    <h5 class="text-secondary">Inscripción Cancelada</h5>
                                    <p class="text-muted">Esta inscripción fue cancelada</p>
                                </div>
                            @endif
                        @else
                            @if($taller->tieneCuposDisponibles())
                                <div class="mb-3">
                                    <i class="fas fa-user-plus text-primary mb-3" style="font-size: 3rem;"></i>
                                    <h5>¿Te interesa este taller?</h5>
                                    <p class="text-muted">Inscríbete y asegura tu cupo</p>
                                </div>
                                
                                <form method="POST" action="{{ route('talleres.inscribir', $taller) }}" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i>Inscribirse
                                    </button>
                                </form>
                            @else
                                <div class="mb-3">
                                    <i class="fas fa-exclamation-triangle text-warning mb-3" style="font-size: 3rem;"></i>
                                    <h5 class="text-warning">Cupos Agotados</h5>
                                    <p class="text-muted">Este taller ya no tiene cupos disponibles</p>
                                </div>
                            @endif
                        @endif
                    @else
                        <div class="mb-3">
                            <i class="fas fa-lock text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5>Inicia sesión para inscribirte</h5>
                            <p class="text-muted">Necesitas una cuenta para participar</p>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus me-2"></i>Registrarse
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Información Adicional -->
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Información del Taller</h6>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">
                            <i class="fas fa-users me-2"></i>
                            {{ $inscripcionesCount }} participantes inscritos
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">
                            <i class="fas fa-clock me-2"></i>
                            {{ $taller->fecha_hora->diffForHumans() }}
                        </small>
                    </div>
                    
                    @if($taller->fecha_hora > now())
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-2"></i>
                            Este taller aún no ha comenzado
                        </div>
                    @else
                        <div class="alert alert-success small">
                            <i class="fas fa-check-circle me-2"></i>
                            Este taller ya finalizó
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Calificar -->
@auth
    @if($inscripcion && $inscripcion->estado == 'Finalizado' && !$inscripcion->calificacion)
    <div class="modal fade" id="calificarModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Calificar Taller</h5>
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
                                    <input class="form-check-input" type="radio" name="calificacion" value="{{ $i }}" id="star{{ $i }}" required>
                                    <label class="form-check-label" for="star{{ $i }}">
                                        <i class="fas fa-star text-warning"></i>
                                    </label>
                                </div>
                                @endfor
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="comentarios" class="form-label fw-semibold">Comentarios (opcional)</label>
                            <textarea class="form-control" id="comentarios" name="comentarios" rows="3" placeholder="Comparte tu experiencia..."></textarea>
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
@endauth
@endsection
