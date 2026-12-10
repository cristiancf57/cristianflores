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
                            <span class="card-title" style="font-size: 22px; font-weight: 700;">Editar Título</span>
                            <p class="text-muted" style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.6);">Actualiza los datos del título</p>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIO --}}
                <form method="POST" action="{{ route('titulos.update', $titulo->id) }}" id="formTitulo">
                    @csrf
                    @method('PUT')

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
                                       value="{{ old('abreviatura', $titulo->abreviatura) }}" 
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
                                    <option value="actual" {{ old('estado', $titulo->estado) == 'actual' ? 'selected' : '' }}>📌 Actual</option>
                                    <option value="pasado" {{ old('estado', $titulo->estado) == 'pasado' ? 'selected' : '' }}>📜 Pasado</option>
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
                                    <option value="Técnico" {{ old('nivel', $titulo->nivel) == 'Técnico' ? 'selected' : '' }}>🔧 Técnico</option>
                                    <option value="Profesional" {{ old('nivel', $titulo->nivel) == 'Profesional' ? 'selected' : '' }}>💼 Profesional</option>
                                    <option value="Licenciatura" {{ old('nivel', $titulo->nivel) == 'Licenciatura' ? 'selected' : '' }}>🎓 Licenciatura</option>
                                    <option value="Ingeniería" {{ old('nivel', $titulo->nivel) == 'Ingeniería' ? 'selected' : '' }}>⚙️ Ingeniería</option>
                                    <option value="Maestría" {{ old('nivel', $titulo->nivel) == 'Maestría' ? 'selected' : '' }}>📚 Maestría</option>
                                    <option value="Doctorado" {{ old('nivel', $titulo->nivel) == 'Doctorado' ? 'selected' : '' }}>🔬 Doctorado</option>
                                    <option value="Otro" {{ old('nivel', $titulo->nivel) == 'Otro' ? 'selected' : '' }}>📌 Otro</option>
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
                                       value="{{ old('titulo', $titulo->titulo) }}" 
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
                                       value="{{ old('institucion', $titulo->institucion) }}" 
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
                                    <i class="fas fa-save me-2"></i> Actualizar Título
                                    <span class="spinner-border spinner-border-sm d-none" role="status" id="spinner"></span>
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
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
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Actualizando...';
        });
    });
</script>
@endpush
@endsection