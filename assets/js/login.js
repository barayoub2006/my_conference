const form = document.getElementById("login-form");
const email = document.getElementById("email");
const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const message = document.getElementById("message");

if (togglePassword && password) {
    togglePassword.addEventListener("click", function () {
        const isHidden = password.type === "password";
        password.type = isHidden ? "text" : "password";
        togglePassword.textContent = isHidden ? "Hide" : "Show";
        togglePassword.setAttribute("aria-pressed", String(isHidden));
        togglePassword.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
    });
}

if (form) {
    form.addEventListener("submit", function (event) {
        const emailValue = email.value.trim();
        const passwordValue = password.value;

        if (emailValue === "" || passwordValue === "") {
            event.preventDefault();
            message.textContent = "Please fill in all fields.";
            message.style.color = "red";
            return;
        }

        if (!email.checkValidity()) {
            event.preventDefault();
            message.textContent = "Please enter a valid email.";
            message.style.color = "red";
            return;
        }

        message.textContent = "";
    });
}
