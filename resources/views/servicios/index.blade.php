@extends('layouts.adminlayout')

@section('contenido')
<div class="row g-4">
    <div class="col-xl-12">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-concierge-bell"></i> Mis Servicios</span>
                <a href="{{ route('servicios.create') }}" class="card-action">
                    <i class="fas fa-plus-circle"></i> Nuevo
                </a>
            </div>
            <div class="table-responsive">
                <table class="table-titulos">
                    <thead>
                        <tr>
                            <th style="width: 90px;">Imagen</th>
                            <th>Servicio</th>
                            <th>Descripción</th>
                            <th>Enlaces</th>
                            <th>Estado</th>
                            <th>Orden</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($servicios as $servicio)
                            <tr>
                                <td>
                                    @if($servicio->imagen_url)
                                        <img src="{{ $servicio->imagen_url }}"
                                             alt="{{ $servicio->titulo }}"
                                             style="width: 80px; height: 50px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                    @else
                                        <div style="width: 80px; height: 50px; border-radius: 10px; background: rgba(33,222,207,0.08); border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center;">
                                            <i class="{{ $servicio->icono ?: 'bi bi-briefcase' }}" style="font-size: 24px; color: #21decf;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $servicio->titulo }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="{{ $servicio->icono ?: 'bi bi-briefcase' }}"></i>
                                        {{ $servicio->icono ?: 'Sin icono' }}
                                    </small>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($servicio->descripcion, 90) }}</td>
                                <td>
                                    <span class="badge-estado actual">{{ $servicio->enlaces_count }} enlaces</span>
                                </td>
                                <td>
                                    <span class="badge-estado {{ $servicio->estado === 'activo' ? 'actual' : 'pasado' }}">
                                        {{ ucfirst($servicio->estado) }}
                                    </span>
                                </td>
                                <td>{{ $servicio->orden }}</td>
                                <td style="text-align: center;">
                                    <a href="{{ route('servicios.show', $servicio->id) }}"
                                       target="_blank"
                                       class="btn-edit"
                                       title="Ver servicio publicado">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('servicios.edit', $servicio->id) }}"
                                       class="btn-edit"
                                       title="Editar servicio">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('servicios.destroy', $servicio->id) }}"
                                          method="POST"
                                          style="display: inline-block;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este servicio y todos sus enlaces?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" title="Eliminar servicio">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding: 30px 0;">
                                    <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                    No hay servicios registrados.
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
