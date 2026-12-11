@php
    $editando = isset($servicio) && $servicio;
    $iconoActual = old('icono', $editando ? $servicio->icono : 'bi bi-code-slash');
    $enlacesExistentes = $editando ? $servicio->enlaces->keyBy('id') : collect();

    $enlaces = old('enlaces', $editando
        ? $servicio->enlaces->map(fn ($enlace) => [
            'id'          => $enlace->id,
            'titulo'      => $enlace->titulo,
            'url'         => $enlace->url,
            'descripcion' => $enlace->descripcion,
            'imagen_url'  => $enlace->imagen_url,
        ])->values()->all()
        : []);

    $enlaces = array_values($enlaces);
    $siguienteIndice = count($enlaces);

    $iconos = [
        'bi bi-code-slash' => 'Desarrollo web / Código',
        'bi bi-wifi'       => 'Servicio de internet',
        'bi bi-tools'      => 'Servicio técnico',
        'bi bi-router'     => 'Administración de redes',
        'bi bi-server'     => 'Administración de servidores',
        'bi bi-shield-lock'=> 'Seguridad informática',
        'bi bi-bezier'     => 'Diseño gráfico',
        'bi bi-cloud'      => 'Servicios en la nube',
        'bi bi-pc-display' => 'Equipos y computadoras',
        'bi bi-headset'    => 'Soporte y atención',
        'bi bi-gear'       => 'Mantenimiento',
        'bi bi-briefcase'  => 'Servicio general',
    ];

    if (!array_key_exists($iconoActual, $iconos)) {
        $iconos[$iconoActual] = 'Icono personalizado (' . $iconoActual . ')';
    }
@endphp

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="content-card" style="padding: 30px;">
                {{-- HEADER --}}
                <div class="card-header-custom" style="border-bottom: 2px solid rgba(33, 222, 207, 0.2); padding-bottom: 15px; margin-bottom: 25px;">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="background: rgba(33, 222, 207, 0.1); padding: 12px 15px; border-radius: 12px;">
                            <i class="fas fa-concierge-bell" style="font-size: 28px; color: #21decf;"></i>
                        </div>
                        <div>
                            <span class="card-title" style="font-size: 22px; font-weight: 700;">
                                {{ $editando ? 'Editar Servicio' : 'Nuevo Servicio' }}
                            </span>
                            <p class="text-muted" style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.6);">
                                {{ $editando ? 'Actualiza la información, enlaces e imágenes del servicio' : 'Publica uno de los servicios que realizas en tu portafolio' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIO --}}
                <form method="POST" action="{{ $action }}" id="formServicio" enctype="multipart/form-data">
                    @csrf
                    @if($method !== 'POST')
                        @method($method)
                    @endif

                    {{-- Conserva los enlaces marcados para eliminar si la validación falla --}}
                    @foreach(old('enlaces_eliminar', []) as $idEliminar)
                        <input type="hidden" name="enlaces_eliminar[]" value="{{ $idEliminar }}">
                    @endforeach

                    <div class="row g-4">
                        <div class="col-12 col-md-8">
                            <div class="form-group">
                                <label for="titulo" class="form-label">
                                    <i class="fas fa-heading" style="color: #21decf;"></i> Nombre del Servicio
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control form-control-lg @error('titulo') is-invalid @enderror"
                                       id="titulo"
                                       name="titulo"
                                       value="{{ old('titulo', $editando ? $servicio->titulo : '') }}"
                                       placeholder="Ej: Desarrollo Web"
                                       required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label for="estado" class="form-label">
                                    <i class="fas fa-toggle-on" style="color: #21decf;"></i> Estado
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg @error('estado') is-invalid @enderror"
                                        id="estado"
                                        name="estado"
                                        required>
                                    <option value="activo" @selected(old('estado', $editando ? $servicio->estado : 'activo') === 'activo')>Activo (visible)</option>
                                    <option value="inactivo" @selected(old('estado', $editando ? $servicio->estado : 'activo') === 'inactivo')>Inactivo (oculto)</option>
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="icono" class="form-label">
                                    <i class="fas fa-icons" style="color: #21decf;"></i> Icono
                                </label>
                                <select class="form-select form-select-lg @error('icono') is-invalid @enderror"
                                        id="icono"
                                        name="icono">
                                    @foreach($iconos as $clase => $nombre)
                                        <option value="{{ $clase }}" @selected($iconoActual === $clase)>{{ $nombre }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">
                                    Icono que se mostrará en la tarjeta del servicio.
                                </small>
                                @error('icono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="orden" class="form-label">
                                    <i class="fas fa-sort-numeric-down" style="color: #21decf;"></i> Orden
                                </label>
                                <input type="number"
                                       class="form-control form-control-lg @error('orden') is-invalid @enderror"
                                       id="orden"
                                       name="orden"
                                       min="0"
                                       max="9999"
                                       value="{{ old('orden', $editando ? $servicio->orden : 0) }}">
                                @error('orden')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label class="form-label">&nbsp;</label>
                                <div style="height: 50px; display: flex; align-items: center;">
                                    <span style="font-size: 32px; color: #21decf;">
                                        <i id="iconoPreview" class="{{ $iconoActual }}"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="descripcion" class="form-label">
                                    <i class="fas fa-align-left" style="color: #21decf;"></i> Descripción
                                </label>
                                <textarea class="form-control form-control-lg @error('descripcion') is-invalid @enderror"
                                          id="descripcion"
                                          name="descripcion"
                                          rows="4"
                                          placeholder="Describe qué incluye este servicio...">{{ old('descripcion', $editando ? $servicio->descripcion : '') }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="url" class="form-label">
                                    <i class="fas fa-link" style="color: #21decf;"></i> Enlace principal
                                    <span class="text-muted" style="font-weight: normal;">(opcional)</span>
                                </label>
                                <input type="url"
                                       class="form-control form-control-lg @error('url') is-invalid @enderror"
                                       id="url"
                                       name="url"
                                       value="{{ old('url', $editando ? $servicio->url : '') }}"
                                       placeholder="https://ejemplo.com">
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">
                                    Enlace general del servicio. Para varios enlaces usa la sección de abajo.
                                </small>
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- IMAGEN PRINCIPAL --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="imagen" class="form-label">
                                    <i class="fas fa-image" style="color: #21decf;"></i> Imagen principal
                                    <span class="text-muted" style="font-weight: normal;">(opcional)</span>
                                </label>
                                <input type="file"
                                       class="form-control form-control-lg @error('imagen') is-invalid @enderror"
                                       id="imagen"
                                       name="imagen"
                                       accept="image/*"
                                       onchange="mostrarPrevia(this)">
                                <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">
                                    JPG, PNG, WEBP o GIF. Máximo 4 MB.
                                </small>
                                @if($editando && $servicio->imagen_url)
                                    <small class="text-muted" style="font-size: 12px; color: rgba(255, 255, 255, 0.6);">
                                        Deja en blanco para conservar la imagen actual.
                                    </small>
                                @endif
                                <div class="mt-3">
                                    <img class="previsualizacion"
                                         src="{{ $editando && $servicio->imagen_url ? $servicio->imagen_url : '' }}"
                                         alt="Vista previa"
                                         style="width: 220px; height: 130px; object-fit: cover; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); {{ $editando && $servicio->imagen_url ? '' : 'display: none;' }}">
                                </div>
                                @error('imagen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- ENLACES CON VISTA PREVIA --}}
                        <div class="col-12">
                            <hr style="border-color: rgba(255,255,255,0.08); margin: 10px 0 20px;">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <span class="form-label" style="font-size: 16px; margin-bottom: 0;">
                                        <i class="fas fa-link" style="color: #21decf;"></i> Enlaces del servicio
                                    </span>
                                    <p class="text-muted mb-0" style="font-size: 12px; color: rgba(255,255,255,0.6);">
                                        Agrega enlaces con una imagen de vista previa (por ejemplo, tus proyectos web).
                                    </p>
                                </div>
                                <button type="button" class="btn btn-primary px-4" id="btnAgregarEnlace">
                                    <i class="fas fa-plus-circle me-2"></i> Agregar enlace
                                </button>
                            </div>

                            @error('enlaces')
                                <div class="alert alert-danger" style="border-radius: 10px;">{{ $message }}</div>
                            @enderror

                            <div id="enlacesContainer">
                                @foreach($enlaces as $indice => $enlace)
                                    @php
                                        $imagenActual = $enlace['imagen_url']
                                            ?? (isset($enlace['id']) && $enlacesExistentes->has($enlace['id'])
                                                ? $enlacesExistentes[$enlace['id']]->imagen_url
                                                : null);
                                    @endphp
                                    <div class="enlace-item" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 18px; margin-bottom: 15px;">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <strong style="color: #21decf; font-size: 13px;">
                                                Enlace #<span class="numero-enlace">{{ $loop->iteration }}</span>
                                            </strong>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-quitar-enlace">
                                                <i class="fas fa-trash-alt"></i> Quitar
                                            </button>
                                        </div>

                                        <input type="hidden" name="enlaces[{{ $indice }}][id]" value="{{ $enlace['id'] ?? '' }}">

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Título del enlace</label>
                                                <input type="text"
                                                       class="form-control form-control-lg"
                                                       name="enlaces[{{ $indice }}][titulo]"
                                                       value="{{ $enlace['titulo'] ?? '' }}"
                                                       placeholder="Ej: Sistema de Inventarios">
                                                @error("enlaces.$indice.titulo")
                                                    <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">URL del enlace</label>
                                                <input type="url"
                                                       class="form-control form-control-lg"
                                                       name="enlaces[{{ $indice }}][url]"
                                                       value="{{ $enlace['url'] ?? '' }}"
                                                       placeholder="https://ejemplo.com">
                                                @error("enlaces.$indice.url")
                                                    <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Descripción breve (opcional)</label>
                                                <input type="text"
                                                       class="form-control form-control-lg"
                                                       name="enlaces[{{ $indice }}][descripcion]"
                                                       value="{{ $enlace['descripcion'] ?? '' }}"
                                                       placeholder="Ej: Sistema web desarrollado con Laravel">
                                                @error("enlaces.$indice.descripcion")
                                                    <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Imagen de vista previa (opcional)</label>
                                                <input type="file"
                                                       class="form-control form-control-lg"
                                                       name="enlaces[{{ $indice }}][imagen]"
                                                       accept="image/*"
                                                       onchange="mostrarPrevia(this)">
                                                <img class="previsualizacion mt-2"
                                                     src="{{ $imagenActual ?: '' }}"
                                                     alt="Vista previa del enlace"
                                                     style="width: 160px; height: 90px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1); {{ $imagenActual ? '' : 'display: none;' }}">
                                                @error("enlaces.$indice.imagen")
                                                    <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div id="sinEnlaces" class="text-center text-muted" style="padding: 20px 0; {{ count($enlaces) > 0 ? 'display: none;' : '' }}">
                                <i class="fas fa-link" style="font-size: 22px; display: block; margin-bottom: 8px;"></i>
                                Todavía no hay enlaces. Usa el botón "Agregar enlace" para crear el primero.
                            </div>
                        </div>

                        <div class="col-12">
                            <hr style="border-color: rgba(255,255,255,0.08); margin: 10px 0 20px;">
                        </div>

                        <div class="col-12">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <a href="{{ route('servicios.index') }}" class="btn btn-secondary btn-lg px-4">
                                    <i class="fas fa-arrow-left me-2"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg px-5" id="btnGuardar">
                                    <i class="fas fa-save me-2"></i> {{ $editando ? 'Actualizar Servicio' : 'Guardar Servicio' }}
                                    <span class="spinner-border spinner-border-sm d-none" role="status" id="spinner"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="content-card mt-3" style="padding: 15px 20px; background: rgba(33, 222, 207, 0.05); border-color: rgba(33, 222, 207, 0.15);">
                <p class="mb-0" style="font-size: 13px; color: rgba(255,255,255,0.6);">
                    <i class="fas fa-lightbulb" style="color: #21decf;"></i>
                    Los servicios activos aparecen en la sección <strong style="color: #21decf;">"My Services"</strong> del portafolio. Al abrir un servicio, los visitantes podrán ver sus enlaces y las imágenes de vista previa.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Plantilla para nuevos enlaces --}}
<template id="enlaceTemplate">
    <div class="enlace-item" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 18px; margin-bottom: 15px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <strong style="color: #21decf; font-size: 13px;">
                Enlace #<span class="numero-enlace"></span>
            </strong>
            <button type="button" class="btn btn-sm btn-outline-danger btn-quitar-enlace">
                <i class="fas fa-trash-alt"></i> Quitar
            </button>
        </div>

        <input type="hidden" name="enlaces[__INDEX__][id]" value="">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Título del enlace</label>
                <input type="text" class="form-control form-control-lg" name="enlaces[__INDEX__][titulo]" placeholder="Ej: Sistema de Inventarios">
            </div>

            <div class="col-md-6">
                <label class="form-label">URL del enlace</label>
                <input type="url" class="form-control form-control-lg" name="enlaces[__INDEX__][url]" placeholder="https://ejemplo.com">
            </div>

            <div class="col-md-6">
                <label class="form-label">Descripción breve (opcional)</label>
                <input type="text" class="form-control form-control-lg" name="enlaces[__INDEX__][descripcion]" placeholder="Ej: Sistema web desarrollado con Laravel">
            </div>

            <div class="col-md-6">
                <label class="form-label">Imagen de vista previa (opcional)</label>
                <input type="file" class="form-control form-control-lg" name="enlaces[__INDEX__][imagen]" accept="image/*" onchange="mostrarPrevia(this)">
                <img class="previsualizacion mt-2" src="" alt="Vista previa del enlace" style="width: 160px; height: 90px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1); display: none;">
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>
    function mostrarPrevia(input) {
        const contenedor = input.closest('.form-group') || input.parentElement;
        const imagen = contenedor.querySelector('img.previsualizacion');

        if (!imagen || !input.files || !input.files[0]) {
            return;
        }

        imagen.src = URL.createObjectURL(input.files[0]);
        imagen.style.display = 'block';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formServicio');
        const contenedor = document.getElementById('enlacesContainer');
        const plantilla = document.getElementById('enlaceTemplate');
        const btnAgregar = document.getElementById('btnAgregarEnlace');
        const sinEnlaces = document.getElementById('sinEnlaces');
        const btnGuardar = document.getElementById('btnGuardar');
        const spinner = document.getElementById('spinner');
        const selectIcono = document.getElementById('icono');
        const iconoPreview = document.getElementById('iconoPreview');

        let siguienteIndice = {{ $siguienteIndice }};

        function actualizarNumeros() {
            const items = contenedor.querySelectorAll('.enlace-item');
            items.forEach((item, posicion) => {
                const numero = item.querySelector('.numero-enlace');
                if (numero) {
                    numero.textContent = posicion + 1;
                }
            });

            if (sinEnlaces) {
                sinEnlaces.style.display = items.length > 0 ? 'none' : 'block';
            }
        }

        function agregarEnlace() {
            const html = plantilla.innerHTML.replace(/__INDEX__/g, siguienteIndice);
            siguienteIndice++;
            contenedor.insertAdjacentHTML('beforeend', html);
            actualizarNumeros();
        }

        btnAgregar.addEventListener('click', agregarEnlace);

        contenedor.addEventListener('click', function (event) {
            const boton = event.target.closest('.btn-quitar-enlace');

            if (!boton) {
                return;
            }

            const item = boton.closest('.enlace-item');
            const id = item.querySelector('input[name$="[id]"]').value;

            if (id) {
                if (!confirm('¿Quieres eliminar este enlace al guardar los cambios?')) {
                    return;
                }

                const eliminado = document.createElement('input');
                eliminado.type = 'hidden';
                eliminado.name = 'enlaces_eliminar[]';
                eliminado.value = id;
                form.appendChild(eliminado);
            }

            item.remove();
            actualizarNumeros();
        });

        if (selectIcono && iconoPreview) {
            selectIcono.addEventListener('change', function () {
                iconoPreview.className = this.value;
            });
        }

        form.addEventListener('submit', function () {
            btnGuardar.disabled = true;
            spinner.classList.remove('d-none');
            btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Guardando...';
        });

        actualizarNumeros();
    });
</script>
@endpush
