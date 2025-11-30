document.addEventListener('DOMContentLoaded', () => {
    const searchIcon = document.getElementById('search-icon');
    const searchForm = document.getElementById('search-form');
    
    if (searchIcon && searchForm) {
        const searchInput = searchForm.querySelector('input[type="search"]');

        searchIcon.addEventListener('click', (e) => {
            e.preventDefault(); // Mencegah link # memuat ulang halaman

            // Toggle class 'active' untuk menampilkan/menyembunyikan form
            searchForm.classList.toggle('active');

            if (searchForm.classList.contains('active')) {
                searchInput.focus();
            }
        });

        document.addEventListener('click', (e) => {
            const isClickInsideContainer = e.target.closest('.search-container');
            
            // Jika klik di luar container dan form sedang aktif, sembunyikan form
            if (!isClickInsideContainer && searchForm.classList.contains('active')) {
                 searchForm.classList.remove('active');
            }
        });
    }
});