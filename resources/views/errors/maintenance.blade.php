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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-outer: #080B11;
            --card-top: #111522;
            --card-bottom: #161b2a;
            --border: rgba(255, 255, 255, 0.07);
            --accent-red: #BE3C3B;
            --accent-red-glow: rgba(190, 60, 59, 0.35);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-outer);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient glow aligned with illustration lights */
        .glow-sphere {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(190, 60, 59, 0.08) 0%, rgba(8, 11, 17, 0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

        .maintenance-container {
            max-width: 660px;
            width: 100%;
            background: linear-gradient(180deg, var(--card-top) 0%, #131826 40%, var(--card-bottom) 100%);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 38px 28px 26px 28px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.75), 0 0 1px rgba(255, 255, 255, 0.1) inset;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .logo {
            height: 52px;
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
            background: rgba(190, 60, 59, 0.14);
            border: 1px solid rgba(190, 60, 59, 0.35);
            color: #f87171;
            padding: 7px 20px;
            border-radius: 30px;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 22px;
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
            border-radius: 18px;
            overflow: hidden;
            background: #111520;
            margin-bottom: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .maintenance-img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .footer-note {
            font-size: 0.78rem;
            color: #64748b;
            letter-spacing: 0.2px;
            margin-top: 6px;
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
                padding: 28px 18px 20px 18px;
                border-radius: 22px;
            }
            .logo {
                height: 44px;
                margin-bottom: 18px;
            }
            .title {
                font-size: 1.35rem;
                margin-bottom: 16px;
            }
            .badge-status {
                font-size: 0.7rem;
                padding: 4px 12px;
            }
        }
    </style>
</head>
<body>

<div class="glow-sphere"></div>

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

    {{-- Ilustración 3D de servidores y repuestos --}}
    <div class="image-wrapper">
        <img src="{{ asset('images/Mantenimiento.jpg') }}" alt="Plataforma en Mantenimiento RepuestoFijo" class="maintenance-img">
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
