<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MagicLoginToken;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class MagicLoginController extends Controller
{
    /**
     * Enviar enlace mágico al correo del usuario.
     */
    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $ip = $request->ip();
        $rateKey = 'magic-login:' . $ip;

        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return response()->json([
                'success' => false,
                'message' => "Demasiados intentos. Por favor espera {$seconds} segundos antes de volver a solicitar un enlace.",
            ], 429);
        }

        RateLimiter::hit($rateKey, 300);

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró ninguna cuenta asociada a este correo.',
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Tu cuenta ha sido desactivada. Contacta al soporte.',
            ], 403);
        }

        // Cancelar tokens pendientes anteriores de este usuario
        MagicLoginToken::where('user_id', $user->id)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        // Crear nuevo token válido por 5 minutos
        $token = Str::random(56);
        $userAgent = $request->header('User-Agent', 'Navegador Web');

        // Formatear dispositivo para que sea legible
        $device = 'Navegador Web';
        if (str_contains($userAgent, 'Windows')) {
            $device = 'Windows PC (Chrome / Edge)';
        } elseif (str_contains($userAgent, 'Macintosh')) {
            $device = 'Apple Mac';
        } elseif (str_contains($userAgent, 'Android')) {
            $device = 'Dispositivo Android';
        } elseif (str_contains($userAgent, 'iPhone') || str_contains($userAgent, 'iPad')) {
            $device = 'iPhone / iPad';
        }

        MagicLoginToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(5),
        ]);

        $verifyUrl = route('magic.verify', ['token' => $token]);

        try {
            Mail::send('emails.magic_login', [
                'user' => $user,
                'verifyUrl' => $verifyUrl,
                'device' => $device,
                'ip' => $ip,
            ], function ($m) use ($user) {
                $m->to($user->email, $user->name)
                  ->from(config('mail.from.address', 'noreply@repuestofijo.com'), config('mail.from.name', 'RepuestoFijo'))
                  ->replyTo('noreply@repuestofijo.com', 'RepuestoFijo')
                  ->subject('🔐 Aprobar Inicio de Sesión - RepuestoFijo');
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Error enviando Magic Link Email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'No se pudo enviar el correo de confirmación. Intenta nuevamente.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'token' => $token,
            'email' => $user->email,
            'message' => 'Enlace de acceso enviado. Revisa tu bandeja de entrada o spam.',
        ]);
    }

    /**
     * Endpoint consultado por la PC (polling) cada 2 segundos.
     */
    public function check(Request $request, $token)
    {
        $magic = MagicLoginToken::with('user')->where('token', $token)->first();

        if (!$magic) {
            return response()->json(['status' => 'not_found']);
        }

        if ($magic->isExpired()) {
            if ($magic->status === 'pending') {
                $magic->update(['status' => 'expired']);
            }
            return response()->json(['status' => 'expired']);
        }

        if ($magic->status === 'rejected') {
            return response()->json(['status' => 'rejected']);
        }

        if ($magic->status === 'approved') {
            $user = $magic->user;

            // Iniciar sesión en la PC
            Auth::login($user);
            $request->session()->regenerate();
            $user->update(['last_session_id' => $request->session()->getId()]);

            // Redirigir según rol
            if ($user->role === UserRole::Admin || $user->role === UserRole::Manager) {
                $secret = config('app.admin_url_secret') ?: env('ADMIN_URL_SECRET', 'Repuesto-Sape-2026');
                try {
                    $targetUrl = route('admin.dashboard', ['secret' => $secret]);
                } catch (\Throwable $e) {
                    $targetUrl = url('/');
                }
            } else {
                $targetUrl = route('home');
            }

            return response()->json([
                'status' => 'approved',
                'redirect' => $targetUrl,
            ]);
        }

        return response()->json(['status' => 'pending']);
    }

    /**
     * Pantalla que abre el usuario en su celular desde el correo.
     */
    public function showVerify($token)
    {
        $magic = MagicLoginToken::with('user')->where('token', $token)->first();

        return view('auth.magic_verify', compact('magic', 'token'));
    }

    /**
     * Acción ejecutada desde el celular para aprobar el acceso.
     */
    public function approve(Request $request, $token)
    {
        $magic = MagicLoginToken::where('token', $token)->first();

        if (!$magic) {
            return response()->json(['success' => false, 'message' => 'Token no válido.'], 404);
        }

        if ($magic->isExpired()) {
            $magic->update(['status' => 'expired']);
            return response()->json(['success' => false, 'message' => 'Este enlace ya ha caducado.'], 410);
        }

        if ($magic->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Este intento ya fue procesado anteriormente.'], 400);
        }

        $magic->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => '¡Acceso aprobado con éxito! Tu computadora ya inició sesión.',
        ]);
    }

    /**
     * Acción ejecutada desde el celular para rechazar el acceso.
     */
    public function reject(Request $request, $token)
    {
        $magic = MagicLoginToken::where('token', $token)->first();

        if ($magic && $magic->status === 'pending') {
            $magic->update(['status' => 'rejected']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Acceso denegado correctamente.',
        ]);
    }
}

