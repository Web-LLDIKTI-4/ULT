document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("form-password");
    const toggleIcon = document.querySelector(".toggle-password-btn");

    // Fungsi untuk toggle visibilitas icon
    function toggleIconVisibility() {
        if (passwordInput.value.trim() !== "") {
            toggleIcon.style.display = "block";
        } else {
            toggleIcon.style.display = "none";
        }
    }

    // Inisialisasi awal
    toggleIconVisibility();

    // Perbarui setiap kali input berubah
    passwordInput.addEventListener("input", toggleIconVisibility);

    // Toggle visibility password
    toggleIcon.addEventListener("click", function () {
        const icon = this.querySelector("i");
        const isPassword = passwordInput.type === "password";
        passwordInput.type = isPassword ? "text" : "password";
        icon.classList.toggle("ti-eye");
        icon.classList.toggle("ti-eye-off");
    });
});
