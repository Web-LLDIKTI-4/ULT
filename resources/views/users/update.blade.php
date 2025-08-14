<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:breadcrumb>Update Pengguna</x-slot:breadcrumb>
    
    <x-alert />
    <div class="card p-3">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light" id="name" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select @if($errors->has('role')) is-invalid @endif bg-light" id="role" name="role">
                        <option value="">Pilih Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @if(old('role', $user->roleid) == $role->id) selected @endif>
                                {{ $role->jenis_role }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @if($errors->has('email')) is-invalid @endif bg-light" id="email" name="email" placeholder="Masukkan Email" value="{{ old('email', $user->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('phone')) is-invalid @endif bg-light" id="phone" name="phone" placeholder="Masukkan Nomor Telepon" value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="form-password" class="form-label">Password</label>
                    <input type="password" class="form-control bg-light" id="form-password" name="password" placeholder="Masukkan Password Baru (Opsional)" oninput="validatePassword()">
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
                    <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control bg-light" id="confirmPassword" name="password_confirmation" placeholder="Konfirmasi Password Baru (Opsional)">
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <x-button
                    type="submit"
                    class="btn-custom"
                    theme_color="{{ $setting->theme_color }}"
                    id="updateButton"
                    component_type="loading"
                >
                    UPDATE
                </x-button>
                <x-button
                    type="button"
                    class="btn-outline-secondary ms-2"
                    onclick="window.location.href='{{ route('dashboard.users.index') }}'"
                    id="cancelButton"
                >
                    BATAL
                </x-button>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/validated-password.js') }}"></script>
</x-app>