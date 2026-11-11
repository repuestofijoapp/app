<?php

use App\Jobs\ExpireZbotQueries;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Expirar ZbotQueries vencidas y cancelar pedidos sin stock → cada minuto
Schedule::job(new ExpireZbotQueries)->everyMinute();

// ── Comandos de Modo Mantenimiento Blindado ──────────────────────────────
Artisan::command('maintenance:on', function () {
    \App\Models\SystemSetting::setBool('maintenance_mode', true);
    $this->info('⚠️ Modo Mantenimiento Blindado ACTIVADO (Público bloqueado con HTTP 503).');
})->purpose('Activar el Modo Mantenimiento Blindado');

Artisan::command('maintenance:off', function () {
    \App\Models\SystemSetting::setBool('maintenance_mode', false);
    $this->info('✅ Modo Mantenimiento Blindado DESACTIVADO (Plataforma online).');
})->purpose('Desactivar el Modo Mantenimiento Blindado');

// Ejecutar trabajos en cola (como el escaneo de PDF)
Schedule::command('queue:work --stop-when-empty')
    ->everyMinute()
    ->withoutOverlapping();
