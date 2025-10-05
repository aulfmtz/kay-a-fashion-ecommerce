document.addEventListener("DOMContentLoaded", () => {
      const form = document.getElementById("loginForm");
      const emailInput = document.getElementById("email");
      const passwordInput = document.getElementById("password");
      const message = document.getElementById("message");

      form.addEventListener("submit", function(e) {
        e.preventDefault();

        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();

        if (email === "" || password === "") {
          message.style.color = "red";
          message.textContent = "Email dan password tidak boleh kosong!";
          return;
        }

        if (email === "admin@example.com" && password === "12345") {
          message.style.color = "green";
          message.textContent = "Login berhasil! Selamat datang.";
        } else {
          message.style.color = "red";
          message.textContent = "Email atau password salah!";
        }
      });
    });