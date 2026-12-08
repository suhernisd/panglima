document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // PENGATURAN TOMBOL PROSES KEPUTUSAN
    // =====================================
    const decisionSelect = document.getElementById('decision');
    const submitButton = document.getElementById('lwd-submit');

    if (decisionSelect && submitButton) {
        function updateSubmitButton() {
            submitButton.disabled = decisionSelect.value === '';
        }

        decisionSelect.addEventListener('change', updateSubmitButton);
        updateSubmitButton();
    }

    // =====================================
    // PENGATURAN JENIS SUMBER KARYA
    // =====================================
    const workTypeSelect = document.querySelector('[data-role="work-type"]');

    if (workTypeSelect) {
        const sourceSections = document.querySelectorAll('[data-source-section]');

        function updateSourceField() {
            const selectedOption = workTypeSelect.options[workTypeSelect.selectedIndex];

            const submissionType = selectedOption
                ? selectedOption.dataset.submissionType
                : '';

            sourceSections.forEach(function (section) {
                const sectionType = section.dataset.sourceSection;
                const input = section.querySelector('[data-source-input]');

                const isActive = sectionType === submissionType;

                section.hidden = !isActive;

                if (input) {
                    input.disabled = !isActive;
                    input.required = isActive;
                }
            });
        }

        workTypeSelect.addEventListener('change', updateSourceField);
        updateSourceField();
    }
});