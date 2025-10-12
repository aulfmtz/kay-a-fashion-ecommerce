// Menunggu sampai seluruh halaman HTML selesai dimuat
document.addEventListener('DOMContentLoaded', () => {

    // 1. Mencari semua tombol hapus
    const removeButtons = document.querySelectorAll('.remove-btn');

    // 2. Memberikan perintah pada setiap tombol
    removeButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            // Mencegah link berpindah halaman saat diklik
            event.preventDefault(); 
            
            // 3. Cari 'kotak' item terdekat dari tombol yang diklik
            const itemToRemove = button.closest('.wishlist-item');
            
            // 4. Hapus 'kotak' item tersebut dari halaman
            if (itemToRemove) {
                itemToRemove.remove();
            }
        });
    });

});