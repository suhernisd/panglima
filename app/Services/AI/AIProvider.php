<?php

namespace App\Services\AI;

interface AIProvider
{
    /**
     * Mengirim pesan ke model AI dan mengambil jawaban lengkap.
     */
    public function chat(
        array $messages,
        array $options = []
    ): string;

    /**
     * Mengirim pesan ke model AI dan menghasilkan jawaban bertahap.
     */
    public function stream(
        array $messages,
        callable $onChunk,
        array $options = []
    ): void;
}
