
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('profileModal');
    const closeButton = document.getElementById('closeProfileModal');
    const laterButton = document.getElementById('laterProfileModal');

    if (!modal) return;

    function closeModal() {
        modal.style.display = 'none';
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }

    if (laterButton) {
        laterButton.addEventListener('click', closeModal);
    }

    const backdrop = modal.querySelector('.profile-modal-backdrop');

    if (backdrop) {
        backdrop.addEventListener('click', closeModal);
    }
});
