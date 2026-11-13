<?php

// Letakkan di: config/n8n.php

return [

    // Matikan sementara tanpa menghapus URL: N8N_ENABLED=false
    'enabled' => env('N8N_ENABLED', true),

    // URL Webhook dari node Webhook di n8n (pakai Production URL)
    'webhook_url' => env('N8N_WEBHOOK_URL'),

    // Opsional. Dikirim sebagai header X-Arsipin-Secret supaya n8n bisa menolak request asing
    'secret' => env('N8N_WEBHOOK_SECRET'),

    // Batas waktu tunggu (detik). Kalau n8n lambat, proses simpan surat tidak ikut macet lama
    'timeout' => (int) env('N8N_TIMEOUT', 4),

];