@extends('layouts.adminlayout')

@section('contenido')
<div class="row g-4">
    <div class="col-xl-12">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title">
                    <i class="fas fa-envelope"></i> Mensajes de contacto
                    @if($sinLeer > 0)
                        <span class="badge bg-danger ms-2">{{ $sinLeer }} sin leer</span>
                    @endif
                </span>
                <a href="{{ route('admin.dashboard') }}" class="card-action">
                    <i class="fas fa-arrow-left"></i> Volver al dashboard
                </a>
            </div>

            @forelse($mensajes as $mensaje)
                <div class="p-3 mb-3 rounded" style="border: 1px solid rgba(33, 222, 207, 0.2); background: rgba(255, 255, 255, 0.02);">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <h5 class="mb-1" style="color: #fff;">
                                @if(! $mensaje->leido)
                                    <span class="badge bg-danger me-1">Nuevo</span>
                                @endif
                                {{ $mensaje->asunto }}
                            </h5>
                            <div style="font-size: 13px; color: rgba(255, 255, 255, 0.6);">
                                <i class="fas fa-user"></i> {{ $mensaje->nombre }}
                                &nbsp;·&nbsp;
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:{{ $mensaje->email }}" style="color: #21decf;">{{ $mensaje->email }}</a>
                                &nbsp;·&nbsp;
                                <i class="fas fa-clock"></i> {{ $mensaje->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.mensajes.leido', $mensaje->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-info" title="{{ $mensaje->leido ? 'Marcar como no leído' : 'Marcar como leído' }}">
                                    <i class="fas {{ $mensaje->leido ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                                    {{ $mensaje->leido ? 'No leído' : 'Leído' }}
                                </button>
                            </form>

                            <form action="{{ route('admin.mensajes.destroy', $mensaje->id) }}" method="POST"
                                  onsubmit="return confirm('¿Estás seguro de eliminar este mensaje?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar mensaje">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="mt-3 mb-0" style="color: rgba(255, 255, 255, 0.85); white-space: pre-line;">{{ $mensaje->mensaje }}</p>
                </div>
            @empty
                <div class="text-center py-5" style="color: rgba(255, 255, 255, 0.5);">
                    <i class="fas fa-inbox" style="font-size: 42px; display: block; margin-bottom: 12px;"></i>
                    Todavía no hay mensajes de contacto.
                </div>
            @endforelse

            @if($mensajes->hasPages())
                <div class="mt-3">
                    {{ $mensajes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
