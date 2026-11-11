<div class="container-fluid">
    <style>
        .user-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
        }

        @media (max-width: 768px) {
            .user-card {
                padding: 1rem;
            }

            .h2 {
                font-size: 1.5rem;
            }
        }

        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table-custom th {
            color: var(--muted);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .table-custom tr td {
            background: var(--surface2);
            padding: 1.25rem 1rem;
            color: #fff;
            transition: all 0.3s;
        }

        .table-custom tr.inactive td {
            opacity: 0.6;
        }

        .table-custom tr td:first-child {
            border-radius: 12px 0 0 12px;
        }

        .table-custom tr td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .role-badge {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }

        .role-admin {
            background: rgba(190, 60, 59, 0.2);
            color: var(--accent-red);
            border: 1px solid rgba(190, 60, 59, 0.3);
        }

        .role-manager {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .role-user {
            background: rgba(0, 214, 143, 0.2);
            color: #00d68f;
            border: 1px solid rgba(0, 214, 143, 0.3);
        }

        .btn-add {
            background: var(--accent-red);
            color: #fff;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: 'Syne', sans-serif;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px var(--accent-red-glow);
        }

        .search-input {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            color: #fff;
            max-width: 350px;
            width: 100%;
            transition: border-color 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--accent-red);
        }

        .search-input::placeholder {
            color: #fff;
            opacity: 0.6
        }

        .per-page-select {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.6rem 1rem;
            color: #fff;
            outline: none;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal-content-custom {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
            position: relative;
        }

        .modal-user-lg {
            max-width: 820px !important;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            padding: 2.25rem 2.5rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        }

        .modal-user-lg::-webkit-scrollbar {
            width: 6px;
        }

        .modal-user-lg::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .modal-grid-2col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem 1.5rem;
        }

        .modal-col-span-2 {
            grid-column: span 2;
        }

        @media (max-width: 768px) {
            .modal-grid-2col {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .modal-col-span-2 {
                grid-column: span 1;
            }
            .modal-user-lg {
                padding: 1.5rem 1.25rem;
            }
        }

        .form-section-divider {
            grid-column: span 2;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 0.5rem;
            margin-bottom: 0.25rem;
        }

        .form-section-divider span {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            white-space: nowrap;
        }

        .form-section-divider::before,
        .form-section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        .password-input-wrap {
            position: relative;
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }

        .password-toggle-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        .form-input {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            color: #fff;
            margin-bottom: 1rem;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-red);
            box-shadow: 0 0 0 2px var(--accent-red-glow);
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Acciones */
        .btn-action {
            background: var(--surface3);
            border: 1px solid var(--border);
            padding: 10px;
            border-radius: 10px;
            transition: 0.2s;
            cursor: pointer;
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-action-edit {
            color: #3b82f6;
        }

        .btn-action-edit:hover {
            background: rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
        }

        .btn-action-delete {
            color: var(--red);
        }

        .btn-action-delete:hover {
            background: rgba(255, 59, 92, 0.1);
            border-color: var(--red);
        }

        .btn-action-block {
            color: var(--muted);
        }

        .btn-action-block:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .btn-action-unblock {
            color: #00d68f;
        }

        .btn-action-unblock:hover {
            background: rgba(0, 214, 143, 0.1);
            border-color: #00d68f;
        }

        /* Botones de Contacto (Email y WhatsApp) */
        .btn-contact {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .btn-email-active {
            background: rgba(168, 85, 247, 0.12);
            border: 1px solid rgba(168, 85, 247, 0.45);
            color: #a855f7;
            box-shadow: 0 0 10px rgba(168, 85, 247, 0.2);
            cursor: pointer;
        }

        .btn-email-active:hover {
            background: rgba(168, 85, 247, 0.25);
            border-color: #c084fc;
            color: #f3e8ff;
            box-shadow: 0 0 16px rgba(168, 85, 247, 0.45);
            transform: translateY(-2px);
        }

        .btn-whatsapp-active {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.45);
            color: #22c55e;
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.2);
            cursor: pointer;
        }

        .btn-whatsapp-active:hover {
            background: rgba(34, 197, 94, 0.25);
            border-color: #4ade80;
            color: #dcfce7;
            box-shadow: 0 0 16px rgba(34, 197, 94, 0.45);
            transform: translateY(-2px);
        }

        /* Estilo opaco / desactivado (según captura 5) */
        .btn-contact-disabled {
            opacity: 0.35;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.08);
            cursor: not-allowed;
            pointer-events: auto;
        }

        .btn-email-disabled {
            color: #a855f7;
        }

        .btn-whatsapp-disabled {
            color: #22c55e;
        }

        /* Tooltip oscuro de alta fidelidad */
        .tooltip-inner {
            background: #0f172a !important;
            color: #f8fafc !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            font-family: 'Syne', sans-serif !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            padding: 6px 12px !important;
            border-radius: 8px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.7) !important;
        }

        .bs-tooltip-top .tooltip-arrow::before,
        .bs-tooltip-auto[data-popper-placement^="top"] .tooltip-arrow::before {
            border-top-color: #0f172a !important;
        }
        .bs-tooltip-bottom .tooltip-arrow::before,
        .bs-tooltip-auto[data-popper-placement^="bottom"] .tooltip-arrow::before {
            border-bottom-color: #0f172a !important;
        }



        @media (max-width: 768px) {
            .table-custom thead {
                display: none;
            }

            .table-custom,
            .table-custom tbody,
            .table-custom tr,
            .table-custom td {
                display: block;
                width: 100%;
            }

            .table-custom tr {
                margin-bottom: 1rem;
                border: 1px solid var(--border);
                border-radius: 15px;
                background: var(--surface2);
                padding: 0.5rem 0;
            }

            .table-custom td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border: none !important;
                padding: 0.6rem 1rem !important;
                background: transparent !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.03) !important;
            }

            .table-custom td:last-child {
                border-bottom: none !important;
            }

            .table-custom td::before {
                content: attr(data-label);
                font-weight: 700;
                font-size: 0.7rem;
                color: var(--muted);
                text-transform: uppercase;
                font-family: 'Syne', sans-serif;
            }

            .table-custom tr td:first-child,
            .table-custom tr td:last-child {
                border-radius: 0;
            }

            .btn-action {
                width: 48px;
                height: 48px;
                font-size: 1.1rem;
            }

            .flex-mobile-column {
                flex-direction: column;
                align-items: stretch !important;
                gap: 1rem;
            }
        }
    </style>

    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="h2 fw-bold text-white mb-1" style="font-family: 'Syne', sans-serif; letter-spacing: -0.5px;">
                Gestión de Usuarios</h1>
            <p class="text-white text-sm">Administra los accesos y permisos del sistema.</p>
        </div>
        <button wire:click="openModal" class="btn-add w-full md:w-auto">
            <i class="fas fa-plus"></i>
            Nuevo Usuario
        </button>
    </div>

    <div class="user-card mt-4">

        {{-- Search & Pagination Limit Toolbar --}}
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 pb-4">

            <input type="text" wire:model.live.debounce.300ms="search" class="search-input"
                placeholder="Buscar usuario o email...">

            <!-- <div class="d-flex justify-content-between align-items-center"> -->
            <div class="text-end">
                <span>Mostrar</span>
                <select wire:model.live="perPage" class="per-page-select">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span>registros</span>
            </div>
        </div>





        <div class="overflow-x-auto">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th class="text-center">Contacto</th>
                        <th>Documento</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha Creación</th>
                        <th>Bloqueado por</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="{{ !$user->is_active ? 'inactive' : '' }}">
                            <td data-label="Usuario">
                                <span class="fw-bold">{{ $user->name }}</span>
                            </td>
                            <td data-label="Contacto" class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    {{-- Email Icon Button --}}
                                    @if(!empty($user->email))
                                        <a href="mailto:{{ $user->email }}"
                                            class="btn-contact btn-email-active"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="{{ $user->email }} (Clic para redactar)">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                    @else
                                        <span class="btn-contact btn-contact-disabled btn-email-disabled"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Sin email registrado">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                    @endif

                                    {{-- WhatsApp Icon Button --}}
                                    @php
                                        $rawPhone = $user->phone ? preg_replace('/[^0-9]/', '', $user->phone) : '';
                                        $waPhone = '';
                                        if (!empty($rawPhone)) {
                                            $waPhone = (strlen($rawPhone) === 9 && str_starts_with($rawPhone, '9')) ? '51' . $rawPhone : $rawPhone;
                                        }
                                    @endphp

                                    @if(!empty($user->phone) && !empty($waPhone))
                                        <a href="https://wa.me/{{ $waPhone }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn-contact btn-whatsapp-active"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="{{ $user->phone }} (Clic para abrir WhatsApp)">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    @else
                                        <span class="btn-contact btn-contact-disabled btn-whatsapp-disabled"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Sin teléfono registrado">
                                            <i class="fab fa-whatsapp"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Documento">
                                @if($user->ruc_dni || $user->business_name)
                                    <div class="d-flex flex-column gap-1">
                                        @if($user->ruc_dni)
                                            <div>
                                                <span class="text-white-50 x-small fw-bold text-uppercase" style="font-size: 0.65rem;">{{ $user->getDocumentLabel() }}:</span>
                                                <span class="text-white fw-medium">{{ $user->ruc_dni }}</span>
                                            </div>
                                        @endif
                                        @if($user->business_name)
                                            <div>
                                                <span class="text-white-50 x-small fw-bold text-uppercase" style="font-size: 0.65rem;">R. Social:</span>
                                                <span class="text-white small">{{ $user->business_name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-white-50 small">—</span>
                                @endif
                            </td>
                            <td data-label="Rol">
                                @if($user->isAdmin())
                                    <span class="role-badge role-admin">Admin</span>
                                @elseif($user->isManager())
                                    <span class="role-badge role-manager">Gestor</span>
                                @elseif($user->isTransporte())
                                    <span class="role-badge" style="background: rgba(147, 51, 234, 0.2); color: #a855f7; border: 1px solid rgba(147, 51, 234, 0.3);">Transporte</span>
                                @elseif($user->isOperario())
                                    <span class="role-badge" style="background: rgba(59, 130, 246, 0.2); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3);">Operario Interno</span>
                                @else
                                    <div class="d-flex flex-column gap-1">
                                        <span class="role-badge role-user">{{ $user->getRoleLabel() }}</span>
                                        @php $addrCount = count($user->getSavedAddresses()); @endphp
                                        @if($addrCount > 0)
                                            <div class="mt-1">
                                                <button wire:click="openAddressModal({{ $user->id }})"
                                                    class="btn p-0 border-0 text-accent-red d-flex align-items-center gap-1"
                                                    title="Ver {{ $addrCount }} direcciones guardadas" style="background:transparent; font-size: 0.7rem;">
                                                    <i class="fas fa-map-marked-alt"></i>
                                                    <span class="badge rounded-pill bg-danger"
                                                        style="font-size: 0.6rem; padding: 2px 5px;">{{ $addrCount }}</span>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td data-label="Estado" class="text-center">
                                @if($user->is_active)
                                    <span class="text-green-400 text-xs font-bold">
                                        <i class="fas fa-check-circle mr-1"></i> Activo
                                    </span>
                                @else
                                    <span class="text-red-400 text-xs font-bold">
                                        <i class="fas fa-ban mr-1"></i> Bloqueado
                                    </span>
                                @endif
                            </td>
                            <td data-label="Fecha Creación">
                                <div class="d-flex flex-column" style="font-size: 0.8rem;">
                                    <span class="text-white fw-bold">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '—' }}</span>
                                    <span class="text-white-50" style="font-size: 0.7rem;">{{ $user->created_at ? $user->created_at->format('H:i') : '' }}</span>
                                </div>
                            </td>
                            <td data-label="Bloqueado por">
                                @if(!$user->is_active && $user->blocked_at)
                                    <div class="d-flex flex-column" style="font-size: 0.75rem;">
                                        <span class="text-white fw-bold">{{ $user->blockedBy->name ?? 'Sistema' }}</span>
                                        <span class="text-white-50">{{ $user->blocked_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                @else
                                    <span class="text-white-50 small">—</span>
                                @endif
                            </td>
                            <td data-label="Acciones" class="text-right">
                                <div class="flex justify-end gap-2">
                                    @if(!$user->isAdmin())
                                        <button wire:click="editUser({{ $user->id }})" title="Editar"
                                            class="btn-action btn-action-edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <button wire:click="confirmBlock({{ $user->id }})"
                                            title="{{ $user->is_active ? 'Bloquear' : 'Desbloquear' }}"
                                            class="btn-action {{ $user->is_active ? 'btn-action-block' : 'btn-action-unblock' }}">
                                            <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-unlock' }}"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $user->id }})" title="Eliminar"
                                            class="btn-action btn-action-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <span class="text-muted text-xs italic">Solo lectura</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-8">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-premium mt-6">
            {{ $users->links('vendor.pagination.custom-repuestofijo') }}
        </div>
    </div>

    {{-- Create/Edit Modal --}}
    @if($showModal)
        <div class="modal-overlay">
            <div class="modal-content-custom modal-user-lg">
                {{-- Header with Close button --}}
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="h4 fw-bold mb-1 text-white" style="font-family: 'Syne', sans-serif;">
                            {{ $editingUser ? 'Editar Usuario' : 'Crear Nuevo Usuario' }}
                        </h2>
                        <p class="text-white-50 small mb-0">
                            {{ $editingUser ? 'Actualiza los accesos, rol y datos fiscales del usuario.' : 'Completa los datos de acceso, rol y facturación del nuevo usuario.' }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeModal" class="btn p-0 text-white-50 text-hover-white"
                            style="font-size: 1.75rem; line-height: 1; border: none; background: transparent; cursor: pointer;"
                            title="Cerrar modal">&times;</button>
                </div>

                <form wire:submit.prevent="saveUser">
                    <div class="modal-grid-2col">
                        {{-- 1. Nombre Completo --}}
                        <div>
                            <label class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name" class="form-input mb-0" placeholder="Nombre y apellidos del usuario">
                            @error('name') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- 2. Rol del Usuario (Al lado de Nombre para definir el perfil inmediatamente) --}}
                        <div>
                            <label class="form-label">Rol del Usuario <span class="text-danger">*</span></label>
                            <select wire:model="role" class="form-input mb-0" style="cursor: pointer;">
                                @if(auth()->user()->isAdmin())
                                    <option value="admin">Administrador</option>
                                    <option value="manager">Gestor</option>
                                    <option value="operario">Operario Interno (Almacén)</option>
                                @endif
                                <option value="transporte">Motorizado / Transporte</option>
                                <option value="mechanic">Mecánico Particular</option>
                                <option value="workshop">Taller Automotriz</option>
                                <option value="store">Tienda de Repuestos</option>
                            </select>
                            @error('role') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- 3. Correo Electrónico --}}
                        <div>
                            <label class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" wire:model="email" class="form-input mb-0" placeholder="email@ejemplo.com">
                            @error('email') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- 4. Celular / WhatsApp --}}
                        <div>
                            <label class="form-label">
                                📱 Celular / WhatsApp
                                <span style="font-size:0.68rem; color:#94a3b8; font-weight:400; margin-left:4px;">(obligatorio Operario / Motorizado)</span>
                            </label>
                            <input type="tel"
                                   wire:model="phone"
                                   class="form-input mb-0"
                                   placeholder="Ej: 51987654321 (con código de país)"
                                   inputmode="numeric">
                            @error('phone') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- 5. Contraseña con Ojo para mostrar/ocultar --}}
                        <div x-data="{ showPass: false }">
                            <label class="form-label d-flex justify-content-between align-items-center">
                                <span>
                                    {{ $editingUser ? 'Nueva Contraseña' : 'Contraseña' }}
                                    @if(!$editingUser) <span class="text-danger">*</span> @endif
                                </span>
                                @if($editingUser)
                                    <span style="font-size:0.68rem; color:var(--muted); font-weight:400;">(Dejar vacío para mantener)</span>
                                @endif
                            </label>
                            <div class="password-input-wrap">
                                <input :type="showPass ? 'text' : 'password'"
                                       wire:model="password"
                                       class="form-input mb-0"
                                       placeholder="••••••••"
                                       style="padding-right: 42px;">
                                <button type="button"
                                        @click="showPass = !showPass"
                                        class="password-toggle-btn"
                                        :title="showPass ? 'Ocultar contraseña' : 'Ver contraseña'">
                                    <template x-if="!showPass">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </template>
                                    <template x-if="showPass">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-red);">
                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                            <line x1="2" x2="22" y1="2" y2="22"/>
                                        </svg>
                                    </template>
                                </button>
                            </div>
                            @error('password') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- 6. Tarjeta informativa de ayuda UX --}}
                        <div class="d-flex align-items-center">
                            <div style="background: rgba(255,255,255,0.02); border: 1px dashed rgba(255,255,255,0.12); border-radius: 12px; padding: 0.85rem 1rem; display: flex; align-items: center; gap: 10px; width: 100%;">
                                <span style="font-size: 1.2rem; flex-shrink: 0;">⚡</span>
                                <div style="font-size: 0.72rem; color: var(--muted); line-height: 1.4;">
                                    Los <strong style="color: #fff;">Operarios</strong> y <strong style="color: #fff;">Motorizados</strong> reciben sus hojas de ruta y alertas automáticas mediante el número de WhatsApp registrado.
                                </div>
                            </div>
                        </div>

                        {{-- Divider: DATOS FISCALES --}}
                        <div class="form-section-divider">
                            <span>Datos Fiscales (Opcional)</span>
                        </div>

                        {{-- 7. RUC/DNI --}}
                        <div>
                            <label class="form-label">Número de Documento (RUC / DNI)</label>
                            <input type="text" wire:model="ruc_dni" class="form-input mb-0" placeholder="8 u 11 dígitos" maxlength="11">
                            @error('ruc_dni') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- 8. Razón Social --}}
                        <div>
                            <label class="form-label">Razón Social</label>
                            <input type="text" wire:model="business_name" class="form-input mb-0" placeholder="Nombre legal de la empresa o taller">
                            @error('business_name') <span class="text-red-500 text-xs d-block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-end align-items-center gap-3 mt-4 pt-3 border-top border-white border-opacity-10">
                        <button type="button" wire:click="closeModal"
                            class="btn btn-outline-secondary"
                            style="height: 46px; padding: 0 1.5rem; border-radius: 12px; font-weight: 700; color: #fff; border: 1px solid var(--border);">
                            Cancelar
                        </button>
                        <button type="submit" class="btn-add"
                            style="height: 46px; padding: 0 2rem;">
                            {{ $editingUser ? 'Guardar Cambios' : 'Crear Usuario' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Address Viewer Modal --}}
    @if($showAddressModal)
        <div class="modal-overlay" style="z-index: 2100;">
            <div class="modal-content-custom" style="max-width: 650px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="h4 fw-bold text-white mb-0" style="font-family: 'Syne', sans-serif;">Direcciones de
                        {{ $selectedUserName }}
                    </h3>
                    <button wire:click="closeAddressModal" class="btn p-0 text-white"
                        style="font-size: 1.5rem;">&times;</button>
                </div>

                <div class="overflow-hidden rounded-xl border border-white-10">
                    @forelse($selectedUserAddresses as $idx => $addr)
                        <div class="p-3 {{ !$loop->last ? 'border-bottom border-white-10' : '' }}"
                            style="background: rgba(255,255,255,0.02);">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 32px; height: 32px; background: {{ ($addr['type'] ?? 'lima') === 'lima' ? 'rgba(0,214,143,0.1)' : 'rgba(59,130,246,0.1)' }};">
                                        <i class="fas {{ ($addr['type'] ?? 'lima') === 'lima' ? 'fa-motorcycle' : 'fa-bus' }} {{ ($addr['type'] ?? 'lima') === 'lima' ? 'text-green-400' : 'text-blue-400' }}"
                                            style="font-size: 0.8rem;"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-bold small text-uppercase ls-1">
                                            {{ $addr['label'] ?? ($addr['address'] ?? ($addr['direccion'] ?? 'Dirección')) }}
                                        </div>
                                        @if(($addr['type'] ?? 'lima') === 'lima')
                                            <div class="small text-white-50 mt-1">
                                                {{ $addr['address'] ?? ($addr['direccion'] ?? 'Sin dirección') }}{{ !empty($addr['district'] ?? ($addr['distrito'] ?? '')) ? ', ' . ($addr['district'] ?? $addr['distrito']) : '' }}
                                            </div>
                                        @else
                                            <div class="small text-white-50 mt-1">
                                                Agencia: {{ $addr['agency'] ?? ($addr['agencia'] ?? '—') }} · Ciudad: {{ $addr['city'] ?? ($addr['ciudad'] ?? '—') }}<br>
                                                @if(!empty($addr['recipient_name']))
                                                    <span class="x-small">Consignado: {{ $addr['recipient_name'] }}
                                                        {{ !empty($addr['recipient_dni']) ? '(' . $addr['recipient_dni'] . ')' : '' }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if($idx === 0)
                                    <span class="badge bg-danger x-small text-uppercase"
                                        style="font-size: 0.55rem; padding: 3px 7px;">Reciente</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center text-muted">No hay direcciones guardadas.</div>
                    @endforelse
                </div>

                <div class="mt-4 text-center">
                    <button type="button" wire:click="closeAddressModal" class="btn-add w-100"
                        style="background:rgba(255,255,255,0.05); border: 1px solid var(--border);">Cerrar Panel</button>
                </div>
            </div>
        </div>
    @endif

    {{-- SweetAlert Integration --}}
    <script>
        document.addEventListener('livewire:initialized', () => {
            // Init tooltips
            const initTooltips = () => {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                    if (!el._tooltipInstance) {
                        el._tooltipInstance = new bootstrap.Tooltip(el, { trigger: 'hover' });
                    }
                });
            };
            initTooltips();
            document.addEventListener('livewire:morph', initTooltips);

            Livewire.on('swal:confirm-delete', (data) => {
                const info = data[0];
                Swal.fire({
                    title: info.title,
                    text: info.text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#FF3B5C',
                    cancelButtonColor: '#6B7A99',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#111827',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.dispatch('delete-confirmed', { id: info.id });
                    }
                });
            });

            Livewire.on('swal:confirm-block', (data) => {
                const info = data[0];
                Swal.fire({
                    title: info.title,
                    text: info.text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3B82F6',
                    cancelButtonColor: '#6B7A99',
                    confirmButtonText: 'Sí, proceder',
                    cancelButtonText: 'Cancelar',
                    background: '#111827',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.dispatch('block-confirmed', { id: info.id });
                    }
                });
            });
        });
    </script>
</div>