<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SystemSetting;

class ShieldedMaintenanceMiddleware
{
    /**
     * Rutas y prefijos permitidos para que el Administrador siempre pueda
     * acceder, autenticarse y operar el panel aún con el mantenimiento activo.
     */
    protected array $allowedPatterns = [
        'login*',
        'logout',
        'magic-login*',
        'magic-auth*',
        'Ayoro-sape-*', // Rutas secretas del panel de administración
        'webhooks/*',   // Webhooks entrantes de WhatsApp/pasarelas
        'api/nas-bridge/*', // Puente Pull desde servidor NAS QNAP
        'livewire*',    // Necesario para peticiones asíncronas de Livewire en login/admin
        'up',           // Healthcheck de Laravel
        'build/*',
        'images/*',
        'favicon.*',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el modo mantenimiento está encendido
        $isMaintenance = SystemSetting::getBool('maintenance_mode', false);

        if (!$isMaintenance) {
            return $next($request);
        }

        // 1. Si el usuario ya está autenticado y tiene rol de Administrador o Manager, pasa sin restricciones
        if (auth()->check() && auth()->user()->canAccessDashboard()) {
            return $next($request);
        }

        // 2. Verificar si la ruta actual está en las excepciones de administración / login
        foreach ($this->allowedPatterns as $pattern) {
            if ($request->is($pattern)) {
                return $next($request);
            }
        }

        // 3. Si es petición AJAX o API, responder con 503 en JSON limpio
        if ($request->expectsJson() || $request->isXmlHttpRequest()) {
            return response()->json([
                'success' => false,
                'status'  => 503,
                'message' => 'Plataforma en mantenimiento programado. Por favor, intenta más tarde.',
            ], 503)->header('Retry-After', '3600');
        }

        // 4. Para navegadores web, renderizar la pantalla oficial de Mantenimiento Blindado con código HTTP 503
        $title = SystemSetting::get('maintenance_title', 'Estamos mejorando nuestra plataforma');
        $message = SystemSetting::get('maintenance_message', 'RepuestoFijo se encuentra en una breve pausa programada por optimización de servidores y seguridad. Estaremos de vuelta muy pronto.');
        $estimatedEnd = SystemSetting::get('maintenance_estimated_end', null);

        return response()->view('errors.maintenance', [
            'title'        => $title,
            'message'      => $message,
            'estimatedEnd' => $estimatedEnd,
        ], 503)->header('Retry-After', '3600');
    }
}

