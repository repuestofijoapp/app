<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-white mb-1" style="font-family: 'Syne', sans-serif;">Configuración del Sistema
            </h1>
            <p class="text-white text-sm opacity-75">Ajustes globales y preferencias de la plataforma.</p>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert"
            style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399;">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="row g-4">

        {{-- ─── Modo Mantenimiento Blindado ────────────────────────────────── --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4"
                style="background-color: var(--surface); border: 1px solid {{ $maintenance_mode ? 'rgba(239, 68, 68, 0.4)' : 'rgba(255, 255, 255, 0.1)' }};">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background: {{ $maintenance_mode ? 'rgba(239, 68, 68, 0.2)' : 'rgba(16, 185, 129, 0.15)' }};">
                                <i class="fas {{ $maintenance_mode ? 'fa-shield-virus text-danger' : 'fa-shield-alt text-success' }} fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2" style="font-family: 'Syne', sans-serif;">
                                    Modo Mantenimiento Blindado
                                    @if($maintenance_mode)
                                        <span class="badge bg-danger text-white extra-small px-2 py-1">ACTIVO (BLOQUEO 503)</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-20 text-success extra-small px-2 py-1">DESACTIVADO (ONLINE)</span>
                                    @endif
                                </h5>
                                <p class="text-white small mb-0 opacity-75">
                                    Bloquea el acceso a visitantes, clientes y bots con respuesta blindada HTTP 503. 
                                    <strong>Los administradores siempre pueden iniciar sesión y operar el panel normalmente.</strong>
                                </p>
                            </div>
                        </div>

                        <div class="form-check form-switch fs-3 mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="maintenanceSwitch"
                                wire:click="toggleMaintenanceMode" {{ $maintenance_mode ? 'checked' : '' }}
                                style="cursor: pointer; {{ $maintenance_mode ? 'background-color: #ef4444; border-color: #ef4444;' : '' }}">
                        </div>
                    </div>

                    @if($maintenance_mode)
                        <div class="p-3 rounded-3 mb-3" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25);">
                            <div class="d-flex align-items-center gap-2 text-danger fw-bold small mb-1">
                                <i class="fas fa-exclamation-triangle"></i> La plataforma pública está bloqueada
                            </div>
                            <p class="text-white extra-small mb-0 opacity-90">
                                Cualquier usuario no autenticado que intente entrar al catálogo, inicio o rutas públicas verá la pantalla oficial de mantenimiento 503. Tu sesión de Administrador está protegida y no se ve afectada.
                            </p>
                        </div>
                    @endif

                    <div class="row g-3 pt-2 border-top border-light border-opacity-10">
                        <div class="col-md-4">
                            <label class="form-label text-white extra-small fw-bold text-uppercase">Título del Aviso</label>
                            <input type="text" class="form-control form-control-sm bg-dark bg-opacity-50 border-secondary border-opacity-25 text-white rounded-3"
                                wire:model="maintenance_title" placeholder="Ej: Estamos mejorando nuestra plataforma">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label text-white extra-small fw-bold text-uppercase">Mensaje Visible</label>
                            <input type="text" class="form-control form-control-sm bg-dark bg-opacity-50 border-secondary border-opacity-25 text-white rounded-3"
                                wire:model="maintenance_message" placeholder="Mensaje para los clientes...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-white extra-small fw-bold text-uppercase">Retorno Estimado (Opcional)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control bg-dark bg-opacity-50 border-secondary border-opacity-25 text-white rounded-start-3"
                                    wire:model="maintenance_estimated_end" placeholder="Ej: Hoy a las 18:00">
                                <button type="button" wire:click="saveMaintenanceDetails" class="btn btn-primary rounded-end-3" style="background: var(--accent-red); border:none;">
                                    <i class="fas fa-save me-1"></i> Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Módulo de Búsqueda ──────────────────────────────────────── --}}
        <div class="col-md-6">
            <div class="card border-secondary border-opacity-25 shadow-sm rounded-4 h-100"
                style="background-color: var(--surface);">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-white mb-4 d-flex align-items-center gap-2"
                        style="font-family: 'Syne', sans-serif;">
                        <i class="fas fa-search text-primary"></i> Módulo de Búsqueda
                    </h5>

                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                            style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);">
                            <div>
                                <h6 class="text-white fw-bold mb-1">Búsqueda por Placa</h6>
                                <p class="text-white small mb-0">Habilita o deshabilita la búsqueda de modelos de auto por
                                    número de placa en la vista pública.</p>
                            </div>
                            <div class="form-check form-switch fs-4 mb-0 ms-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="plateSearchSwitch"
                                    wire:click="togglePlateSearch" {{ $enable_plate_search ? 'checked' : '' }}
                                    style="cursor: pointer; {{ $enable_plate_search ? 'background-color: var(--accent-red); border-color: var(--accent-red);' : '' }}">
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                            style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);">
                            <div>
                                <h6 class="text-white fw-bold mb-1">Búsqueda por Código OEM</h6>
                                <p class="text-white small mb-0">Habilita o deshabilita el buscador superior por código OEM
                                    en la barra de navegación principal.</p>
                            </div>
                            <div class="form-check form-switch fs-4 mb-0 ms-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="oemSearchSwitch"
                                    wire:click="toggleOemSearch" {{ $enable_oem_search ? 'checked' : '' }}
                                    style="cursor: pointer; {{ $enable_oem_search ? 'background-color: var(--accent-red); border-color: var(--accent-red);' : '' }}">
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                            style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);">
                            <div>
                                <h6 class="text-white fw-bold mb-1">Selección por Modelo de Auto</h6>
                                <p class="text-white small mb-0">Habilita o deshabilita el selector de Marca, Modelo y Motor.
                                    Si Placa y Modelo están apagados, el banner ocupa todo el ancho.</p>
                            </div>
                            <div class="form-check form-switch fs-4 mb-0 ms-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="vehicleSearchSwitch"
                                    wire:click="toggleVehicleSearch" {{ $enable_vehicle_search ? 'checked' : '' }}
                                    style="cursor: pointer; {{ $enable_vehicle_search ? 'background-color: var(--accent-red); border-color: var(--accent-red);' : '' }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Control de Marcas para Venta ──────────────────────────────── --}}
        <div class="col-md-6">
            <div class="card border-secondary border-opacity-25 shadow-sm rounded-4 h-100"
                style="background-color: var(--surface);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2"
                                style="font-family: 'Syne', sans-serif;">
                                <i class="fas fa-car" style="color: var(--accent-red);"></i> Control de Marcas para Venta
                            </h5>
                            <p class="text-white opacity-50 small mb-0">
                                Pausa marcas completas mientras auditas su catálogo.
                            </p>
                        </div>
                        @if(count($disabled_makes) > 0)
                            <button wire:click="enableAllMakes" class="btn btn-sm btn-outline-success"
                                style="font-size: 0.75rem; border-radius: 8px;">
                                <i class="fas fa-check-double me-1"></i> Habilitar Todas
                            </button>
                        @endif
                    </div>

                    {{-- Badges de resumen --}}
                    @php
                        $totalWithProducts = count(array_filter($available_makes, fn($m) => $m['product_count'] > 0));
                        $disabledCount = count($disabled_makes);
                        $activeCount = max(0, $totalWithProducts - $disabledCount);
                    @endphp
                    <div class="d-flex gap-2 mb-3">
                        <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); font-weight: 600; padding: 6px 12px; border-radius: 8px; font-size: 0.75rem;">
                            <i class="fas fa-check-circle me-1"></i> {{ $activeCount }} Habilitadas para Venta
                        </span>
                        <span class="badge" style="background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); font-weight: 600; padding: 6px 12px; border-radius: 8px; font-size: 0.75rem;">
                            <i class="fas fa-pause-circle me-1"></i> {{ $disabledCount }} Pausadas
                        </span>
                    </div>

                    {{-- Selector rápido de marca --}}
                    <div class="mb-3">
                        <label class="small fw-bold text-white mb-1 d-block" style="font-size: 0.75rem; letter-spacing: 0.5px;">SELECCIONAR MARCA PARA PAUSAR / ACTIVAR</label>
                        <select wire:model.live="selected_make_to_toggle" wire:change="applyMakeFromSelect"
                            class="form-select border-0 text-white"
                            style="background: #1E293B; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem;">
                            <option value="">— Seleccionar marca en el menú —</option>
                            @foreach($available_makes as $am)
                                @php $isDis = in_array($am['name'], $disabled_makes); @endphp
                                <option value="{{ $am['name'] }}">
                                    {{ $isDis ? '🔴 [PAUSADA] ' : '🟢 [ACTIVA] ' }} {{ $am['name'] }} ({{ $am['product_count'] }} repuestos)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buscador en tiempo real de marcas --}}
                    <div class="mb-2">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text border-0" style="background: #1E293B; color: #94a3b8;">
                                <i class="fas fa-filter"></i>
                            </span>
                            <input type="text" wire:model.live="make_search_term"
                                class="form-control border-0 text-white"
                                style="background: #1E293B;"
                                placeholder="Filtrar marcas en el listado...">
                            @if(!empty($make_search_term))
                                <button class="btn btn-outline-secondary border-0" type="button" wire:click="$set('make_search_term', '')" style="background: #1E293B; color: #cbd5e1;">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Lista interactiva de marcas con scroll --}}
                    @php
                        $list = $available_makes;
                        if (!empty($make_search_term)) {
                            $st = strtoupper(trim($make_search_term));
                            $list = array_filter($list, fn($m) => str_contains($m['name'], $st));
                        }
                    @endphp

                    <div style="max-height: 240px; overflow-y: auto; padding-right: 4px;">
                        <div class="d-flex flex-column gap-2">
                            @forelse($list as $m)
                                @php $isDisabled = in_array($m['name'], $disabled_makes); @endphp
                                <div class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3"
                                    style="background: {{ $isDisabled ? 'rgba(239, 68, 68, 0.08)' : 'rgba(255,255,255,0.03)' }}; border: 1px solid {{ $isDisabled ? 'rgba(239, 68, 68, 0.3)' : 'rgba(255,255,255,0.08)' }}; transition: all .2s;">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fas {{ $isDisabled ? 'fa-ban text-danger' : 'fa-check text-success' }}" style="font-size: 0.85rem;"></i>
                                        <span class="fw-bold {{ $isDisabled ? 'text-white-50 text-decoration-line-through' : 'text-white' }}" style="font-size: 0.85rem;">
                                            {{ $m['name'] }}
                                        </span>
                                        <span class="badge" style="background: #1E293B; color: #94a3b8; font-size: 0.7rem; font-weight: normal;">
                                            {{ $m['product_count'] }} rep.
                                        </span>
                                    </div>
                                    <div>
                                        <button wire:click="toggleMake('{{ $m['name'] }}')"
                                            type="button"
                                            class="btn btn-sm"
                                            style="padding: 2px 10px; font-size: 0.72rem; font-weight: 700; border-radius: 20px; {{ $isDisabled ? 'background: rgba(239,68,68,0.25); color: #fca5a5; border: 1px solid rgba(239,68,68,0.4);' : 'background: rgba(16,185,129,0.2); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.4);' }}">
                                            @if($isDisabled)
                                                <i class="fas fa-eye-slash me-1"></i> PAUSADA
                                            @else
                                                <i class="fas fa-check me-1"></i> ACTIVA
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3 text-white opacity-50 small">
                                    No se encontraron marcas con "{{ $make_search_term }}"
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>


        {{-- ─── Banner / Slider Promocional ────────────────────────────── --}}
        <div class="col-12">
            <div class="card border-secondary border-opacity-25 shadow-sm rounded-4"
                style="background-color: var(--surface);">
                <div class="card-body p-4">

                    <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2"
                        style="font-family: 'Syne', sans-serif;">
                        <i class="fas fa-images" style="color: var(--accent-red);"></i> Banner Promocional Principal
                    </h5>
                    <p class="text-white opacity-50 small mb-4">
                        Las imágenes se muestran como un slider automático en la página de búsqueda principal.
                        Tamaño recomendado: <strong>900 × 380 px</strong>.
                    </p>

                    {{-- ── Formulario añadir slide ──────────────────────── --}}
                    <div class="p-4 rounded-4 mb-4"
                        style="background: rgba(139,92,246,0.06); border: 1px dashed rgba(139,92,246,0.35);">
                        <h6 class="text-white fw-bold mb-3"><i
                                class="fas fa-plus-circle me-2 text-purple-glow"></i>Añadir nuevo slide</h6>

                        <div class="row g-3">
                            {{-- Imagen --}}
                            <div class="col-12">
                                <label class="small fw-bold text-white mb-1 d-block">IMAGEN DEL BANNER *</label>
                                <input type="file" wire:model="newSlideImage" accept="image/*"
                                    class="form-control border-0 text-white"
                                    style="background:#1E293B; border-radius:10px; padding:10px;">
                                <div wire:loading wire:target="newSlideImage" class="text-info small mt-1">
                                    <i class="fas fa-spinner fa-spin me-1"></i> Subiendo imagen...
                                </div>
                                @error('newSlideImage') <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror

                                @if($newSlideImage)
                                    <div class="mt-2">
                                        <img src="{{ $newSlideImage->temporaryUrl() }}" class="rounded-3 shadow"
                                            style="max-height:120px; object-fit:cover; border:2px solid rgba(139,92,246,0.4);">
                                    </div>
                                @endif
                            </div>

                            {{-- Texto opcional --}}
                            <div class="col-md-6">
                                <label class="small fw-bold text-white mb-1 d-block">TÍTULO (opcional)</label>
                                <input type="text" wire:model="newSlideTitle" class="form-control border-0 text-white"
                                    style="background:#1E293B; border-radius:10px;"
                                    placeholder="Ej: ¡Oferta de temporada!">
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-white mb-1 d-block">SUBTÍTULO (opcional)</label>
                                <input type="text" wire:model="newSlideSubtitle"
                                    class="form-control border-0 text-white"
                                    style="background:#1E293B; border-radius:10px;"
                                    placeholder="Ej: Hasta 30% en metales de motor">
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-white mb-1 d-block">TEXTO DEL BOTÓN
                                    (opcional)</label>
                                <input type="text" wire:model="newSlideBtnText" class="form-control border-0 text-white"
                                    style="background:#1E293B; border-radius:10px;" placeholder="Ej: VER OFERTAS">
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-white mb-1 d-block">URL DEL BOTÓN (opcional)</label>
                                <input type="url" wire:model="newSlideBtnUrl" class="form-control border-0 text-white"
                                    style="background:#1E293B; border-radius:10px;" placeholder="https://...">
                            </div>

                            <div class="col-12 text-end">
                                <button wire:click="addSlide"
                                    class="btn btn-purple-glow px-4 py-2 fw-bold text-white rounded-3"
                                    wire:loading.attr="disabled" wire:target="addSlide">
                                    <span wire:loading.remove wire:target="addSlide">
                                        <i class="fas fa-plus me-2"></i> Añadir Slide
                                    </span>
                                    <span wire:loading wire:target="addSlide">
                                        <i class="fas fa-spinner fa-spin me-2"></i> Guardando...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- ── Lista de slides actuales ─────────────────────── --}}
                    @if(count($slides) === 0)
                        <div class="text-center py-5 text-white opacity-40">
                            <i class="fas fa-images fa-3x mb-3 d-block"></i>
                            <p class="small">No hay slides configurados. Añade el primero arriba.</p>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($slides as $idx => $slide)
                                <div class="col-12" wire:key="slide-{{ $slide['id'] }}">
                                    <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                                        style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,{{ $slide['active'] ? '0.12' : '0.05' }});">

                                        {{-- Preview imagen --}}
                                        <div style="flex-shrink:0;">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($slide['image_path']) }}"
                                                class="rounded-2 shadow"
                                                style="width:110px; height:62px; object-fit:cover; {{ !$slide['active'] ? 'opacity:0.35;' : '' }}">
                                        </div>

                                        {{-- Info --}}
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="text-white fw-bold small text-truncate">
                                                {{ $slide['title'] ?: '(Sin título)' }}
                                            </div>
                                            <div class="text-gray-400 text-xs text-truncate">
                                                {{ $slide['subtitle'] ?: '' }}
                                            </div>
                                            <div class="mt-1">
                                                @if($slide['active'])
                                                    <span class="badge rounded-pill"
                                                        style="background:rgba(16,185,129,0.2); color:#34d399; font-size:0.7rem;">
                                                        <i class="fas fa-circle me-1" style="font-size:0.5rem;"></i>Activo
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill"
                                                        style="background:rgba(255,255,255,0.08); color:#9ca3af; font-size:0.7rem;">
                                                        <i class="fas fa-circle me-1" style="font-size:0.5rem;"></i>Oculto
                                                    </span>
                                                @endif
                                                <span class="ms-2 text-gray-400" style="font-size:0.7rem;">Slide
                                                    {{ $idx + 1 }}</span>
                                            </div>
                                        </div>

                                        {{-- Acciones --}}
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            {{-- Mover arriba/abajo --}}
                                            <button wire:click="moveUp({{ $slide['id'] }})"
                                                class="btn btn-sm btn-outline-secondary border-0 text-white p-1"
                                                title="Mover arriba" {{ $idx === 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-chevron-up"></i>
                                            </button>
                                            <button wire:click="moveDown({{ $slide['id'] }})"
                                                class="btn btn-sm btn-outline-secondary border-0 text-white p-1"
                                                title="Mover abajo" {{ $idx === count($slides) - 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-chevron-down"></i>
                                            </button>

                                            {{-- Toggle activo --}}
                                            <button wire:click="toggleSlide({{ $slide['id'] }})"
                                                class="btn btn-sm border-0 p-1 {{ $slide['active'] ? 'text-success' : 'text-secondary' }}"
                                                title="{{ $slide['active'] ? 'Ocultar' : 'Mostrar' }}">
                                                <i class="fas {{ $slide['active'] ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                            </button>

                                            {{-- Eliminar --}}
                                            <button wire:click="deleteSlide({{ $slide['id'] }})"
                                                wire:confirm="¿Eliminar este slide? Esta acción no se puede deshacer."
                                                class="btn btn-sm border-0 text-danger p-1" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- ─── Banner de Categorías (Cuadrícula 2x2) ────────────────────── --}}
        <div class="col-12">
            <div class="card border-secondary border-opacity-25 shadow-sm rounded-4"
                style="background-color: var(--surface);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                        <div>
                            <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2"
                                style="font-family: 'Syne', sans-serif;">
                                <i class="fas fa-th-large" style="color: var(--accent-red);"></i> Banner de Categorías (Cuadrícula 2x2)
                            </h5>
                            <p class="text-white opacity-50 small mb-0">
                                Configura las 4 tarjetas horizontales destacadas debajo del banner principal (título, subtítulo, categoría destino e imagen).
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="small text-white opacity-75">Mostrar en Home</span>
                            <div class="form-check form-switch fs-4 mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="homeCatGridSwitch"
                                    wire:click="toggleHomeCategoryGrid" {{ $enable_home_category_grid ? 'checked' : '' }}
                                    style="cursor: pointer; {{ $enable_home_category_grid ? 'background-color: var(--accent-red); border-color: var(--accent-red);' : '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach($home_category_cards as $idx => $card)
                            <div class="col-md-6" wire:key="cat-card-cfg-{{ $idx }}">
                                <div class="p-3 rounded-4 h-100"
                                    style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-danger bg-opacity-25 text-white px-2 py-1" style="font-size:0.72rem;">
                                                Tarjeta #{{ $idx + 1 }}
                                            </span>
                                            <label class="d-flex align-items-center gap-1 small text-white opacity-75 mb-0" style="cursor:pointer; font-size:0.75rem;">
                                                <input type="checkbox" wire:model="home_category_cards.{{ $idx }}.enabled"
                                                    class="form-check-input mt-0"
                                                    style="cursor:pointer;">
                                                <span>{{ ($card['enabled'] ?? true) ? 'Habilitada' : 'Próximamente' }}</span>
                                            </label>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            @if(isset($categoryCardImages[$idx]) && $categoryCardImages[$idx])
                                                <img src="{{ $categoryCardImages[$idx]->temporaryUrl() }}"
                                                    style="width:48px; height:36px; object-fit:contain; background:#0d1520; border-radius:6px; padding:2px;">
                                            @elseif(!empty($card['image_path']))
                                                <img src="{{ asset($card['image_path']) }}"
                                                    style="width:48px; height:36px; object-fit:contain; background:#0d1520; border-radius:6px; padding:2px;">
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-12">
                                            <label class="small text-white opacity-75 mb-1 d-block">Título</label>
                                            <input type="text" wire:model="home_category_cards.{{ $idx }}.title"
                                                class="form-control form-control-sm border-0 text-white"
                                                style="background:#1E293B; border-radius:8px;">
                                        </div>
                                        <div class="col-12">
                                            <label class="small text-white opacity-75 mb-1 d-block">Subtítulo corto</label>
                                            <input type="text" wire:model="home_category_cards.{{ $idx }}.subtitle"
                                                class="form-control form-control-sm border-0 text-white"
                                                style="background:#1E293B; border-radius:8px;">
                                        </div>
                                        <div class="col-md-7">
                                            <label class="small text-white opacity-75 mb-1 d-block">Categoría destino</label>
                                            <select wire:model="home_category_cards.{{ $idx }}.category_id"
                                                class="form-select form-select-sm border-0 text-white"
                                                style="background:#1E293B; border-radius:8px;">
                                                @foreach($allCategories as $catOpt)
                                                    <option value="{{ $catOpt->id }}">
                                                        {{ $catOpt->parent ? $catOpt->parent->name . ' › ' : '' }}{{ $catOpt->name }} (ID:{{ $catOpt->id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="small text-white opacity-75 mb-1 d-block">Imagen (PNG/WEBP)</label>
                                            <input type="file" wire:model="categoryCardImages.{{ $idx }}" accept="image/*"
                                                class="form-control form-control-sm border-0 text-white"
                                                style="background:#1E293B; border-radius:8px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-end mt-4">
                        <button type="button" wire:click="saveHomeCategoryCards"
                            class="btn btn-primary px-4 py-2 fw-bold rounded-3"
                            style="background: var(--accent-red); border: none;"
                            wire:loading.attr="disabled" wire:target="saveHomeCategoryCards,categoryCardImages">
                            <span wire:loading.remove wire:target="saveHomeCategoryCards">
                                <i class="fas fa-save me-2"></i> Guardar Tarjetas de Categorías
                            </span>
                            <span wire:loading wire:target="saveHomeCategoryCards">
                                <i class="fas fa-spinner fa-spin me-2"></i> Guardando...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Novedades / Featured Products ────────────────────────────── --}}
        <div class="col-12">
            <div class="card border-secondary border-opacity-25 shadow-sm rounded-4"
                style="background-color: var(--surface);">
                <div class="card-body p-4">

                    <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2"
                        style="font-family: 'Syne', sans-serif;">
                        <i class="fas fa-star text-warning"></i> Novedades en RepuestoFijo
                    </h5>
                    <p class="text-white opacity-50 small mb-4">
                        Selecciona los productos que aparecerán en el carrusel de novedades en la página principal.
                    </p>

                    {{-- ── Buscador para añadir producto ────────────────────── --}}
                    <div class="p-4 rounded-4 mb-4"
                        style="background: rgba(16,185,129,0.06); border: 1px dashed rgba(16,185,129,0.35);">
                        <h6 class="text-white fw-bold mb-3"><i class="fas fa-search me-2 text-success"></i>Añadir producto a novedades</h6>
                        
                        <div class="position-relative">
                            <input type="text" wire:model.live.debounce.300ms="productSearchQuery"
                                class="form-control border-0 text-white w-100"
                                style="background:#1E293B; border-radius:10px; padding:12px 15px;"
                                placeholder="Busca por nombre, código OEM o proveedor (mínimo 3 letras)...">

                            @if(strlen($productSearchQuery) >= 3)
                                <div class="position-absolute w-100 mt-2 rounded-3 shadow-lg z-3 overflow-hidden"
                                    style="background: #1E293B; border: 1px solid rgba(255,255,255,0.1); max-height: 300px; overflow-y: auto;">
                                    @if(count($productSearchResults) > 0)
                                        <div class="list-group list-group-flush">
                                            @foreach($productSearchResults as $prod)
                                                <button wire:click="addFeaturedProduct({{ $prod['id'] }})" class="list-group-item list-group-item-action bg-transparent border-bottom text-white text-start px-4 py-3" style="border-color: rgba(255,255,255,0.05) !important;">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="{{ $prod['image_path'] ? asset('storage/' . $prod['image_path']) : 'https://via.placeholder.com/50?text=Sin+Foto' }}" alt="img" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                                        <div>
                                                            <div class="fw-bold small">{{ $prod['name'] }}</div>
                                                            <div class="text-gray-400" style="font-size: 0.75rem;">
                                                                OEM: {{ $prod['oem_code'] }} | REF: {{ $prod['supplier_code'] }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </button>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="p-3 text-center text-gray-400 small">
                                            No se encontraron productos que coincidan.
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- ── Lista de novedades actuales ──────────────────────── --}}
                    @if(count($featuredProducts) === 0)
                        <div class="text-center py-5 text-white opacity-40">
                            <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                            <p class="small">No hay productos destacados. Busca y selecciona uno arriba.</p>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($featuredProducts as $idx => $fp)
                                <div class="col-12" wire:key="fp-{{ $fp['id'] }}">
                                    <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                                        style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,{{ $fp['active'] ? '0.12' : '0.05' }});">

                                        {{-- Preview imagen producto --}}
                                        <div style="flex-shrink:0;">
                                            <img src="{{ $fp['product']['image_path'] ? asset('storage/' . $fp['product']['image_path']) : 'https://via.placeholder.com/60?text=No+Foto' }}"
                                                class="rounded-2 shadow"
                                                style="width:60px; height:60px; object-fit:cover; {{ !$fp['active'] ? 'opacity:0.35;' : '' }}">
                                        </div>

                                        {{-- Info --}}
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="text-white fw-bold small text-truncate">
                                                {{ $fp['product']['name'] }}
                                            </div>
                                            <div class="text-gray-400 text-xs text-truncate">
                                                OEM: {{ $fp['product']['oem_code'] ?? 'N/A' }} | Proveedor: {{ $fp['product']['supplier_code'] ?? 'N/A' }}
                                            </div>
                                            <div class="mt-1">
                                                @if($fp['active'])
                                                    <span class="badge rounded-pill" style="background:rgba(16,185,129,0.2); color:#34d399; font-size:0.7rem;">
                                                        <i class="fas fa-circle me-1" style="font-size:0.5rem;"></i>Activo
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill" style="background:rgba(255,255,255,0.08); color:#9ca3af; font-size:0.7rem;">
                                                        <i class="fas fa-circle me-1" style="font-size:0.5rem;"></i>Oculto
                                                    </span>
                                                @endif
                                                <span class="ms-2 text-gray-400" style="font-size:0.7rem;">Orden {{ $idx + 1 }}</span>
                                            </div>
                                        </div>

                                        {{-- Acciones --}}
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            {{-- Mover arriba/abajo --}}
                                            <button wire:click="moveUpFeatured({{ $fp['id'] }})"
                                                class="btn btn-sm btn-outline-secondary border-0 text-white p-1"
                                                title="Mover arriba" {{ $idx === 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-chevron-up"></i>
                                            </button>
                                            <button wire:click="moveDownFeatured({{ $fp['id'] }})"
                                                class="btn btn-sm btn-outline-secondary border-0 text-white p-1"
                                                title="Mover abajo" {{ $idx === count($featuredProducts) - 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-chevron-down"></i>
                                            </button>

                                            {{-- Toggle activo --}}
                                            <button wire:click="toggleFeaturedProduct({{ $fp['id'] }})"
                                                class="btn btn-sm border-0 p-1 {{ $fp['active'] ? 'text-success' : 'text-secondary' }}"
                                                title="{{ $fp['active'] ? 'Ocultar' : 'Mostrar' }}">
                                                <i class="fas {{ $fp['active'] ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                            </button>

                                            {{-- Eliminar --}}
                                            <button wire:click="deleteFeaturedProduct({{ $fp['id'] }})"
                                                wire:confirm="¿Quitar este producto de novedades?"
                                                class="btn btn-sm border-0 text-danger p-1" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>
</div>