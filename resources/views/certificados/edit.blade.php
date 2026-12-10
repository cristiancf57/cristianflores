@extends('layouts.adminlayout')

@section('contenido')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="content-card" style="padding: 30px;">
                {{-- HEADER --}}
                <div class="card-header-custom" style="border-bottom: 2px solid rgba(33, 222, 207, 0.2); padding-bottom: 15px; margin-bottom: 25px;">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="background: rgba(33, 222, 207, 0.1); padding: 12px 15px; border-radius: 12px;">
                            <i class="fas fa-edit" style="font-size: 28px; color: #21decf;"></i>
                        </div>
                        <div>
                            <span class="card-title" style="font-size: 22px; font-weight: 700;">Editar Certificado</span>
                            <p class="text-muted" style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.6);">Actualiza los datos del certificado</p>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIO --}}
                <form method="POST" action="{{ route('certificados.update', $certificado->id) }}" id="formCertificado">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        {{-- TÍTULO DEL CERTIFICADO --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="titulo" class="form-label">
                                    <i class="fas fa-book" style="color: #21decf;"></i> Título del Certificado
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('titulo') is-invalid @enderror" 
                                       id="titulo" 
                                       name="titulo" 
                                       value="{{ old('titulo', $certificado->titulo) }}" 
                                       placeholder="Ej: Certificado en Desarrollo Web Full Stack"
                                       required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- INSTITUCIÓN --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="institucion" class="form-label">
                                    <i class="fas fa-university" style="color: #21decf;"></i> Institución
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('institucion') is-invalid @enderror" 
                                       id="institucion" 
                                       name="institucion" 
                                       value="{{ old('institucion', $certificado->institucion) }}" 
                                       placeholder="Ej: Google, Coursera, Universidad..."
                                       required>
                                @error('institucion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- FECHA (MEJORADA) --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="fecha" class="form-label">
                                    <i class="fas fa-calendar-alt" style="color: #21decf;"></i> Fecha de Obtención
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <input type="date" 
                                           class="form-control form-control-lg @error('fecha') is-invalid @enderror" 
                                           id="fecha" 
                                           name="fecha" 
                                           value="{{ old('fecha', $certificado->fecha) }}"
                                           style="border-radius: 0 10px 10px 0; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #fff;"
                                           required>
                                </div>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Fecha en que obtuviste el certificado</small>
                                @error('fecha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- ESTADO --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="estado" class="form-label">
                                    <i class="fas fa-circle" style="color: #21decf;"></i> Estado
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                                    <option value="actual" {{ old('estado', $certificado->estado) == 'actual' ? 'selected' : '' }}>📌 Actual / Vigente</option>
                                    <option value="pasado" {{ old('estado', $certificado->estado) == 'pasado' ? 'selected' : '' }}>📜 Pasado / Finalizado</option>
                                </select>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Indica si el certificado sigue vigente o ya expiró</small>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- SEPARADOR --}}
                        <div class="col-12">
                            <hr style="border-color: rgba(255,255,255,0.08); margin: 10px 0 20px;">
                        </div>

                        {{-- BOTONES --}}
                        <div class="col-12">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg px-4">
                                    <i class="fas fa-arrow-left me-2"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg px-5" id="btnGuardar">
                                    <i class="fas fa-save me-2"></i> Actualizar Certificado
                                    <span class="spinner-border spinner-border-sm d-none" role="status" id="spinner"></span>
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            {{-- INFORMACIÓN ADICIONAL --}}
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <div class="content-card" style="padding: 15px 20px; background: rgba(33, 222, 207, 0.05); border-color: rgba(33, 222, 207, 0.15);">
                        <p class="mb-0" style="font-size: 13px; color: rgba(255,255,255,0.6);">
                            <i class="fas fa-info-circle" style="color: #21decf;"></i> 
                            Los certificados con estado <strong style="color: #51cf66;">"Actual"</strong> se mostrarán como certificaciones vigentes.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card" style="padding: 15px 20px; background: rgba(255, 193, 7, 0.05); border-color: rgba(255, 193, 7, 0.15);">
                        <p class="mb-0" style="font-size: 13px; color: rgba(255,255,255,0.6);">
                            <i class="fas fa-lightbulb" style="color: #ffbb2c;"></i> 
                            Actualiza la fecha para mantener tu historial profesional actualizado.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formCertificado');
        const btn = document.getElementById('btnGuardar');
        const spinner = document.getElementById('spinner');

        form.addEventListener('submit', function() {
            btn.disabled = true;
            spinner.classList.remove('d-none');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Actualizando...';
        });

        // 📌 Mejora: asignar fecha máxima = hoy (no permite fechas futuras)
        const fechaInput = document.getElementById('fecha');
        if (fechaInput) {
            const today = new Date().toISOString().split('T')[0];
            fechaInput.setAttribute('max', today);
        }
    });
</script>
@endpush
@endsection