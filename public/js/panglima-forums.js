function toggleReplyForm(replyId) {
    const form = document.getElementById(`reply-form-${replyId}`);

    if (!form) return;

    form.hidden = !form.hidden;

    if (!form.hidden) {
        form.querySelector('textarea')?.focus();
    }
}
