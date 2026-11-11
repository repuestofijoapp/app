<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aprobar Acceso - RepuestoFijo</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --bg: #0A0E1A;
            --surface: #111827;
            --surface2: #1A2235;
            --border: rgba(255, 255, 255, 0.08);
            --accent-red: #BE3C3B;
            --accent-green: #10B981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            max-width: 440px;
            width: 100%;
            padding: 28px 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .logo {
            height: 42px;
            margin-bottom: 24px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(190, 60, 59, 0.15);
            border: 1px solid rgba(190, 60, 59, 0.3);
            color: #f87171;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .title {
            font-family: 'Syne', sans-serif;
            font-size: 1.35rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 0.85rem;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .info-box {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            text-align: left;
            margin-bottom: 24px;
            font-size: 0.82rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #94a3b8;
        }

        .info-val {
            color: #ffffff;
            font-weight: 600;
        }

        .btn-approve {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
            font-family: 'Syne', sans-serif;
        }

        .btn-approve:active {
            transform: scale(0.98);
        }

        .btn-biometric {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .btn-reject {
            background: transparent;
            color: #f87171;
            border: 1px solid rgba(248, 113, 113, 0.2);
            width: 100%;
            padding: 11px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-reject:active {
            background: rgba(248, 113, 113, 0.1);
        }

        .status-screen {
            padding: 20px 0;
        }

        .status-icon {
            font-size: 3.5rem;
            margin-bottom: 16px;
        }

        .status-icon.success { color: #10b981; }
        .status-icon.danger  { color: #ef4444; }

        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="auth-card">
    <img src="{{ asset('images/logo.png') }}" alt="RepuestoFijo" class="logo">

    @if(!$magic || $magic->isExpired())
        <div class="status-screen">
            <div class="status-icon danger">
                <i class="fas fa-times-circle"></i>
            </div>
            <h2 class="title">Enlace Expirado</h2>
            <p class="subtitle">Este enlace ya no es válido o ha caducado por motivos de seguridad (duración máxima 5 minutos).</p>
            <p style="font-size:0.8rem;color:#94a3b8;">Por favor vuelve a la pantalla de login en tu PC y solicita un nuevo enlace.</p>
        </div>
    @elseif($magic->status === 'approved')
        <div class="status-screen">
            <div class="status-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="title">¡Acceso Aprobado!</h2>
            <p class="subtitle">Tu computadora ya ha iniciado sesión en el sistema con éxito.</p>
            <p style="font-size:0.8rem;color:#94a3b8;">Ya puedes cerrar esta pestaña en tu celular.</p>
        </div>
    @elseif($magic->status === 'rejected')
        <div class="status-screen">
            <div class="status-icon danger">
                <i class="fas fa-ban"></i>
            </div>
            <h2 class="title">Acceso Denegado</h2>
            <p class="subtitle">Has rechazado esta solicitud de inicio de sesión. La computadora no podrá acceder.</p>
        </div>
    @else
        <!-- PENDIENTE DE APROBACIÓN -->
        <div id="action-container">
            <div class="badge">
                <i class="fas fa-shield-alt"></i> Confirmación 2FA
            </div>

            <h2 class="title">¿Autorizas el acceso?</h2>
            <p class="subtitle">Se detectó un intento de inicio de sesión para <strong>{{ $magic->user->name }}</strong>.</p>

            <div class="info-box">
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-laptop me-1"></i> Dispositivo:</span>
                    <span class="info-val">{{ str_contains($magic->user_agent, 'Windows') ? 'Windows PC' : (str_contains($magic->user_agent, 'Mac') ? 'Mac' : 'Navegador Web') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-map-marker-alt me-1"></i> IP de origen:</span>
                    <span class="info-val">{{ $magic->ip_address }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-clock me-1"></i> Solicitado:</span>
                    <span class="info-val">{{ $magic->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <button id="btn-approve" class="btn-approve" onclick="approveAccess()">
                <i class="fas fa-check-circle"></i>
                SÍ, APROBAR ACCESO
            </button>

            <button id="btn-reject" class="btn-reject" onclick="rejectAccess()">
                <i class="fas fa-times"></i>
                No, rechazar acceso
            </button>

            <p id="error-msg" style="color:#f87171;font-size:0.8rem;margin-top:12px;display:none;"></p>
        </div>

        <div id="success-screen" class="status-screen" style="display:none;">
            <div class="status-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="title">¡Acceso Aprobado!</h2>
            <p class="subtitle">Tu computadora ya inició sesión automáticamente.</p>
            <p style="font-size:0.8rem;color:#94a3b8;">Puedes cerrar esta pestaña en tu celular.</p>
        </div>
    @endif
</div>

<script>
    const token = @json($token);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    async function approveAccess() {
        const btn = document.getElementById('btn-approve');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Aprobando...';

        try {
            const res = await fetch(`/magic-auth/${token}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                }
            });

            const data = await res.json();
            if (res.ok && data.success) {
                document.getElementById('action-container').style.display = 'none';
                document.getElementById('success-screen').style.display = 'block';
            } else {
                showError(data.message || 'Error al aprobar acceso.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle"></i> SÍ, APROBAR ACCESO';
            }
        } catch (e) {
            showError('Error de conexión. Intenta nuevamente.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle"></i> SÍ, APROBAR ACCESO';
        }
    }

    async function rejectAccess() {
        if (!confirm('¿Seguro que deseas rechazar este acceso?')) return;

        const btn = document.getElementById('btn-reject');
        btn.disabled = true;

        try {
            await fetch(`/magic-auth/${token}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                }
            });
            window.location.reload();
        } catch (e) {
            alert('Error al rechazar.');
        }
    }

    function showError(msg) {
        const err = document.getElementById('error-msg');
        err.textContent = msg;
        err.style.display = 'block';
    }
</script>

</body>
</html>

