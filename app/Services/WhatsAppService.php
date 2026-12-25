<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public function sendMessage(string $phone, string $message): array
    {
       $response = Http::withHeaders([
            'X-Api-Token' => config('services.whatsapp.token'),
        ])->post(config('services.whatsapp.url') . '/send', [
            'phone' => $phone,
            'message' => $message,
        ]);

        $response->throw();

        return $response->json();
    }
}
