<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Estamos en mantenimiento | RepuestoFijo</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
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
            height: 100vh;
            height: 100dvh;
            width: 100vw;
            overflow: hidden !important;
            background-color: var(--bg-color);
            background: linear-gradient(180deg, #101420 0%, #121622 45%, #151a26 100%);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .maintenance-wrapper {
            height: 100vh;
            height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 12px 16px;
            text-align: center;
        }

        /* Grupo compacto unificado: logo + badge + imagen + footer juntos */
        .content-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            max-width: min(720px, 94vw);
            max-height: calc(100dvh - 30px);
            width: 100%;
        }

        .header-section {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 12px;
        }

        .logo {
            height: clamp(34px, 4.6vh, 48px);
            max-width: 85vw;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 0 16px var(--accent-red-glow));
            margin-bottom: 10px;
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
            padding: 5px 18px;
            border-radius: 30px;
            font-size: clamp(0.7rem, 1.3vh, 0.78rem);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            background-color: #ef4444;
            border-radius: 50%;
            box-shadow: 0 0 8px #ef4444;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* ── Imagen central directamente pegada al badge ── */
        .image-container {
            flex-shrink: 1;
            min-height: 0;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .maintenance-img {
            max-height: calc(100dvh - 150px);
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            border-radius: 12px;
            filter: drop-shadow(0 15px 30px rgba(0, 0, 0, 0.35));
        }

        .footer-section {
            flex-shrink: 0;
            font-size: clamp(0.7rem, 1.2vh, 0.76rem);
            color: #64748b;
            letter-spacing: 0.3px;
            margin-top: 14px;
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
            .header-section {
                margin-bottom: 8px;
            }
            .logo {
                margin-bottom: 8px;
            }
            .maintenance-img {
                max-height: calc(100dvh - 130px);
            }
            .footer-section {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<div class="maintenance-wrapper">
    <div class="content-group">
        {{-- Cabecera pegada a la imagen: Logo + Badge --}}
        <div class="header-section">
            <img src="{{ asset('images/logo.png') }}" alt="RepuestoFijo Logo" class="logo">
            <div>
                <div class="badge-status">
                    <span class="pulse-dot"></span>
                    Estamos en mantenimiento
                </div>
            </div>
        </div>

        {{-- Centro: Ilustración 3D --}}
        <div class="image-container">
            <img src="{{ asset('images/Mantenimiento.jpg') }}" alt="Estamos en Mantenimiento - RepuestoFijo" class="maintenance-img">
        </div>

        {{-- Pie pegado abajo de la imagen --}}
        <div class="footer-section">
            RepuestoFijo &copy; {{ date('Y') }} · Repuestos Automotrices al Toque.
            <a href="{{ route('login') }}" class="admin-link" title="Acceso Administrativo">
                <i class="fas fa-lock" style="font-size:0.7rem;"></i>
            </a>
        </div>
    </div>
</div>

</body>
</html>
