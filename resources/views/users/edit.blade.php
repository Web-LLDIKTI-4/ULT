<x-app>
    <x-slot:title>Edit Data</x-slot:title>
    
    <x-alert />

    <div class="card p-3">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" placeholder="Masukkan Username" value="{{ old('username', $user->username) }}">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Masukkan Email" value="{{ old('email', $user->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Masukkan Nomor Telepon" value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role">
                        <option value="">Pilih Role</option>
                        @foreach($roles as $role)
                            @if ($role->id > 1) <!-- Assuming role with id 1 is not selectable -->
                                <option value="{{ $role->id }}" @if(old('role', $user->roleid) == $role->id) selected @endif>{{ $role->jenis_role }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col d-none">
                    <label for="status" class="form-label">Status Akun</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" readonly hidden>
                        <option value="inactive" @if(old('status', $user->status_account) == 'inactive') selected @endif>Tidak Aktif</option>
                        <option value="active" @if(old('status', $user->status_account) == 'active') selected @endif>Aktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="passwordCheckbox" name="change_password" value="YA" {{ old('change_password') ? 'checked' : '' }}>
                <label class="form-check-label" for="passwordCheckbox">
                    Ubah Password
                </label>
            </div>
            <div class="password_fields" style="display: none;">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="form-password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="form-password" name="password" placeholder="Masukkan Password Baru" oninput="validatePassword()">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <!-- Password Strength Progress & Validation -->
                        <div class="mt-2">
                            <div class="progress" style="height: 6px;">
                                <div id="passwordStrengthBar" class="progress-bar" role="progressbar" style="width: 0%; background-color: #dc3545;"></div>
                            </div>
                            <ul class="list-unstyled mt-2 mb-0" style="font-size: 0.95rem;">
                                <li id="pw-length" class="text-danger"><i class="ti ti-x"></i> Minimal 8 karakter</li>
                                <li id="pw-uppercase" class="text-danger"><i class="ti ti-x"></i> Minimal 1 huruf besar</li>
                                <li id="pw-number" class="text-danger"><i class="ti ti-x"></i> Minimal 1 angka</li>
                                <li id="pw-symbol" class="text-danger"><i class="ti ti-x"></i> Minimal 1 simbol</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col">
                        <label for="confirmPassword" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="confirmPassword" name="password_confirmation" placeholder="Konfirmasi Password Baru">
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-3">
                <x-button
                    type="submit"
                    class="btn-primary ms-auto d-block"
                    id="updateButton"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                @if ($user->roles->id === 6)
                    <x-button
                        type="button"
                        class="btn-danger"
                        onclick="window.location.href='{{ route('users.pengusul') }}'">
                        <i class="ti ti-arrow-left me-1"></i>
                        Kembali
                    </x-button>
                @else
                    <x-button
                        type="button"
                        class="btn-danger"
                        onclick="window.location.href='{{ route('users.index') }}'">
                        <i class="ti ti-arrow-left me-1"></i>
                        Kembali
                    </x-button>
                @endif
            </div>
        </form>
    </div>

    <script src="{{ asset('js/validated-password.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordCheckbox = document.getElementById('passwordCheckbox');
            const passwordFields = document.querySelector('.password_fields');
            const passwordInput = document.getElementById('form-password');
            const confirmPasswordInput = document.getElementById('confirmPassword');

            // Function to toggle password fields
            function togglePasswordFields() {
                if (passwordCheckbox.checked) {
                    passwordFields.style.display = 'block';
                    passwordInput.disabled = false;
                    confirmPasswordInput.disabled = false;
                } else {
                    passwordFields.style.display = 'none';
                    passwordInput.disabled = true;
                    confirmPasswordInput.disabled = true;
                    // Clear password values when hiding
                    passwordInput.value = '';
                    confirmPasswordInput.value = '';
                }
            }

            // Initial state - check if checkbox is already checked (from old input or error state)
            togglePasswordFields();

            // Listen for checkbox changes
            passwordCheckbox.addEventListener('change', togglePasswordFields);
        });
    </script>
</x-app>
