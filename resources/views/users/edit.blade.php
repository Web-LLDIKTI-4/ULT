<x-app>
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:breadcrumb>Update Pengguna</x-slot:breadcrumb>
    
    <x-alert />
    {{-- @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-5 me-2"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <strong>Gagal!</strong> {{ $error }} <br>
                @endforeach
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @endif --}}
    <div class="card p-3">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('username')) is-invalid @endif" id="username" name="username" placeholder="Masukkan Username" value="{{ old('username', $user->username) }}">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @if($errors->has('email')) is-invalid @endif" id="email" name="email" placeholder="Masukkan Email" value="{{ old('email', $user->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('phone')) is-invalid @endif" id="phone" name="phone" placeholder="Masukkan Nomor Telepon" value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @if($errors->has('role')) is-invalid @endif" id="role" name="role">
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
                <div class="col">
                    <label for="status" class="form-label">Status Akun</label>
                    <select class="form-select select2-single" id="status" name="status" value="{{ old('status') }}">
                        <option value="inactive" @if(old('status')=='inactive') selected @endif>Tidak Aktif</option>
                        <option value="active" @if(old('status')=='active') selected @endif>Aktif</option>
                    </select>
                </div>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="passwordCheckbox" name="change_password">
                <label class="form-check-label" for="passwordCheckbox">
                    Ubah Password
                </label>
            </div>
            <div class="d-none password_fields">
                <div class="d-flex flex-column flex-md-row gap-3">
                    <div class="col">
                        <label for="form-password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="form-password" name="password" placeholder="Masukkan Password Baru (Opsional)" oninput="validatePassword()">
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
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="confirmPassword" name="password_confirmation" placeholder="Konfirmasi Password Baru (Opsional)">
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
                <x-button
                    type="button"
                    class="btn-danger"
                    onclick="window.location.href='{{ route('users.index') }}'"
                    id="cancelButton"
                >
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/validated-password.js') }}"></script>
    <script>
        document.getElementById('passwordCheckbox').addEventListener('change', function() {
            document.querySelector('.password_fields').classList.toggle('d-none', !this.checked);
            if (!this.checked) {
                document.getElementById('form-password').disabled = true;
                document.getElementById('confirmPassword').disabled = true;
            }
        });
    </script>
</x-app>