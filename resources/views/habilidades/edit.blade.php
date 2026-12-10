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
                            <span class="card-title" style="font-size: 22px; font-weight: 700;">Editar Habilidad</span>
                            <p class="text-muted" style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.6);">Actualiza los datos de la habilidad</p>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIO --}}
                <form method="POST" action="{{ route('habilidades.update', $habilidad->id) }}" id="formHabilidad">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        {{-- NOMBRE DE LA HABILIDAD --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="habilidad" class="form-label">
                                    <i class="fas fa-tag" style="color: #21decf;"></i> Nombre de la Habilidad
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('habilidad') is-invalid @enderror" 
                                       id="habilidad" 
                                       name="habilidad" 
                                       value="{{ old('habilidad', $habilidad->lenguaje) }}" 
                                       placeholder="Ej: Laravel, Python, Diseño UX"
                                       required>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Escribe el nombre de la habilidad (ej: JavaScript, Photoshop)</small>
                                @error('habilidad')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- PORCENTAJE (con slider) --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="porcentaje" class="form-label">
                                    <i class="fas fa-chart-line" style="color: #21decf;"></i> Nivel de Dominio
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="range" 
                                           class="form-range @error('porcentaje') is-invalid @enderror" 
                                           id="porcentaje" 
                                           name="porcentaje"
                                           min="0" 
                                           max="100" 
                                           step="1"
                                           value="{{ old('porcentaje', $habilidad->porcentaje) }}"
                                           style="flex: 1; height: 6px;"
                                           oninput="document.getElementById('porcentajeValor').textContent = this.value + '%'">
                                    <span id="porcentajeValor" class="badge" style="background: #21decf; color: #040404; font-size: 20px; padding: 8px 16px; border-radius: 8px; min-width: 70px; text-align: center;">
                                        {{ old('porcentaje', $habilidad->porcentaje) }}%
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between text-muted" style="font-size: 12px;">
                                    <span>0% (Básico)</span>
                                    <span>50% (Intermedio)</span>
                                    <span>100% (Experto)</span>
                                </div>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Arrastra el control para seleccionar tu nivel de dominio</small>
                                @error('porcentaje')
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
                                    <i class="fas fa-save me-2"></i> Actualizar Habilidad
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
                            Las habilidades con alto porcentaje se destacarán en tu perfil.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card" style="padding: 15px 20px; background: rgba(255, 193, 7, 0.05); border-color: rgba(255, 193, 7, 0.15);">
                        <p class="mb-0" style="font-size: 13px; color: rgba(255,255,255,0.6);">
                            <i class="fas fa-lightbulb" style="color: #ffbb2c;"></i> 
                            Actualiza el nivel de dominio según tu experiencia actual.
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
        const form = document.getElementById('formHabilidad');
        const btn = document.getElementById('btnGuardar');
        const spinner = document.getElementById('spinner');

        // Spinner al enviar
        form.addEventListener('submit', function() {
            btn.disabled = true;
            spinner.classList.remove('d-none');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Actualizando...';
        });

        // Sincronizar slider con el valor mostrado
        const slider = document.getElementById('porcentaje');
        const valorSpan = document.getElementById('porcentajeValor');

        // Al cargar la página, asegurar que el valor mostrado coincida con el slider
        valorSpan.textContent = slider.value + '%';

        slider.addEventListener('input', function() {
            valorSpan.textContent = this.value + '%';
        });
    });
</script>
@endpush
@endsection