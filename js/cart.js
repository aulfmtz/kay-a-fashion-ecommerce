document.addEventListener('DOMContentLoaded', () => {
    // Ambil semua elemen yang dibutuhkan
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectAllCheckboxes = document.querySelectorAll('.select-all');
    const checkoutFooter = document.querySelector('.checkout-footer');
    const itemCountSpan = document.getElementById('item-count');
    const totalPriceSpan = document.getElementById('total-price');

    // Fungsi untuk memformat angka menjadi format Rupiah
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number).replace('IDR', 'Rp');
    }

    // Fungsi utama untuk update total harga dan tampilan footer
    function updateCart() {
        let total = 0;
        let selectedCount = 0;
        let allItemsSelected = true;

        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                selectedCount++;
                const price = parseFloat(checkbox.dataset.price);
                
                // Cari elemen quantity di dalam parent 'cart-item' yang sama
                const quantityElement = checkbox.closest('.cart-item').querySelector('.quantity-value');
                const quantity = parseInt(quantityElement.textContent);
                
                total += price * quantity;
            } else {
                allItemsSelected = false;
            }
        });

        // Update tampilan
        itemCountSpan.textContent = `${selectedCount} Item(s)`;
        totalPriceSpan.textContent = formatRupiah(total);

        // Tampilkan atau sembunyikan footer
        if (selectedCount > 0) {
            checkoutFooter.classList.remove('hidden');
        } else {
            checkoutFooter.classList.add('hidden');
        }
        
        // Sinkronkan status checkbox 'Select All'
        selectAllCheckboxes.forEach(box => {
            box.checked = allItemsSelected && checkboxes.length > 0;
        });
    }
    
    // Event listener untuk setiap checkbox item
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateCart);
    });

    // Event listener untuk checkbox 'Select All'
    selectAllCheckboxes.forEach(box => {
        box.addEventListener('change', (e) => {
            const isChecked = e.target.checked;
            checkboxes.forEach(itemCheckbox => {
                itemCheckbox.checked = isChecked;
            });
            // Update status 'Select All' yang lain
            selectAllCheckboxes.forEach(otherBox => {
                otherBox.checked = isChecked;
            });
            updateCart();
        });
    });

    // Event listener untuk tombol kuantitas
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            const quantityElement = e.target.parentElement.querySelector('.quantity-value');
            let quantity = parseInt(quantityElement.textContent);

            if (e.target.textContent === '+') {
                quantity++;
            } else if (e.target.textContent === '-' && quantity > 1) {
                quantity--;
            }

            quantityElement.textContent = quantity;
            
            // Update juga harga total per item
            const cartItem = e.target.closest('.cart-item');
            const price = parseFloat(cartItem.querySelector('.item-checkbox').dataset.price);
            const totalItemPriceElement = cartItem.querySelector('.item-total-price');
            totalItemPriceElement.textContent = formatRupiah(price * quantity);
            
            // Recalculate cart total jika itemnya sedang dipilih
            updateCart();
        });
    });

    // Panggil sekali di awal untuk memastikan footer tersembunyi
    updateCart();
});