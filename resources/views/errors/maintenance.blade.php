<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estamos en mantenimiento | RepuestoFijo</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            /* Tono azul oscuro idéntico al fondo de Mantenimiento.jpg */
            --bg-color: #121622;
            --accent-red: #BE3C3B;
            --accent-red-glow: rgba(190, 60, 59, 0.35);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            background-color: var(--bg-color);
            background: linear-gradient(180deg, #101420 0%, #121622 45%, #151a26 100%);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px 16px;
            overflow-x: hidden;
        }

        .maintenance-container {
            max-width: 720px;
            width: 100%;
            background: transparent;
            border: none;
            box-shadow: none;
            text-align: center;
            padding: 10px 0;
        }

        .logo {
            height: 54px;
            max-width: 90%;
            object-fit: contain;
            filter: drop-shadow(0 0 16px var(--accent-red-glow));
            margin-bottom: 22px;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.02);
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(190, 60, 59, 0.16);
            border: 1px solid rgba(190, 60, 59, 0.4);
            color: #f87171;
            padding: 7px 20px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #ef4444;
            border-radius: 50%;
            box-shadow: 0 0 10px #ef4444;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .image-wrapper {
            width: 100%;
            background: transparent;
            border: none;
            box-shadow: none;
            margin-bottom: 22px;
        }

        .maintenance-img {
            width: 100%;
            max-width: 660px;
            height: auto;
            display: block;
            margin: 0 auto;
            border-radius: 12px;
        }

        .footer-note {
            font-size: 0.8rem;
            color: #64748b;
            letter-spacing: 0.3px;
            margin-top: 4px;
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

        /* ── Responsividad total para móviles y pantallas pequeñas ── */
        @media (max-width: 576px) {
            html, body {
                padding: 20px 12px;
            }
            .logo {
                height: 42px;
                margin-bottom: 16px;
            }
            .badge-status {
                font-size: 0.7rem;
                padding: 5px 14px;
                margin-bottom: 16px;
                letter-spacing: 0.5px;
            }
            .image-wrapper {
                margin-bottom: 16px;
            }
            .footer-note {
                font-size: 0.72rem;
            }
        }
    </style>
</head>
<body>

<div class="maintenance-container">
    {{-- Logo Oficial --}}
    <img src="{{ asset('images/logo.png') }}" alt="RepuestoFijo Logo" class="logo">

    {{-- Badge de Estado --}}
    <div>
        <div class="badge-status">
            <span class="pulse-dot"></span>
            Estamos en mantenimiento
        </div>
    </div>

    {{-- Ilustración 3D integrada sin marcos --}}
    <div class="image-wrapper">
        <img src="{{ asset('images/Mantenimiento.jpg') }}" alt="Estamos en Mantenimiento - RepuestoFijo" class="maintenance-img">
    </div>

    {{-- Footer con lock discreto para admin --}}
    <p class="footer-note">
        RepuestoFijo &copy; {{ date('Y') }} · Repuestos Automotrices al Toque.
        <a href="{{ route('login') }}" class="admin-link" title="Acceso Administrativo">
            <i class="fas fa-lock" style="font-size:0.7rem;"></i>
        </a>
    </p>
</div>

</body>
</html>
