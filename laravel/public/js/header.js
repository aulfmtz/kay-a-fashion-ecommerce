document.addEventListener('DOMContentLoaded', () => {
    // Ambil elemen-elemen yang diperlukan
    const searchIcon = document.getElementById('search-icon');
    const searchForm = document.getElementById('search-form');
    
    // Pastikan elemen ditemukan sebelum menambahkan listener
    if (searchIcon && searchForm) {
        const searchInput = searchForm.querySelector('input[type="search"]');

        // Event listener saat ikon search diklik
        searchIcon.addEventListener('click', (e) => {
            e.preventDefault(); // Mencegah link # memuat ulang halaman

            // Toggle class 'active' untuk menampilkan/menyembunyikan form
            searchForm.classList.toggle('active');

            if (searchForm.classList.contains('active')) {
                // Jika form aktif/muncul, fokuskan kursor ke input field
                searchInput.focus();
            }
        });

        // Opsional: Sembunyikan form jika pengguna mengklik di luar form/icon
        document.addEventListener('click', (e) => {
            // Cek apakah klik terjadi di dalam container search
            const isClickInsideContainer = e.target.closest('.search-container');
            
            // Jika klik di luar container dan form sedang aktif, sembunyikan form
            if (!isClickInsideContainer && searchForm.classList.contains('active')) {
                 searchForm.classList.remove('active');
            }
        });
    }
});