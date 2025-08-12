<x-app app_name="{{ $setting->app_name }}" logo_instansi="{{ $setting->logo_large }}" logo_icon="{{ $setting->logo_small }}" theme_color="{{ $setting->theme_color }}">
    <x-slot:title>Change Password</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('change-password.update', auth()->id()) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="current_password" class="form-label">Kata Sandi Sebelumnya</label>
                <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" value="{{ old('current_password') }}">
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">Kata Sandi Baru</label>
                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" id="form-password" oninput="validatePassword()" value="{{ old('new_password') }}">
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control @error('new_password_confirmation') is-invalid @enderror" value="{{ old('new_password_confirmation') }}" oninput="validateConfirmPassword()">
                @error('new_password_confirmation')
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
            <x-button type="submit" class="btn-custom ms-auto d-block" theme_color="{{ $setting->theme_color }}" id="changePasswordButton" loading_button="true">
                Simpan Perubahan
            </x-button>
        </form>
    </div>
</x-app>
