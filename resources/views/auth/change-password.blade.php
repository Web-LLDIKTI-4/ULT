<x-app>
    <x-slot:title>Ubah Kata Sandi</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('change-password.update', auth()->user()->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3 col">
                <label for="current_password" class="form-label">Kata Sandi Sebelumnya <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-light @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="Masukkan kata sandi sebelumnya" value="{{ old('current_password') }}">
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">
                <label for="form-password" class="form-label">Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-light @error('new_password') is-invalid @enderror" id="form-password" name="new_password" placeholder="Masukkan kata sandi baru" value="{{ old('new_password') }}" oninput="validatePassword()">
                {{-- Icon mata --}}
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                <input type="password" class="form-control bg-light @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" placeholder="Masukkan konfirmasi kata sandi" value="{{ old('password_confirmation') }}">
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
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
            <div class="d-flex gap-3">
                <x-button 
                    type="submit" 
                    id="submitChangePasswordButton"
                    class="btn-primary ms-auto d-block" 
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ url()->previous() }}'"
                >
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>