document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("loginForm");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");

    const passwordFeedback = document.getElementById("password-feedback");
    const loginButton = document.getElementById("login-button");
    const toggleButtons = document.querySelectorAll('.toggle-password');

    if (!form || !emailInput || !passwordInput || !loginButton || !passwordFeedback) {
        console.error("Elemen form login tidak lengkap.");
        return;
    }

    function validatePassword() {
        const val = passwordInput.value;
        
        if (val.length > 0 && val.length < 8) {
            passwordFeedback.textContent = "Password minimal 8 karakter.";
            return false;
        } 
        passwordFeedback.textContent = "";
        return val.length >= 8;
    }

    passwordInput.addEventListener('input', validatePassword);

    form.addEventListener("submit", function(e) {
        const isPasswordValid = passwordInput.value.length >= 8;
        
        const isEmailFilled = emailInput.value.trim() !== "";

        if (!isPasswordValid && passwordInput.value.length > 0) {
            e.preventDefault(); 
            passwordFeedback.textContent = "Password minimal 8 karakter.";
            passwordInput.focus();
        }
    });
  
    // 4. Fitur Show/Hide Password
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