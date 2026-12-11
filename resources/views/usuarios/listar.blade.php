<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>{{ trim(($usuario->nombre ?? 'Cristian').' '.($usuario->apellido ?? 'Flores')) }} | Portafolio profesional</title>
  <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($usuario->presentacion ?: $usuario->descripcion ?: 'Portafolio profesional de desarrollo web, redes y servidores.'), 155) }}">
  <meta name="keywords" content="desarrollo web, Laravel, PHP, redes, servidores, soporte técnico, Cristian Flores">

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
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="container">

      <h1><a href="{{ route('usuarios.index') }}">Cristian Flores</a></h1>
      <h2>Soy <span> Desarrollador Web</span> y Diseñador Gráfico</h2>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link active" href="#header">Inicio</a></li>
          <li><a class="nav-link" href="#about">Información</a></li>
          <li><a class="nav-link" href="#services">Servicios</a></li>
          <li><a class="nav-link" href="#resume">Proyectos</a></li>
          <li><a class="nav-link" href="#contact">Contacto</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

      <div class="social-links">
        <a href="https://x.com/humbertflores57" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="https://www.facebook.com/Cristian.Flores57/?locale=es_LA" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/cristianflores7772/" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://www.linkedin.com/in/cristian-flores-b6068b317/" class="linkedin"><i class="bi bi-linkedin"></i></a>
      </div>

    </div>
  </header><!-- End Header -->

  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    @if(isset($usuario))
    <!-- ======= About Me ======= -->
    <div class="about-me container">

      <div class="section-title">
        <h2>Informacion</h2>
        <p>Información personal</p>
      </div>

      <div class="row">
        <div class="col-lg-4" data-aos="fade-right">
          <img src="{{ asset('assets/img/' . ($usuario->perfil ?? 'mee1.jpg')) }}" class="img-fluid" alt="{{ $usuario->nombre }}">
        </div>
        <div class="col-lg-8 pt-4 pt-lg-0 content" data-aos="fade-left">
          <h3>
            @forelse ($usuario->titulos->where('estado','actual') as $titulo)
                {{ $titulo->titulo }}
                @if (!$loop->last), @endif
            @empty
                Desarrollador Web y Diseñador Gráfico
            @endforelse
          </h3>
          <p class="fst-italic">
            {{ $usuario->presentacion }}
          </p>
          <div class="row">
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Celular:</strong> <span>{{ $usuario->telefono }} - {{ $usuario->telefono2 }}</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Dirección:</strong> <span>{{ $usuario->direccion }}</span></li>
              </ul>
            </div>
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Profesión:</strong> 
                    <span>
                        @forelse ($usuario->titulos->where('estado','actual') as $titulo)
                            {{ $titulo->titulo }}
                            @if (!$loop->last), @endif
                        @empty
                            Estudiante
                        @endforelse
                    </span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>{{ $usuario->email }}</span></li>
              </ul>
            </div>
          </div>
          <p>
            {{ $usuario->descripcion }}
          </p>
        </div>
      </div>

    </div><!-- End About Me -->
    @endif

    <!-- ======= Counts ======= -->
    <div class="counts container">

      <div class="row">

        <div class="col-lg-3 col-md-6">
          <div class="count-box">
            <i class="bi bi-emoji-smile"></i>
            <span data-purecounter-start="0" data-purecounter-end="120" data-purecounter-duration="1" class="purecounter"></span>
            <p>Clientes</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mt-5 mt-md-0">
          <div class="count-box">
            <i class="bi bi-journal-richtext"></i>
            <span data-purecounter-start="0" data-purecounter-end="{{ isset($usuario) ? $usuario->proyectos->count() : 0 }}" data-purecounter-duration="1" class="purecounter"></span>
            <p>Proyectos</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
          <div class="count-box">
            <i class="bi bi-headset"></i>
            <span data-purecounter-start="0" data-purecounter-end="257" data-purecounter-duration="1" class="purecounter"></span>
            <p>contactos</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
          <div class="count-box">
            <i class="bi bi-award"></i>
            <span data-purecounter-start="0" data-purecounter-end="{{ isset($usuario) ? $usuario->certificados->count() : 0 }}" data-purecounter-duration="1" class="purecounter"></span>
            <p>Certificaciones</p>
          </div>
        </div>

      </div>

    </div><!-- End Counts -->

    <!-- ======= Skills  ======= -->
    <div class="skills container">
        @if(isset($usuario))
            <div class="section-title">
                <h2>HABILIDADES</h2>
            </div>

            <div class="row skills-content">
                @php
                    // Dividir las habilidades en 2 columnas
                    $mitad = ceil($usuario->habilidades->count() / 2);
                    $primeraColumna = $usuario->habilidades->slice(0, $mitad);
                    $segundaColumna = $usuario->habilidades->slice($mitad);
                @endphp

                @if($usuario->habilidades->count() > 0)
                    {{-- Columna 1 --}}
                    <div class="col-lg-6">
                        @foreach($primeraColumna as $habilidad)
                            <div class="progress">
                                <span class="skill">
                                    {{ strtoupper($habilidad->lenguaje) }}
                                    <i class="val">{{ $habilidad->porcentaje }}%</i>
                                </span>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar" 
                                        role="progressbar" 
                                        style="width: {{ $habilidad->porcentaje }}%;"
                                        aria-valuenow="{{ $habilidad->porcentaje }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Columna 2 --}}
                    <div class="col-lg-6">
                        @foreach($segundaColumna as $habilidad)
                            <div class="progress">
                                <span class="skill">
                                    {{ strtoupper($habilidad->lenguaje) }}
                                    <i class="val">{{ $habilidad->porcentaje }}%</i>
                                </span>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar" 
                                        role="progressbar" 
                                        style="width: {{ $habilidad->porcentaje }}%;"
                                        aria-valuenow="{{ $habilidad->porcentaje }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="col-12 text-center">
                        <p class="text-muted">No hay habilidades registradas</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
    <!-- End Skills -->

    <!-- ======= ceertificaciones ======= -->
    <div class="interests container">
        <div class="section-title">
            <h2>CERTIFICACIONES</h2>
        </div>

        <div class="row">
            @if(isset($usuario) && $usuario->certificados->count() > 0)
                @foreach($usuario->certificados as $certificado)
                    <div class="col-lg-3 col-md-4 mt-4 mt-md-0">
                        <div class="icon-box">
                            {{-- Icono único para todos --}}
                            <i class="bi bi-trophy" style="color: #ffbb2c;"></i>
                            <h3>{{ $certificado->titulo }}</h3>
                            <span class="text-muted" style="color: #70cec9dc;">
                                {{ date('Y', strtotime($certificado->fecha)) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center">
                    <p class="text-muted">No hay certificados registrados</p>
                </div>
            @endif
        </div>
    </div>
    <!-- End certificaciones-->

    <!-- Resume Section -->
    <div id="resume" class="resume">
      <div class="container">

        <div class="section-title">
          <h2>Resume</h2>
        </div>

        <div class="row">
          <div class="col-lg-6">
            <h3 class="resume-title">FORMACIÓN ACADEMICA</h3>
                @if(isset($usuario))
                    @foreach($usuario->titulos as $titulo)
                        <div class="resume-item">
                            <h4>{{ $titulo->nivel }}</h4>
                            <h5>{{ $titulo->titulo }}</h5>
                            <p><em>{{ $titulo->institucion }}</em></p>
                        </div>
                    @endforeach
                @else
                    <p>No hay títulos registrados</p>
                @endif
          </div>
          <div class="col-lg-6">
            <h3 class="resume-title">PROYECTOS DESARROLLADOS</h3>
            @if(isset($usuario) && $usuario->proyectos->count() > 0)
                @php
                    // Ordenar proyectos del más reciente al más antiguo
                    $proyectosOrdenados = $usuario->proyectos->sortByDesc('fecha_inicio');
                @endphp
                
                @foreach($proyectosOrdenados as $proyecto)
                    <div class="resume-item">
                        <h4>{{ $proyecto->titulo }}</h4>
                        <h5>{{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('M-Y') }}</h5>
                        <p><em>Rol: {{ $proyecto->funcion }}</em></p>

                        @if($proyecto->imagen && $proyecto->imagen !== 'default.jpg')
                            <a href="{{ $proyecto->imagen_url }}"
                               class="glightbox project-thumb-link"
                               data-gallery="proyectos"
                               title="Ver vista previa de {{ $proyecto->titulo }}">
                                <img src="{{ $proyecto->imagen_url }}"
                                     alt="{{ $proyecto->titulo }}"
                                     loading="lazy">
                            </a>
                        @endif

                        <p>{{ $proyecto->descripcion }}</p>

                        @if($proyecto->url)
                            <p class="mb-0">
                                <a href="{{ $proyecto->url }}" target="_blank" rel="noopener">
                                    <i class="bi bi-box-arrow-up-right"></i> Ver proyecto
                                </a>
                            </p>
                        @endif
                    </div>
                @endforeach
            @else
                <p class="text-muted">No hay proyectos registrados</p>
            @endif
          </div>
        </div>

      </div><!-- End Resume Section -->
    </div>

  </section><!-- End About Section -->

  <!-- ======= Services Section ======= -->
  <section id="services" class="services">
    <div class="container">

      <div class="section-title">
        <h2>Services</h2>
        <p>My Services</p>
      </div>

      <div class="row g-4">
        @forelse($usuario->servicios as $servicio)
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="icon-box">
              <div class="icon">
                <i class="{{ $servicio->icono ?: 'bi bi-briefcase' }}"></i>
              </div>
              <h4>
                <a href="{{ route('servicios.show', $servicio->id) }}">
                  {{ $servicio->titulo }}
                </a>
              </h4>
              <p>{{ \Illuminate\Support\Str::limit($servicio->descripcion, 180) }}</p>

              <a href="{{ route('servicios.show', $servicio->id) }}" class="service-more">
                Ver enlaces y detalles <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        @empty
          <div class="col-12 text-center">
            <p class="text-muted">No hay servicios publicados por el momento.</p>
          </div>
        @endforelse
      </div>

    </div>
  </section><!-- End Services Section -->

  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact">
    <div class="container">

      <div class="section-title">
        <h2>Contact</h2>
        <p>Contact Me</p>
      </div>

      <div class="row mt-2">

        <div class="col-md-6 d-flex align-items-stretch">
          <div class="info-box">
            <i class="bx bx-map"></i>
            <h3>Mi Dirección</h3>
            <p>{{ $usuario->direccion ?: 'Z. 18 de mayo, c. Aroma, El Alto' }}</p>
          </div>
        </div>

        <div class="col-md-6 mt-4 mt-md-0 d-flex align-items-stretch">
          <div class="info-box">
            <i class="bx bx-share-alt"></i>
            <h3>Redes Sociales</h3>
            <div class="social-links">
              <a href="https://wa.me/59167120162" target="_blank" rel="noopener" class="facebook"><i class="bi bi-whatsapp"></i></a>
              <a href="https://www.facebook.com/Cristian.Flores57/?locale=es_LA" class="facebook"><i class="bi bi-facebook"></i></a>
              <a href="https://www.instagram.com/cristianflores7772/" class="instagram"><i class="bi bi-instagram"></i></a>
              <a href="https://github.com/cristiancf57" class="google-plus"><i class="bi bi-github"></i></a>
              <a href="https://www.linkedin.com/in/cristian-flores-b6068b317/" class="linkedin"><i class="bi bi-linkedin"></i></a>
              <a href="https://x.com/humbertflores57" class="twitter"><i class="bi bi-twitter"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 mt-4 d-flex align-items-stretch">
          <div class="info-box">
            <i class="bx bx-envelope"></i>
            <h3>Email</h3>
            <p>{{ $usuario->email }}</p>
          </div>
        </div>
        <div class="col-md-6 mt-4 d-flex align-items-stretch">
          <div class="info-box">
            <i class="bx bx-phone-call"></i>
            <h3>Celular</h3>
            <p>{{ $usuario->telefono }}{{ $usuario->telefono2 ? ' - '.$usuario->telefono2 : '' }}</p>
          </div>
        </div>
      </div>

      @if(session('contact_success'))
        <div class="alert alert-success mt-4" role="alert">
          <i class="bi bi-check-circle"></i> {{ session('contact_success') }}
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger mt-4" role="alert">
          <i class="bi bi-exclamation-triangle"></i> Revisa los siguientes datos:
          <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('contacto.store') }}" method="post" role="form" class="contact-form mt-4">
        @csrf
        <div class="row">
          <div class="col-md-6 form-group">
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" id="nombre" placeholder="Tu nombre" value="{{ old('nombre') }}" required>
            @error('nombre')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 form-group mt-3 mt-md-0">
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" placeholder="Tu correo electrónico" value="{{ old('email') }}" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="form-group mt-3">
          <input type="text" class="form-control @error('asunto') is-invalid @enderror" name="asunto" id="asunto" placeholder="Asunto" value="{{ old('asunto') }}" required>
          @error('asunto')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="form-group mt-3">
          <textarea class="form-control @error('mensaje') is-invalid @enderror" name="mensaje" rows="5" placeholder="Escribe tu mensaje" required>{{ old('mensaje') }}</textarea>
          @error('mensaje')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="text-center mt-3"><button type="submit">Enviar mensaje</button></div>
      </form>

    </div>
  </section><!-- End Contact Section -->

  <div class="credits">
    Designed by <a href="https://www.linkedin.com/in/cristian-flores-b6068b317/">Cristian Flores</a>
  </div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>