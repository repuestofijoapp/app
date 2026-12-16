<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\SystemSetting;
use App\Models\WhatsAppOutbox;
use Illuminate\Support\Facades\Cache;

class ZettaBotSettings extends Component
{
    public string $activeProvider = 'green_api';
    public bool $showGreenApiWarning = false;

    public function mount(): void
    {
        $this->activeProvider = SystemSetting::get('whatsapp_provider', 'green_api');
    }

    /**
     * Cambia el proveedor activo de WhatsApp.
     * Al cambiar a Green API muestra un aviso de sesión.
     */
    public function switchProvider(string $provider): void
    {
        if (!in_array($provider, ['green_api', 'apis_peru', 'nas_wa'], true)) return;

        SystemSetting::set('whatsapp_provider', $provider);

        // Limpiar cache de estado y token para que se re-evalúe con el nuevo proveedor
        Cache::forget('zettabot_status');
        Cache::forget('apis_peru_wa_token');

        $this->activeProvider = $provider;

        if ($provider === 'green_api') {
            $this->showGreenApiWarning = true;
        } elseif ($provider === 'nas_wa') {
            $this->showGreenApiWarning = false;
            $this->dispatch('notify', ['type' => 'success', 'message' => '✅ Proveedor cambiado a Servidor NAS QNAP']);
        } else {
            $this->showGreenApiWarning = false;
            $this->dispatch('notify', ['type' => 'success', 'message' => '✅ Proveedor cambiado a APIs Perú']);
        }
    }

    public function dismissWarning(): void
    {
        $this->showGreenApiWarning = false;
    }

    public function render()
    {
        $greenStatus   = $this->activeProvider === 'green_api' ? app(\App\Services\WhatsAppService::class)->getStatus() : null;
        $nasStatus     = app(\App\Services\WhatsAppService::class)->getStatusForProvider('nas_wa');
        $nasHeartbeat  = Cache::get('nas_wa_heartbeat');
        $nasOutboxPending = \Illuminate\Support\Facades\Schema::hasTable('whatsapp_outbox')
            ? WhatsAppOutbox::whereIn('status', ['pending', 'processing'])->count()
            : 0;
        $apisPeruReady = !empty(env('APIS_PERU_DEVICE_ID'));
        $nasReady      = !empty(config('services.nas_wa.bridge_token'));

        return view('livewire.admin.zetta-bot-settings', [
            'activeProvider'      => $this->activeProvider,
            'showGreenApiWarning' => $this->showGreenApiWarning,
            'greenStatus'         => $greenStatus,
            'nasStatus'           => $nasStatus,
            'nasHeartbeat'        => $nasHeartbeat,
            'nasOutboxPending'    => $nasOutboxPending,
            'apisPeruReady'       => $apisPeruReady,
            'nasReady'            => $nasReady,
        ])->layout('layouts.app');
    }
}
