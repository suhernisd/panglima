
@extends('layouts.app')

@section('title', 'Playing '.$activity->title.' | PANGLIMA')

@php
    $gameUrl = url(
        'panglima/game-assets/' .
        $activity->id . '/' .
        $attempt->id . '/index.html'
    );

    $gameToken = data_get($attempt->details, 'game_token', '');

    // Endpoint POST untuk menerima hasil permainan.
    $resultUrl = route('panglima.games.result.receive', [
        'activity' => $activity->slug,
        'attempt' => $attempt->id,
    ]);

    // Halaman GET untuk menampilkan hasil permainan.
    $resultPageUrl = route('panglima.games.result', [
        'activity' => $activity->slug,
        'attempt' => $attempt->id,
    ]);

    $csrfToken = csrf_token();
@endphp

@push('styles')
<style>
    .panglima-play-page {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 22px;
    }

    .game-play-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 17px;
    }

    .game-play-heading {
        min-width: 0;
    }

    .game-play-heading .eyebrow {
        display: block;
        margin-bottom: 5px;
        color: #2878d0;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 1.5px;
    }

    .game-play-heading h1 {
        margin: 0;
        color: #102b4e;
        font-size: clamp(19px, 3vw, 26px);
        font-weight: 900;
        overflow-wrap: anywhere;
    }

    .game-back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 10px 15px;
        border: 1px solid #dce6f1;
        border-radius: 10px;
        background: #fff;
        color: #36516e;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .game-back-button:hover {
        border-color: #2878d0;
        color: #2878d0;
    }

    .game-play-frame-wrap {
        position: relative;
        overflow: hidden;
        border: 1px solid #dce6f1;
        border-radius: 17px;
        background: #07182e;
        box-shadow: 0 12px 35px rgba(16,43,78,.12);
    }

    .game-frame {
        display: block;
        width: 100%;
        height: min(78vh, 850px);
        min-height: 620px;
        border: 0;
        background: #fff;
    }

    .game-play-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 13px 3px 0;
        color: #8794a5;
        font-size: 11px;
    }

    .game-play-footer strong {
        color: #2878d0;
    }

    @media (max-width: 650px) {
        html,
        body {
            overflow-x: hidden;
        }

        .panglima-play-page {
            width: 100%;
            max-width: 100%;
            height: calc(100dvh - 125px);
            min-height: 0;
            margin: 0;
            padding: 4px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .game-play-topbar {
            flex: 0 0 auto;
            align-items: center;
            gap: 5px;
            margin-bottom: 5px;
        }

        .game-play-heading .eyebrow {
            font-size: 7px;
            margin-bottom: 1px;
            letter-spacing: .7px;
        }

        .game-play-heading h1 {
            font-size: 12px;
            line-height: 1.2;
        }

        .game-back-button {
            padding: 4px 6px;
            gap: 3px;
            border-radius: 6px;
            font-size: 8px;
        }

        .game-play-frame-wrap {
            flex: 1 1 0;
            min-height: 0;
            width: 100%;
            border-radius: 6px;
            box-shadow: none;
        }

        .game-frame {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 0;
            border: 0;
        }

        .game-play-footer {
            display: none;
        }
    }

    @media (max-width: 380px) {
        .panglima-play-page {
            height: calc(100dvh - 115px);
            padding: 3px;
        }

        .game-play-heading h1 {
            font-size: 11px;
        }

        .game-back-button {
            padding: 3px 5px;
            font-size: 7px;
        }
    }

    /* Sembunyikan AI PANDU hanya pada halaman bermain Game */
    .panglima-play-page ~ #ai-pandu,
    .panglima-play-page .ai-pandu-widget,
    .panglima-play-page .ai-pandu-button,
    body:has(.panglima-play-page) #ai-pandu,
    body:has(.panglima-play-page) .ai-pandu-widget,
    body:has(.panglima-play-page) .ai-pandu-button {
        display: none !important;
    }
</style>
@endpush

@section('content')

<main class="panglima-play-page">

    <div class="game-play-topbar">
        <div class="game-play-heading">
            <span class="eyebrow">PANGLIMA GAME ARENA</span>
            <h1>{{ $activity->title }}</h1>
        </div>

        <a href="{{ route('panglima.games.index') }}"
           class="game-back-button">
            <i class="bi bi-arrow-left"></i>
            <span>Daftar Game</span>
        </a>
    </div>

    <section class="game-play-frame-wrap">
        <iframe
            id="panglima-game-frame"
            src="{{ $gameUrl }}"
            class="game-frame"
            title="Game {{ $activity->title }}"
            sandbox="allow-scripts"
            allow="fullscreen"
            referrerpolicy="no-referrer">
        </iframe>
    </section>

    <div class="game-play-footer">
        <span>
            <i class="bi bi-shield-check"></i>
            Game berjalan dalam lingkungan terisolasi PANGLIMA.
        </span>

        <span>
            <strong>PANGLIMA</strong> · Petualang Literasi Masyarakat
        </span>
    </div>

</main>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const gameFrame = document.getElementById('panglima-game-frame');

    if (!gameFrame) return;

    const gameToken = {{ Illuminate\Support\Js::from($gameToken) }};
    const resultUrl = {{ Illuminate\Support\Js::from($resultUrl) }};
    const resultPageUrl = {{ Illuminate\Support\Js::from($resultPageUrl) }};
    const csrfToken = {{ Illuminate\Support\Js::from($csrfToken) }};

    let resultSent = false;
    let resultAccepted = false;
    let redirectAfterResult = false;
    let redirecting = false;

    function openResultPage(url) {
        if (redirecting) return;

        redirecting = true;

        window.location.href = url || resultPageUrl;
    }

    window.addEventListener('message', async function (event) {

        // Pastikan pesan berasal dari iframe Game ini.
        if (event.source !== gameFrame.contentWindow) {
            return;
        }

        const message = event.data;

        if (!message || !message.type) {
            return;
        }

        /*
         * GAME SELESAI / KELUAR GAME
         *
         * Menang maupun kalah yang menekan tombol
         * Keluar Game akan diarahkan ke halaman hasil.
         */
        if (message.type === 'PANGLIMA_GAME_FINISHED') {

            redirectAfterResult = true;

            if (resultAccepted) {
                openResultPage();
            }

            return;
        }

        /*
         * TERIMA HASIL GAME
         */
        if (message.type !== 'PANGLIMA_GAME_RESULT') {
            return;
        }

        if (
            !message.result ||
            typeof message.result !== 'object' ||
            Array.isArray(message.result)
        ) {
            return;
        }

        if (resultSent) {
            return;
        }

        resultSent = true;

        try {

            const response = await fetch(resultUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    game_token: gameToken,
                    result: message.result,
                }),
            });

            const data = await response.json();

            if (!response.ok) {

                resultSent = false;

                console.error('Hasil Game ditolak:', data);

                alert(
                    data.message ||
                    'Hasil Game belum dapat disimpan.'
                );

                return;
            }

            if (!data.completed || !data.redirect_url) {

                resultSent = false;

                console.error('Respons hasil Game tidak lengkap:', data);

                alert(
                    'Hasil diterima, tetapi belum dikonfirmasi selesai oleh server.'
                );

                return;
            }

            console.log('Hasil Game berhasil disimpan:', data);

            resultAccepted = true;

            // Jika pemain sudah menekan Keluar Game,
            // langsung buka halaman hasil.
            if (redirectAfterResult) {
                openResultPage(data.redirect_url);
            }

        } catch (error) {

            resultSent = false;

            console.error('Gagal mengirim hasil Game:', error);

            alert(
                'Koneksi bermasalah. Hasil Game belum berhasil dikirim.'
            );
        }
    });

});
</script>
@endpush
