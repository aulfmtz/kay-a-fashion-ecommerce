document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("loginForm");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const message = document.getElementById("message");
    const toggleButtons = document.querySelectorAll('.toggle-password');
  
    if (form) {
        form.addEventListener("submit", function(e) {
            const email = emailInput.value.trim();
            const password = passwordInput.value.trim();
        
            message.style.color = "";
            message.textContent = "";
        
            if (email === "" || password === "") {
                e.preventDefault(); 
                message.style.color = "#cc0000";
                message.style.marginTop = "10px";
                message.textContent = "Email dan password tidak boleh kosong!";
                return;
            }
        });
    }
  

    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
  
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
});