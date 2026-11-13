<?php

// Letakkan di: config/supabase.php

return [
    'url'      => rtrim((string) env('SUPABASE_URL', ''), '/'),
    'anon_key' => (string) env('SUPABASE_ANON_KEY', ''),
];
