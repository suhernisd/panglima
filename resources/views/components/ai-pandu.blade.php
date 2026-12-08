
<div id="ai-pandu">
    <button
        type="button"
        id="ai-chat-toggle"
        class="ai-chat-floating"
        aria-label="Buka AI PANDU"
        aria-expanded="false"
    >
        <i class="bi bi-robot"></i>
        <span class="ai-chat-pulse"></span>
    </button>

    <section
        id="ai-chat-panel"
        class="ai-chat-panel"
        aria-label="AI PANDU"
        aria-hidden="true"
    >
        <header class="ai-chat-header">
            <div class="ai-chat-avatar">
                <i class="bi bi-robot"></i>
            </div>

            <div class="ai-chat-heading">
                <strong>AI PANDU</strong>
                <small>Pendamping Aktivitas dan Navigasi Dunia Literasi</small>
            </div>

            <button
                type="button"
                id="ai-chat-close"
                aria-label="Tutup chat"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </header>

        <div class="ai-chat-messages" id="ai-chat-messages">
            <div class="ai-chat-welcome">
                Halo! Saya AI PANDU, asisten digital PANGLIMA.

                <br><br>

                Saya siap membantu Anda menjelajahi portal,
                menemukan informasi, mengenal layanan,
                dan mengikuti aktivitas literasi.
                Ada yang bisa saya bantu?
            </div>
        </div>

        <form id="ai-chat-form" class="ai-chat-form">
            <input
                type="text"
                id="ai-chat-input"
                placeholder="Tanyakan sesuatu kepada AI PANDU..."
                autocomplete="off"
                required
            >

            <button type="submit" aria-label="Kirim pertanyaan">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>

        <div class="ai-chat-footer">
            Asisten digital literasi PANGLIMA
        </div>
    </section>
</div>
