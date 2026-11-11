<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Plataforma en Mantenimiento' }} | RepuestoFijo</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg: #0A0E1A;
            --surface: #111827;
            --surface2: #1A2235;
            --border: rgba(255, 255, 255, 0.08);
            --accent-red: #BE3C3B;
            --accent-red-glow: rgba(190, 60, 59, 0.35);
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
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle ambient glow */
        .glow-sphere {
            position: absolute;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(190, 60, 59, 0.12) 0%, rgba(10, 14, 26, 0) 70%);
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

        .maintenance-container {
            max-width: 620px;
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 42px 32px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .logo {
            height: 52px;
            filter: drop-shadow(0 0 15px var(--accent-red-glow));
            margin-bottom: 28px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(190, 60, 59, 0.12);
            border: 1px solid rgba(190, 60, 59, 0.3);
            color: #f87171;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: var(--accent-red);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--accent-red);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(190, 60, 59, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(190, 60, 59, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(190, 60, 59, 0); }
        }

        .title {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 14px;
            letter-spacing: -0.5px;
        }

        .description {
            color: #94a3b8;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 30px;
            text-align: left;
        }

        .feature-item {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
            color: #cbd5e1;
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f87171;
            flex-shrink: 0;
            font-size: 0.9rem;
        }

        .cta-whatsapp {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #25D366;
            color: #ffffff;
            text-decoration: none;
            padding: 13px 26px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.25);
        }

        .cta-whatsapp:hover {
            background: #20bd5a;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.35);
        }

        .footer-note {
            margin-top: 28px;
            font-size: 0.76rem;
            color: #64748b;
        }

        .admin-link {
            color: rgba(255, 255, 255, 0.2);
            text-decoration: none;
            transition: color 0.2s;
            margin-left: 6px;
        }

        .admin-link:hover {
            color: rgba(255, 255, 255, 0.6);
        }

        @media (max-width: 576px) {
            .maintenance-container {
                padding: 32px 20px;
            }
            .title {
                font-size: 1.45rem;
            }
            .description {
                font-size: 0.88rem;
            }
        }
    </style>
</head>
<body>

<div class="glow-sphere"></div>

<div class="maintenance-container">
    <img src="{{ asset('images/logo.png') }}" alt="RepuestoFijo Logo" class="logo">

    <div>
        <div class="badge-status">
            <span class="pulse-dot"></span>
            Modo Mantenimiento Programado
        </div>
    </div>

    <h1 class="title">{{ $title }}</h1>
    <p class="description">{{ $message }}</p>

    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-server"></i></div>
            <div>
                <strong>Actualización de Servidores y Catálogo</strong>
                <div style="font-size:0.75rem;color:#94a3b8;">Sincronización de repuestos, stock y pasarelas de pago.</div>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
            <div>
                <strong>Blindaje y Seguridad de Datos</strong>
                <div style="font-size:0.75rem;color:#94a3b8;">Tus pedidos e información permanecen 100% resguardados.</div>
            </div>
        </div>
        @if(!empty($estimatedEnd))
        <div class="feature-item" style="border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.05);">
            <div class="feature-icon" style="color:#fbbf24;"><i class="fas fa-clock"></i></div>
            <div>
                <strong style="color:#fbbf24;">Horario Estimado de Reapertura:</strong>
                <div style="font-size:0.8rem;color:#fef3c7;">{{ $estimatedEnd }}</div>
            </div>
        </div>
        @endif
    </div>

    <div style="margin-top: 10px;">
        <a href="https://wa.me/51983064166?text=Hola%20RepuestoFijo,%20necesito%20asistencia%20urgente%20sobre%20un%20pedido" target="_blank" class="cta-whatsapp">
            <i class="fab fa-whatsapp" style="font-size:1.15rem;"></i>
            Atención Urgente por WhatsApp
        </a>
    </div>

    <p class="footer-note">
        RepuestoFijo &copy; {{ date('Y') }} · Repuestos Automotrices al Toque.
        <a href="{{ route('login') }}" class="admin-link" title="Acceso Administrativo">
            <i class="fas fa-lock" style="font-size:0.7rem;"></i>
        </a>
    </p>
</div>

</body>
</html>
