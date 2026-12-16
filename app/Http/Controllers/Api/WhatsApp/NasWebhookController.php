<?php

namespace App\Http\Controllers\Api\WhatsApp;

use App\Http\Controllers\Controller;
use App\Services\ZettaBotConversationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NasWebhookController extends Controller
{
    /**
     * Handle incoming webhook events from gowa (QNAP TS-431KX NAS).
     */
    public function handle(Request $request, ZettaBotConversationService $conversation)
    {
        $expectedSecret = (string) config('services.nas_wa.webhook_secret');
        if ($expectedSecret !== '') {
            $providedSecret = (string) (
                $request->header('X-Webhook-Secret')
                ?: $request->header('X-Hub-Signature-256')
                ?: $request->query('secret', '')
            );

            // Support raw secret match or HMAC-SHA256 signature (gowa format: sha256=<hex>)
            $rawBody = $request->getContent();
            $expectedHmac = 'sha256=' . hash_hmac('sha256', $rawBody, $expectedSecret);

            if (!hash_equals($expectedSecret, $providedSecret) && !hash_equals($expectedHmac, $providedSecret)) {
                Log::warning('NAS Webhook: firma o secreto inválido.', ['ip' => $request->ip()]);
                return response()->json(['status' => 'unauthorized'], 401);
            }
        }

        $data = $request->all();

        // Ignore self/outgoing messages if flag present
        if (($data['from_me'] ?? false) === true || ($data['payload']['from_me'] ?? false) === true) {
            return response()->json(['status' => 'ignored_self']);
        }

        // gowa v10.4.0 formats: { event: 'message', payload: { from, body } } or flat { from, message: { text } }
        $sender = (string) (
            $data['payload']['from']
            ?? $data['from']
            ?? $data['sender_id']
            ?? $data['chat_id']
            ?? ''
        );

        $text = (string) (
            $data['payload']['body']
            ?? $data['message']['text']
            ?? $data['message']['conversation']
            ?? $data['body']
            ?? $data['text']
            ?? ''
        );

        Log::info("NAS Webhook received | Sender: {$sender} | Text: '{$text}'");

        if ($sender !== '' && $text !== '') {
            $conversation->handleIncoming($sender, $text, 'NAS QNAP');
        }

        return response()->json(['status' => 'success']);
    }
}
