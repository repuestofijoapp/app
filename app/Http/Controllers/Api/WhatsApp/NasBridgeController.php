<?php

namespace App\Http\Controllers\Api\WhatsApp;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppOutbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class NasBridgeController extends Controller
{
    /**
     * Authenticate incoming requests from the QNAP NAS bridge client.
     */
    protected function authorizeBridge(Request $request): ?\Illuminate\Http\JsonResponse
    {
        $expectedToken = (string) config('services.nas_wa.bridge_token');
        $providedToken = (string) ($request->bearerToken() ?: $request->header('X-Bridge-Token', ''));

        if ($expectedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        return null;
    }

    /**
     * Poll pending outgoing messages & record NAS device heartbeat.
     * GET /api/nas-bridge/pending?device_online=1
     */
    public function pending(Request $request)
    {
        if ($err = $this->authorizeBridge($request)) {
            return $err;
        }

        // Track NAS bridge & gowa device status for ZettaBotSettings dashboard
        $deviceOnline = filter_var($request->query('device_online', '1'), FILTER_VALIDATE_BOOLEAN);
        Cache::put('nas_wa_heartbeat', [
            'seen_at'       => now()->timestamp,
            'device_online' => $deviceOnline,
            'ip'            => $request->ip(),
        ], 120);
        Cache::forget('zettabot_status');

        // Reclaim stale 'processing' rows stuck for > 60 seconds (max 3 attempts)
        WhatsAppOutbox::where('status', 'processing')
            ->where('updated_at', '<', now()->subSeconds(60))
            ->where('attempts', '<', 3)
            ->update(['status' => 'pending']);

        $messages = DB::transaction(function () {
            $rows = WhatsAppOutbox::where('status', 'pending')
                ->where('attempts', '<', 3)
                ->orderBy('id')
                ->limit(10)
                ->lockForUpdate()
                ->get();

            if ($rows->isNotEmpty()) {
                WhatsAppOutbox::whereIn('id', $rows->pluck('id'))->update([
                    'status'   => 'processing',
                    'attempts' => DB::raw('attempts + 1'),
                    'updated_at' => now(),
                ]);
            }

            return $rows;
        });

        return response()->json([
            'success'  => true,
            'messages' => $messages->map(fn ($m) => [
                'id'      => $m->id,
                'phone'   => $m->phone,
                'message' => $m->message,
                'type'    => $m->type,
                'payload' => $m->payload,
            ])->values(),
        ]);
    }

    /**
     * Acknowledge sent or failed message delivery from the QNAP NAS bridge.
     * POST /api/nas-bridge/ack
     */
    public function ack(Request $request)
    {
        if ($err = $this->authorizeBridge($request)) {
            return $err;
        }

        $validated = $request->validate([
            'id'          => 'required|integer|exists:whatsapp_outbox,id',
            'success'     => 'required|boolean',
            'external_id' => 'nullable|string|max:120',
            'error'       => 'nullable|string|max:1000',
        ]);

        $msg = WhatsAppOutbox::findOrFail($validated['id']);

        if ($validated['success']) {
            $msg->update([
                'status'        => 'sent',
                'external_id'   => $validated['external_id'] ?? null,
                'error_message' => null,
                'sent_at'       => now(),
            ]);
        } else {
            $msg->update([
                'status'        => $msg->attempts >= 3 ? 'failed' : 'pending',
                'error_message' => $validated['error'] ?? 'Unknown error from NAS gowa API',
            ]);
        }

        return response()->json(['success' => true]);
    }
}
