<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAIProvider implements AIProvider
{
    public function chat(
        array $messages,
        array $options = []
    ): string {
        $apiKey = config('services.openai.key');

        if (blank($apiKey)) {
            throw new RuntimeException(
                'API Key AI belum dikonfigurasi.'
            );
        }

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post(
                config(
                    'services.openai.url',
                    'https://api.openai.com/v1/chat/completions'
                ),
                [
                    'model' => config(
                        'services.openai.model',
                        'gpt-4o-mini'
                    ),
                    'messages' => $messages,
                    'temperature' => $options['temperature'] ?? 0.7,
                    'max_tokens' => $options['max_tokens'] ?? 1000,
                ]
            );

        if ($response->failed()) {
            throw new RuntimeException(
                'Layanan AI gagal: ' . $response->json('error.message', 'Terjadi kesalahan.')
            );
        }

        $answer = $response->json('choices.0.message.content');

        if (! is_string($answer) || blank($answer)) {
            throw new RuntimeException(
                'Model AI tidak memberikan jawaban.'
            );
        }

        return $answer;
    }
}
