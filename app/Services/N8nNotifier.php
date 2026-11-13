<?php

// Letakkan di: app/Services/N8nNotifier.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class N8nNotifier
{
    /**
     * Kirim kabar perubahan surat ke webhook n8n.
     *
     * @param string     $event    letter.created | letter.updated | letter.deleted
     * @param array      $letter   data surat (setelah diubah, atau data terakhir kalau dihapus)
     * @param array|null $previous data surat sebelum diubah (hanya untuk letter.updated)
     */
    public static function send(string $event, array $letter, ?array $previous = null): void
    {
        $url = config('n8n.webhook_url');

        // Belum diatur atau dimatikan: lewati diam-diam, website tetap jalan normal
        if (! config('n8n.enabled') || ! $url) {
            return;
        }

        $payload = [
            'app'         => 'arsipin',
            'event'       => $event,
            'occurred_at' => now()->toIso8601String(),
            'actor'       => [
                'nama' => session('admin_nama'),
                'id'   => session('admin_id') ?? session('user_id'),
            ],
            'letter'      => $letter,
        ];

        if ($previous !== null) {
            $payload['previous']       = $previous;
            $payload['status_changed'] = ($previous['status'] ?? null) !== ($letter['status'] ?? null);
        }

        try {
            $request = Http::timeout(config('n8n.timeout'))
                ->connectTimeout(2)
                ->acceptJson()
                ->asJson();

            if ($secret = config('n8n.secret')) {
                $request = $request->withHeaders(['X-Arsipin-Secret' => $secret]);
            }

            $response = $request->post($url, $payload);

            if ($response->failed()) {
                Log::warning('n8n webhook gagal', [
                    'event'  => $event,
                    'status' => $response->status(),
                    'body'   => mb_substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Throwable $e) {
            // Gagal kirim ke n8n tidak boleh menggagalkan simpan surat
            Log::warning('n8n webhook error: ' . $e->getMessage(), ['event' => $event]);
        }
    }
}