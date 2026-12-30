<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    public function kirim(string $pesan): bool
    {
        $token = config('services.telegram.token');

        return Http::withOptions(['curl' => [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA]])
            ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => config('services.telegram.chat_id'),
                'text' => $pesan,
            ])->successful();
    }
}