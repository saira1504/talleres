@extends('layouts.app')

@section('title', 'Bienvenida - Plataforma de Talleres de Emprendimiento Femenino')

@section('content')
<!-- Hero Section with Modern Design -->
<section class="hero-section-modern">
    <div class="container-fluid">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="badge-project mb-3">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Plataforma de Emprendimiento Femenino
                    </div>
                    <h1 class="hero-title mb-4">
                        Bienvenidas a la Estrategia de <span class="highlight">Empoderamiento Femenino</span>
                    </h1>
                    <p class="hero-description mb-5">
                        Únete a nuestra comunidad de mujeres emprendedoras y desarrolla las habilidades que necesitas para hacer crecer tu negocio. 
                        Nuestra plataforma te ofrece talleres especializados en marketing digital, finanzas, programación y más.
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-user-plus me-2"></i>Registrarse Ahora
                        </a>
                        <a href="{{ route('talleres.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-search me-2"></i>Explorar Talleres
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-stats">
                    <div class="stats-card">
                        <h3 class="stats-title">Impacto en Números</h3>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['total_talleres'] }}+</div>
                                <div class="stat-label">Talleres Disponibles</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['total_usuarias'] }}+</div>
                                <div class="stat-label">Emprendedoras Registradas</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['talleres_virtuales'] }}+</div>
                                <div class="stat-label">Talleres Virtuales</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['talleres_presenciales'] }}+</div>
                                <div class="stat-label">Talleres Presenciales</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">¿Por qué elegir nuestra plataforma?</h2>
            <p class="section-subtitle">Descubre las ventajas de unirte a nuestra comunidad</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Comunidad Inclusiva</h4>
                    <p>Conecta con otras mujeres emprendedoras, comparte experiencias y construye una red de apoyo profesional.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h4>Modalidad Flexible</h4>
                    <p>Talleres virtuales y presenciales que se adaptan a tu horario y estilo de aprendizaje.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4>Certificación</h4>
                    <p>Recibe certificados de participación y desarrolla un portafolio de habilidades profesionales.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Contenido Actualizado</h4>
                    <p>Talleres diseñados con las últimas tendencias del mercado y herramientas digitales.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Enfoque Personalizado</h4>
                    <p>Talleres especializados en las áreas que más te interesan y que impulsan tu crecimiento.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h4>Impulso Empresarial</h4>
                    <p>Desarrolla las habilidades necesarias para hacer crecer tu negocio y alcanzar el éxito.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Talleres Destacados -->
<section class="featured-workshops py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Talleres Destacados</h2>
            <p class="section-subtitle">Descubre nuestros talleres más populares y comienza tu camino hacia el éxito</p>
        </div>
        
        <div class="row">
            @foreach($talleresDestacados as $taller)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="workshop-card">
                    <div class="workshop-header">
                        <div class="workshop-badges">
                            <span class="badge-categoria">{{ $taller->categoria }}</span>
                            <span class="badge-modalidad">{{ $taller->modalidad }}</span>
                        </div>
                    </div>
                    <div class="workshop-body">
                        <h5 class="workshop-title">{{ $taller->titulo }}</h5>
                        <p class="workshop-description">{{ Str::limit($taller->descripcion, 120) }}</p>
                        <div class="workshop-meta">
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $taller->fecha_hora->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span>{{ $taller->cupos_disponibles }} cupos</span>
                            </div>
                        </div>
                    </div>
                    <div class="workshop-footer">
                        <a href="{{ route('talleres.show', $taller) }}" class="btn btn-primary w-100">
                            <i class="fas fa-eye me-2"></i>Ver Detalles
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('talleres.index') }}" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-list me-2"></i>Ver Todos los Talleres
            </a>
        </div>
    </div>
</section>

<!-- Categorías -->
<section class="categories-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Categorías de Talleres</h2>
            <p class="section-subtitle">Encuentra talleres en las áreas que más te interesan</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Marketing Digital</h4>
                    <p>Aprende estrategias de marketing online para hacer crecer tu negocio</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h4>Finanzas</h4>
                    <p>Domina la gestión financiera personal y empresarial</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h4>Programación</h4>
                    <p>Desarrolla habilidades técnicas para el mundo digital</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Emprendimiento</h4>
                    <p>Convierte tus ideas en negocios exitosos</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Desarrollo Personal</h4>
                    <p>Fortalece tu liderazgo y confianza personal</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h4>Otros</h4>
                    <p>Explora talleres en otras áreas de interés</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section py-5">
    <div class="container text-center">
        <div class="cta-content">
            <h2 class="cta-title">¿Lista para transformar tu futuro?</h2>
            <p class="cta-description">Únete a nuestra comunidad y comienza tu camino hacia el éxito empresarial</p>
            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-user-plus me-2"></i>Registrarse Ahora
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                </a>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    /* Hero Section Modern */
    .hero-section-modern {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .hero-section-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        padding: 2rem 0;
    }

    .badge-project {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 500;
        backdrop-filter: blur(10px);
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .highlight {
        color: var(--accent-color);
    }

    .hero-description {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.9;
        max-width: 600px;
    }

    .hero-buttons {
        margin-top: 2rem;
    }

    .hero-stats {
        position: relative;
        z-index: 2;
        padding: 2rem 0;
    }

    .stats-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .stats-title {
        color: white;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--accent-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
    }

    /* Features Section */
    .features-section {
        background: white;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }

    .section-subtitle {
        font-size: 1.1rem;
        color: #6B7280;
        max-width: 600px;
        margin: 0 auto;
    }

    .feature-card {
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 2rem;
    }

    .feature-card h4 {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }

    .feature-card p {
        color: #6B7280;
        line-height: 1.6;
    }

    /* Featured Workshops */
    .featured-workshops {
        background: #F8FAFC;
    }

    .workshop-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        height: 100%;
    }

    .workshop-card:hover {
        transform: translateY(-5px);
    }

    .workshop-header {
        padding: 1.5rem 1.5rem 0;
    }

    .workshop-badges {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .workshop-body {
        padding: 1rem 1.5rem;
    }

    .workshop-title {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .workshop-description {
        color: #6B7280;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 1rem;
    }

    .workshop-meta {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #6B7280;
    }

    .workshop-footer {
        padding: 0 1.5rem 1.5rem;
    }

    /* Categories */
    .categories-section {
        background: white;
    }

    .category-card {
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        height: 100%;
    }

    .category-card:hover {
        transform: translateY(-5px);
    }

    .category-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--accent-color), var(--success-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 1.8rem;
    }

    .category-card h4 {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }

    .category-card p {
        color: #6B7280;
        line-height: 1.6;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        position: relative;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain2" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain2)"/></svg>');
        opacity: 0.3;
    }

    .cta-content {
        position: relative;
        z-index: 2;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .cta-description {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 2rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-buttons {
        margin-top: 2rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .cta-title {
            font-size: 2rem;
        }
    }
</style>
@endpush
@endsection
