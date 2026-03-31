<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public static function send($phone, $message)
    {
        $apiKey  = config('services.whatsapp.api_key');
        $encoded = urlencode($message);

        try {
            Http::get("https://api.callmebot.com/whatsapp.php", [
                'phone'  => $phone,
                'text'   => $encoded,
                'apikey' => $apiKey,
            ]);
        } catch (\Exception $e) {
            // Silently fail so app continues working
        }
    }
}