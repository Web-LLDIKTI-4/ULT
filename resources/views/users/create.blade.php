<x-app>
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:breadcrumb>Tambah Data</x-slot:breadcrumb>
    
    <x-alert />
    <div class="card p-3">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('username')) is-invalid @endif" id="username" name="username" placeholder="Masukkan Username" value="{{ old('username') }}">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @if($errors->has('email')) is-invalid @endif" id="email" name="email" placeholder="Masukkan Email" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col" >
                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @if($errors->has('phone')) is-invalid @endif" id="phone" name="phone" placeholder="Masukkan Nomor Telepon +62" value="{{ old('phone') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select select2-single @if($errors->has('role')) is-invalid @endif" id="role" name="role" placeholder="Masukkan Jenis Role" value="{{ old('role') }}">
                        <option value="">Pilih Role</option>
                        @foreach($roles as $role)
                            @if ($role->id > 1) <!-- Assuming role with id 1 is not selectable -->
                                <option value="{{ $role->id }}" @if(old('role') == $role->id) selected @endif>{{ $role->jenis_role }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="status" class="form-label">Status Akun</label>
                    <select class="form-select select2-single @error('status') is-invalid @enderror" id="status" name="status" value="{{ old('status') }}">
                        <option value="inactive" @if(old('status')=='inactive') selected @endif>Tidak Aktif</option>
                        <option value="active" @if(old('status')=='active') selected @endif>Aktif</option>
                    </select>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="form-password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="form-password" name="password" placeholder="Masukkan Password" oninput="validatePassword()">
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
                    <input type="password" class="form-control @if($errors->has('password_confirmation')) is-invalid @endif" id="password_confirmation" name="password_confirmation" placeholder="Masukkan Konfirmasi Password" >
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex gap-3 justify-content-end">
                <x-button
                    type="submit"
                    class="btn-primary"
                    id="createUserButton"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('users.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/validated-password.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const statusSelect = document.getElementById('status');
            function updateStatusField() {
                const selectedRole = roleSelect.value;
                if (selectedRole === '1') {
                    statusSelect.classList.add('d-none');
                    statusSelect.value = '';
                    statusSelect.setAttribute('readonly', 'readonly');
                } else {
                    statusSelect.classList.remove('d-none');
                    statusSelect.value = 'inactive';
                    statusSelect.removeAttribute('readonly');
                }
            }
            roleSelect.addEventListener('change', updateStatusField);
            updateStatusField();
        });
    </script>
</x-app>
