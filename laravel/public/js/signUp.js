document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const phoneInput = document.getElementById('phone');
    
    const passwordFeedback = document.getElementById('password-feedback');
    const confirmFeedback = document.getElementById('confirm-feedback');
    const phoneFeedback = document.getElementById('phone-feedback');
    
    const signupButton = document.getElementById('signup-button');
    const form = document.querySelector('form');
    const toggleButtons = document.querySelectorAll('.toggle-password');

    if (!passwordInput || !confirmInput || !phoneInput || !signupButton) {
        console.error("Missing one or more required form elements. Cek ID di file Blade.");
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

    function validateConfirm() {
        const pass = passwordInput.value;
        const conf = confirmInput.value;
        
        if (conf.length > 0 && pass !== conf) {
            confirmFeedback.textContent = "Password tidak cocok.";
            return false;
        }
        confirmFeedback.textContent = "";
        return pass === conf && conf.length > 0;
    }

    function validatePhone() {
        const val = phoneInput.value;
        // Regex: Cek apakah ada karakter SELAIN angka
        // Jika user ketik "081abc", isNumeric jadi false
        const isNumeric = /^\d+$/.test(val); 

        if (val.length > 0 && !isNumeric) {
            phoneFeedback.textContent = "Nomor telepon hanya boleh angka.";
            return false;
        } else if (val.length > 0 && val.length < 10) {
            phoneFeedback.textContent = "Nomor telepon terlalu pendek.";
            return false;
        }
        phoneFeedback.textContent = "";
        return isNumeric && val.length >= 10;
    }
    

    function updateButtonState() {
        const isPassValid = validatePassword();
        const isConfValid = validateConfirm();
        const isPhoneValid = validatePhone();

        const fname = document.getElementById('firstname').value.trim();
        const lname = document.getElementById('lastname').value.trim();
        const email = document.getElementById('email').value.trim();
        const addr = document.getElementById('address').value.trim();
        
        const isOtherValid = fname && lname && email && addr;

        if (isPassValid && isConfValid && isPhoneValid && isOtherValid) {
            signupButton.disabled = false;
            signupButton.style.opacity = "1";
            signupButton.style.cursor = "pointer";
        } else {
            signupButton.disabled = true;
            signupButton.style.opacity = "0.5";
            signupButton.style.cursor = "not-allowed";
        }
    }
    
    
   //listener
    passwordInput.addEventListener('input', function() {
        validatePassword();
        if(confirmInput.value.length > 0) validateConfirm();
    });

    confirmInput.addEventListener('input', validateConfirm);
    phoneInput.addEventListener('input', validatePhone);
    
    form.addEventListener('submit', function(e) {
        const isPassValid = passwordInput.value.length >= 8;
        const isConfValid = (passwordInput.value === confirmInput.value);
        const isPhoneValid = /^\d+$/.test(phoneInput.value) && phoneInput.value.length >= 10;

        if (!isPassValid || !isConfValid || !isPhoneValid) {
            e.preventDefault(); // Mencegah form dikirim ke Laravel
            
            if (!isPassValid) passwordFeedback.textContent = "Password minimal 8 karakter.";
            if (!isConfValid) confirmFeedback.textContent = "Password tidak cocok.";
            if (!isPhoneValid) phoneFeedback.textContent = "Nomor telepon tidak valid (min 10 angka).";
            
            if(!isPassValid) passwordInput.focus();
            else if(!isConfValid) confirmInput.focus();
            else if(!isPhoneValid) phoneInput.focus();
        }
    });


    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Cegah form submit saat tombol mata diklik
            
            // Ambil ID target dari atribut data-target (misal: "password")
            const targetId = this.getAttribute('data-target');
            const targetInput = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (targetInput.type === 'password') {
                targetInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                targetInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
});