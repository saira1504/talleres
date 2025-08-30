@extends('layouts.app')

@section('title', 'Mi Perfil - Plataforma de Talleres')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Información del Perfil -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="fw-bold">{{ $user->nombre_completo }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    
                    <div class="text-start mt-4">
                        <div class="mb-2">
                            <strong><i class="fas fa-id-card me-2"></i>Identificación:</strong>
                            <br>
                            <span class="text-muted">{{ $user->tipo_identificacion }} {{ $user->numero_identificacion }}</span>
                        </div>
                        <div class="mb-2">
                            <strong><i class="fas fa-phone me-2"></i>Celular:</strong>
                            <br>
                            <span class="text-muted">{{ $user->celular }}</span>
                        </div>
                        <div class="mb-2">
                            <strong><i class="fas fa-heart me-2"></i>Intereses:</strong>
                            <br>
                            @if($user->intereses_array)
                                @foreach($user->intereses_array as $interes)
                                    <span class="badge bg-light text-dark me-1 mb-1">{{ $interes }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">No especificados</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenido Principal -->
        <div class="col-lg-8">
            <!-- Actualizar Perfil -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Actualizar Perfil</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre_completo" class="form-label fw-semibold">Nombre Completo</label>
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
                                <label for="celular" class="form-label fw-semibold">Celular</label>
                                <input type="tel" 
                                       class="form-control @error('celular') is-invalid @enderror" 
                                       id="celular" 
                                       name="celular" 
                                       value="{{ old('celular', $user->celular) }}" 
                                       required>
                                @error('celular')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Áreas de Interés</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Marketing digital" id="marketing" {{ in_array('Marketing digital', old('intereses', $user->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="marketing">Marketing Digital</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Finanzas" id="finanzas" {{ in_array('Finanzas', old('intereses', $user->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="finanzas">Finanzas</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Desarrollo web" id="desarrollo" {{ in_array('Desarrollo web', old('intereses', $user->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="desarrollo">Desarrollo Web</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Emprendimiento" id="emprendimiento" {{ in_array('Emprendimiento', old('intereses', $user->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="emprendimiento">Emprendimiento</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Desarrollo Personal" id="personal" {{ in_array('Desarrollo Personal', old('intereses', $user->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="personal">Desarrollo Personal</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Otros" id="otros" {{ in_array('Otros', old('intereses', $user->intereses_array ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="otros">Otros</label>
                                    </div>
                                </div>
                            </div>
                            @error('intereses')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Actualizar Perfil
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mis Inscripciones -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Mis Inscripciones</h5>
                </div>
                <div class="card-body">
                    @if($inscripciones->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Taller</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inscripciones as $inscripcion)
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
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">No tienes inscripciones aún</h5>
                            <p class="text-muted">Explora nuestros talleres y comienza tu aprendizaje</p>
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
