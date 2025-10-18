<x-app>
    <x-slot:title>Ubah Kata Sandi</x-slot:title>

    {{-- Modern Header --}}
    <div class="modern-page-header">
        <h1><i class="ti ti-lock me-2"></i>Ubah Kata Sandi</h1>
        <p class="subtitle mb-0">Perbarui kata sandi Anda untuk keamanan akun</p>
    </div>

    <x-alert />

    {{-- Change Password Card --}}
    <div class="modern-container">
        <div class="modern-card-with-header">
            <div class="modern-card-header">
                <div class="modern-card-icon">
                    <i class="ti ti-shield-lock"></i>
                </div>
                <div class="modern-card-title">
                    <h3>Keamanan Akun</h3>
                    <p>Ganti kata sandi Anda secara berkala untuk menjaga keamanan</p>
                </div>
            </div>

            <div class="modern-card-body">
                <form action="{{ route('change-password.update', auth()->user()->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    {{-- Current Password --}}
                    <div class="modern-form-group">
                        <label for="current_password" class="modern-label">
                            <i class="ti ti-key me-2"></i>
                            Kata Sandi Sebelumnya <span class="text-danger">*</span>
                        </label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                class="modern-input password-input @error('current_password') is-invalid @enderror" 
                                id="current_password" 
                                name="current_password" 
                                placeholder="Masukkan kata sandi sebelumnya"
                                value="{{ old('current_password') }}"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('current_password')">
                                <i class="ti ti-eye" id="current_password-icon"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div class="modern-form-group">
                        <label for="new_password" class="modern-label">
                            <i class="ti ti-lock-plus me-2"></i>
                            Kata Sandi Baru <span class="text-danger">*</span>
                        </label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                class="modern-input password-input @error('new_password') is-invalid @enderror" 
                                id="new_password" 
                                name="new_password" 
                                placeholder="Masukkan kata sandi baru"
                                value="{{ old('new_password') }}"
                                oninput="validatePassword()"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('new_password')">
                                <i class="ti ti-eye" id="new_password-icon"></i>
                            </button>
                        </div>
                        @error('new_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        {{-- Password Strength Indicator --}}
                        <div class="password-strength-wrapper">
                            <div class="password-strength-bar">
                                <div id="passwordStrengthBar" class="strength-fill"></div>
                            </div>
                            <span id="passwordStrengthText" class="strength-text">Lemah</span>
                        </div>

                        {{-- Password Requirements --}}
                        <div class="password-requirements">
                            <p class="requirements-title">
                                <i class="ti ti-info-circle"></i>
                                Kata sandi harus memenuhi:
                            </p>
                            <ul class="requirements-list">
                                <li id="pw-length" class="requirement-item invalid">
                                    <i class="ti ti-x"></i>
                                    <span>Minimal 8 karakter</span>
                                </li>
                                <li id="pw-uppercase" class="requirement-item invalid">
                                    <i class="ti ti-x"></i>
                                    <span>Minimal 1 huruf besar (A-Z)</span>
                                </li>
                                <li id="pw-number" class="requirement-item invalid">
                                    <i class="ti ti-x"></i>
                                    <span>Minimal 1 angka (0-9)</span>
                                </li>
                                <li id="pw-symbol" class="requirement-item invalid">
                                    <i class="ti ti-x"></i>
                                    <span>Minimal 1 simbol (!@#$%^&*)</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="modern-form-group">
                        <label for="password_confirmation" class="modern-label">
                            <i class="ti ti-lock-check me-2"></i>
                            Konfirmasi Kata Sandi <span class="text-danger">*</span>
                        </label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                class="modern-input password-input @error('password_confirmation') is-invalid @enderror" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                placeholder="Masukkan konfirmasi kata sandi"
                                value="{{ old('password_confirmation') }}"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                <i class="ti ti-eye" id="password_confirmation-icon"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Submit Button --}}
                    <div class="modern-card-footer">
                        <x-button 
                            type="submit" 
                            id="submitChangePasswordButton"
                            class="btn-modern-primary" 
                            component_type="loading"
                        >
                            <i class="ti ti-check me-2"></i>
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JavaScript for Password Validation & Toggle --}}
    <script>
        // Toggle Password Visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('ti-eye');
                icon.classList.add('ti-eye-off');
            } else {
                field.type = 'password';
                icon.classList.remove('ti-eye-off');
                icon.classList.add('ti-eye');
            }
        }

        // Password Strength Validation
        function validatePassword() {
            const password = document.getElementById('new_password').value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');
            
            // Check requirements
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSymbol = /[!@#$%^&*(),.?":{}|<>]/.test(password);
            
            // Update requirement items
            updateRequirement('pw-length', hasLength);
            updateRequirement('pw-uppercase', hasUppercase);
            updateRequirement('pw-number', hasNumber);
            updateRequirement('pw-symbol', hasSymbol);
            
            // Calculate strength
            let strength = 0;
            if (hasLength) strength += 25;
            if (hasUppercase) strength += 25;
            if (hasNumber) strength += 25;
            if (hasSymbol) strength += 25;
            
            // Update strength bar
            strengthBar.style.width = strength + '%';
            
            // Update color and text based on strength
            if (strength === 0) {
                strengthBar.className = 'strength-fill weak';
                strengthText.textContent = 'Lemah';
                strengthText.className = 'strength-text weak';
            } else if (strength <= 25) {
                strengthBar.className = 'strength-fill weak';
                strengthText.textContent = 'Sangat Lemah';
                strengthText.className = 'strength-text weak';
            } else if (strength <= 50) {
                strengthBar.className = 'strength-fill medium';
                strengthText.textContent = 'Sedang';
                strengthText.className = 'strength-text medium';
            } else if (strength <= 75) {
                strengthBar.className = 'strength-fill good';
                strengthText.textContent = 'Baik';
                strengthText.className = 'strength-text good';
            } else {
                strengthBar.className = 'strength-fill strong';
                strengthText.textContent = 'Sangat Kuat';
                strengthText.className = 'strength-text strong';
            }
        }

        function updateRequirement(id, isValid) {
            const element = document.getElementById(id);
            const icon = element.querySelector('i');
            
            if (isValid) {
                element.classList.remove('invalid');
                element.classList.add('valid');
                icon.classList.remove('ti-x');
                icon.classList.add('ti-check');
            } else {
                element.classList.remove('valid');
                element.classList.add('invalid');
                icon.classList.remove('ti-check');
                icon.classList.add('ti-x');
            }
        }

        // Initialize validation on page load
        document.addEventListener('DOMContentLoaded', function() {
            const newPasswordField = document.getElementById('new_password');
            if (newPasswordField && newPasswordField.value) {
                validatePassword();
            }
        });
    </script>
</x-app>
