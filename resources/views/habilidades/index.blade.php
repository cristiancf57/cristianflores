@extends('layouts.adminlayout')

@section('contenido')
<div class="row g-4">
    {{-- Títulos --}}
    <div class="col-xl-12">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-graduation-cap"></i> Habilidades</span>
                <a href="{{ route('habilidades.create') }}" class="card-action"><i class="fas fa-plus-circle"></i> Nuevo</a>
            </div>
            <div class="table-responsive">
                <table class="table-titulos">
                    <thead>
                        <tr>
                            <th>Habilidad</th>
                            <th>Porcentaje</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($habilidades as $habilidad)
                            <tr>
                                <td>{{ $habilidad->lenguaje }}</td>
                                <td>{{ $habilidad->porcentaje }} %</td>
                                <td style="text-align: center;">
                                    {{-- Botón Editar --}}
                                    <a href="{{ route('habilidades.edit', $habilidad->id) }}" 
                                       class="btn-edit" 
                                       title="Editar habilidad">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    {{-- Botón Eliminar --}}
                                    <form action="{{ route('habilidades.destroy', $habilidad->id) }}" 
                                          method="POST" 
                                          style="display: inline-block;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta habilidad?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn-delete" 
                                                title="Eliminar habilidad">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="padding: 30px 0;">
                                    <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                    No hay habilidades registradas.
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