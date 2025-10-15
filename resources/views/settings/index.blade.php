<x-app>
    <x-slot:title>Pengaturan Aplikasi</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column">
        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="card p-3 col">
                <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_type" value="app_name" />
                    <div class="form-floating mb-3">
                        <input type="text" name="app_name" class="form-control @error('app_name') is-invalid @enderror"
                            placeholder="Nama Aplikasi" value="{{ $setting->app_name }}">
                        <label>
                            <i class="ti ti-buildings"></i>
                            <span class="ps-2">Nama Aplikasi<span class="text-danger">*</span></span>
                        </label>
                        @error('app_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="instansi" class="form-control @error('instansi') is-invalid @enderror"
                            placeholder="Nama Instansi" value="{{ $setting->instansi }}">
                        <label>
                            <i class="ti ti-buildings"></i>
                            <span class="ps-2">Nama Instansi <span class="text-danger">*</span></span>
                        </label>
                        @error('instansi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <x-button type="submit" id="saveIdentityButton" class="btn-primary ms-auto d-block mt-3"
                        component_type="loading">
                        <i class="ti ti-check"></i>
                        Simpan
                    </x-button>
                </form>
            </div>

            <div class="card p-3 col">
                <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_type" value="appearance" />

                    @php
                        $presetColors = ['#14438b', '#ffc108', '#1572e8', '#6711f2'];
                        $serverSelected = old('color', $setting->color ?? '#14438b');
                        $isPreset = in_array(strtolower($serverSelected), array_map('strtolower', $presetColors));
                        $initialCustom = old('custom_color', $serverSelected);
                    @endphp

                    <div class="space-y-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="form-label theme-section-title m-0">Pilih Warna Tema</label>
                            <small class="text-muted">Sesuaikan warna utama aplikasi</small>
                        </div>

                        <div class="d-flex gap-3 mt-2 flex-wrap" id="colorRadioGroup" role="radiogroup"
                            aria-label="Pilihan warna tema">
                            @foreach ($presetColors as $color)
                                <label
                                    class="btn color-radio {{ strtolower($serverSelected) === strtolower($color) ? 'active' : '' }}"
                                    title="{{ $color }}" style="background: {{ $color }};"
                                    data-color="{{ $color }}">
                                    <input type="radio" name="color" value="{{ $color }}" class="d-none"
                                        @checked(strtolower($serverSelected) === strtolower($color)) aria-label="Warna {{ $color }}">
                                    <span class="swatch"></span>
                                    <span class="check"><i class="ti ti-check"></i></span>
                                </label>
                            @endforeach

                            <label class="btn color-radio custom-swatch {{ !$isPreset ? 'active' : '' }}"
                                title="Warna Kustom"
                                style="background: {{ $isPreset ? 'linear-gradient(45deg,#bbb,#eee)' : $initialCustom }};">
                                <input type="radio" name="color" value="custom" class="d-none"
                                    @checked(!$isPreset) aria-label="Warna kustom">
                                <span class="swatch"></span>
                                <span class="check"><i class="ti ti-check"></i></span>
                                <span class="tag">Custom</span>
                                <span class="sr-only">Warna kustom</span>
                            </label>
                        </div>

                        <div class="d-flex align-items-center gap-2 mt-2" id="customColorPanel"
                            style="display: {{ $isPreset ? 'none' : 'flex' }};">
                            <input type="color" name="custom_color" id="custom_color"
                                class="form-control form-control-color p-0 opacity-0" value="{{ $initialCustom }}"
                                style="width: 48px; height: 40px;" aria-label="Pilih warna kustom" />
                        </div>

                        @error('color')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror


                    </div>

                    <x-button type="submit" id="saveThemeButton" class="btn-primary ms-auto d-block mt-3"
                        component_type="loading">
                        <i class="ti ti-check"></i>
                        Simpan
                    </x-button>
                </form>
            </div>
        </div>

        <div class="card p-3">
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="image" />
                <div class="d-flex flex-column gap-3">
                    <div class="col-12 col-md">
                        <label for="favicon" class="form-label">Favicon <span class="text-danger">*</span></label>
                        <input name="favicon" class="form-control @error('favicon') is-invalid @enderror"
                            type="file" id="favicon" accept="image/*">
                        @error('favicon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="default_favicon" value="true"
                                id="default_favicon">
                            <label class="form-check-label" for="default_favicon">
                                Pakai Favicon Default
                            </label>
                        </div>
                    </div>

                    <div class="col-12 col-md">
                        <label for="logo" class="form-label">Logo Instansi <span
                                class="text-danger">*</span></label>
                        <input name="logo" class="form-control @error('logo') is-invalid @enderror" type="file"
                            id="logo" accept="image/*">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="default_logo" value="true"
                                id="default_logo">
                            <label class="form-check-label" for="default_logo">
                                Pakai Logo Default
                            </label>
                        </div>
                    </div>

                    <div class="col-12 col-md">
                        <label for="background_image" class="form-label">Background Login Image <span
                                class="text-danger">*</span></label>
                        <input name="background_image"
                            class="form-control @error('background_image') is-invalid @enderror" type="file"
                            id="background_image" accept="image/*">
                        @error('background_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="default_background" value="true"
                                id="default_background">
                            <label class="form-check-label" for="default_background">
                                Pakai Background Default
                            </label>
                        </div>
                    </div>
                </div>
                <x-button type="submit" id="saveImageButton" class="btn-primary ms-auto d-block mt-3"
                    component_type="loading">
                    <i class="ti ti-check"></i>
                    Simpan
                </x-button>
            </form>
        </div>

        <div class="card p-3">
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="sosmed" />
                <div class="form-floating mb-3">
                    <input type="text" name="link_tiktok"
                        class="form-control @error('link_tiktok') is-invalid @enderror" placeholder="Link Tiktok"
                        value="{{ $setting->link_tiktok }}">
                    <label>
                        <i class="ti ti-brand-tiktok"></i>
                        <span class="ps-2">Link Tiktok</span>
                    </label>
                    @error('link_tiktok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="link_x" class="form-control @error('link_x') is-invalid @enderror"
                        placeholder="Link X" value="{{ $setting->link_x }}">
                    <label>
                        <i class="ti ti-brand-x"></i>
                        <span class="ps-2">Link X</span>
                    </label>
                    @error('link_x')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="link_instagram"
                        class="form-control @error('link_instagram') is-invalid @enderror"
                        placeholder="Link Instagram" value="{{ $setting->link_instagram }}">
                    <label>
                        <i class="ti ti-brand-instagram"></i>
                        <span class="ps-2">Link Instagram</span>
                    </label>
                    @error('link_instagram')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="link_facebook"
                        class="form-control @error('link_facebook') is-invalid @enderror" placeholder="Link Facebook"
                        value="{{ $setting->link_facebook }}">
                    <label>
                        <i class="ti ti-brand-facebook"></i>
                        <span class="ps-2">Link Facebook</span>
                    </label>
                    @error('link_facebook')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="link_youtube"
                        class="form-control @error('link_youtube') is-invalid @enderror" placeholder="Link Youtube"
                        value="{{ $setting->link_youtube }}">
                    <label>
                        <i class="ti ti-brand-youtube"></i>
                        <span class="ps-2">Link Youtube</span>
                    </label>
                    @error('link_youtube')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <x-button type="submit" id="saveSosmed" class="btn-primary ms-auto d-block mt-3"
                    component_type="loading">
                    <i class="ti ti-check"></i>
                    Simpan
                </x-button>
            </form>
        </div>

        <div class="card p-3">
            @if ($setting->cap_stempel)
                <div class="mb-3 text-center">
                    <label class="form-label fw-semibold">Preview Cap Stempel</label>
                    <div>
                        <img src="{{ safe_image_url($setting->cap_stempel, 'images', '/images/default/cap.png') }}"
                            alt="Cap Stempel"
                            style="max-width: 200px; max-height: 200px; object-fit: contain; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
                    </div>
                </div>
            @endif
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="tools" />
                <div class="col-12 col-md">
                    <label for="cap_stempel" class="form-label">Cap Stempel <span
                            class="text-danger">*</span></label>
                    <input name="cap_stempel" accept="image/png,image/jpeg"
                        class="form-control @error('cap_stempel') is-invalid @enderror" type="file"
                        id="cap_stempel">
                    @error('cap_stempel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <i class="text-muted text-sm">Akan digunakan untuk cap surat tanda terima.</i>
                    <br />
                    <i class="text-muted text-sm">Mohon masukkan gambar yang tidak ada latar belakang (PNG transparan
                        dianjurkan).</i>
                </div>
                <x-button type="submit" id="saveStempelButton" class="btn-primary ms-auto d-block mt-3"
                    component_type="loading">
                    <i class="ti ti-check"></i>
                    Simpan
                </x-button>
            </form>
        </div>
    </div>
</x-app>

<style>
    .theme-section-title {
        font-weight: 600;
    }

    .color-radio {
        width: 44px;
        height: 44px;
        border: 2px solid #e9ecef;
        border-radius: 50%;
        cursor: pointer;
        transition: .2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .color-radio .swatch {
        display: inline-block;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        /* remove white overlay/line in the middle */
        background: transparent;
        border: none;
        backdrop-filter: none;
    }

    .color-radio:hover {
        border-color: #cfd4da;
    }

    .color-radio.active {
        border-color: #0d6efd;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .2);
    }

    .color-radio .check {
        position: absolute;
        right: -6px;
        bottom: -6px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .1);
        color: #0d6efd;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .color-radio.active .check {
        display: flex;
    }

    /* Badge kecil untuk menandai swatch kustom */
    .color-radio .tag {
        position: absolute;
        top: -6px;
        left: -6px;
        background: #0d6efd;
        color: #fff;
        font-size: 10px;
        line-height: 1;
        padding: 2px 4px;
        border-radius: 4px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .1);
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const group = document.getElementById('colorRadioGroup');
        if (!group) return;

        const labels = group.querySelectorAll('.color-radio');
        const radios = group.querySelectorAll('input[name="color"]');
        const customLabel = group.querySelector('.custom-swatch');
        const customRadio = customLabel?.querySelector('input[name="color"]');
        const panel = document.getElementById('customColorPanel');
        const picker = document.getElementById('custom_color');

        function normalizeHex(hex) {
            if (!hex) return null;
            if (!hex.startsWith('#')) hex = '#' + hex;
            if (/^#[0-9a-fA-F]{6}$/.test(hex)) return hex.toUpperCase();
            if (/^#[0-9a-fA-F]{3}$/.test(hex)) {
                const r = hex[1],
                    g = hex[2],
                    b = hex[3];
                return ('#' + r + r + g + g + b + b).toUpperCase();
            }
            return null;
        }

        function setCustomValue(hex) {
            const norm = normalizeHex(hex);
            if (!norm) return;
            if (picker) picker.value = norm;
            if (customRadio) customRadio.value = norm;
            if (customLabel) customLabel.style.background = norm;
        }

        function updateUI() {
            labels.forEach(l => l.classList.remove('active'));
            const checked = group.querySelector('input[name="color"]:checked');
            if (checked) {
                const label = checked.closest('.color-radio');
                if (label) label.classList.add('active');
                const isCustom = checked === customRadio;
                if (panel) panel.style.display = isCustom ? 'flex' : 'none';
                if (isCustom && picker) picker.focus();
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

        customLabel?.addEventListener('click', () => {
            if (!picker) return;
            if (customRadio) customRadio.checked = true;
            updateUI();
            picker.click();
        });

        updateUI();
    });
</script>
