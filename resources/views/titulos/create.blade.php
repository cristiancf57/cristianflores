@extends('layouts.adminlayout')

@section('contenido')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="content-card" style="padding: 30px;">
                {{-- HEADER DEL FORMULARIO --}}
                <div class="card-header-custom" style="border-bottom: 2px solid rgba(33, 222, 207, 0.2); padding-bottom: 15px; margin-bottom: 25px;">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="background: rgba(33, 222, 207, 0.1); padding: 12px 15px; border-radius: 12px;">
                            <i class="fas fa-graduation-cap" style="font-size: 28px; color: #21decf;"></i>
                        </div>
                        <div>
                            <span class="card-title" style="font-size: 22px; font-weight: 700;">Nuevo Título Académico</span>
                            <p class="text-muted" style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.6);">Completa los datos del título que deseas registrar</p>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIO --}}
                <form method="POST" action="{{ route('titulos.store') }}" id="formTitulo">
                    @csrf

                    <div class="row g-4">

                        {{-- ABREVIATURA --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="abreviatura" class="form-label">
                                    <i class="fas fa-tag" style="color: #21decf;"></i> Abreviatura
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('abreviatura') is-invalid @enderror" 
                                       id="abreviatura" 
                                       name="abreviatura" 
                                       value="{{ old('abreviatura') }}" 
                                       placeholder="Ej: ING"
                                       maxlength="10"
                                       style="text-transform: uppercase;"
                                       oninput="this.value = this.value.toUpperCase()"
                                       required>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Máximo 10 caracteres, en mayúsculas</small>
                                @error('abreviatura')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- ESTADO --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="estado" class="form-label">
                                    <i class="fas fa-circle" style="color: #21decf;"></i> Estado
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                                    <option value="actual" {{ old('estado') == 'actual' ? 'selected' : '' }}>📌 Actual</option>
                                    <option value="pasado" {{ old('estado') == 'pasado' ? 'selected' : '' }}>📜 Pasado</option>
                                </select>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Indica si estás cursando o ya lo terminaste</small>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- NIVEL --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nivel" class="form-label">
                                    <i class="fas fa-layer-group" style="color: #21decf;"></i> Nivel
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg @error('nivel') is-invalid @enderror" id="nivel" name="nivel" required>
                                    <option value="">Selecciona un nivel</option>
                                    <option value="Técnico" {{ old('nivel') == 'Técnico' ? 'selected' : '' }}>🔧 Técnico</option>
                                    <option value="Profesional" {{ old('nivel') == 'Profesional' ? 'selected' : '' }}>💼 Profesional</option>
                                    <option value="Licenciatura" {{ old('nivel') == 'Licenciatura' ? 'selected' : '' }}>🎓 Licenciatura</option>
                                    <option value="Ingeniería" {{ old('nivel') == 'Ingeniería' ? 'selected' : '' }}>⚙️ Ingeniería</option>
                                    <option value="Maestría" {{ old('nivel') == 'Maestría' ? 'selected' : '' }}>📚 Maestría</option>
                                    <option value="Doctorado" {{ old('nivel') == 'Doctorado' ? 'selected' : '' }}>🔬 Doctorado</option>
                                    <option value="Otro" {{ old('nivel') == 'Otro' ? 'selected' : '' }}>📌 Otro</option>
                                </select>
                                @error('nivel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- TÍTULO --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="titulo" class="form-label">
                                    <i class="fas fa-book" style="color: #21decf;"></i> Título
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('titulo') is-invalid @enderror" 
                                       id="titulo" 
                                       name="titulo" 
                                       value="{{ old('titulo') }}" 
                                       placeholder="Ej: Ingeniero en Sistemas Informáticos"
                                       required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- INSTITUCIÓN --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="institucion" class="form-label">
                                    <i class="fas fa-university" style="color: #21decf;"></i> Institución
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('institucion') is-invalid @enderror" 
                                       id="institucion" 
                                       name="institucion" 
                                       value="{{ old('institucion') }}" 
                                       placeholder="Ej: Universidad Pública de El Alto"
                                       required>
                                @error('institucion')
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
                                    <i class="fas fa-save me-2"></i> Guardar Título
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
                            Los títulos con estado <strong style="color: #51cf66;">"Actual"</strong> se mostrarán como tu formación principal.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card" style="padding: 15px 20px; background: rgba(255, 193, 7, 0.05); border-color: rgba(255, 193, 7, 0.15);">
                        <p class="mb-0" style="font-size: 13px; color: rgba(255,255,255,0.6);">
                            <i class="fas fa-lightbulb" style="color: #ffbb2c;"></i> 
                            Al crear un nuevo título <strong style="color: #ffbb2c;">"Actual"</strong>, los anteriores pasarán automáticamente a "Pasado".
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
        const form = document.getElementById('formTitulo');
        const btn = document.getElementById('btnGuardar');
        const spinner = document.getElementById('spinner');

        form.addEventListener('submit', function() {
            btn.disabled = true;
            spinner.classList.remove('d-none');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Guardando...';
        });

        // Convertir abreviatura a mayúsculas automáticamente
        const abreviatura = document.getElementById('abreviatura');
        abreviatura.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/\s/g, '');
        });
    });
</script>
@endpush
@endsection