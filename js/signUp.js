const signupForm = document.getElementById("signupForm");
    const signupMessage = document.getElementById("signupMessage");

    signupForm.addEventListener("submit", function(event) {
      event.preventDefault();

      const firstname = document.getElementById("firstname").value.trim();
      const lastname = document.getElementById("lastname").value.trim();
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();
      const phone = document.getElementById("phone").value.trim();

      if (!firstname || !lastname || !email || !password || !phone) {
        signupMessage.textContent = "⚠️ Please fill in all fields!";
        signupMessage.style.color = "red";
        return;
      }

      if (password.length < 6) {
        signupMessage.textContent = "⚠️ Password must be at least 6 characters!";
        signupMessage.style.color = "red";
        return;
      }

      signupMessage.textContent = `✅ Sign Up successful! Welcome, ${firstname} ${lastname}`;
      signupMessage.style.color = "green";

      signupForm.reset();
    });