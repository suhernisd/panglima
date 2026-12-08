
document.addEventListener('DOMContentLoaded', function () {
    const editButton = document.getElementById('editProfilePhoto');
    const modal = document.getElementById('editPhotoModal');
    const closeButton = document.getElementById('closeEditPhoto');
    const cancelButton = document.getElementById('cancelEditPhoto');
    const fileInput = document.getElementById('profilePhotoInput');
    const preview = document.getElementById('photoPreview');
    const initial = document.getElementById('photoPreviewInitial');

    if (!modal) return;

    function openModal() {
        modal.classList.add('active');
    }

    function closeModal() {
        modal.classList.remove('active');
    }

    editButton?.addEventListener('click', function () {
        openModal();
    });

    closeButton?.addEventListener('click', closeModal);
    cancelButton?.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    fileInput?.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            preview.src = event.target.result;
            preview.style.display = 'block';
            initial.style.display = 'none';
        };

        reader.readAsDataURL(file);
    });
});
