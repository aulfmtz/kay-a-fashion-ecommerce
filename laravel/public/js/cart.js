document.addEventListener('DOMContentLoaded', () => {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectAllCheckboxes = document.querySelectorAll('.select-all');
    const checkoutFooter = document.querySelector('.checkout-footer');
    const itemCountSpan = document.getElementById('item-count');
    const totalPriceSpan = document.getElementById('total-price');

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number).replace('IDR', 'Rp');
    }

    function updateCart() {
        let total = 0;
        let selectedCount = 0;
        let allItemsSelected = true;

        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                selectedCount++;
                const price = parseFloat(checkbox.dataset.price);
                
                const quantityElement = checkbox.closest('.cart-item').querySelector('.quantity-value');
                const quantity = parseInt(quantityElement.textContent);
                
                total += price * quantity;
            } else {
                allItemsSelected = false;
            }
        });

        itemCountSpan.textContent = `${selectedCount} Item(s)`;
        totalPriceSpan.textContent = formatRupiah(total);

        if (selectedCount > 0) {
            checkoutFooter.classList.remove('hidden');
        } else {
            checkoutFooter.classList.add('hidden');
        }

        selectAllCheckboxes.forEach(box => {
            box.checked = allItemsSelected && checkboxes.length > 0;
        });
    }
 
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateCart);
    });

    selectAllCheckboxes.forEach(box => {
        box.addEventListener('change', (e) => {
            const isChecked = e.target.checked;
            checkboxes.forEach(itemCheckbox => {
                itemCheckbox.checked = isChecked;
            });
            selectAllCheckboxes.forEach(otherBox => {
                otherBox.checked = isChecked;
            });
            updateCart();
        });
    });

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

            const cartItem = e.target.closest('.cart-item');
            const price = parseFloat(cartItem.querySelector('.item-checkbox').dataset.price);
            const totalItemPriceElement = cartItem.querySelector('.item-total-price');
            totalItemPriceElement.textContent = formatRupiah(price * quantity);
       
            updateCart();
        });
    });

    // === BAGIAN PENTING: kirim productID yang dicentang ===
    const checkoutForm = document.getElementById('checkout-form');
    const selectedItemsInput = document.getElementById('selected-items');

    if (checkoutForm && selectedItemsInput) {
        checkoutForm.addEventListener('submit', function (e) {
            const checked = Array.from(document.querySelectorAll('.item-checkbox:checked'));

            if (checked.length === 0) {
                e.preventDefault();
                alert('Pilih minimal 1 produk dulu ya :)');
                return;
            }

            const ids = checked.map(cb => cb.getAttribute('data-product-id'));
            selectedItemsInput.value = ids.join(','); 
        });
    }

    updateCart();
});
