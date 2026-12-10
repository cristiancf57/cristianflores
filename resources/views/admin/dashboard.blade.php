@extends('layouts.adminlayout')
@section('contenido')

    {{-- ========== ACCIONES RÁPIDAS ========== --}}
    <div class="quick-actions">
        <a href="{{ route('titulos.create') }}" class="btn-quick warning">
            <i class="fas fa-graduation-cap"></i> Nuevo Título
        </a>
        <a href="{{ route('certificados.create') }}" class="btn-quick info">
            <i class="fas fa-certificate"></i> Nuevo Certificado
        </a>
        <a href="{{ route('proyectos.create') }}" class="btn-quick danger">
            <i class="fas fa-project-diagram"></i> Nuevo Proyecto
        </a>
        <a href="{{ route('habilidades.create') }}" class="btn-quick" style="border-color: #ffbb2c; color: #ffbb2c;">
            <i class="fas fa-code"></i> Nueva Habilidad
        </a>
    </div>

    {{-- ========== TARJETAS DE ESTADÍSTICAS ========== --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stat-card">
                <i class="fas fa-graduation-cap stat-icon" style="color: #21decf;"></i>
                <div class="stat-number">{{ $usuario->titulos->count() }}</div>
                <div class="stat-label">Títulos Académicos</div>
                <span class="stat-trend up">
                    <i class="fas fa-arrow-up"></i> 
                    {{ $usuario->titulos->where('estado', 'actual')->count() > 0 ? 'Activos: '.$usuario->titulos->where('estado', 'actual')->count() : '0' }}
                </span>
                <i class="fas fa-graduation-cap stat-bg-icon"></i>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stat-card">
                <i class="fas fa-certificate stat-icon" style="color: #ffbb2c;"></i>
                <div class="stat-number">{{ $usuario->certificados->count() }}</div>
                <div class="stat-label">Certificaciones</div>
                <span class="stat-trend up">
                    <i class="fas fa-arrow-up"></i> 
                    {{ $usuario->certificados->where('estado', 'actual')->count() > 0 ? 'Actuales: '.$usuario->certificados->where('estado', 'actual')->count() : '0' }}
                </span>
                <i class="fas fa-certificate stat-bg-icon"></i>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stat-card">
                <i class="fas fa-project-diagram stat-icon" style="color: #e80368;"></i>
                <div class="stat-number">{{ $usuario->proyectos->count() }}</div>
                <div class="stat-label">Proyectos</div>
                <span class="stat-trend up">
                    <i class="fas fa-arrow-up"></i> 
                    {{ $usuario->proyectos->where('fecha_fin', '>=', now())->count() > 0 ? 'En curso: '.$usuario->proyectos->where('fecha_fin', '>=', now())->count() : '0' }}
                </span>
                <i class="fas fa-project-diagram stat-bg-icon"></i>
            </div>
        </div>
    </div>

    {{-- ========== GRÁFICO + HABILIDADES TOP ========== --}}
    <div class="row g-4">
        {{-- Titulos --}}
        <div class="col-xl-6">
            <div class="content-card">
                <div class="card-header-custom">
                    <span class="card-title"><i class="fas fa-clock"></i> Títulos</span>
                    <a href="{{ route('titulos.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Nuevo</a>
                </div>
                <div class="table-responsive">
                    <table class="table-titulos">
                        <thead>
                            <tr>
                                <th>Abreviatura</th>
                                <th>Título</th>
                                <th>Estado</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usuario->titulos->take(5) as $titulo)
                                <tr>
                                    <td><strong>{{ $titulo->abreviatura }}</strong></td>
                                    <td>{{ $titulo->titulo }}</td>
                                    <td>
                                        <span class="badge-estado {{ $titulo->estado }}">
                                            {{ ucfirst($titulo->estado) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        {{-- Botón eliminar --}}
                                        <form action="{{ route('titulos.destroy', $titulo->id) }}" 
                                            method="POST" 
                                            style="display: inline-block;"
                                            onsubmit="return confirm('¿Estás seguro de eliminar este título?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-delete" 
                                                    title="Eliminar título">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted" style="padding: 30px 0;">
                                        <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                        No hay títulos registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Certificados --}}
        <div class="col-xl-6">
            <div class="content-card">
                <div class="card-header-custom">
                    <span class="card-title"><i class="fas fa-clock"></i> Certificados</span>
                    <a href="{{ route('certificados.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Nuevo</a>
                </div>
                <div class="table-responsive">
                    <table class="table-titulos">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Institución</th>
                                <th>Estado</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usuario->certificados->take(5) as $certificado)
                                <tr>
                                    <td><strong>{{ $certificado->titulo }}</strong></td>
                                    <td>{{ $certificado->institucion }}</td>
                                    <td>
                                        <span class="badge-estado {{ $certificado->estado }}">
                                            {{ ucfirst($certificado->estado) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        {{-- Botón eliminar --}}
                                        <form action="{{ route('certificados.destroy', $certificado->id) }}" 
                                            method="POST" 
                                            style="display: inline-block;"
                                            onsubmit="return confirm('¿Estás seguro de eliminar este certificado?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-delete" 
                                                    title="Eliminar certificado">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted" style="padding: 30px 0;">
                                        <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                        No hay certificados registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Habilidades --}}
        <div class="col-xl-6">
            <div class="content-card">
                <div class="card-header-custom">
                    <span class="card-title"><i class="fas fa-code"></i> Top Habilidades</span>
                    <a href="{{ route('habilidades.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Agregar</a>
                </div>
                <div>
                    @forelse($usuario->habilidades->take(5) as $habilidad)
                        <div class="skill-item">
                            <span class="skill-name">{{ ucfirst($habilidad->lenguaje) }}</span>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: {{ $habilidad->porcentaje }}%;"></div>
                            </div>
                            <span class="skill-percent">{{ $habilidad->porcentaje }}%</span>
                        </div>
                    @empty
                        <p class="text-muted">No hay habilidades registradas.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Proyectos Recientes --}}
        <div class="col-xl-6">
            <div class="content-card">
                <div class="card-header-custom">
                    <span class="card-title"><i class="fas fa-clock"></i> Proyectos Recientes</span>
                    <a href="{{ route('proyectos.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Nuevo</a>
                </div>
                <div class="table-responsive">
                    <table class="table-titulos">
                        <thead>
                            <tr>
                                <th>Proyecto</th>
                                <th>Funcion</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usuario->proyectos->take(5) as $proyecto)
                                <tr>
                                    <td>{{ $proyecto->titulo }}</td>
                                    <td>{{ $proyecto->funcion }}</td>
                                    <td>{{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No hay proyectos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== RESUMEN DE TÍTULOS ========== --}}
    <div class="row g-4 mt-2">
        <div class="col-xl-6">
            <div class="content-card">
                <div class="card-header-custom">
                    <span class="card-title"><i class="fas fa-info-circle"></i> Resumen de Títulos</span>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card" style="padding: 15px;">
                            <div class="stat-number" style="font-size: 24px; color: #51cf66;">
                                {{ $usuario->titulos->where('estado', 'actual')->count() }}
                            </div>
                            <div class="stat-label">Títulos Actuales</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card" style="padding: 15px;">
                            <div class="stat-number" style="font-size: 24px; color: #adb5bd;">
                                {{ $usuario->titulos->where('estado', 'pasado')->count() }}
                            </div>
                            <div class="stat-label">Títulos Pasados</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== FOOTER ========== --}}
    <div class="dashboard-footer">
        <i class="fas fa-shield-alt"></i> Sistema Administrativo &copy; {{ date('Y') }} - Versión 1.0
    </div>

@endsection