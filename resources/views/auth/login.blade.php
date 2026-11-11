@extends('layouts.app')

@section('content')
    <style>
        body, html {
            overflow: hidden !important;
            height: 100%;
        }
        
        input::placeholder {
            color: rgba(255, 255, 255, 0.8) !important;
            opacity: 1 !important;
        }

        /* For different browsers */
        input::-webkit-input-placeholder { color: rgba(255, 255, 255, 0.8) !important; }
        input::-moz-placeholder { color: rgba(255, 255, 255, 0.8) !important; }
        input:-ms-input-placeholder { color: rgba(255, 255, 255, 0.8) !important; }

        .login-logo {
            height: 60px;
            filter: drop-shadow(0 0 15px rgba(190,60,59,0.4));
            transition: all 0.3s ease;
        }

        .login-container {
            width: 25%;
            min-width: 400px;
        }

        @media (max-width: 768px) {
            .login-container {
                width: 90%;
                min-width: 300px;
                /* Add a slight top offset if needed, but flex-center is usually best */
                margin-top: -5vh; 
            }
            .login-logo {
                height: 35px;
            }
            .mb-5 {
                margin-bottom: 1.25rem !important;
            }
            .card-body {
                padding: 1.25rem !important;
            }
            .mt-5 {
                margin-top: 1.25rem !important;
            }
            .mt-4 {
                margin-top: 0.75rem !important;
            }
            .mt-3 {
                margin-top: 0.75rem !important;
            }
        }
    </style>

    <div class="d-flex flex-column justify-content-center align-items-center vh-100 m-0 overflow-hidden" style="background: transparent;">
        <div class="login-container">
            <!-- App Logo -->
            <div class="text-center mb-5">
                <img src="{{ asset('images/logo.png') }}" alt="RepuestoFijo Logo" class="login-logo">
            </div>

            <div class="card card-glass overflow-hidden shadow-lg border-opacity-10">
                <!-- Card Header -->
                <div class="p-3 p-md-4 border-bottom border-light border-opacity-10 text-center">
                    <div class="d-flex align-items-center justify-content-center gap-3 mb-1">
                        <div class="p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: var(--accent-red);">
                            <i class="fas fa-lock text-white extra-small" style="font-size: 0.65rem;"></i>
                        </div>
                        <h2 class="h5 mb-0 fw-bold text-white">Iniciar Sesión</h2>
                    </div>
                    <p class="extra-small text-white mb-0">Ingresa tus credenciales para continuar</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger rounded-4 p-2 text-center mb-3">
                            <ul class="mb-0 list-unstyled extra-small fw-medium">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="mb-3 mb-md-4">
                            <label for="email" class="form-label extra-small text-white text-uppercase fw-bold ls-1">Correo Electrónico</label>
                            <input type="email" class="form-control bg-dark bg-opacity-25 border-light border-opacity-10 text-white rounded-3 py-2 py-md-3" id="email" name="email" required autofocus placeholder="nombre@ejemplo.com" autocomplete="email webauthn" style="border-color: rgba(255,255,255,0.1); background-color: rgba(0,0,0,0.2);">
                        </div>

                        <div class="mb-3 mb-md-4">
                            <label for="password" class="form-label extra-small text-white text-uppercase fw-bold ls-1">Contraseña</label>
                            <div class="position-relative">
                                <input type="password" class="form-control bg-dark bg-opacity-25 border-light border-opacity-10 text-white rounded-3 py-2 py-md-3 pe-5" id="password" name="password" required placeholder="********" style="border-color: rgba(255,255,255,0.1); background-color: rgba(0,0,0,0.2);">
                                <button type="button" class="btn position-absolute end-0 top-50 translate-middle-y text-white opacity-50 px-3 border-0 shadow-none hover-opacity-100" onclick="const p = document.getElementById('password'); const i = this.querySelector('i'); if (p.type === 'password') { p.type = 'text'; i.classList.replace('fa-eye', 'fa-eye-slash'); } else { p.type = 'password'; i.classList.replace('fa-eye-slash', 'fa-eye'); }">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mt-4 mt-md-5">
                            <button type="submit" class="btn btn-primary fw-bold py-2 py-md-3 rounded-3" style="background: linear-gradient(135deg, var(--accent-red), #8E2B2B); border: none; font-family: 'Syne', sans-serif;">
                                INGRESAR <i class="fas fa-arrow-right ms-2 small"></i>
                            </button>
                        </div>
                    </form>

                    {{-- Divisor --}}
                    <div class="d-flex align-items-center gap-3 my-4">
                        <div class="flex-grow-1" style="height:1px;background:rgba(255,255,255,0.1);"></div>
                        <span class="extra-small text-white opacity-40 fw-semibold text-uppercase ls-1" style="font-size:0.65rem;">o</span>
                        <div class="flex-grow-1" style="height:1px;background:rgba(255,255,255,0.1);"></div>
                    </div>

                    {{-- Botón Passkey / Huella --}}
                    <div class="d-grid gap-2">
                        <button id="passkey-login-btn"
                                type="button"
                                class="btn fw-bold py-2 py-md-3 rounded-3 d-flex align-items-center justify-content-center gap-2"
                                style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); color:#fff; font-family:'Syne',sans-serif; transition: all 0.3s;"
                                onmouseover="this.style.background='rgba(255,255,255,0.12)'"
                                onmouseout="this.style.background='rgba(255,255,255,0.06)'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.85;">
                                <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/>
                                <path d="M14 13.12c0 2.38 0 6.38-1 8.88"/>
                                <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/>
                                <path d="M2 12a10 10 0 0 1 18-6"/>
                                <path d="M2 17h2a10 10 0 0 0 9 5"/>
                                <path d="M2 22v-3c0-1.66 1.56-3 3.5-3h4"/>
                                <circle cx="12" cy="12" r="1"/>
                            </svg>
                            Ingresar con Windows Hello / Passkey
                        </button>

                        {{-- Botón Magic Link 2FA por Correo/Móvil --}}
                        <button id="magic-login-btn"
                                type="button"
                                onclick="requestMagicLink()"
                                class="btn fw-semibold py-2 rounded-3 d-flex align-items-center justify-content-center gap-2"
                                style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25); color:#34d399; font-size:0.85rem; transition: all 0.3s;"
                                onmouseover="this.style.background='rgba(16, 185, 129, 0.2)'"
                                onmouseout="this.style.background='rgba(16, 185, 129, 0.1)'">
                            <i class="fas fa-mobile-alt"></i>
                            Aprobar con mi celular (Gmail / Huella)
                        </button>

                        {{-- Loading spinner passkey --}}
                        <div id="passkey-login-loading" class="d-none justify-content-center align-items-center gap-2 mt-2 text-white opacity-60" style="font-size:0.8rem;">
                            <div class="spinner-border spinner-border-sm" role="status"></div>
                            Verificando...
                        </div>

                        {{-- Error message passkey --}}
                        <p id="passkey-login-error" class="text-center mt-1 mb-0" style="color:#ff7a7a;font-size:0.78rem;min-height:1rem;"></p>
                    </div>

                    {{-- Estado de espera Magic Link (Oculto inicialmente) --}}
                    <div id="magic-waiting-view" style="display:none;" class="text-center py-2">
                        <div class="my-3">
                            <div class="spinner-grow text-success" role="status" style="width: 2.8rem; height: 2.8rem;">
                                <span class="visually-hidden">Esperando...</span>
                            </div>
                        </div>

                        <h3 class="h6 fw-bold text-white mb-2" style="font-family:'Syne',sans-serif;">¡Revisa tu celular!</h3>
                        <p class="extra-small text-white opacity-75 mb-1">
                            Enviamos un enlace de aprobación a:
                        </p>
                        <p id="magic-target-email" class="fw-bold text-success extra-small mb-3" style="word-break: break-all;"></p>

                        <div class="p-3 rounded-3 mb-3" style="background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.06); font-size:0.78rem; color:#cbd5e1; line-height: 1.5;">
                            <i class="fas fa-envelope-open-text text-warning me-1"></i>
                            Abre el correo en tu celular y pulsa <strong>"Aprobar Acceso"</strong>. Esta pantalla entrará automáticamente.
                        </div>

                        <div class="d-flex align-items-center justify-content-center gap-2 text-white opacity-60 extra-small mb-3">
                            <div class="spinner-border spinner-border-sm" role="status" style="width: 14px; height: 14px;"></div>
                            <span id="magic-timer">Expira en: 05:00</span>
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary text-white opacity-75 border-light border-opacity-25 extra-small" onclick="cancelMagicLogin()">
                            <i class="fas fa-arrow-left me-1"></i> Cancelar / Usar contraseña
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="mt-3 mt-md-4 text-center">
                <p class="extra-small text-white opacity-75" style="font-size: 0.7rem;">RepuestoFijo &copy; 2026 · Powered by ZettaThink</p>
            </div>
        </div>
    </div>

    <script>
        let magicPollInterval = null;
        let magicTimerInterval = null;
        let magicSecondsLeft = 300;

        async function requestMagicLink() {
            const emailInput = document.getElementById('email');
            const email = emailInput?.value?.trim();
            const btn = document.getElementById('magic-login-btn');
            const errP = document.getElementById('passkey-login-error');

            if (errP) errP.textContent = '';

            if (!email) {
                if (errP) errP.textContent = 'Ingresa tu correo arriba primero para enviarte el enlace.';
                emailInput?.focus();
                return;
            }

            const originalBtnHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Enviando a tu móvil...';

            const csrf = document.querySelector('input[name="_token"]')?.value;

            try {
                const res = await fetch('{{ route('magic.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ email: email })
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    if (errP) errP.textContent = data.message || 'Error al enviar el enlace. Verifica tu correo.';
                    btn.disabled = false;
                    btn.innerHTML = originalBtnHtml;
                    return;
                }

                // Éxito: ocultar formulario y mostrar estado de espera
                document.querySelector('form[action="{{ route('login.post') }}"]').style.display = 'none';
                document.querySelectorAll('.login-container .card-body > div')[0].style.display = 'none'; // divisor
                document.querySelectorAll('.login-container .card-body > div')[1].style.display = 'none'; // botones huella
                
                const waitingView = document.getElementById('magic-waiting-view');
                waitingView.style.display = 'block';
                document.getElementById('magic-target-email').textContent = data.email;

                // Iniciar contador
                magicSecondsLeft = 300;
                updateMagicTimerDisplay();
                magicTimerInterval = setInterval(() => {
                    magicSecondsLeft--;
                    updateMagicTimerDisplay();
                    if (magicSecondsLeft <= 0) {
                        clearInterval(magicTimerInterval);
                        clearInterval(magicPollInterval);
                        document.getElementById('magic-timer').textContent = 'Enlace caducado';
                    }
                }, 1000);

                // Iniciar polling
                startMagicPolling(data.token);

            } catch (e) {
                if (errP) errP.textContent = 'Error de conexión. Intenta de nuevo.';
                btn.disabled = false;
                btn.innerHTML = originalBtnHtml;
            }
        }

        function updateMagicTimerDisplay() {
            const m = Math.floor(magicSecondsLeft / 60).toString().padStart(2, '0');
            const s = (magicSecondsLeft % 60).toString().padStart(2, '0');
            const el = document.getElementById('magic-timer');
            if (el) el.textContent = `Expira en: ${m}:${s}`;
        }

        function startMagicPolling(token) {
            if (magicPollInterval) clearInterval(magicPollInterval);

            magicPollInterval = setInterval(async () => {
                try {
                    const res = await fetch(`/magic-login/check/${token}`, {
                        headers: {
                            'Accept': 'application/json',
                        }
                    });
                    const data = await res.json();

                    if (data.status === 'approved') {
                        clearInterval(magicPollInterval);
                        clearInterval(magicTimerInterval);
                        const waitingView = document.getElementById('magic-waiting-view');
                        waitingView.innerHTML = `
                            <div class="my-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h3 class="h6 fw-bold text-white mb-2" style="font-family:'Syne',sans-serif;">¡Acceso Aprobado en tu Celular!</h3>
                            <p class="extra-small text-white opacity-75">Redirigiendo a tu panel...</p>
                        `;
                        setTimeout(() => {
                            window.location.href = data.redirect || '/';
                        }, 800);
                    } else if (data.status === 'rejected') {
                        clearInterval(magicPollInterval);
                        clearInterval(magicTimerInterval);
                        alert('El acceso fue rechazado desde el celular.');
                        cancelMagicLogin();
                    } else if (data.status === 'expired') {
                        clearInterval(magicPollInterval);
                        clearInterval(magicTimerInterval);
                        alert('El enlace ha expirado.');
                        cancelMagicLogin();
                    }
                } catch (e) {
                    // Silencioso en caso de micro-corte de red
                }
            }, 2000);
        }

        function cancelMagicLogin() {
            if (magicPollInterval) clearInterval(magicPollInterval);
            if (magicTimerInterval) clearInterval(magicTimerInterval);

            document.querySelector('form[action="{{ route('login.post') }}"]').style.display = 'block';
            document.querySelectorAll('.login-container .card-body > div')[0].style.display = 'flex';
            document.querySelectorAll('.login-container .card-body > div')[1].style.display = 'grid';
            document.getElementById('magic-waiting-view').style.display = 'none';

            const btn = document.getElementById('magic-login-btn');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-mobile-alt"></i> Aprobar con mi celular (Gmail / Huella)';
        }
    </script>
@endsection
