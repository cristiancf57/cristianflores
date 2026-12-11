<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>{{ $servicio->titulo }} | Servicios</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($servicio->descripcion), 155) }}">

    <!-- Favicons -->
    <link href="{{ asset('favicon.ico') }}" rel="icon" sizes="any">
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon" type="image/png">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <link href="{{ asset('site.webmanifest') }}" rel="manifest">
    <meta name="theme-color" content="#0b1220">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="service-page">

    <!-- ======= Service Hero ======= -->
    <header class="service-hero">
        <div class="container">
            <a href="{{ route('usuarios.index') }}#services" class="service-back">
                <i class="bi bi-arrow-left"></i> Volver al portafolio
            </a>

            <div class="service-hero-content">
                <div class="service-icon">
                    <i class="{{ $servicio->icono ?: 'bi bi-briefcase' }}"></i>
                </div>

                <div>
                    <span class="service-eyebrow">Servicio profesional</span>
                    <h1>{{ $servicio->titulo }}</h1>

                    @if($servicio->descripcion)
                        <p>{{ $servicio->descripcion }}</p>
                    @endif

                    <div class="service-meta">
                        @if($servicio->url)
                            <a class="btn-service-primary" href="{{ $servicio->url }}" target="_blank" rel="noopener">
                                <i class="bi bi-box-arrow-up-right"></i> Ver enlace principal
                            </a>
                        @endif

                        @if($servicio->usuario && $servicio->usuario->telefono)
                            @php
                                $telefono = preg_replace('/\D/', '', $servicio->usuario->telefono);
                                $whatsapp = str_starts_with($telefono, '591') ? $telefono : '591'.$telefono;
                            @endphp
                            <a class="btn-service-secondary"
                               href="https://wa.me/{{ $whatsapp }}"
                               target="_blank"
                               rel="noopener">
                                <i class="bi bi-whatsapp"></i> Solicitar información
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header><!-- End Service Hero -->

    <main class="service-main">
        <div class="container">

            @if($servicio->imagen_url)
                <div class="service-cover-card">
                    <a href="{{ $servicio->imagen_url }}"
                       class="glightbox service-cover-link"
                       data-gallery="servicio-{{ $servicio->id }}">
                        <img src="{{ $servicio->imagen_url }}" alt="{{ $servicio->titulo }}">
                        <span class="service-preview-badge">
                            <i class="bi bi-zoom-in"></i> Ver vista previa
                        </span>
                    </a>
                </div>
            @endif

            <div class="section-title">
                <h2>Enlaces y proyectos</h2>
                <p>Ejemplos y recursos de {{ $servicio->titulo }}</p>
            </div>

            @if($servicio->enlaces->count() > 0)
                <div class="row g-4">
                    @foreach($servicio->enlaces as $enlace)
                        <div class="col-lg-4 col-md-6">
                            <article class="service-link-card">
                                @if($enlace->imagen_url)
                                    <a href="{{ $enlace->imagen_url }}"
                                       class="glightbox service-link-preview"
                                       data-gallery="servicio-{{ $servicio->id }}">
                                        <img src="{{ $enlace->imagen_url }}" alt="{{ $enlace->titulo }}" loading="lazy">
                                        <span class="service-preview-badge">
                                            <i class="bi bi-zoom-in"></i> Vista previa
                                        </span>
                                    </a>
                                @else
                                    <div class="service-link-placeholder">
                                        <i class="{{ $servicio->icono ?: 'bi bi-briefcase' }}"></i>
                                    </div>
                                @endif

                                <div class="service-link-content">
                                    <h3>{{ $enlace->titulo }}</h3>

                                    @if($enlace->descripcion)
                                        <p>{{ $enlace->descripcion }}</p>
                                    @endif

                                    <a href="{{ $enlace->url }}" target="_blank" rel="noopener" class="service-link-action">
                                        Visitar enlace <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="service-empty">
                    <i class="bi bi-collection"></i>
                    <h3>Enlaces en preparación</h3>
                    <p>Pronto se publicarán aquí los enlaces y ejemplos de este servicio.</p>
                </div>
            @endif

            <div class="service-footer-actions">
                <a href="{{ route('usuarios.index') }}#contact" class="btn-service-secondary">
                    <i class="bi bi-envelope"></i> Contactarme
                </a>
                <a href="{{ route('usuarios.index') }}#services" class="btn-service-primary">
                    <i class="bi bi-grid"></i> Ver todos los servicios
                </a>
            </div>

        </div>
    </main>

    <footer class="service-footer">
        <div class="container">
            &copy; {{ date('Y') }} {{ $servicio->usuario->nombre ?? 'Cristian Flores' }}.
            Todos los derechos reservados.
        </div>
    </footer>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script>
        if (typeof GLightbox !== 'undefined') {
            GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                openEffect: 'zoom',
                closeEffect: 'fade'
            });
        }
    </script>
</body>

</html>
