<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaProvider implements AIProvider
{
    /**
     * Mengirim pesan dan menerima jawaban lengkap.
     */
    public function chat(array $messages, array $options = []): string
    {
        $url = rtrim(
            config('services.ollama.url', 'http://127.0.0.1:11434'),
            '/'
        );

        $response = Http::timeout(120)->post($url . '/api/chat', [
            'model' => config('services.ollama.model', 'qwen2.5:1.5b'),
            'messages' => $messages,
            'stream' => false,
            'options' => [
                'temperature' => $options['temperature'] ?? 0.7,
                'num_predict' => $options['num_predict'] ?? 1000,
            ],
        ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'Gagal menghubungi Ollama: ' . $response->body()
            );
        }

        $content = $response->json('message.content');

        if (!is_string($content) || trim($content) === '') {
            throw new RuntimeException('Ollama tidak memberikan jawaban.');
        }

        return trim($content);
    }

    /**
     * Mengirim pesan dan menerima jawaban secara bertahap.
     */
    public function stream(
        array $messages,
        callable $onChunk,
        array $options = []
    ): void {
        $url = rtrim(
            config('services.ollama.url', 'http://127.0.0.1:11434'),
            '/'
        );

        $response = Http::withOptions([
            'stream' => true,
        ])->timeout(120)->post($url . '/api/chat', [
            'model' => config('services.ollama.model', 'qwen2.5:1.5b'),
            'messages' => $messages,
            'stream' => true,
            'options' => [
                'temperature' => $options['temperature'] ?? 0.7,
                'num_predict' => $options['num_predict'] ?? 1000,
            ],
        ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'Gagal menghubungi Ollama: ' . $response->body()
            );
        }

        $body = $response->toPsrResponse()->getBody();
        $buffer = '';

        while (!$body->eof()) {
            $buffer .= $body->read(1024);

            while (($position = strpos($buffer, "\n")) !== false) {
                $line = trim(substr($buffer, 0, $position));
                $buffer = substr($buffer, $position + 1);

                if ($line === '') {
                    continue;
                }

                $data = json_decode($line, true);

                if (!is_array($data)) {
                    continue;
                }

                if (!empty($data['error'])) {
                    throw new RuntimeException($data['error']);
                }

                $content = $data['message']['content'] ?? '';

                if (is_string($content) && $content !== '') {
                    $onChunk($content);
                }

                if (!empty($data['done'])) {
                    return;
                }
            }
        }

        // Memproses data terakhir jika tidak diakhiri newline.
        $line = trim($buffer);

        if ($line !== '') {
            $data = json_decode($line, true);

            if (is_array($data)) {
                if (!empty($data['error'])) {
                    throw new RuntimeException($data['error']);
                }

                $content = $data['message']['content'] ?? '';

                if (is_string($content) && $content !== '') {
                    $onChunk($content);
                }
            }
        }
    }
}
