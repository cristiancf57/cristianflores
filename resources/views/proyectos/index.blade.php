@extends('layouts.adminlayout')

@section('contenido')
<div class="row g-4">
    <div class="col-xl-12">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-project-diagram"></i> Mis Proyectos</span>
                <a href="{{ route('proyectos.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Nuevo</a>
            </div>
            <div class="table-responsive">
                <table class="table-titulos">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Imagen</th>
                            <th>Título</th>
                            <th>Función</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyectos as $proyecto)
                            <tr>
                                {{-- IMAGEN --}}
                                <td>
                                    <img src="{{ asset('assets/img/portafolio/' . ($proyecto->imagen ?? 'default.jpg')) }}" 
                                         alt="{{ $proyecto->titulo }}"
                                         style="width: 100px; height: 50px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                </td>

                                {{-- TÍTULO --}}
                                <td><strong>{{ $proyecto->titulo }}</strong></td>

                                {{-- FUNCIÓN --}}
                                <td>{{ $proyecto->funcion }}</td>

                                {{-- FECHA INICIO --}}
                                <td>{{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}</td>

                                {{-- FECHA FIN --}}
                                <td>
                                    @if($proyecto->fecha_fin)
                                        {{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- ACCIONES --}}
                                <td style="text-align: center;">
                                    {{-- Botón Editar --}}
                                    <a href="{{ route('proyectos.edit', $proyecto->id) }}" 
                                       class="btn-edit" 
                                       title="Editar proyecto">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    {{-- Botón Eliminar --}}
                                    <form action="{{ route('proyectos.destroy', $proyecto->id) }}" 
                                          method="POST" 
                                          style="display: inline-block;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este proyecto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn-delete" 
                                                title="Eliminar proyecto">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>

                                    {{-- Botón Ver URL (si existe) --}}
                                    @if($proyecto->url)
                                        <a href="{{ $proyecto->url }}" 
                                           target="_blank" 
                                           class="btn-edit" 
                                           title="Ver proyecto">
                                            <i class="fas fa-external-link-alt" style="color: #21decf;"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding: 30px 0;">
                                    <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                    No hay proyectos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection