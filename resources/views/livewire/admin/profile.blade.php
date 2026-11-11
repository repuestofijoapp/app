<div class="profile-container container-fluid">
    <style>
        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }
        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }
        .profile-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            height: fit-content;
        }
        .profile-avatar-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .profile-avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background-size: cover;
            background-position: center;
            border: 4px solid var(--accent-red);
            box-shadow: 0 0 20px var(--accent-red-glow);
        }
        .input-group {
            margin-bottom: 1.5rem;
        }
        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 600;
        }
        .input-group input {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            color: #fff;
            transition: all 0.3s;
        }
        .input-group input:focus {
            outline: none;
            border-color: var(--accent-red);
            box-shadow: 0 0 0 2px var(--accent-red-glow);
        }
        .btn-save {
            background: var(--accent-red);
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            font-family: 'Syne', sans-serif;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px var(--accent-red-glow);
        }
        /* ── Passkeys ── */
        .passkey-section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            margin-top: 2rem;
        }
        .passkey-row {
            transition: background 0.2s;
        }
        .passkey-row:hover {
            background: rgba(255,255,255,0.03);
            border-radius: 10px;
        }
        .passkey-icon {
            width: 38px; height: 38px;
            background: rgba(190,60,59,0.15);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--accent-red);
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .passkey-delete-btn {
            background: rgba(255,80,80,0.08);
            border: 1px solid rgba(255,80,80,0.2);
            color: #ff7a7a;
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
            font-size: 0.75rem;
        }
        .passkey-delete-btn:hover {
            background: rgba(255,80,80,0.2);
            border-color: rgba(255,80,80,0.5);
        }
        .passkey-add-row {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            margin-top: 1.25rem;
        }
        .passkey-name-input {
            flex: 1;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            color: #fff;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }
        .passkey-name-input:focus {
            outline: none;
            border-color: var(--accent-red);
        }
        .passkey-name-input::placeholder { color: rgba(255,255,255,0.35); }
        .btn-add-passkey {
            background: var(--accent-red);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.65rem 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Syne', sans-serif;
            font-size: 0.85rem;
            white-space: nowrap;
            display: flex; align-items: center; gap: 0.4rem;
        }
        .btn-add-passkey:hover { transform: translateY(-1px); box-shadow: 0 4px 14px var(--accent-red-glow); }
        .btn-add-passkey:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .section-title {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .section-title i {
            color: var(--accent-red);
        }
        .file-upload-label {
            display: inline-block;
            background: var(--surface2);
            border: 1px dashed var(--muted);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .file-upload-label:hover {
            border-color: var(--accent-red);
            color: #fff;
        }
        input[type="file"] {
            display: none;
        }
    </style>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="h2 fw-bold text-white mb-1" style="font-family: 'Syne', sans-serif; letter-spacing: -0.5px;">Mi Perfil</h1>
            <p class="text-white">Gestiona tu información personal y configuración de cuenta.</p>
        </div>       
    </div>

    <div class="profile-grid">
        {{-- Left Column: Avatar & Basic Info --}}
        <div class="profile-card">
            <h2 class="section-title fw-bold"><i class="fas fa-user-circle"></i> Información General</h2>            
            <form wire:submit.prevent="updateProfile">
                <div class="profile-avatar-wrapper">
                    @if ($photo)
                        <div class="profile-avatar-preview" style="background-image: url('{{ $photo->temporaryUrl() }}')"></div>
                    @elseif (auth()->user()->profile_photo_path)
                        <div class="profile-avatar-preview" style="background-image: url('{{ Storage::url(auth()->user()->profile_photo_path) }}')"></div>
                    @else
                        <div class="profile-avatar-preview" style="background-image: url('https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=7F9CF5&background=1A2235&bold=true&size=300')"></div>
                    @endif

                    <label class="file-upload-label">
                        <i class="fas fa-camera mr-2"></i> Cambiar Foto
                        <input type="file" wire:model="photo">
                    </label>
                    <div wire:loading wire:target="photo" class="text-xs text-accent-red">Subiendo...</div>
                    @error('photo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label>Nombre de Usuario</label>
                    <input type="text" wire:model="name">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label>Correo Electrónico</label>
                    <input type="email" wire:model="email" disabled style="opacity: 0.6; cursor: not-allowed;">
                    <label>El correo no se puede cambiar por seguridad.</label>
                </div>

                <button type="submit" class="btn-save" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateProfile">Guardar Cambios</span>
                    <span wire:loading wire:target="updateProfile">Guardando...</span>
                </button>
            </form>
        </div>

        {{-- Right Column: Security --}}
        <div class="profile-card">
            <h2 class="section-title fw-bold"><i class="fas fa-shield-alt"></i> Seguridad</h2>
            <p class="text-white text-sm mb-6">Actualiza tu contraseña para mantener tu cuenta segura.</p>

            <form wire:submit.prevent="updatePassword">
                <div class="input-group">
                    <label>Nueva Contraseña</label>
                    <input type="password" wire:model="password">
                    @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label>Confirmar Nueva Contraseña</label>
                    <input type="password" wire:model="password_confirmation">
                </div>

                <button type="submit" class="btn-save" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updatePassword">Actualizar Contraseña</span>
                    <span wire:loading wire:target="updatePassword">Actualizando...</span>
                </button>
            </form>
        </div>
    </div>

    {{-- ── Passkeys / Huella Dactilar ────────────────────────────────── --}}
    <div class="passkey-section" id="passkeys-section">
        <h2 class="section-title fw-bold">
            <i class="fas fa-fingerprint"></i> Llaves de Acceso (Huella / Passkey)
        </h2>
        <p class="text-white mb-4" style="font-size:0.88rem;opacity:0.75;line-height:1.6;">
            Inicia sesión con la huella dactilar de tu laptop o celular&mdash;sin contraseñas.<br>
            Puedes registrar varios dispositivos (ej. <em>Laptop Lenovo</em>, <em>Galaxy S24</em>).
        </p>

        {{-- Lista de llaves existentes --}}
        <div id="passkeys-list">
            @forelse($passkeys as $pk)
                @php
                    $n = strtolower($pk->name ?? '');
                    $icon = str_contains($n,'android') ? 'fab fa-android' : (
                        str_contains($n,'iphone') || str_contains($n,'ipad') ? 'fab fa-apple' : (
                        str_contains($n,'mac') ? 'fab fa-apple' : (
                        str_contains($n,'windows') ? 'fab fa-windows' : 'fas fa-key')));
                @endphp
                <div class="passkey-row d-flex align-items-center justify-content-between gap-3 py-3 border-bottom border-light border-opacity-10" data-passkey-row>
                    <div class="d-flex align-items-center gap-3">
                        <div class="passkey-icon"><i class="{{ $icon }}"></i></div>
                        <div>
                            <div class="fw-semibold text-white" style="font-size:0.9rem;">{{ $pk->name }}</div>
                            <div class="text-white opacity-50" style="font-size:0.75rem;">
                                Último uso:
                                {{ $pk->last_used_at ? $pk->last_used_at->translatedFormat('d M Y') : 'Nunca' }}
                            </div>
                        </div>
                    </div>
                    <button class="passkey-delete-btn" data-passkey-delete="{{ $pk->id }}" title="Eliminar llave">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            @empty
                <div class="text-center py-4 text-white opacity-50" style="font-size:0.85rem;" id="passkeys-empty">
                    <i class="fas fa-key mb-2 d-block" style="font-size:1.5rem;"></i>
                    Aún no tienes llaves registradas en este dispositivo.
                </div>
            @endforelse
        </div>

        {{-- Agregar nueva llave --}}
        <div class="passkey-add-row">
            <input type="text"
                   id="passkey-name"
                   class="passkey-name-input"
                   placeholder="Nombre del dispositivo (ej. Laptop Oficina)"
                   maxlength="60">
            <button id="passkey-register-btn" class="btn-add-passkey">
                <i class="fas fa-plus"></i>
                Vincular dispositivo
            </button>
        </div>

        {{-- Loading / errores --}}
        <div id="passkey-register-loading"
             class="d-none align-items-center gap-2 mt-3 text-white opacity-60"
             style="font-size:0.8rem;">
            <div class="spinner-border spinner-border-sm" role="status"></div>
            Esperando tu huella...
        </div>
        <p id="passkey-register-error" class="mt-2 mb-0" style="color:#ff7a7a;font-size:0.78rem;min-height:1rem;"></p>

        <p class="mt-3 mb-0" style="font-size:0.72rem;color:rgba(255,255,255,0.3);line-height:1.5;">
            <i class="fas fa-lock me-1"></i>
            Tu huella dactilar <strong>nunca abandona tu dispositivo</strong>. Solo se guarda una firma criptográfica pública.
        </p>
    </div>
</div>
@vite('resources/js/passkeys.js')
