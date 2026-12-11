<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    {{-- Favicons --}}
    <link href="{{ asset('favicon.ico') }}" rel="icon" sizes="any">
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon" type="image/png">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Bootstrap Icons (iconos bi usados por los servicios) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Toastr CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Tu style.css --}}
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

</head>
<body>
    <div class="dashboard-wrapper">
        {{-- <button class="sidebar-toggle" id="sidebarToggle" aria-label="Abrir menú">
            <i class="fas fa-bars"></i>
        </button> --}}
        <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Abrir menú">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        {{-- SIDEBAR  --}}
        {{-- <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h3><i class="fas fa-crown"></i> Admin</h3>
            </div>

            <ul class="sidebar-nav">
                <li class="nav-label">Navegación</li>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="active">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('titulos.index') }}">
                        <i class="fas fa-graduation-cap"></i>Títulos
                    </a>
                </li>
                <li>
                    <a href="{{ route('certificados.index') }}">
                        <i class="fas fa-certificate"></i> Certificados
                    </a>
                </li>
                <li>
                    <a href="{{ route('proyectos.index') }}">
                        <i class="fas fa-project-diagram"></i> Proyectos
                    </a>
                </li>
                <li>
                    <a href="{{ route('habilidades.index') }}">
                        <i class="fas fa-code"></i> Habilidades
                    </a>
                </li>
                <li class="nav-label">Sistema</li>
                <li>
                    <a href="#">
                        <i class="fas fa-cog"></i> Redes Sociales
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.logout') }}" style="color: #ff6b6b;">
                        <i class="fas fa-sign-out-alt" style="color: #ff6b6b;"></i> Cerrar Sesión
                    </a>
                </li>
            </ul>
        </aside> --}}

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h3><i class="fas fa-crown"></i> Admin</h3>
            </div>

            @php($mensajesSinLeer = \App\Models\MensajeContacto::where('leido', false)->count())

            <ul class="sidebar-nav">
                <li class="nav-label">Navegación</li>

                <li>
                    <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('titulos.index') }}"
                    class="{{ request()->routeIs('titulos.*') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap"></i> Títulos
                    </a>
                </li>

                <li>
                    <a href="{{ route('certificados.index') }}"
                    class="{{ request()->routeIs('certificados.*') ? 'active' : '' }}">
                        <i class="fas fa-certificate"></i> Certificados
                    </a>
                </li>

                <li>
                    <a href="{{ route('proyectos.index') }}"
                    class="{{ request()->routeIs('proyectos.*') ? 'active' : '' }}">
                        <i class="fas fa-project-diagram"></i> Proyectos
                    </a>
                </li>

                <li>
                    <a href="{{ route('habilidades.index') }}"
                    class="{{ request()->routeIs('habilidades.*') ? 'active' : '' }}">
                        <i class="fas fa-code"></i> Habilidades
                    </a>
                </li>

                <li>
                    <a href="{{ route('servicios.index') }}"
                    class="{{ request()->routeIs('servicios.*') ? 'active' : '' }}">
                        <i class="fas fa-concierge-bell"></i> Servicios
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.mensajes.index') }}"
                    class="{{ request()->routeIs('admin.mensajes.*') ? 'active' : '' }}">
                        <i class="fas fa-envelope"></i> Mensajes
                        @if($mensajesSinLeer > 0)
                            <span class="badge bg-danger">{{ $mensajesSinLeer }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-label">Sistema</li>

                <li>
                    <a href="{{ route('usuarios.index') }}" target="_blank" rel="noopener">
                        <i class="fas fa-globe"></i> Ver sitio
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.logout') }}" style="color: #ff6b6b;">
                        <i class="fas fa-sign-out-alt" style="color: #ff6b6b;"></i> Cerrar Sesión
                    </a>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            {{-- ========== HEADER ========== --}}
            <header class="dashboard-header">
                <div class="header-left">
                    <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Inicio</a></li>
                        <li class="breadcrumb-item active" style="color: rgba(255,255,255,0.5);">Dashboard</li>
                    </ol>
                </div>
                <div class="header-right">
                    <span class="user-info">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->nombre ?? 'Administrador' }}
                    </span>
                    <a href="{{ route('admin.logout') }}" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Salir
                    </a>
                </div>
            </header>

            {{-- CONTENIDO PRINCIPAL --}}
            @yield('contenido')
        </main>
    
    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- jQuery (requerido por Toastr) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- Toastr JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    {{-- Script para mostrar notificaciones flash --}}
    <script>
        $(document).ready(function() {
            @if(session('success'))
                toastr.success('{{ session('success') }}', 'Éxito', {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000,
                    positionClass: 'toast-top-right'
                });
            @endif

            @if(session('error'))
                toastr.error('{{ session('error') }}', 'Error', {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000,
                    positionClass: 'toast-top-right'
                });
            @endif

            @if(session('warning'))
                toastr.warning('{{ session('warning') }}', 'Advertencia', {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000,
                    positionClass: 'toast-top-right'
                });
            @endif

            @if(session('info'))
                toastr.info('{{ session('info') }}', 'Información', {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000,
                    positionClass: 'toast-top-right'
                });
            @endif
        });
    </script>

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            if (toggle && sidebar && overlay) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('active');
                });

                overlay.addEventListener('click', function () {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                });

                document.querySelectorAll('.sidebar-nav a').forEach(link => {
                    link.addEventListener('click', () => {
                        if (window.innerWidth <= 992) {
                            sidebar.classList.remove('open');
                            overlay.classList.remove('active');
                        }
                    });
                });

                window.addEventListener('resize', function () {
                    if (window.innerWidth > 992) {
                        sidebar.classList.remove('open');
                        overlay.classList.remove('active');
                    }
                });
            }
        });
    </script> --}}
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.getElementById('sidebarToggle');
            if (!sidebar || !overlay || !toggle) return;

            function setSidebar(open) {
                sidebar.classList.toggle('open', open);
                overlay.classList.toggle('active', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');

                const icon = toggle.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-bars', !open);
                    icon.classList.toggle('fa-xmark', open);
                }
            }

            toggle.addEventListener('click', function () {
                setSidebar(!sidebar.classList.contains('open'));
            });

            overlay.addEventListener('click', function () {
                setSidebar(false);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                    setSidebar(false);
                    toggle.focus();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 992) setSidebar(false);
            });
        })();
    </script>

    {{-- Scripts propios de cada vista --}}
    @stack('scripts')
</body>
</html>