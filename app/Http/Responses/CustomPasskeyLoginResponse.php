<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse as PasskeyLoginResponseContract;
use App\Enums\UserRole;

class CustomPasskeyLoginResponse implements PasskeyLoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $user = Auth::user();

        // Si la cuenta está inactiva/bloqueada, abortar
        if ($user && !$user->is_active) {
            Auth::logout();
            if ($request->wantsJson()) {
                return new JsonResponse([
                    'message' => 'Tu cuenta ha sido bloqueada. Contacta al administrador.',
                ], 403);
            }
            return redirect()->route('login')->withErrors([
                'email' => 'Tu cuenta ha sido bloqueada. Contacta al administrador.',
            ]);
        }

        if ($user) {
            // Guardamos el ID de esta sesión como la Sesión Maestra
            $user->update(['last_session_id' => $request->session()->getId()]);
        }

        // Redirección según rol
        if ($user && ($user->role === UserRole::Admin || $user->role === UserRole::Manager)) {
            $secret = config('app.admin_url_secret') ?: env('ADMIN_URL_SECRET', 'Repuesto-Sape-2026');
            // Protección: si secret está vacío, usar fallback
            if (empty($secret)) {
                $secret = 'Repuesto-Sape-2026';
            }
            try {
                $targetUrl = route('admin.dashboard', ['secret' => $secret]);
            } catch (\Exception $e) {
                // Si la ruta falla por cualquier razón, ir al home
                $targetUrl = url('/');
            }
        } else {
            $targetUrl = route('home');
        }

        if ($request->wantsJson()) {
            return new JsonResponse([
                'redirect' => $targetUrl,
            ], 200);
        }

        return redirect()->to($targetUrl);
    }
}

