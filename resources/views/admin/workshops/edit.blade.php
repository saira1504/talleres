@extends('layouts.admin')

@section('title', 'Editar Taller - Panel de Administración')
@section('page-title', 'Editar Taller')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-edit me-2"></i>
            Editar Taller: {{ $taller->titulo }}
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.workshops.update', $taller) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="titulo" class="form-label fw-semibold">
                            <i class="fas fa-heading me-2"></i>Título del Taller *
                        </label>
                        <input type="text" 
                               class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" 
                               name="titulo" 
                               value="{{ old('titulo', $taller->titulo) }}" 
                               required>
                        @error('titulo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-semibold">
                            <i class="fas fa-align-left me-2"></i>Descripción *
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" 
                                  name="descripcion" 
                                  rows="6" 
                                  required>{{ old('descripcion', $taller->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="categoria" class="form-label fw-semibold">
                                    <i class="fas fa-tags me-2"></i>Categoría *
                                </label>
                                <select class="form-select @error('categoria') is-invalid @enderror" 
                                        id="categoria" 
                                        name="categoria" 
                                        required>
                                    <option value="">Seleccionar categoría</option>
                                    <option value="Emprendimiento" {{ old('categoria', $taller->categoria) == 'Emprendimiento' ? 'selected' : '' }}>Emprendimiento</option>
                                    <option value="Tecnología" {{ old('categoria', $taller->categoria) == 'Tecnología' ? 'selected' : '' }}>Tecnología</option>
                                    <option value="Artes y Manualidades" {{ old('categoria', $taller->categoria) == 'Artes y Manualidades' ? 'selected' : '' }}>Artes y Manualidades</option>
                                    <option value="Salud y Bienestar" {{ old('categoria', $taller->categoria) == 'Salud y Bienestar' ? 'selected' : '' }}>Salud y Bienestar</option>
                                    <option value="Educación" {{ old('categoria', $taller->categoria) == 'Educación' ? 'selected' : '' }}>Educación</option>
                                    <option value="Finanzas Personales" {{ old('categoria', $taller->categoria) == 'Finanzas Personales' ? 'selected' : '' }}>Finanzas Personales</option>
                                    <option value="Cocina" {{ old('categoria', $taller->categoria) == 'Cocina' ? 'selected' : '' }}>Cocina</option>
                                    <option value="Otros" {{ old('categoria', $taller->categoria) == 'Otros' ? 'selected' : '' }}>Otros</option>
                                </select>
                                @error('categoria')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="modalidad" class="form-label fw-semibold">
                                    <i class="fas fa-video me-2"></i>Modalidad *
                                </label>
                                <select class="form-select @error('modalidad') is-invalid @enderror" 
                                        id="modalidad" 
                                        name="modalidad" 
                                        required>
                                    <option value="">Seleccionar modalidad</option>
                                    <option value="Virtual" {{ old('modalidad', $taller->modalidad) == 'Virtual' ? 'selected' : '' }}>Virtual</option>
                                    <option value="Presencial" {{ old('modalidad', $taller->modalidad) == 'Presencial' ? 'selected' : '' }}>Presencial</option>
                                </select>
                                @error('modalidad')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_hora" class="form-label fw-semibold">
                                    <i class="fas fa-calendar me-2"></i>Fecha y Hora *
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('fecha_hora') is-invalid @enderror" 
                                       id="fecha_hora" 
                                       name="fecha_hora" 
                                       value="{{ old('fecha_hora', $taller->fecha_hora->format('Y-m-d\TH:i')) }}" 
                                       required>
                                @error('fecha_hora')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="cupos_disponibles" class="form-label fw-semibold">
                                    <i class="fas fa-users me-2"></i>Cupos Disponibles *
                                </label>
                                <input type="number" 
                                       class="form-control @error('cupos_disponibles') is-invalid @enderror" 
                                       id="cupos_disponibles" 
                                       name="cupos_disponibles" 
                                       value="{{ old('cupos_disponibles', $taller->cupos_disponibles) }}" 
                                       min="1" 
                                       required>
                                @error('cupos_disponibles')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="instructor" class="form-label fw-semibold">
                                    <i class="fas fa-user-tie me-2"></i>Instructor
                                </label>
                                <input type="text" 
                                       class="form-control @error('instructor') is-invalid @enderror" 
                                       id="instructor" 
                                       name="instructor" 
                                       value="{{ old('instructor', $taller->instructor) }}">
                                @error('instructor')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="duracion" class="form-label fw-semibold">
                                    <i class="fas fa-clock me-2"></i>Duración
                                </label>
                                <input type="text" 
                                       class="form-control @error('duracion') is-invalid @enderror" 
                                       id="duracion" 
                                       name="duracion" 
                                       value="{{ old('duracion', $taller->duracion) }}" 
                                       placeholder="Ej: 2 horas">
                                @error('duracion')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lugar" class="form-label fw-semibold">
                            <i class="fas fa-map-marker-alt me-2"></i>Lugar
                        </label>
                        <input type="text" 
                               class="form-control @error('lugar') is-invalid @enderror" 
                               id="lugar" 
                               name="lugar" 
                               value="{{ old('lugar', $taller->lugar) }}" 
                               placeholder="Dirección o enlace virtual">
                        @error('lugar')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="material_apoyo" class="form-label fw-semibold">
                            <i class="fas fa-file-alt me-2"></i>Material de Apoyo
                        </label>
                        <textarea class="form-control @error('material_apoyo') is-invalid @enderror" 
                                  id="material_apoyo" 
                                  name="material_apoyo" 
                                  rows="3" 
                                  placeholder="Descripción del material que se proporcionará">{{ old('material_apoyo', $taller->material_apoyo) }}</textarea>
                        @error('material_apoyo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title fw-semibold">
                                <i class="fas fa-info-circle me-2"></i>Información del Taller
                            </h6>
                            <p class="card-text small text-muted">
                                Modifica los campos que necesites y guarda los cambios.
                            </p>
                            
                            <div class="alert alert-warning small">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Nota:</strong> Si el taller ya tiene inscripciones, ten cuidado al cambiar la fecha o cupos.
                            </div>

                            <div class="mt-3">
                                <h6 class="fw-semibold">Estadísticas del Taller:</h6>
                                <ul class="list-unstyled small">
                                    <li><i class="fas fa-users me-2"></i>Inscripciones: {{ $taller->inscripciones_count ?? 0 }}</li>
                                    <li><i class="fas fa-calendar-check me-2"></i>Creado: {{ $taller->created_at->format('d/m/Y') }}</li>
                                    <li><i class="fas fa-clock me-2"></i>Estado: 
                                        @if($taller->fecha_hora > now())
                                            <span class="badge bg-success">Futuro</span>
                                        @else
                                            <span class="badge bg-secondary">Pasado</span>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.workshops.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-admin">
                    <i class="fas fa-save me-2"></i>Actualizar Taller
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
