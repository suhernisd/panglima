
document.addEventListener('DOMContentLoaded', function () {
    const commentsList = document.getElementById('literary-comments-list');
    const commentCount = document.getElementById('literary-comment-count');
    const commentCountHeading = document.getElementById('literary-comment-count-heading');
    const likeCount = document.getElementById('literary-like-count');
    const emptyComments = document.getElementById('literary-empty-comments');

    /**
     * Menampilkan pesan pada form.
     */
    function showMessage(container, message, isError = false) {
        if (!container) return;

        let feedback = container.querySelector('.literary-ajax-feedback');

        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'literary-ajax-feedback';
            feedback.style.marginTop = '8px';
            container.appendChild(feedback);
        }

        feedback.textContent = message;
        feedback.className = 'literary-ajax-feedback ' +
            (isError ? 'text-danger' : 'text-success');
    }

    /**
     * Mengambil pesan error dari respons Laravel.
     */
    function getErrorMessage(data) {
        if (data.errors) {
            const firstError = Object.values(data.errors)[0];

            if (firstError && firstError.length) {
                return firstError[0];
            }
        }

        return data.message || 'Terjadi kesalahan. Silakan coba kembali.';
    }

    /**
     * Membuat elemen HTML dengan aman.
     */
    function createElement(tag, className, text) {
        const element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (text !== undefined) {
            element.textContent = text;
        }

        return element;
    }

    /**
     * Memperbarui jumlah komentar utama.
     */
    function updateCommentCount() {
        [commentCount, commentCountHeading].forEach(element => {
            if (!element) return;

            const current = parseInt(element.textContent.trim(), 10) || 0;
            element.textContent = current + 1;
        });
    }

    /**
     * Membuat form balasan untuk komentar baru.
     */
    function createReplyForm(parentId, action, csrfToken) {
        const details = document.createElement('details');
        details.style.marginTop = '10px';

        const summary = createElement('summary');
        summary.style.cursor = 'pointer';
        summary.style.color = '#102b4e';

        const replyIcon = createElement('i', 'bi bi-reply');
        summary.appendChild(replyIcon);
        summary.appendChild(document.createTextNode(' Balas komentar'));

        const form = document.createElement('form');
        form.action = action;
        form.method = 'POST';
        form.className = 'literary-comment-form literary-reply-form';
        form.style.marginTop = '12px';

        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = csrfToken;

        const parentInput = document.createElement('input');
        parentInput.type = 'hidden';
        parentInput.name = 'parent_id';
        parentInput.value = parentId;

        const textarea = document.createElement('textarea');
        textarea.name = 'body';
        textarea.rows = 2;
        textarea.maxLength = 5000;
        textarea.required = true;
        textarea.className = 'form-control';
        textarea.placeholder = 'Tulis balasan...';

        const error = createElement('div', 'literary-comment-error text-danger');
        error.style.display = 'none';
        error.style.marginTop = '5px';

        const button = createElement('button', 'btn-literary-primary');
        button.type = 'submit';
        button.style.marginTop = '10px';

        const sendIcon = createElement('i', 'bi bi-reply');
        button.append(sendIcon, document.createTextNode(' Kirim Balasan'));

        form.append(token, parentInput, textarea, error, button);
        details.append(summary, form);

        return details;
    }

    /**
     * Membuat tampilan komentar atau balasan baru.
     */
    function createCommentElement(comment, options = {}) {
        const isReply = Boolean(comment.parent_id);
        const wrapper = createElement('div');

        if (isReply) {
            wrapper.style.cssText =
                'margin:15px 0 0 25px;' +
                'padding:12px;' +
                'border-left:3px solid #f4c66a;' +
                'background:#f8f9fa;' +
                'border-radius:5px;';
        } else {
            wrapper.className = 'literary-comment-item';
            wrapper.id = 'literary-comment-' + comment.id;
            wrapper.style.cssText =
                'border:1px solid #e5e7eb;' +
                'border-radius:10px;' +
                'padding:15px;' +
                'margin-bottom:15px;';
        }

        const header = createElement('div');
        header.style.cssText =
            'display:flex;justify-content:space-between;' +
            'gap:10px;flex-wrap:wrap;';

        const author = createElement('strong');
        const personIcon = createElement('i', 'bi bi-person-circle');

        author.append(personIcon);
        author.appendChild(
            document.createTextNode(
                ' ' + (comment.user_name || 'Anggota PANGLIMA')
            )
        );

        const date = createElement(
            'small',
            'text-muted',
            comment.created_at_human || 'Baru saja'
        );

        header.append(author, date);

        const body = createElement('p');
        body.style.whiteSpace = 'pre-line';
        body.style.marginTop = isReply ? '8px' : '10px';
        body.style.marginBottom = isReply ? '0' : '10px';
        body.textContent = comment.body;

        wrapper.append(header, body);

        // Komentar utama mendapat area balasan.
        if (!isReply && options.replyAction && options.csrfToken) {
            wrapper.appendChild(
                createReplyForm(
                    comment.id,
                    options.replyAction,
                    options.csrfToken
                )
            );

            const replies = createElement('div', 'literary-replies');
            replies.dataset.parentId = comment.id;
            wrapper.appendChild(replies);
        }

        return wrapper;
    }

    /**
     * AJAX tombol Suka dan Simpan.
     */
    document.addEventListener('submit', async function (event) {
        const form = event.target.closest('.literary-ajax-toggle');

        if (!form) return;

        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');

        if (!button || button.disabled) return;

        const type = form.dataset.type;
        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(getErrorMessage(data));
            }

            const icon = button.querySelector('i');
            const label = button.querySelector('span');

            if (type === 'like') {
                const liked = data.is_liked;

                button.classList.toggle('active', liked);

                if (icon) {
                    icon.className = liked
                        ? 'bi bi-heart-fill'
                        : 'bi bi-heart';
                }

                if (label) {
                    label.textContent = liked ? 'Disukai' : 'Suka';
                }

                // Perbarui angka suka.
                if (likeCount) {
                    const current =
                        parseInt(likeCount.textContent.trim(), 10) || 0;

                    likeCount.textContent = Math.max(
                        0,
                        current + (liked ? 1 : -1)
                    );
                }
            }

            if (type === 'favorite') {
                const favorited = data.is_favorited;

                button.classList.toggle('active', favorited);

                if (icon) {
                    icon.className = favorited
                        ? 'bi bi-bookmark-fill'
                        : 'bi bi-bookmark';
                }

                if (label) {
                    label.textContent = favorited ? 'Tersimpan' : 'Simpan';
                }
            }

        } catch (error) {
            showMessage(form, error.message, true);
        } finally {
            button.disabled = false;
        }
    });

    /**
     * AJAX komentar dan balasan.
     */
    document.addEventListener('submit', async function (event) {
        const form = event.target.closest('.literary-comment-form');

        if (!form) return;

        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const textarea = form.querySelector('textarea');

        if (!button || !textarea || button.disabled) return;

        const body = textarea.value.trim();

        if (!body) {
            showMessage(form, 'Komentar tidak boleh kosong.', true);
            return;
        }

        const isReply = form.classList.contains('literary-reply-form');
        const csrfToken = form.querySelector('[name="_token"]')?.value;

        button.disabled = true;

        const originalHTML = button.innerHTML;

        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + originalHTML;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success || !data.comment) {
                throw new Error(getErrorMessage(data));
            }

            const comment = data.comment;

            if (isReply) {
                const replies = form.closest('.literary-comment-item')
                    ?.querySelector('.literary-replies');

                if (!replies) {
                    throw new Error('Area balasan tidak ditemukan.');
                }

                replies.appendChild(createCommentElement(comment));

                const details = form.closest('details');

                if (details) {
                    details.open = false;
                }

            } else {
                if (!commentsList) {
                    throw new Error('Daftar komentar tidak ditemukan.');
                }

                commentsList.appendChild(
                    createCommentElement(comment, {
                        replyAction: form.action,
                        csrfToken: csrfToken
                    })
                );

                // Hanya komentar utama yang menambah jumlah komentar.
                updateCommentCount();

                if (emptyComments) {
                    emptyComments.style.display = 'none';
                }
            }

            textarea.value = '';

            const oldFeedback = form.querySelector('.literary-ajax-feedback');

            if (oldFeedback) {
                oldFeedback.remove();
            }

        } catch (error) {
            showMessage(form, error.message, true);
        } finally {
            button.disabled = false;
            button.innerHTML = originalHTML;
        }
    });

    /**
     * AJAX tombol Bagikan.
     */
    document.addEventListener('click', async function (event) {
        const button = event.target.closest('[data-action="share"]');

        if (!button) return;

        const shareData = {
            title: document.title,
            text: 'Yuk, baca karya literasi ini di PANGLIMA!',
            url: window.location.href
        };

        try {
            if (navigator.share) {
                await navigator.share(shareData);

            } else if (navigator.clipboard) {
                await navigator.clipboard.writeText(shareData.url);

                showMessage(
                    button.parentElement,
                    'Tautan karya berhasil disalin.'
                );

            } else {
                const temporaryInput = document.createElement('textarea');

                temporaryInput.value = shareData.url;
                document.body.appendChild(temporaryInput);
                temporaryInput.select();

                const copied = document.execCommand('copy');
                temporaryInput.remove();

                if (!copied) {
                    throw new Error('Gagal menyalin tautan.');
                }

                showMessage(
                    button.parentElement,
                    'Tautan karya berhasil disalin.'
                );
            }

        } catch (error) {
            if (error.name !== 'AbortError') {
                showMessage(
                    button.parentElement,
                    'Gagal membagikan tautan karya.',
                    true
                );
            }
        }
    });
});
