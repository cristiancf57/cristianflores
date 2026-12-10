<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Personal</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="/assets/css/style.css" rel="stylesheet">

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="container">

      <h1><a href="index.html">Cristian Flores</a></h1>
      <h2>Soy <span> Desarrolador Web</span> y Diseñador Gráfico</h2>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link active" href="#header">Inicio</a></li>
          <li><a class="nav-link" href="#about">Información</a></li>
          <li><a class="nav-link" href="#services">Proyectos</a></li>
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
          {{-- <img src="{{ asset('img/' . ($usuario->perfil ?? 'mee1.jpg')) }}" class="img-fluid" alt="{{ $usuario->nombre }}"> --}}
          <img src="assets/img/{{ $usuario->perfil ?? 'mee1.jpg' }}" class="img-fluid" alt="{{ $usuario->nombre }}">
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
                            Estuadiante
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
            <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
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
            <span data-purecounter-start="0" data-purecounter-end="12" data-purecounter-duration="1" class="purecounter"></span>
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
                        <p>
                            <ul>
                                <li>{{ $proyecto->descripcion }}</li>
                                @if($proyecto->url)
                                    <li>
                                        <a href="{{ $proyecto->url }}" target="_blank">
                                            Ver proyecto
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </p>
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

      <div class="row">
        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
          <div class="icon-box">
            <div class="icon"><i class="bi bi-code-slash"></i></div>
            <h4><a href="">Dedarrollo Web</a></h4>
            <p>Utilizando tecnologías modernas para crear sitios web responsivos, optimizados y atractivos, adaptándose a las necesidades de cada cliente. </p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0">
          <div class="icon-box">
            <div class="icon"><i class="bi bi-router"></i></div>
            <h4><a href="">Administracion de redes</a></h4>
            <p>Configuración y administracion de redes LAN y WLAN de acuerdo a las necesidades de la empresa.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0">
          <div class="icon-box">
            <div class="icon"><i class="bi bi-shield-lock"></i></div>
            <h4><a href="">Seguridad de la informacion</a></h4>
            <p>Con un enfoque en la seguridad de la información, asegurando la protección de datos sensibles y la integridad del sistema. Implementa prácticas de cifrado, autenticación robusta para garantizar un entorno digital confiable</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4">
          <div class="icon-box">
            <div class="icon"><i class="bi bi-bezier"></i></div>
            <h4><a href="">Diseño gráfico</a></h4>
            <p>Creación de diseños impactantes para diversos medios y eventos. Especializado en Adobe Creative: Photoshop, Illustrator, Premier pro, After Effects</p>
          </div>
        </div>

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
            <p>Z. 18 de mayo,c. Aroma, El Alto,</p>
          </div>
        </div>

        <div class="col-md-6 mt-4 mt-md-0 d-flex align-items-stretch">
          <div class="info-box">
            <i class="bx bx-share-alt"></i>
            <h3>Redes Sociales</h3>
            <div class="social-links">
              <a href="https://wa.me/59167120162>" class="facebook"><i class="bi bi-whatsapp"></i></a>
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
            <p>humbertflores57@gmail.com</p>
          </div>
        </div>
        <div class="col-md-6 mt-4 d-flex align-items-stretch">
          <div class="info-box">
            <i class="bx bx-phone-call"></i>
            <h3>Celular</h3>
            <p>67120162 - {{ $usuario->telefono }}</p>
          </div>
        </div>
      </div>

      <form action="forms/contact.php" method="post" role="form" class="php-email-form mt-4">
        <div class="row">
          <div class="col-md-6 form-group">
            <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
          </div>
          <div class="col-md-6 form-group mt-3 mt-md-0">
            <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
          </div>
        </div>
        <div class="form-group mt-3">
          <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
        </div>
        <div class="form-group mt-3">
          <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
        </div>
        <div class="my-3">
          <div class="loading">Loading</div>
          <div class="error-message"></div>
          <div class="sent-message">Your message has been sent. Thank you!</div>
        </div>
        <div class="text-center"><button type="submit">Send Message</button></div>
      </form>

    </div>
  </section><!-- End Contact Section -->

  <div class="credits">
    Designed by <a href="https://www.linkedin.com/in/cristian-flores-b6068b317/">Cristian Flores</a>
  </div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>