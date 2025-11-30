document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const passwordFeedback = document.getElementById('password-feedback');
    const confirmFeedback = document.getElementById('confirm-feedback');
    const form = document.getElementById('resetForm');
    const toggleButtons = document.querySelectorAll('.toggle-password');

    if (!passwordInput || !confirmInput || !form) return;

    function validatePassword() {
        const val = passwordInput.value;
        
        if (val.length > 0 && val.length < 8) {
            passwordFeedback.textContent = "Password minimal 8 karakter.";
            passwordFeedback.style.color = "#cc0000";
            return false;
        } 
        
        passwordFeedback.textContent = "";
        return val.length >= 8;
    }

    function validateConfirm() {
        const pass = passwordInput.value;
        const conf = confirmInput.value;

        if (conf.length > 0 && pass !== conf) {
            confirmFeedback.textContent = "Password tidak cocok.";
            confirmFeedback.style.color = "#cc0000";
            return false;
        }
        
        confirmFeedback.textContent = "";
        return (pass === conf && conf.length > 0);
    }

    passwordInput.addEventListener('input', function() {
        validatePassword();
        if (confirmInput.value.length > 0) validateConfirm();
    });

    confirmInput.addEventListener('input', validateConfirm);

    
    form.addEventListener('submit', function(e) {
        const isPassValid = passwordInput.value.length >= 8;
        const isConfValid = (passwordInput.value === confirmInput.value);

        if (!isPassValid || !isConfValid) {
            e.preventDefault(); 

            if (!isPassValid) {
                passwordFeedback.textContent = "Password minimal 8 karakter.";
                passwordInput.focus();
            } else if (!isConfValid) {
                confirmFeedback.textContent = "Password tidak cocok.";
                confirmInput.focus();
            }
        }
    });
    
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