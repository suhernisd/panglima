<?php

namespace App\Services\AI;

use InvalidArgumentException;

class AIEngine
{
    protected AIProvider $provider;

    public function __construct(AIProvider $provider)
    {
        $this->provider = $provider;
    }

    /**
     * Mengirim percakapan ke provider AI.
     */
    public function chat(
        array $messages,
        array $options = []
    ): string {
        if (empty($messages)) {
            throw new InvalidArgumentException(
                'Pesan AI tidak boleh kosong.'
            );
        }

        return $this->provider->chat(
            $messages,
            $options
        );
    }

    /**
     * Mengirim percakapan dan menerima jawaban secara bertahap.
     */
    public function stream(
        array $messages,
        callable $onChunk,
        array $options = []
    ): void {
        if (empty($messages)) {
            throw new InvalidArgumentException(
                'Pesan AI tidak boleh kosong.'
            );
        }

        $this->provider->stream(
            $messages,
            $onChunk,
            $options
        );
    }
}
