document.addEventListener('DOMContentLoaded', () => {

    const removeButtons = document.querySelectorAll('.remove-btn');

    removeButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault(); 
            
            const itemToRemove = button.closest('.wishlist-item');
            
            if (itemToRemove) {
                itemToRemove.remove();
            }
        });
    });

});