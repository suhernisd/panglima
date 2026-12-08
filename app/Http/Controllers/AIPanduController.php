<?php

namespace App\Http\Controllers;

use App\Models\AIPanduConversation;
use App\Services\AI\AIPanduService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AIPanduController extends Controller
{
    public function __construct(
        protected AIPanduService $pandu
    ) {}

    /**
     * Chat biasa.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        try {
            $conversation = $this->getOrCreateConversation(
                $request->user()->id
            );

            // Ambil riwayat sebelum pesan baru disimpan.
            $history = $this->getHistory($conversation);

            $conversation->messages()->create([
                'role' => 'user',
                'content' => $validated['message'],
            ]);

            $jawaban = $this->pandu->chat(
                $validated['message'],
                $history
            );

            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $jawaban,
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'reply' => $jawaban,
                'conversation_id' => $conversation->id,
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Maaf, AI PANDU sedang mengalami gangguan. Silakan coba kembali.',
            ], 500);
        }
    }


    /**
     * Streaming AI PANDU menggunakan SSE.
     */
    public function stream(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $conversation = $this->getOrCreateConversation(
            $request->user()->id
        );

        // Ambil riwayat lama sebelum pesan baru disimpan.
        $history = $this->getHistory($conversation);

        // Simpan pesan anggota.
        $conversation->messages()->create([
            'role' => 'user',
            'content' => $validated['message'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return response()->stream(function () use (
            $validated,
            $conversation,
            $history
        ) {
            $sendEvent = function (array $data) {
                echo 'data: ' . json_encode(
                    $data,
                    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                ) . "\n\n";

                if (ob_get_level() > 0) {
                    ob_flush();
                }

                flush();
            };

            $jawaban = '';
            $terjadiGangguan = false;

            $pesanGangguan = 'Maaf, AI PANDU sedang mengalami gangguan. Silakan coba kembali beberapa saat lagi.';

            $sendEvent([
                'type' => 'conversation',
                'conversation_id' => $conversation->id,
            ]);

            try {
                $this->pandu->stream(
                    $validated['message'],
                    function (string $chunk) use (
                        $sendEvent,
                        &$jawaban
                    ) {
                        $jawaban .= $chunk;

                        $sendEvent([
                            'type' => 'chunk',
                            'content' => $chunk,
                        ]);
                    },
                    $history
                );

            } catch (\Throwable $e) {
                report($e);
                $terjadiGangguan = true;
            }

            // Simpan jawaban AI atau jawaban parsial.
            if (trim($jawaban) !== '') {
                $conversation->messages()->create([
                    'role' => 'assistant',
                    'content' => $jawaban,
                ]);
            } else {
                // Jika AI gagal sebelum memberikan jawaban.
                $conversation->messages()->create([
                    'role' => 'assistant',
                    'content' => $pesanGangguan,
                ]);
            }

            $conversation->update([
                'last_message_at' => now(),
            ]);

            if ($terjadiGangguan) {
                $sendEvent([
                    'type' => 'error',
                    'message' => $pesanGangguan,
                ]);

                return;
            }

            $sendEvent([
                'type' => 'done',
            ]);

        }, 200, [
            'Content-Type' => 'text/event-stream; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Accel-Buffering' => 'no',
            'Connection' => 'keep-alive',
        ]);
    }


    /**
     * Mengambil atau membuat satu percakapan milik anggota.
     */
    protected function getOrCreateConversation(int $userId): AIPanduConversation
    {
        return AIPanduConversation::firstOrCreate(
            ['user_id' => $userId],
            [
                'title' => 'Percakapan AI PANDU',
                'last_message_at' => now(),
            ]
        );
    }

    /**
     * Mengambil maksimal 10 pesan sebelumnya.
     */
    protected function getHistory(AIPanduConversation $conversation): array
    {
        return $conversation->messages()
            ->whereIn('role', ['user', 'assistant'])
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->map(fn ($item) => [
                'role' => $item->role,
                'content' => $item->content,
            ])
            ->values()
            ->all();
    }

    /**
     * Memuat percakapan terakhir anggota.
     */
    public function history(Request $request): JsonResponse
    {
        $conversation = $request->user()
            ->aiPanduConversations()
            ->with(['messages' => function ($query) {
                $query->whereIn('role', ['user', 'assistant'])
                    ->orderBy('id');
            }])
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => true,
                'conversation_id' => null,
                'messages' => [],
            ]);
        }

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'messages' => $conversation->messages->map(fn ($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])->values(),
        ]);
    }
}
