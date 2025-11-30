// public/js/product-detail.js
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantity');
    const decreaseButton = document.getElementById('decreaseQty');
    const increaseButton = document.getElementById('increaseQty');
    const wishlistButton = document.querySelector('.wishlist-icon-btn');

    // Quantity Selector Logic
    if (decreaseButton && increaseButton && quantityInput) {
        decreaseButton.addEventListener('click', function() {
            let currentQty = parseInt(quantityInput.value);
            if (currentQty > 1) {
                quantityInput.value = currentQty - 1;
            }
        });

        increaseButton.addEventListener('click', function() {
            let currentQty = parseInt(quantityInput.value);
            quantityInput.value = currentQty + 1;
        });
    }

    // Wishlist Button Toggle Logic
    if (wishlistButton) {
        wishlistButton.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';

            // Toggle active class immediately for visual feedback
            this.classList.toggle('active');

            // Send AJAX request to toggle wishlist status
            fetch(`/wishlist/toggle/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken // Ensure CSRF token is sent for Laravel POST requests
                },
                // body: JSON.stringify({ productId: productId }) // Not strictly needed if ID is in URL
            })
            .then(response => {
                if (!response.ok) {
                    // If response is not OK, revert UI change and log error
                    this.classList.toggle('active');
                    throw new Error('Network response was not ok.');
                }
                return response.json();
            })
            .then(data => {
                console.log('Wishlist update:', data);
                // You might want to show a toast notification here (e.g., "Added to Wishlist" / "Removed from Wishlist")
            })
            .catch(error => {
                console.error('There was a problem with the wishlist operation:', error);
                // Revert UI change if API call fails
                this.classList.toggle('active');
                alert("Gagal menambahkan ke wishlist. Pastikan Anda sudah login.");
            });
        });
    }

    // Optional: "Buy Now" button functionality
    // Currently set to type="button", you might want to redirect directly to checkout
    // "Buy Now" button functionality
    const buyNowButton = document.querySelector('.buy-now-btn');
    if (buyNowButton) {
        buyNowButton.addEventListener('click', function() {
            const quantity   = quantityInput ? quantityInput.value : 1;
            const buyNowUrl  = this.dataset.buyNowUrl;
            const csrfToken  = document.querySelector('meta[name="csrf-token"]')
                                ? document.querySelector('meta[name="csrf-token"]').content
                                : '';

            if (!buyNowUrl) {
                alert('Buy Now URL not configured.');
                return;
            }

            // Buat form POST dinamis supaya Laravel bisa redirect normal
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = buyNowUrl;

            const tokenInput = document.createElement('input');
            tokenInput.type  = 'hidden';
            tokenInput.name  = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);

            const qtyInput = document.createElement('input');
            qtyInput.type  = 'hidden';
            qtyInput.name  = 'quantity';
            qtyInput.value = quantity;
            form.appendChild(qtyInput);

            document.body.appendChild(form);
            form.submit();
        });
    }

});