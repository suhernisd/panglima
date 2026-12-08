
(() => {
    'use strict';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    /**
     * Request AJAX terpusat.
     */
    async function sendRequest(url, method = 'POST', data = null) {
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken || '',
        };

        const options = {
            method,
            headers,
            credentials: 'same-origin',
        };

        if (data !== null) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        let result = {};

        try {
            result = await response.json();
        } catch {
            result = {};
        }

        if (!response.ok) {
            if (response.status === 401 || response.status === 419) {
                throw new Error('Sesi login berakhir. Silakan login kembali.');
            }

            if (response.status === 422) {
                const errors = result.errors || {};
                const firstError = Object.values(errors).flat()[0];

                throw new Error(firstError || 'Periksa kembali data yang dikirim.');
            }

            throw new Error(result.message || 'Terjadi kesalahan. Silakan coba lagi.');
        }

        return result;
    }

    /**
     * Menampilkan pesan di dekat tombol atau form.
     */
    function showFeedback(element, message, isError = false) {
        let feedback = element.parentElement.querySelector('.pi-feedback');

        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'pi-feedback';
            element.insertAdjacentElement('afterend', feedback);
        }

        feedback.textContent = message;
        feedback.classList.toggle('is-error', isError);

        if (!isError) {
            setTimeout(() => feedback.remove(), 3000);
        }
    }

    /**
     * Memperbarui jumlah interaksi.
     */
    function updateCounts(container, data) {
        if (!container || !data) return;

        const likeCount = container.querySelectorAll(
            '[data-interaction="like"] .pi-count'
        );

        const favoriteCount = container.querySelectorAll(
            '[data-interaction="favorite"] .pi-count'
        );

        const commentCount = container.querySelectorAll('.pi-comment-total');

        likeCount.forEach(el => {
            if (data.likes_count !== undefined) {
                el.textContent = data.likes_count;
            }
        });

        favoriteCount.forEach(el => {
            if (data.favorites_count !== undefined) {
                el.textContent = data.favorites_count;
            }
        });

        commentCount.forEach(el => {
            if (data.comments_count !== undefined) {
                el.textContent = data.comments_count;
            }
        });
    }

    /**
     * Toggle Like dan Favorit.
     */
    async function handleToggle(button) {
        if (button.disabled) return;

        button.disabled = true;

        try {
            const result = await sendRequest(button.dataset.url);

            const isLike = button.dataset.interaction === 'like';
            const active = isLike ? result.is_liked : result.is_favorited;

            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');

            const icon = button.querySelector('i');
            const label = button.querySelector('span:not(.pi-count)');

            if (isLike) {
                if (icon) {
                    icon.className = active ? 'bi bi-heart-fill' : 'bi bi-heart';
                }

                if (label) label.textContent = 'Suka';
            } else {
                if (icon) {
                    icon.className = active
                        ? 'bi bi-bookmark-fill'
                        : 'bi bi-bookmark';
                }

                if (label) {
                    label.textContent = active ? 'Tersimpan' : 'Simpan';
                }
            }

            updateCounts(button.closest('[data-content-interactions]') || document, result);
            showFeedback(button, result.message);

        } catch (error) {
            showFeedback(button, error.message, true);
        } finally {
            button.disabled = false;
        }
    }

    /**
     * Bagikan konten.
     */
    async function handleShare(button) {
        const url = button.dataset.shareUrl;
        const title = button.dataset.shareTitle || document.title;

        if (!url) return;

        try {
            if (navigator.share) {
                await navigator.share({ title, url });
            } else if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(url);
                showFeedback(button, 'Tautan berhasil disalin.');
            } else {
                const input = document.createElement('textarea');
                input.value = url;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();

                const copied = document.execCommand('copy');
                input.remove();

                if (!copied) throw new Error('Gagal menyalin tautan.');

                showFeedback(button, 'Tautan berhasil disalin.');
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                showFeedback(button, error.message || 'Gagal membagikan tautan.', true);
            }
        }
    }

    /**
     * Membuat elemen HTML komentar dengan textContent
     * agar isi komentar tidak dieksekusi sebagai HTML.
     */
    function createCommentElement(comment, section, isReply = false) {
        const item = document.createElement('div');
        item.className = isReply
            ? 'pi-comment pi-reply'
            : 'pi-comment';

        item.dataset.commentId = comment.id;

        const avatar = document.createElement('div');
        avatar.className = 'pi-comment-avatar';
        avatar.textContent = (comment.user_name || 'U').charAt(0).toUpperCase();

        const content = document.createElement('div');
        content.className = 'pi-comment-content';

        const meta = document.createElement('div');
        meta.className = 'pi-comment-meta';

        const name = document.createElement('strong');
        name.textContent = comment.user_name || 'Anggota PANGLIMA';

        const date = document.createElement('small');
        date.textContent = comment.created_at_human || 'Baru saja';

        meta.append(name, date);

        const body = document.createElement('p');
        body.className = 'pi-comment-body';
        body.textContent = comment.body;

        content.append(meta, body);

        const tools = document.createElement('div');
        tools.className = 'pi-comment-tools';

        if (!isReply) {
            const replyButton = document.createElement('button');
            replyButton.type = 'button';
            replyButton.className = 'pi-text-btn';
            replyButton.dataset.replyToggle = '';
            replyButton.textContent = 'Balas';
            tools.append(replyButton);
        }

        const deleteButton = document.createElement('button');
        deleteButton.type = 'button';
        deleteButton.className = 'pi-text-btn pi-delete-btn';
        deleteButton.dataset.commentDelete = '';
        deleteButton.dataset.url = `${section.dataset.commentUrl}/${comment.id}`;
        deleteButton.textContent = 'Hapus';

        tools.append(deleteButton);
        content.append(tools);

        if (!isReply) {
            const replyForm = createReplyForm(comment.id);
            content.append(replyForm);

            const replies = document.createElement('div');
            replies.className = 'pi-replies';
            content.append(replies);
        }

        item.append(avatar, content);

        return item;
    }

    /**
     * Form balasan untuk komentar utama.
     */
    function createReplyForm(parentId) {
        const form = document.createElement('form');
        form.className = 'pi-comment-form pi-reply-form';
        form.dataset.commentForm = '';
        form.dataset.parentId = parentId;
        form.hidden = true;

        const textarea = document.createElement('textarea');
        textarea.name = 'body';
        textarea.rows = 2;
        textarea.maxLength = 5000;
        textarea.placeholder = 'Tulis balasan...';
        textarea.required = true;

        const footer = document.createElement('div');
        footer.className = 'pi-comment-form-footer';

        const submit = document.createElement('button');
        submit.type = 'submit';
        submit.className = 'pi-submit-btn';
        submit.textContent = 'Kirim balasan';

        footer.append(submit);

        const error = document.createElement('div');
        error.className = 'pi-error';
        error.dataset.formError = '';

        form.append(textarea, footer, error);

        return form;
    }

    /**
     * Kirim komentar atau balasan.
     */
    async function handleCommentSubmit(form) {
        const section = form.closest('[data-comment-section]');
        const textarea = form.querySelector('[name="body"]');
        const submit = form.querySelector('[type="submit"]');
        const errorBox = form.querySelector('[data-form-error]');

        const body = textarea.value.trim();

        if (!body) {
            errorBox.textContent = 'Komentar tidak boleh kosong.';
            return;
        }

        const data = { body };

        if (form.dataset.parentId) {
            data.parent_id = Number(form.dataset.parentId);
        }

        submit.disabled = true;
        errorBox.textContent = '';

        try {
            const result = await sendRequest(
                section.dataset.commentUrl,
                'POST',
                data
            );

            const comment = result.comment;
            const isReply = Boolean(comment.parent_id);

            if (isReply) {
                const parent = section.querySelector(
                    `[data-comment-id="${comment.parent_id}"]`
                );

                const replies = parent?.querySelector('.pi-replies');

                if (replies) {
                    replies.append(
                        createCommentElement(comment, section, true)
                    );
                }
            } else {
                const list = section.querySelector('[data-comment-list]');
                const empty = list.querySelector('[data-empty-comments]');

                if (empty) empty.remove();

                list.append(createCommentElement(comment, section));
            }

            textarea.value = '';
            form.hidden = Boolean(form.dataset.parentId);

            updateCounts(section, result);

        } catch (error) {
            errorBox.textContent = error.message;
        } finally {
            submit.disabled = false;
        }
    }

    /**
     * Hapus komentar atau balasan.
     */
    async function handleDelete(button) {
        if (button.disabled) return;

        if (!window.confirm('Yakin ingin menghapus komentar ini?')) {
            return;
        }

        const section = button.closest('[data-comment-section]');
        const item = button.closest('[data-comment-id]');

        button.disabled = true;

        try {
            const result = await sendRequest(
                button.dataset.url,
                'DELETE'
            );

            item.remove();

            // Tampilkan pesan jika tidak ada komentar utama lagi.
            const list = section.querySelector('[data-comment-list]');
            const remaining = list.querySelector('.pi-comment');

            if (!remaining) {
                const empty = document.createElement('div');
                empty.className = 'pi-empty-comments';
                empty.dataset.emptyComments = '';
                empty.textContent = 'Belum ada komentar. Jadilah yang pertama berkomentar.';
                list.append(empty);
            }

            updateCounts(section, result);

        } catch (error) {
            showFeedback(button, error.message, true);
            button.disabled = false;
        }
    }

    /**
     * Event delegation: satu handler untuk seluruh halaman.
     */
    document.addEventListener('click', event => {
        const toggle = event.target.closest('[data-interaction="like"], [data-interaction="favorite"]');

        if (toggle) {
            event.preventDefault();
            handleToggle(toggle);
            return;
        }

        const share = event.target.closest('[data-interaction="share"]');

        if (share) {
            event.preventDefault();
            handleShare(share);
            return;
        }

        const replyToggle = event.target.closest('[data-reply-toggle]');

        if (replyToggle) {
            const comment = replyToggle.closest('[data-comment-id]');
            const form = comment?.querySelector('[data-comment-form]');

            if (form) {
                form.hidden = !form.hidden;

                if (!form.hidden) {
                    form.querySelector('textarea')?.focus();
                }
            }

            return;
        }

        const deleteButton = event.target.closest('[data-comment-delete]');

        if (deleteButton) {
            event.preventDefault();
            handleDelete(deleteButton);
        }
    });

    document.addEventListener('submit', event => {
        const form = event.target.closest('[data-comment-form]');

        if (!form) return;

        event.preventDefault();
        handleCommentSubmit(form);
    });

})();
