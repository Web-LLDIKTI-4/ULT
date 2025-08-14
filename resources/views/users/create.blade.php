<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:breadcrumb>Tambah Pengguna</x-slot:breadcrumb>
    
    <x-alert />
    <div class="card p-3">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light" id="name" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @if($errors->has('email')) is-invalid @endif bg-light" id="email" name="email" placeholder="Masukkan Nama Lengkap" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col" >
                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('phone')) is-invalid @endif bg-light" id="phone" name="phone" placeholder="Masukkan Nama Lengkap" value="{{ old('phone') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select @if($errors->has('role')) is-invalid @endif bg-light" id="role" name="role" placeholder="Masukkan Nama Lengkap" value="{{ old('role') }}">
                        <option value="">Pilih Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @if(old('role') == $role->id) selected @endif>{{ $role->jenis_role }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="status" class="form-label">Status Akun</label>
                    <select class="form-select bg-light" id="status" name="status" value="{{ old('status') }}">
                        <option value="inactive" @if(old('status')=='inactive') selected @endif>Tidak Aktif</option>
                        <option value="active" @if(old('status')=='active') selected @endif>Aktif</option>
                    </select>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="form-password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control bg-light" id="form-password" name="password" placeholder="Masukkan Password" oninput="validatePassword()">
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
                <div class="mb-3 col" >
                    <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @if($errors->has('password_confirmation')) is-invalid @endif bg-light" id="password_confirmation" name="password_confirmation" placeholder="Masukkan Konfirmasi Password" >
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <x-button
                type="submit"
                class="btn-custom ms-auto d-block"
                theme_color="{{ $setting->theme_color }}"
                id="createUserButton"
                component_type="loading"
            >
                SIMPAN
            </x-button>
        </form>
    </div>
    <script src="{{ asset('js/validated-password.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const statusSelect = document.getElementById('status');
            function updateStatusField() {
                const selectedRole = roleSelect.options[roleSelect.selectedIndex].text.trim().toUpperCase();
                if (selectedRole === 'SUPERADMIN') {
                    statusSelect.style.display = 'none';
                    statusSelect.value = null;
                    statusSelect.setAttribute('readonly', 'readonly');
                } else {
                    statusSelect.style.display = '';
                    statusSelect.value = 'inactive';
                    statusSelect.removeAttribute('readonly');
                }
            }
            roleSelect.addEventListener('change', updateStatusField);
            updateStatusField();
        });
    </script>
</x-app>
