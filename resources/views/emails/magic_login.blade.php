@extends('emails.layout', ['title' => 'Aprobar Inicio de Sesión - RepuestoFijo', 'badge' => 'Seguridad'])

@section('content')
    <h2 style="margin:0 0 16px 0;font-size:20px;color:#ffffff;font-weight:700;">
        ¿Estás intentando iniciar sesión? 🔐
    </h2>

    <p style="margin:0 0 18px 0;color:#cbd5e1;font-size:15px;line-height:1.6;">
        Hola <strong>{{ $user->name }}</strong>, recibimos una solicitud para iniciar sesión en tu cuenta de <strong>RepuestoFijo</strong> desde un navegador web.
    </p>

    <!-- Info Box -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#131a29;border:1px solid #243047;border-radius:10px;margin:20px 0;padding:18px;">
        <tr>
            <td>
                <span style="font-size:11px;text-transform:uppercase;color:#94a3b8;font-weight:bold;letter-spacing:0.5px;display:block;margin-bottom:8px;">
                    Detalles del Intento de Acceso
                </span>
                <p style="margin:0 0 6px 0;color:#ffffff;font-size:13px;">
                    <strong>Dispositivo:</strong> {{ $device }}
                </p>
                <p style="margin:0 0 6px 0;color:#ffffff;font-size:13px;">
                    <strong>Dirección IP:</strong> {{ $ip }}
                </p>
                <p style="margin:0;color:#ffffff;font-size:13px;">
                    <strong>Fecha y Hora:</strong> {{ now()->setTimezone('America/Lima')->format('d/m/Y h:i A') }}
                </p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 20px 0;color:#94a3b8;font-size:14px;text-align:center;">
        Para autorizar el acceso en tu computadora, abre este enlace en tu celular:
    </p>

    <!-- CTA Button -->
    <div style="text-align:center;margin:28px 0;">
        <a href="{{ $verifyUrl }}" target="_blank" style="display:inline-block;padding:16px 32px;background:linear-gradient(135deg, #10b981 0%, #059669 100%);color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;border-radius:10px;box-shadow:0 6px 20px rgba(16,185,129,0.35);letter-spacing:0.5px;">
            ✓ APROBAR ACCESO AHORA
        </a>
    </div>

    <div style="background-color:rgba(239,68,68,0.1);border-left:3px solid #ef4444;border-radius:4px;padding:12px 14px;margin-top:24px;">
        <p style="margin:0;color:#fca5a5;font-size:12px;line-height:1.5;">
            <strong>Nota de seguridad:</strong> Este enlace caduca en <strong>5 minutos</strong>. Si tú no realizaste este intento, ignora este correo de inmediato.
        </p>
    </div>
@endsection

