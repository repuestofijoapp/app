<?php

namespace App\Services;

use App\Models\ZbotQuery;
use Illuminate\Support\Facades\Log;

class ZettaBotConversationService
{
    /**
     * Process an incoming WhatsApp text/button message for the active ZettaBot conversation.
     * Compatible with Green API (@c.us) and gowa/NAS/APIs Perú (@s.whatsapp.net).
     */
    public function handleIncoming(string $sender, string $text, string $providerLabel = 'WhatsApp'): void
    {
        $text = strtoupper(trim($text));
        if (empty($sender) || empty($text)) {
            return;
        }

        // Strip device suffix (e.g. 51983064166:0@s.whatsapp.net) and domain to get pure digits
        $senderWithoutDevice = preg_replace('/:[0-9]+@/', '@', $sender);
        $digits = preg_replace('/[^0-9]/', '', $senderWithoutDevice);

        if (empty($digits)) {
            return;
        }

        $candidateChatIds = [
            $digits . '@c.us',
            $digits . '@s.whatsapp.net',
        ];

        $query = ZbotQuery::whereIn('chat_id', $candidateChatIds)
            ->where('current_step', '!=', 'completed')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$query) {
            Log::warning("{$providerLabel}: No active zbot_query found for digits {$digits}");
            return;
        }

        $ws = new WhatsAppService();
        $replyTarget = $query->chat_id ?: $sender;

        if ($query->current_step === 'initial') {
            if (
                str_contains($text, 'SI') ||
                str_contains($text, 'BTN_YES') ||
                str_contains($text, 'TENGO') ||
                $text === '1' ||
                str_contains($text, '1️⃣') ||
                preg_match('/^1\s+\d+/', $text)
            ) {
                $parts = preg_split('/\s+/', $text);
                $potentialPrice = null;
                foreach ($parts as $p) {
                    $cleanP = preg_replace('/[^0-9.]/', '', $p);
                    if (is_numeric($cleanP) && $cleanP != '1') {
                        $potentialPrice = $cleanP;
                        break;
                    }
                }

                if ($potentialPrice) {
                    $query->update([
                        'status' => 'confirmed',
                        'current_step' => 'completed',
                        'price' => $potentialPrice,
                        'response_text' => 'Confirmado con precio: ' . $potentialPrice,
                    ]);
                    $ws->sendFinalConfirmation($replyTarget);
                } else {
                    $query->update(['current_step' => 'asking_price']);
                    $itemCount = count($query->items_json ?? []);
                    if ($itemCount === 1) {
                        $ws->sendMessage($replyTarget, '¡Excelente! Confirma el PRECIO de este producto por favor. Solo envía el número (Ej: 150).');
                    } else {
                        $ws->sendMessage($replyTarget, "¡Excelente! Confirma los PRECIOS de estos *{$itemCount}* productos en orden por favor.");
                    }
                }
            } elseif (
                str_contains($text, 'NO') ||
                str_contains($text, 'BTN_NO') ||
                str_contains($text, 'STOCK') ||
                $text === '2' ||
                str_contains($text, '2️⃣')
            ) {
                $query->update([
                    'status' => 'denied',
                    'current_step' => 'completed',
                    'response_text' => $text,
                ]);
                $ws->sendDenialThanks($replyTarget);
            }
        } elseif ($query->current_step === 'asking_price') {
            $query->update([
                'status' => 'confirmed',
                'current_step' => 'completed',
                'price' => $text,
                'response_text' => 'Precio: ' . $text,
            ]);
            $ws->sendFinalConfirmation($replyTarget);
        }
    }
}
