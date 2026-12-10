@extends('layouts.adminlayout')

@section('contenido')
<div class="row g-4">
    {{-- Títulos --}}
    <div class="col-xl-12">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-graduation-cap"></i> Títulos</span>
                <a href="{{ route('titulos.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Nuevo</a>
            </div>
            <div class="table-responsive">
                <table class="table-titulos">
                    <thead>
                        <tr>
                            <th>Abreviatura</th>
                            <th>Título</th>
                            <th>Nivel</th>
                            <th>Institución</th>
                            <th>Estado</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($titulos as $titulo)
                            <tr>
                                <td><strong>{{ $titulo->abreviatura }}</strong></td>
                                <td>{{ $titulo->titulo }}</td>
                                <td>{{ $titulo->nivel }}</td>
                                <td>{{ $titulo->institucion }}</td>
                                <td>
                                    <span class="badge-estado {{ $titulo->estado }}">
                                        {{ ucfirst($titulo->estado) }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    {{-- Botón Editar --}}
                                    <a href="{{ route('titulos.edit', $titulo->id) }}" 
                                       class="btn-edit" 
                                       title="Editar título">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    {{-- Botón Eliminar --}}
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
                                <td colspan="6" class="text-center text-muted" style="padding: 30px 0;">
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
</div>
@endsection