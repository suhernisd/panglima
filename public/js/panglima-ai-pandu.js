
document.addEventListener('DOMContentLoaded', function () {
    const toggleButton = document.getElementById('ai-chat-toggle');
    const closeButton = document.getElementById('ai-chat-close');
    const chatPanel = document.getElementById('ai-chat-panel');
    const chatForm = document.getElementById('ai-chat-form');
    const chatInput = document.getElementById('ai-chat-input');
    const chatMessages = document.getElementById('ai-chat-messages');

    if (!toggleButton || !chatPanel || !chatMessages) {
        return;
    }

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content') || '';

    let conversationId = null;
    let isSending = false;

    // Membuka dan menutup panel AI PANDU.
    function toggleChat(show) {
        chatPanel.classList.toggle('active', show);

        toggleButton.setAttribute('aria-expanded', String(show));
        chatPanel.setAttribute('aria-hidden', String(!show));

        if (show && chatInput) {
            chatInput.focus();
        }
    }

    toggleButton.addEventListener('click', function () {
        toggleChat(!chatPanel.classList.contains('active'));
    });

    if (closeButton) {
        closeButton.addEventListener('click', function () {
            toggleChat(false);
        });
    }

    // Menampilkan pesan dengan aman.
    function addMessage(message, sender) {
        const messageElement = document.createElement('div');

        messageElement.textContent = message;
        messageElement.className = sender === 'user'
            ? 'ai-chat-message ai-chat-user'
            : 'ai-chat-message ai-chat-bot';

        chatMessages.appendChild(messageElement);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        return messageElement;
    }

    // Memuat riwayat percakapan dari database.
    async function loadHistory() {
        try {
            const response = await fetch('/panglima/ai-pandu/history', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Riwayat percakapan gagal dimuat.');
            }

            const data = await response.json();

            if (!data.success) {
                throw new Error('Riwayat percakapan tidak tersedia.');
            }

            conversationId = data.conversation_id || null;

            chatMessages.replaceChildren();

            (data.messages || []).forEach(function (message) {
                if (
                    !['user', 'assistant'].includes(message.role) ||
                    typeof message.content !== 'string'
                ) {
                    return;
                }

                addMessage(
                    message.content,
                    message.role === 'user' ? 'user' : 'bot'
                );
            });

        } catch (error) {
            console.error('AI PANDU history:', error);
        }
    }

    // Memproses event SSE.
    function processEvent(eventText, state) {
        const lines = eventText.split(/\r?\n/);

        for (const line of lines) {
            if (!line.startsWith('data:')) {
                continue;
            }

            const rawData = line.slice(5).trim();

            if (!rawData) {
                continue;
            }

            let data;

            try {
                data = JSON.parse(rawData);
            } catch (error) {
                continue;
            }

            if (data.type === 'conversation') {
                conversationId = data.conversation_id;
            }

            if (data.type === 'chunk') {
                state.answer += data.content || '';

                if (state.messageElement) {
                    state.messageElement.textContent = state.answer;
                }

                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            if (data.type === 'done') {
                state.isDone = true;
            }

            if (data.type === 'error') {
                throw new Error(
                    data.message || 'Terjadi gangguan pada AI PANDU.'
                );
            }
        }
    }

    // Mengirim pesan menggunakan HTTP Streaming.
    if (chatForm && chatInput) {
        chatForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (isSending) {
                return;
            }

            const message = chatInput.value.trim();

            if (!message) {
                return;
            }

            isSending = true;

            addMessage(message, 'user');

            chatInput.value = '';
            chatInput.disabled = true;

            const submitButton = chatForm.querySelector(
                'button[type="submit"]'
            );

            if (submitButton) {
                submitButton.disabled = true;
            }

            const messageElement = addMessage(
                'AI PANDU sedang berpikir...',
                'bot'
            );

            const state = {
                answer: '',
                isDone: false,
                messageElement: messageElement
            };

            try {
                const response = await fetch('/panglima/ai-pandu/stream', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'text/event-stream, application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        message: message
                    })
                });

                if (!response.ok) {
                    let errorMessage = 'AI PANDU gagal memberikan jawaban.';

                    try {
                        const errorData = await response.json();
                        errorMessage = errorData.message || errorMessage;
                    } catch (error) {
                        // Gunakan pesan bawaan.
                    }

                    throw new Error(errorMessage);
                }

                if (!response.body) {
                    throw new Error(
                        'Browser tidak mendukung pembacaan streaming.'
                    );
                }

                const reader = response.body.getReader();
                const decoder = new TextDecoder('utf-8');

                let buffer = '';

                while (!state.isDone) {
                    const result = await reader.read();

                    if (result.done) {
                        buffer += decoder.decode();
                        break;
                    }

                    buffer += decoder.decode(result.value, {
                        stream: true
                    });

                    let separatorIndex;

                    while (
                        (separatorIndex = buffer.search(/\r?\n\r?\n/)) !== -1
                    ) {
                        const eventText = buffer.slice(0, separatorIndex);
                        const separator = buffer.match(/\r?\n\r?\n/)[0];

                        buffer = buffer.slice(
                            separatorIndex + separator.length
                        );

                        processEvent(eventText, state);

                        if (state.isDone) {
                            break;
                        }
                    }
                }

                if (!state.isDone && buffer.trim()) {
                    processEvent(buffer, state);
                }

                if (!state.isDone) {
                    throw new Error(
                        'Koneksi streaming terputus sebelum jawaban selesai.'
                    );
                }

                if (!state.answer) {
                    messageElement.textContent = 'AI PANDU belum memberikan jawaban.';
                }

            } catch (error) {
                messageElement.textContent = error.message ||
                    'Maaf, terjadi gangguan. Silakan coba kembali.';

            } finally {
                isSending = false;
                chatInput.disabled = false;

                if (submitButton) {
                    submitButton.disabled = false;
                }

                chatInput.focus();
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });
    }

    // Otomatis memuat riwayat ketika halaman dibuka.
    loadHistory();
});
