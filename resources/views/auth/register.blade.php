@extends('layouts.app')

@section('title', 'Registrarse - Plataforma de Talleres')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus text-primary mb-3" style="font-size: 3rem;"></i>
                        <h2 class="fw-bold">Crear Cuenta</h2>
                        <p class="text-muted">Únete a nuestra comunidad de emprendedoras</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nombre_completo" class="form-label fw-semibold">
                                    <i class="fas fa-user me-2"></i>Nombre Completo *
                                </label>
                                <input type="text" 
                                       class="form-control @error('nombre_completo') is-invalid @enderror" 
                                       id="nombre_completo" 
                                       name="nombre_completo" 
                                       value="{{ old('nombre_completo') }}" 
                                       required>
                                @error('nombre_completo')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_identificacion" class="form-label fw-semibold">
                                    <i class="fas fa-id-card me-2"></i>Tipo de Identificación *
                                </label>
                                <select class="form-select @error('tipo_identificacion') is-invalid @enderror" 
                                        id="tipo_identificacion" 
                                        name="tipo_identificacion" 
                                        required>
                                    <option value="">Selecciona...</option>
                                    <option value="CC" {{ old('tipo_identificacion') == 'CC' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                                    <option value="CE" {{ old('tipo_identificacion') == 'CE' ? 'selected' : '' }}>Cédula de Extranjería</option>
                                    <option value="TI" {{ old('tipo_identificacion') == 'TI' ? 'selected' : '' }}>Tarjeta de Identidad</option>
                                    <option value="PP" {{ old('tipo_identificacion') == 'PP' ? 'selected' : '' }}>Pasaporte</option>
                                </select>
                                @error('tipo_identificacion')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="numero_identificacion" class="form-label fw-semibold">
                                    <i class="fas fa-hashtag me-2"></i>Número de Identificación *
                                </label>
                                <input type="text" 
                                       class="form-control @error('numero_identificacion') is-invalid @enderror" 
                                       id="numero_identificacion" 
                                       name="numero_identificacion" 
                                       value="{{ old('numero_identificacion') }}" 
                                       required>
                                @error('numero_identificacion')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-2"></i>Correo Electrónico *
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="celular" class="form-label fw-semibold">
                                    <i class="fas fa-phone me-2"></i>Número de Celular *
                                </label>
                                <input type="tel" 
                                       class="form-control @error('celular') is-invalid @enderror" 
                                       id="celular" 
                                       name="celular" 
                                       value="{{ old('celular') }}" 
                                       required>
                                @error('celular')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-heart me-2"></i>Áreas de Interés
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Marketing digital" id="marketing" {{ in_array('Marketing digital', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="marketing">
                                            Marketing Digital
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Finanzas" id="finanzas" {{ in_array('Finanzas', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="finanzas">
                                            Finanzas
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Desarrollo web" id="desarrollo" {{ in_array('Desarrollo web', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="desarrollo">
                                            Desarrollo Web
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Emprendimiento" id="emprendimiento" {{ in_array('Emprendimiento', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="emprendimiento">
                                            Emprendimiento
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Desarrollo Personal" id="personal" {{ in_array('Desarrollo Personal', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="personal">
                                            Desarrollo Personal
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="intereses[]" value="Otros" id="otros" {{ in_array('Otros', old('intereses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="otros">
                                            Otros
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('intereses')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2"></i>Contraseña *
                                </label>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required>
                                                                 <div class="form-text">
                                     Mínimo 3 caracteres
                                 </div>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2"></i>Confirmar Contraseña *
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0">
                            ¿Ya tienes una cuenta? 
                            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                                Inicia sesión aquí
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
