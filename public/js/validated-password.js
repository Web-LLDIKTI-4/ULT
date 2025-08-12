function validatePassword() {
    const password = document.getElementById("form-password").value;
    const strengthBar = document.getElementById("passwordStrengthBar");
    const lengthCheck = document.getElementById("pw-length");
    const uppercaseCheck = document.getElementById("pw-uppercase");
    const numberCheck = document.getElementById("pw-number");
    const symbolCheck = document.getElementById("pw-symbol");

    let score = 0;

    // Minimal 8 karakter
    if (password.length >= 8) {
        score++;
        lengthCheck.classList.remove("text-danger");
        lengthCheck.classList.add("text-success");
        lengthCheck.innerHTML =
            '<i class="ti ti-check"></i> Minimal 8 karakter';
    } else {
        lengthCheck.classList.remove("text-success");
        lengthCheck.classList.add("text-danger");
        lengthCheck.innerHTML = '<i class="ti ti-x"></i> Minimal 8 karakter';
    }

    // Minimal 1 huruf besar
    if (/[A-Z]/.test(password)) {
        score++;
        uppercaseCheck.classList.remove("text-danger");
        uppercaseCheck.classList.add("text-success");
        uppercaseCheck.innerHTML =
            '<i class="ti ti-check"></i> Minimal 1 huruf besar';
    } else {
        uppercaseCheck.classList.remove("text-success");
        uppercaseCheck.classList.add("text-danger");
        uppercaseCheck.innerHTML =
            '<i class="ti ti-x"></i> Minimal 1 huruf besar';
    }

    // Minimal 1 angka
    if (/[0-9]/.test(password)) {
        score++;
        numberCheck.classList.remove("text-danger");
        numberCheck.classList.add("text-success");
        numberCheck.innerHTML = '<i class="ti ti-check"></i> Minimal 1 angka';
    } else {
        numberCheck.classList.remove("text-success");
        numberCheck.classList.add("text-danger");
        numberCheck.innerHTML = '<i class="ti ti-x"></i> Minimal 1 angka';
    }

    // Minimal 1 simbol
    if (/[^A-Za-z0-9]/.test(password)) {
        score++;
        symbolCheck.classList.remove("text-danger");
        symbolCheck.classList.add("text-success");
        symbolCheck.innerHTML = '<i class="ti ti-check"></i> Minimal 1 simbol';
    } else {
        symbolCheck.classList.remove("text-success");
        symbolCheck.classList.add("text-danger");
        symbolCheck.innerHTML = '<i class="ti ti-x"></i> Minimal 1 simbol';
    }

    // Progress bar
    let percent = (score / 4) * 100;
    strengthBar.style.width = percent + "%";
    if (score <= 1) {
        strengthBar.style.backgroundColor = "#dc3545"; // merah
    } else if (score === 2) {
        strengthBar.style.backgroundColor = "#ffc107"; // kuning
    } else if (score === 3) {
        strengthBar.style.backgroundColor = "#0d6efd"; // biru
    } else {
        strengthBar.style.backgroundColor = "#198754"; // hijau
    }
}
