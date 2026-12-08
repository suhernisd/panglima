
document.addEventListener('DOMContentLoaded', function () {
    const feed = document.getElementById('profile-post-feed');

    // JavaScript hanya berjalan pada halaman profil.
    if (!feed) return;

    const csrfToken = feed.dataset.csrf;

    /**
     * Mengirim request AJAX.
     */
    async function sendRequest(url, method = 'POST', data = null) {
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
        };

        const options = {
            method,
            headers,
        };

        if (data) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        let result = {};

        try {
            result = await response.json();
        } catch (error) {
            throw new Error('Respons server tidak dapat dibaca.');
        }

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                const firstError = Object.values(result.errors)[0];
                throw new Error(
                    firstError?.[0] || 'Data yang dikirim tidak valid.'
                );
            }

            throw new Error(
                result.message || 'Terjadi kesalahan. Silakan coba lagi.'
            );
        }

        return result;
    }

    /**
     * Mengamankan teks sebelum dimasukkan ke HTML.
     */
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char];
        });
    }

    /**
     * Memperbarui jumlah suka dan komentar.
     */
    function updateCounts(post, result) {
        const likeCount = post.querySelector('.post-like-count span');
        const commentCount = post.querySelector('.comment-count-number');

        if (likeCount && result.likes_count !== undefined) {
            likeCount.textContent = result.likes_count;
        }

        if (commentCount && result.comments_count !== undefined) {
            commentCount.textContent = result.comments_count;
        }
    }

    /**
     * Memperbarui ikon dan status tombol suka.
     */
    function updateLikeButton(post, result) {
        const button = post.querySelector('[data-action="like"]');

        if (!button) return;

        const icon = button.querySelector('i');
        const isLiked = Boolean(result.is_liked);

        button.classList.toggle('is-liked', isLiked);

        button.setAttribute(
            'aria-pressed',
            isLiked ? 'true' : 'false'
        );

        button.setAttribute(
            'aria-label',
            isLiked ? 'Batalkan suka' : 'Suka postingan'
        );

        if (icon) {
            icon.className = isLiked
                ? 'bi bi-heart-fill'
                : 'bi bi-heart';
        }
    }

    /**
     * Membuat elemen komentar.
     */
    function createCommentElement(comment, isReply = false) {
        const wrapper = document.createElement('div');

        wrapper.className = isReply
            ? 'comment-item reply-item'
            : 'comment-item';

        wrapper.dataset.commentId = comment.id;

        const initial = escapeHtml(
            (comment.user_name || 'A').trim().charAt(0).toUpperCase()
        );

        const replyButton = isReply
            ? ''
            : `
                <button type="button"
                    data-action="reply"
                    data-comment-id="${comment.id}">
                    Balas
                </button>
            `;

        wrapper.innerHTML = `
            <div class="comment-main">
                <div class="comment-avatar">${initial}</div>

                <div class="comment-content">
                    <div class="comment-bubble">
                        <strong>${escapeHtml(
                            comment.user_name || 'Anggota PANGLIMA'
                        )}</strong>
                        <p>${escapeHtml(comment.body).replace(/\n/g, '<br>')}</p>
                    </div>

                    <div class="comment-meta">
                        <span>${escapeHtml(
                            comment.created_at_human || 'Baru saja'
                        )}</span>
                        ${replyButton}
                    </div>
                </div>
            </div>

            ${isReply ? '' : `
                <div class="comment-replies"></div>
                <div class="reply-form-container"></div>
            `}
        `;

        return wrapper;
    }

    /**
     * Membuat form balasan.
     */
    function createReplyForm(parentId) {
        const form = document.createElement('form');

        form.className = 'inline-comment-form reply-comment-form';
        form.dataset.commentForm = '';
        form.dataset.parentId = parentId;

        form.innerHTML = `
            <textarea name="body"
                rows="1"
                maxlength="5000"
                placeholder="Tulis balasan..."
                required></textarea>

            <button type="submit" aria-label="Kirim balasan">
                <i class="bi bi-send-fill"></i>
            </button>
        `;

        return form;
    }

    /**
     * Membuka atau menutup panel komentar.
     */
    function toggleComments(post) {
        const panel = post.querySelector('.post-comments-panel');

        if (!panel) return;

        panel.hidden = !panel.hidden;

        if (!panel.hidden) {
            const textarea = panel.querySelector(
                '.inline-comment-form textarea'
            );

            if (textarea) textarea.focus();
        }
    }

    /**
     * Event klik: suka, komentar, dan balas.
     */
    feed.addEventListener('click', async function (event) {
        const button = event.target.closest('button[data-action]');

        if (!button || !feed.contains(button)) return;

        const action = button.dataset.action;
        const post = button.closest('.feed-post');

        if (!post) return;

        if (action === 'toggle-comments') {
            toggleComments(post);
            return;
        }

        if (action === 'reply') {
            const commentItem = button.closest('.comment-item');

            const container = commentItem?.querySelector(
                '.reply-form-container'
            );

            if (!container) return;

            const existingForm = container.querySelector('form');

            if (existingForm) {
                existingForm.remove();
                return;
            }

            // Tutup form balasan lain pada postingan yang sama.
            post.querySelectorAll('.reply-form-container').forEach(
                function (item) {
                    item.innerHTML = '';
                }
            );

            const form = createReplyForm(button.dataset.commentId);

            container.appendChild(form);
            form.querySelector('textarea').focus();

            return;
        }

        if (action === 'like') {
            if (button.disabled) return;

            button.disabled = true;

            try {
                const result = await sendRequest(
                    post.dataset.likeUrl
                );

                updateLikeButton(post, result);
                updateCounts(post, result);

            } catch (error) {
                alert(error.message);
            } finally {
                button.disabled = false;
            }
        }
    });

    /**
     * Mengirim komentar dan balasan.
     */
    feed.addEventListener('submit', async function (event) {
        const form = event.target.closest('[data-comment-form]');

        if (!form || !feed.contains(form)) return;

        event.preventDefault();

        const post = form.closest('.feed-post');
        const textarea = form.querySelector('textarea');

        const submitButton = form.querySelector(
            'button[type="submit"], button'
        );

        if (!post || !textarea) return;

        const body = textarea.value.trim();

        if (!body) {
            textarea.focus();
            return;
        }

        if (form.dataset.sending === 'true') return;

        form.dataset.sending = 'true';

        if (submitButton) submitButton.disabled = true;

        try {
            const payload = { body };

            if (form.dataset.parentId) {
                payload.parent_id = Number(form.dataset.parentId);
            }

            const result = await sendRequest(
                post.dataset.commentUrl,
                'POST',
                payload
            );

            if (!result.comment) {
                throw new Error(
                    'Komentar berhasil dikirim, tetapi data komentar tidak ditemukan.'
                );
            }

            const commentElement = createCommentElement(
                result.comment,
                Boolean(result.comment.parent_id)
            );

            if (result.comment.parent_id) {
                const parent = post.querySelector(
                    `.comment-item[data-comment-id="${result.comment.parent_id}"]`
                );

                const replies = parent?.querySelector('.comment-replies');

                if (replies) {
                    replies.appendChild(commentElement);
                }
            } else {
                const list = post.querySelector('.inline-comment-list');

                if (list) {
                    list.appendChild(commentElement);
                }
            }

            textarea.value = '';

            if (form.dataset.parentId) {
                form.remove();
            } else {
                textarea.focus();
            }

            updateCounts(post, result);

        } catch (error) {
            alert(error.message);
        } finally {
            form.dataset.sending = 'false';

            if (submitButton) submitButton.disabled = false;
        }
    });

    /**
     * Enter untuk mengirim komentar.
     * Shift + Enter untuk baris baru.
     */
    feed.addEventListener('keydown', function (event) {
        if (
            event.target.matches('.inline-comment-form textarea') &&
            event.key === 'Enter' &&
            !event.shiftKey
        ) {
            event.preventDefault();

            const form = event.target.closest('form');

            if (form) {
                form.requestSubmit();
            }
        }
    });
});
