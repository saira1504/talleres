@extends('layouts.app')

@section('title', 'Página Principal - Plataforma de Talleres de Emprendimiento Femenino')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                                 <h1 class="display-4 fw-bold mb-4">
                     ¡Bienvenida a la plataforma!
                 </h1>
                 <p class="lead mb-4">
                     Explora nuestros talleres y continúa desarrollando tus habilidades emprendedoras.
                 </p>
                <div class="d-flex gap-3">
                                         <a href="{{ route('talleres.index') }}" class="btn btn-light btn-lg">
                         <i class="fas fa-search me-2"></i>Explorar Talleres
                     </a>
                     <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg">
                         <i class="fas fa-tachometer-alt me-2"></i>Mi Dashboard
                     </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-graduation-cap" style="font-size: 8rem; opacity: 0.8;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Estadísticas -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-chalkboard-teacher text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold">{{ $estadisticas['total_talleres'] }}</h3>
                        <p class="text-muted mb-0">Talleres Disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-laptop text-success mb-3" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold">{{ $estadisticas['talleres_virtuales'] }}</h3>
                        <p class="text-muted mb-0">Talleres Virtuales</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-users text-warning mb-3" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold">{{ $estadisticas['talleres_presenciales'] }}</h3>
                        <p class="text-muted mb-0">Talleres Presenciales</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-user-friends text-info mb-3" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold">{{ $estadisticas['total_usuarias'] }}</h3>
                        <p class="text-muted mb-0">Emprendedoras Registradas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Talleres Destacados -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">Talleres Destacados</h2>
            <p class="text-muted">Descubre nuestros talleres más populares y comienza tu camino hacia el éxito</p>
        </div>
        
        <div class="row">
            @foreach($talleresDestacados as $taller)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge-categoria">{{ $taller->categoria }}</span>
                            <span class="badge-modalidad">{{ $taller->modalidad }}</span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $taller->titulo }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($taller->descripcion, 120) }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $taller->fecha_hora->format('d/m/Y H:i') }}
                            </small>
                            <small class="text-muted">
                                <i class="fas fa-users me-1"></i>
                                {{ $taller->cupos_disponibles }} cupos
                            </small>
                        </div>
                        <a href="{{ route('talleres.show', $taller) }}" class="btn btn-primary w-100">
                            Ver Detalles
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('talleres.index') }}" class="btn btn-outline-primary btn-lg">
                Ver Todos los Talleres
            </a>
        </div>
    </div>
</section>

<!-- Categorías -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">Categorías de Talleres</h2>
            <p class="text-muted">Encuentra talleres en las áreas que más te interesan</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-chart-line text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title fw-bold">Marketing Digital</h5>
                        <p class="card-text text-muted">Aprende estrategias de marketing online para hacer crecer tu negocio</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-coins text-success mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title fw-bold">Finanzas</h5>
                        <p class="card-text text-muted">Domina la gestión financiera personal y empresarial</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-code text-warning mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title fw-bold">Programación</h5>
                        <p class="card-text text-muted">Desarrolla habilidades técnicas para el mundo digital</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-lightbulb text-info mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title fw-bold">Emprendimiento</h5>
                        <p class="card-text text-muted">Convierte tus ideas en negocios exitosos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-star text-danger mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title fw-bold">Desarrollo Personal</h5>
                        <p class="card-text text-muted">Fortalece tu liderazgo y confianza personal</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-plus text-secondary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title fw-bold">Otros</h5>
                        <p class="card-text text-muted">Explora talleres en otras áreas de interés</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
                 <h2 class="fw-bold mb-3">¡Continúa tu aprendizaje!</h2>
         <p class="lead mb-4">Explora nuevos talleres y desarrolla tus habilidades</p>
         <a href="{{ route('talleres.index') }}" class="btn btn-light btn-lg me-3">
             <i class="fas fa-search me-2"></i>Explorar Talleres
         </a>
         <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg">
             <i class="fas fa-tachometer-alt me-2"></i>Mi Dashboard
         </a>
    </div>
</section>
@endsection
