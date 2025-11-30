// public/js/checkout.js
document.addEventListener('DOMContentLoaded', function () {
    const courierSelect = document.getElementById('courier-select');
    const shippingSpan  = document.getElementById('shipping-value');
    const totalSpan     = document.getElementById('total-value');
    const subtotalSpan  = document.getElementById('subtotal-value');
    const shippingInput = document.getElementById('shipping-cost');
    const summaryBox    = document.querySelector('.order-summary-box');

    // Ambil subtotal asli dari data attribute
    const subtotal = summaryBox ? Number(summaryBox.dataset.subtotal || 0) : 0;

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number).replace('IDR', 'Rp');
    }

    function updateTotals() {
        if (!courierSelect) return;

        const selectedOption = courierSelect.options[courierSelect.selectedIndex];
        const shippingCost   = selectedOption ? Number(selectedOption.getAttribute('data-price')) || 0 : 0;

        if (shippingSpan) {
            shippingSpan.textContent = formatRupiah(shippingCost);
        }

        const grandTotal = subtotal + shippingCost;

        if (totalSpan) {
            totalSpan.textContent = formatRupiah(grandTotal);
        }

        // Simpan ke hidden input supaya bisa dipakai di backend kalau perlu
        if (shippingInput) {
            shippingInput.value = shippingCost;
        }
    }

    if (courierSelect) {
        courierSelect.addEventListener('change', updateTotals);

        // Kalau user sudah pernah pilih (old('courier')), auto-update saat load
        if (courierSelect.value) {
            updateTotals();
        }
    }
});
