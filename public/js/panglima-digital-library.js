
document.addEventListener('DOMContentLoaded', function () {

    // Tombol geser rak buku
    document.querySelectorAll('[data-shelf-prev]').forEach(function (button) {
        button.addEventListener('click', function () {
            const shelf = document.getElementById(
                this.dataset.shelfPrev
            );

            if (shelf) {
                shelf.scrollBy({
                    left: -350,
                    behavior: 'smooth'
                });
            }
        });
    });

    document.querySelectorAll('[data-shelf-next]').forEach(function (button) {
        button.addEventListener('click', function () {
            const shelf = document.getElementById(
                this.dataset.shelfNext
            );

            if (shelf) {
                shelf.scrollBy({
                    left: 350,
                    behavior: 'smooth'
                });
            }
        });
    });

});
