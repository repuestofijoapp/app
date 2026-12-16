<?php

namespace App\Http\Controllers\Api\WhatsApp;

use App\Http\Controllers\Controller;
use App\Models\ZbotQuery;
use App\Services\ZettaBotConversationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GreenApiWebhookController extends Controller
{
    /**
     * Handle the Green API incoming webhook.
     */
    public function handle(Request $request, ZettaBotConversationService $conversation)
    {
        $data = $request->all();
        $type = $data['typeWebhook'] ?? '';

        $totalQueries = ZbotQuery::count();
        Log::info("Green API Webhook [{$type}] - Total Queries: {$totalQueries}");

        if ($type === 'incomingMessageReceived') {
            $sender = $data['senderData']['chatId'] ?? '';
            $text = $data['messageData']['textMessageData']['textMessage'] ?? '';

            if (isset($data['messageData']['buttonsResponseMessageData'])) {
                $text = $data['messageData']['buttonsResponseMessageData']['buttonId'] ?? $text;
            }

            Log::info("Webhook Message - Raw Sender: {$sender} | Raw Text: '{$text}'");
            $conversation->handleIncoming($sender, $text, 'Green API');
        } elseif ($type === 'quotaExceeded') {
            Log::warning('⚠️  GREEN API QUOTA EXCEEDED: La instancia ha superado el límite de mensajes del plan.', [
                'instance' => $data['instanceData'] ?? [],
                'timestamp' => now()->toDateTimeString(),
            ]);
        } elseif ($type === 'statusInstanceChanged') {
            $state = $data['stateInstance'] ?? 'unknown';
            Log::info("Green API estado de instancia cambiado: {$state}");
        } else {
            Log::info("Green API Webhook tipo no manejado: [{$type}]");
        }

        return response()->json(['status' => 'success']);
    }
}
