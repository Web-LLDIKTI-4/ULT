<x-app>
    <x-slot:title>Pengaturan Aplikasi</x-slot:title>

    {{-- Modern Header --}}
    <div class="modern-page-header">
        <h1><i class="ti ti-settings me-2"></i>Pengaturan Aplikasi</h1>
        <p class="subtitle mb-0">{{ $setting->app_name }} Unit Layanan Terpadu di {{ $setting->instansi }}</p>
    </div>

    <x-alert />
    {{-- Settings Grid Layout --}}
    <div class="modern-container">
        
        {{-- Row 1: Identity & Theme --}}
        <div class="modern-row">
            {{-- Section 1: Identitas Aplikasi --}}
            <div class="modern-card-with-header">
                <div class="modern-card-header">
                    <div class="modern-card-icon">
                        <i class="ti ti-id-badge"></i>
                    </div>
                    <div class="modern-card-title">
                        <h3>Identitas Aplikasi</h3>
                        <p>Atur nama aplikasi dan instansi</p>
                    </div>
                </div>
                <div class="modern-card-body">
                    <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="form_type" value="app_name" />
                        
                        <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                            <div class="modern-form-group col">
                                <label for="app_name" class="modern-label">
                                    <i class="ti ti-app-window me-2"></i>
                                    Nama Aplikasi <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="app_name" 
                                    id="app_name"
                                    class="modern-input @error('app_name') is-invalid @enderror"
                                    placeholder="Masukkan nama aplikasi"
                                    value="{{ old('app_name', $setting->app_name) }}"
                                >
                                @error('app_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="modern-form-group col">
                                <label for="app_name_singkatan" class="modern-label">
                                    <i class="ti ti-app-window me-2"></i>
                                    Nama Aplikasi (Singkatan) <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="app_name_singkatan" 
                                    id="app_name_singkatan"
                                    class="modern-input @error('app_name_singkatan') is-invalid @enderror"
                                    placeholder="Masukkan nama aplikasi"
                                    value="{{ old('app_name_singkatan', $setting->app_name_singkatan) }}"
                                >
                                @error('app_name_singkatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-flex flex-column flex-md-row gap-3">
                            <div class="modern-form-group col">
                                <label for="instansi" class="modern-label">
                                    <i class="ti ti-building me-2"></i>
                                    Nama Instansi <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="instansi"
                                    id="instansi" 
                                    class="modern-input @error('instansi') is-invalid @enderror"
                                    placeholder="Masukkan nama instansi"
                                    value="{{ old('instansi', $setting->instansi) }}"
                                >
                                @error('instansi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="modern-form-group col">
                                <label for="instansi_singkatan" class="modern-label">
                                    <i class="ti ti-building me-2"></i>
                                    Nama Instansi (Singkatan) <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="instansi_singkatan"
                                    id="instansi_singkatan" 
                                    class="modern-input @error('instansi_singkatan') is-invalid @enderror"
                                    placeholder="Masukkan nama instansi"
                                    value="{{ old('instansi_singkatan', $setting->instansi_singkatan) }}"
                                >
                                @error('instansi_singkatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="modern-card-footer">
                            <x-button type="submit" id="saveIdentityButton" class="btn-modern-primary" component_type="loading">
                                <i class="ti ti-check me-2"></i>
                                Simpan Perubahan
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Section 2: Tema & Tampilan --}}
            <div class="modern-card-with-header">
                <div class="modern-card-header">
                    <div class="modern-card-icon">
                        <i class="ti ti-palette"></i>
                    </div>
                    <div class="modern-card-title">
                        <h3>Tema & Tampilan</h3>
                        <p>Sesuaikan warna utama aplikasi</p>
                    </div>
                </div>
                <div class="modern-card-body">
                    <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_type" value="appearance" />

                    @php
                        $presetColors = ['#14438b', '#ffc108', '#1572e8', '#6711f2'];
                        $serverSelected = old('color', $setting->theme_color ?? '#14438b');
                        $isPreset = in_array(strtolower($serverSelected), array_map('strtolower', $presetColors));
                        $initialCustom = old('custom_color', $serverSelected);
                    @endphp

                    <div class="modern-form-group">
                        <label class="modern-label">
                            <i class="ti ti-color-swatch me-2"></i>
                            Pilih Warna Tema
                        </label>
                        
                        <div class="color-picker-wrapper">
                            <div class="color-options" id="colorRadioGroup" role="radiogroup" aria-label="Pilihan warna tema">
                                @foreach ($presetColors as $color)
                                    <label
                                        class="color-option {{ strtolower($serverSelected) === strtolower($color) ? 'active' : '' }}"
                                        title="{{ $color }}" 
                                        style="--color-value: {{ $color }};"
                                        data-color="{{ $color }}">
                                        <input type="radio" name="color" value="{{ $color }}" class="d-none"
                                            {{ strtolower($serverSelected) == strtolower($color) ? 'checked' : '' }} aria-label="Warna {{ $color }}">
                                        <span class="color-swatch" style="background: {{ $color }};"></span>
                                        <span class="color-check"><i class="ti ti-check"></i></span>
                                    </label>
                                @endforeach

                                <label class="color-option custom-color {{ !$isPreset ? 'active' : '' }}"
                                    title="Warna Kustom"
                                    style="--color-value: {{ $isPreset ? '#cccccc' : $initialCustom }};">
                                    <input type="radio" name="color" value="custom" class="d-none"
                                        @checked(!$isPreset) aria-label="Warna kustom">
                                    <span class="color-swatch" style="background: {{ $isPreset ? 'linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%)' : $initialCustom }};"></span>
                                    <span class="color-check"><i class="ti ti-check"></i></span>
                                    <span class="custom-badge">Custom</span>
                                </label>
                            </div>

                            <div class="custom-color-picker" id="customColorPanel" style="display: {{ $isPreset ? 'none' : 'flex' }};">
                                <input type="color" name="custom_color" id="custom_color"
                                    class="modern-color-input" value="{{ $initialCustom }}"
                                    aria-label="Pilih warna kustom" />
                                <span class="custom-color-value" id="customColorValue">{{ $initialCustom }}</span>
                            </div>
                        </div>

                        @error('color')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modern-card-footer">
                        <x-button type="submit" id="saveThemeButton" class="btn-modern-primary" component_type="loading">
                            <i class="ti ti-check me-2"></i>
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
        </div>

        {{-- Row 2: Media & Images (Full Width) --}}
        <div class="modern-card-with-header modern-full-width">
            <div class="modern-card-header">
                <div class="modern-card-icon">
                    <i class="ti ti-photo"></i>
                </div>
                <div class="modern-card-title">
                    <h3>Media & Gambar</h3>
                    <p>Atur favicon, logo, dan background login</p>
                </div>
            </div>
            <div class="modern-card-body">
                <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_type" value="image" />
                    
                    <div class="image-upload-grid">
                        {{-- Favicon --}}
                        <div class="image-upload-item">
                            <div class="image-upload-preview">
                                @if($setting->favicon)
                                    <img src="{{ asset('images/' . $setting->favicon) }}" alt="Favicon" class="preview-img">
                                @else
                                    <div class="preview-placeholder">
                                        <i class="ti ti-photo"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="modern-form-group">
                                <label for="favicon" class="modern-label">
                                    <i class="ti ti-browser me-2"></i>
                                    Favicon <span class="text-danger">*</span>
                                </label>
                                <input name="favicon" class="modern-input-file @error('favicon') is-invalid @enderror"
                                    type="file" id="favicon" accept="image/*">
                                @error('favicon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="modern-checkbox">
                                    <input class="form-check-input" type="checkbox" name="default_favicon" value="true" id="default_favicon">
                                    <label class="form-check-label" for="default_favicon">
                                        Gunakan favicon default
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Logo --}}
                        <div class="image-upload-item">
                            <div class="image-upload-preview">
                                @if($setting->logo)
                                    <img src="{{ asset('images/' . $setting->logo) }}" alt="Logo" class="preview-img">
                                @else
                                    <div class="preview-placeholder">
                                        <i class="ti ti-photo"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="modern-form-group">
                                <label for="logo" class="modern-label">
                                    <i class="ti ti-brand-apple me-2"></i>
                                    Logo Instansi <span class="text-danger">*</span>
                                </label>
                                <input name="logo" class="modern-input-file @error('logo') is-invalid @enderror" 
                                    type="file" id="logo" accept="image/*">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="modern-checkbox">
                                    <input class="form-check-input" type="checkbox" name="default_logo" value="true" id="default_logo">
                                    <label class="form-check-label" for="default_logo">
                                        Gunakan logo default
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Background Login --}}
                        <div class="image-upload-item">
                            <div class="image-upload-preview">
                                @if($setting->background_image)
                                    <img src="{{ asset('images/' . $setting->background_image) }}" alt="Background" class="preview-img">
                                @else
                                    <div class="preview-placeholder">
                                        <i class="ti ti-photo"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="modern-form-group">
                                <label for="background_image" class="modern-label">
                                    <i class="ti ti-wallpaper me-2"></i>
                                    Background Login <span class="text-danger">*</span>
                                </label>
                                <input name="background_image" class="modern-input-file @error('background_image') is-invalid @enderror" 
                                    type="file" id="background_image" accept="image/*">
                                @error('background_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="modern-checkbox">
                                    <input class="form-check-input" type="checkbox" name="default_background" value="true" id="default_background">
                                    <label class="form-check-label" for="default_background">
                                        Gunakan background default
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modern-card-footer">
                        <x-button type="submit" id="saveImageButton" class="btn-modern-primary" component_type="loading">
                            <i class="ti ti-check me-2"></i>
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Row 3: Social Media & Stempel --}}
        <div class="modern-row">
            {{-- Section 4: Media Sosial --}}
            <div class="modern-card-with-header">
                <div class="modern-card-header">
                    <div class="modern-card-icon">
                        <i class="ti ti-share-3"></i>
                    </div>
                    <div class="modern-card-title">
                        <h3>Media Sosial</h3>
                        <p>Kelola link media sosial instansi</p>
                    </div>
                </div>
                <div class="modern-card-body">
                <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_type" value="sosmed" />
                    
                    <div class="modern-form-group">
                        <label for="link_tiktok" class="modern-label">
                            <i class="ti ti-brand-tiktok me-2"></i>
                            TikTok
                        </label>
                        <input type="text" name="link_tiktok" id="link_tiktok"
                            class="modern-input @error('link_tiktok') is-invalid @enderror"
                            placeholder="https://tiktok.com/@username"
                            value="{{ old('link_tiktok', $setting->link_tiktok) }}">
                        @error('link_tiktok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modern-form-group">
                        <label for="link_x" class="modern-label">
                            <i class="ti ti-brand-x me-2"></i>
                            X (Twitter)
                        </label>
                        <input type="text" name="link_x" id="link_x"
                            class="modern-input @error('link_x') is-invalid @enderror"
                            placeholder="https://x.com/username"
                            value="{{ old('link_x', $setting->link_x) }}">
                        @error('link_x')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modern-form-group">
                        <label for="link_instagram" class="modern-label">
                            <i class="ti ti-brand-instagram me-2"></i>
                            Instagram
                        </label>
                        <input type="text" name="link_instagram" id="link_instagram"
                            class="modern-input @error('link_instagram') is-invalid @enderror"
                            placeholder="https://instagram.com/username"
                            value="{{ old('link_instagram', $setting->link_instagram) }}">
                        @error('link_instagram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modern-form-group">
                        <label for="link_facebook" class="modern-label">
                            <i class="ti ti-brand-facebook me-2"></i>
                            Facebook
                        </label>
                        <input type="text" name="link_facebook" id="link_facebook"
                            class="modern-input @error('link_facebook') is-invalid @enderror"
                            placeholder="https://facebook.com/username"
                            value="{{ old('link_facebook', $setting->link_facebook) }}">
                        @error('link_facebook')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modern-form-group">
                        <label for="link_youtube" class="modern-label">
                            <i class="ti ti-brand-youtube me-2"></i>
                            YouTube
                        </label>
                        <input type="text" name="link_youtube" id="link_youtube"
                            class="modern-input @error('link_youtube') is-invalid @enderror"
                            placeholder="https://youtube.com/@username"
                            value="{{ old('link_youtube', $setting->link_youtube) }}">
                        @error('link_youtube')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modern-card-footer">
                        <x-button type="submit" id="saveSosmed" class="modern-btn-submit" component_type="loading">
                            <i class="ti ti-check me-2"></i>
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

            {{-- Section 5: Cap Stempel --}}
            <div class="modern-card-with-header">
                <div class="modern-card-header">
                    <div class="modern-card-icon">
                        <i class="ti ti-rubber-stamp"></i>
                    </div>
                    <div class="modern-card-title">
                        <h3>Cap Stempel</h3>
                        <p>Upload cap stempel untuk dokumen</p>
                    </div>
                </div>
                <div class="modern-card-body">
                @if ($setting->cap_stempel)
                    <div class="stempel-preview">
                        <label class="modern-label mb-3">
                            <i class="ti ti-eye me-2"></i>
                            Preview Cap Stempel
                        </label>
                        <div class="stempel-image-wrapper">
                            <img src="{{ safe_image_url($setting->cap_stempel, 'images', '/images/default/cap.png') }}"
                                alt="Cap Stempel" class="stempel-image">
                        </div>
                    </div>
                @endif

                <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_type" value="tools" />
                    
                    <div class="modern-form-group">
                        <label for="cap_stempel" class="modern-label">
                            <i class="ti ti-upload me-2"></i>
                            Upload Cap Stempel <span class="text-danger">*</span>
                        </label>
                        <input name="cap_stempel" accept="image/png,image/jpeg"
                            class="modern-input-file @error('cap_stempel') is-invalid @enderror" 
                            type="file" id="cap_stempel">
                        @error('cap_stempel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="info-card mt-3">
                            <p>
                                <i class="ti ti-info-circle"></i>
                                <span>
                                    Cap stempel akan digunakan untuk dokumen surat tanda terima. 
                                    Gunakan gambar PNG transparan untuk hasil terbaik.
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="modern-card-footer">
                        <x-button type="submit" id="saveStempelButton" class="btn-modern-primary" component_type="loading">
                            <i class="ti ti-check me-2"></i>
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>

    {{-- JavaScript for Color Picker --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const group = document.getElementById('colorRadioGroup');
            if (!group) return;

            const labels = group.querySelectorAll('.color-option');
            const radios = group.querySelectorAll('input[name="color"]');
            const customLabel = group.querySelector('.custom-color');
            const customRadio = customLabel?.querySelector('input[name="color"]');
            const panel = document.getElementById('customColorPanel');
            const picker = document.getElementById('custom_color');
            const valueDisplay = document.getElementById('customColorValue');

            function normalizeHex(hex) {
                if (!hex) return null;
                if (!hex.startsWith('#')) hex = '#' + hex;
                if (/^#[0-9a-fA-F]{6}$/.test(hex)) return hex.toUpperCase();
                if (/^#[0-9a-fA-F]{3}$/.test(hex)) {
                    const r = hex[1], g = hex[2], b = hex[3];
                    return ('#' + r + r + g + g + b + b).toUpperCase();
                }
                return null;
            }

            function setCustomValue(hex) {
                const norm = normalizeHex(hex);
                if (!norm) return;
                if (picker) picker.value = norm;
                if (customRadio) customRadio.value = norm;
                if (customLabel) {
                    const swatch = customLabel.querySelector('.color-swatch');
                    if (swatch) swatch.style.background = norm;
                }
                if (valueDisplay) valueDisplay.textContent = norm;
            }

            function updateUI() {
                labels.forEach(l => l.classList.remove('active'));
                const checked = group.querySelector('input[name="color"]:checked');
                if (checked) {
                    const label = checked.closest('.color-option');
                    if (label) label.classList.add('active');
                    const isCustom = checked === customRadio;
                    if (panel) panel.style.display = isCustom ? 'flex' : 'none';
                }
            }

            const serverSelected = @json($serverSelected);
            const prechecked = group.querySelector('input[name="color"]:checked');
            if (!prechecked && serverSelected) {
                const match = group.querySelector(`input[name="color"][value="${serverSelected}"]`);
                if (match) {
                    match.checked = true;
                } else if (customRadio) {
                    setCustomValue(serverSelected);
                    customRadio.checked = true;
                }
            }

            if (picker) setCustomValue(picker.value);

            radios.forEach(r => r.addEventListener('change', updateUI));

            picker?.addEventListener('input', e => {
                setCustomValue(e.target.value);
                if (customRadio) customRadio.checked = true;
                updateUI();
            });

            customLabel?.addEventListener('click', (e) => {
                if (!picker) return;
                if (customRadio && !customRadio.checked) {
                    customRadio.checked = true;
                    updateUI();
                }
                setTimeout(() => picker.click(), 100);
            });

            updateUI();
        });
    </script>
</x-app>
