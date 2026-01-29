const form = document.querySelector("form");
const usernameInput = document.getElementById("username");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const button = document.querySelector(".login-button");
const message = document.getElementById("message");
const card = document.querySelector(".login-class");

// RESET STYLE
function resetStyle() {
    [usernameInput, emailInput, passwordInput].forEach(input => {
        input.style.borderColor = "#ccc";
    });
    message.textContent = "";
    message.className = "";
}

// SET ERROR
function setError(input) {
    input.style.borderColor = "#e63946";
}

// SET SUCCESS
function setSuccess(input) {
    input.style.borderColor = "#2a9d8f";
}

// SUBMIT HANDLER
form.addEventListener("submit", function (e) {
    e.preventDefault(); // tahan submit dulu
    resetStyle();

    const username = usernameInput.value.trim();
    const email = emailInput.value.trim();
    const password = passwordInput.value.trim();

    // VALIDASI KOSONG
    if (!username || !email || !password) {
        if (!username) setError(usernameInput);
        if (!email) setError(emailInput);
        if (!password) setError(passwordInput);

        message.textContent = "Semua field wajib diisi";
        message.classList.add("error");

        card.classList.add("shake");
        setTimeout(() => card.classList.remove("shake"), 300);
        return;
    }

    // LOADING
    button.value = "Memeriksa...";
    button.disabled = true;

    // SIMULASI VALIDASI (UX)
    setTimeout(() => {
        setSuccess(usernameInput);
        setSuccess(emailInput);
        setSuccess(passwordInput);

        message.textContent = "Login berhasil, mengalihkan...";
        message.classList.add("success");

        // KIRIM FORM KE login.php
        form.submit();
    }, 600);
});
