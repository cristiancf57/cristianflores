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
                            <span class="card-title" style="font-size: 22px; font-weight: 700;">Editar Proyecto</span>
                            <p class="text-muted" style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.6);">Actualiza los datos del proyecto</p>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIO --}}
                <form method="POST" action="{{ route('proyectos.update', $proyecto->id) }}" 
                      id="formProyecto" 
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        {{-- TÍTULO DEL PROYECTO --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="titulo" class="form-label">
                                    <i class="fas fa-heading" style="color: #21decf;"></i> Título del Proyecto
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('titulo') is-invalid @enderror" 
                                       id="titulo" 
                                       name="titulo" 
                                       value="{{ old('titulo', $proyecto->titulo) }}" 
                                       placeholder="Ej: Sistema de Gestión de Inventarios"
                                       required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- FUNCIÓN / ROL --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="funcion" class="form-label">
                                    <i class="fas fa-user-tie" style="color: #21decf;"></i> Función / Rol
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('funcion') is-invalid @enderror" 
                                       id="funcion" 
                                       name="funcion" 
                                       value="{{ old('funcion', $proyecto->funcion) }}" 
                                       placeholder="Ej: Desarrollador Full Stack"
                                       required>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Tu rol o función en el proyecto</small>
                                @error('funcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- FECHA DE INICIO --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="fecha_inicio" class="form-label">
                                    <i class="fas fa-calendar-alt" style="color: #21decf;"></i> Fecha de Inicio
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #21decf; border-radius: 10px 0 0 10px;">
                                        <i class="fas fa-play"></i>
                                    </span>
                                    <input type="date" 
                                           class="form-control form-control-lg @error('fecha_inicio') is-invalid @enderror" 
                                           id="fecha_inicio" 
                                           name="fecha_inicio" 
                                           value="{{ old('fecha_inicio', $proyecto->fecha_inicio) }}"
                                           style="border-radius: 0 10px 10px 0; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #fff;"
                                           required>
                                </div>
                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- FECHA DE FIN --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="fecha_fin" class="form-label">
                                    <i class="fas fa-calendar-check" style="color: #21decf;"></i> Fecha de Fin
                                    <span class="text-muted" style="font-weight: normal;">(opcional)</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #21decf; border-radius: 10px 0 0 10px;">
                                        <i class="fas fa-stop"></i>
                                    </span>
                                    <input type="date" 
                                           class="form-control form-control-lg @error('fecha_fin') is-invalid @enderror" 
                                           id="fecha_fin" 
                                           name="fecha_fin" 
                                           value="{{ old('fecha_fin', $proyecto->fecha_fin) }}"
                                           style="border-radius: 0 10px 10px 0; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #fff;">
                                </div>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Si el proyecto ya finalizó, indica la fecha</small>
                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- URL del Proyecto --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="url" class="form-label">
                                    <i class="fas fa-link" style="color: #21decf;"></i> URL del Proyecto
                                    <span class="text-muted" style="font-weight: normal;">(opcional)</span>
                                </label>
                                <input type="url" 
                                       class="form-control form-control-lg @error('url') is-invalid @enderror" 
                                       id="url" 
                                       name="url" 
                                       value="{{ old('url', $proyecto->url) }}" 
                                       placeholder="https://github.com/tu-proyecto">
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">Enlace al repositorio o demo del proyecto</small>
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- DESCRIPCIÓN --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="descripcion" class="form-label">
                                    <i class="fas fa-align-left" style="color: #21decf;"></i> Descripción
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control form-control-lg @error('descripcion') is-invalid @enderror" 
                                          id="descripcion" 
                                          name="descripcion" 
                                          rows="4"
                                          placeholder="Describe el proyecto, tecnologías usadas, objetivos, etc."
                                          required>{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- IMAGEN (portada) --}}
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-image" style="color: #21decf;"></i> Imagen de Portada
                                </label>
                                @if($proyecto->imagen)
                                    <div class="mb-2">
                                        <img src="{{ asset('assets/img/portafolio/' . ($proyecto->imagen ?? 'default.jpg')) }}" 
                                        alt="{{ $proyecto->titulo }}"
                                        style="width: 200px; height: 100px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                        <p class="text-muted" style="font-size: 12px;">Imagen actual</p>
                                    </div>
                                @endif
                                <input type="file" 
                                       class="form-control form-control-lg @error('imagen') is-invalid @enderror" 
                                       id="imagen" 
                                       name="imagen" 
                                       accept="image/*">
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">
                                    Formatos: JPG, PNG, GIF. Tamaño máximo: 2MB
                                    @if($proyecto->imagen)
                                        <br>Deja en blanco para mantener la imagen actual.
                                    @endif
                                </small>
                                @error('imagen')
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
                                    <i class="fas fa-save me-2"></i> Actualizar Proyecto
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
                            Los proyectos con estado <strong style="color: #51cf66;">"Activo"</strong> se destacarán en tu portafolio.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card" style="padding: 15px 20px; background: rgba(255, 193, 7, 0.05); border-color: rgba(255, 193, 7, 0.15);">
                        <p class="mb-0" style="font-size: 13px; color: rgba(255,255,255,0.6);">
                            <i class="fas fa-lightbulb" style="color: #ffbb2c;"></i> 
                            Actualiza la imagen para mantener tu portafolio visualmente atractivo.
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
        const form = document.getElementById('formProyecto');
        const btn = document.getElementById('btnGuardar');
        const spinner = document.getElementById('spinner');

        form.addEventListener('submit', function() {
            btn.disabled = true;
            spinner.classList.remove('d-none');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Actualizando...';
        });

        // Validación: fecha_fin no puede ser menor que fecha_inicio
        const fechaInicio = document.getElementById('fecha_inicio');
        const fechaFin = document.getElementById('fecha_fin');

        fechaInicio.addEventListener('change', function() {
            if (fechaFin.value && fechaFin.value < this.value) {
                fechaFin.value = '';
                alert('La fecha de fin no puede ser anterior a la fecha de inicio.');
            }
            fechaFin.min = this.value;
        });

        fechaFin.addEventListener('change', function() {
            if (fechaInicio.value && this.value < fechaInicio.value) {
                this.value = '';
                alert('La fecha de fin no puede ser anterior a la fecha de inicio.');
            }
        });
    });
</script>
@endpush
@endsection