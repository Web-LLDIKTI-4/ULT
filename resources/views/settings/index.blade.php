<x-app>
    <x-slot:title>Setting</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column gap-3">
        <div class="card p-3">
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="app_name" />
                <div class="form-floating mb-3">
                    <input type="text" name="app_name" class="form-control @error('app_name') is-invalid @enderror" placeholder="Nama Aplikasi" value="{{ $setting->app_name }}">
                    <label>
                        <i class="ti ti-buildings"></i> 
                        <span class="ps-2">Nama Aplikasi<span class="text-danger">*</span></span>
                    </label>
                    @error('app_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="instansi" class="form-control @error('instansi') is-invalid @enderror" placeholder="Nama Instansi" value="{{ $setting->instansi }}">
                    <label>
                        <i class="ti ti-buildings"></i> 
                        <span class="ps-2">Nama Instansi <span class="text-danger">*</span></span>
                    </label>
                    @error('instansi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <x-button 
                    type="submit" 
                    id="saveIdentityButton"
                    class="btn-primary ms-auto d-block mt-3"
                    component_type="loading"
                >
                    <i class="ti ti-check"></i>
                    Simpan
                </x-button>
            </form>
        </div>

        <div class="card p-3">
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="appearance" />
                <div class="space-y-4">
                    <label class="form-label fw-semibold mb-3">Pilih Warna Tema</label>
                    <div class="d-flex gap-3 mt-2" id="colorRadioGroup">
                        @php
                            $colors = ['#14438b', '#ffc108', '#1572e8', '#6711f2'];
                        @endphp
                        @foreach ($colors as $color)
                            <label class="btn btn-light border rounded-circle p-0 d-flex align-items-center justify-content-center color-radio" style="width: 40px; height: 40px; transition: border-color .2s;">
                                <input type="radio" name="color" value="{{ $color }}" class="d-none">
                                <span class="d-block rounded-circle" style="width:32px; height:32px; background:{{ $color }};"></span>
                            </label>
                        @endforeach
                    </div>
                    <div class="d-flex align-items-start gap-2 mt-3">
                        <label class="btn btn-outline-secondary rounded-pill px-3 py-1 d-flex align-items-center color-radio" style="height:40px; transition: border-color .2s;">
                            <input type="radio" name="color" value="custom" class="d-none">
                            <span class="d-block">Custom</span>
                        </label>
                        <div id="customColorInput" style="display:none;">
                            <input type="text" name="custom_color" placeholder="#000000" class="form-control w-auto d-inline-block" style="width:120px;" />
                        </div>
                    </div>
                    @error('color')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const radios = document.querySelectorAll('input[name="color"]');
                            const colorRadios = document.querySelectorAll('.color-radio');
                            const customInput = document.getElementById('customColorInput');
                            function updateColorRadio() {
                                radios.forEach((radio, idx) => {
                                    if (radio.checked) {
                                        colorRadios[idx].classList.add('border-primary', 'shadow');
                                    } else {
                                        colorRadios[idx].classList.remove('border-primary', 'shadow');
                                    }
                                });
                                const customRadio = document.querySelector('input[name="color"][value="custom"]');
                                if (customRadio.checked) {
                                    customInput.style.display = 'block';
                                } else {
                                    customInput.style.display = 'none';
                                }
                            }
                            radios.forEach(radio => {
                                radio.addEventListener('change', updateColorRadio);
                            });
                            updateColorRadio();
                        });
                    </script>
                </div>
                <x-button 
                    type="submit" 
                    id="saveThemeButton"
                    class="btn-primary ms-auto d-block mt-3"
                    component_type="loading"
                >
                    <i class="ti ti-check"></i>
                    Simpan
                </x-button>
            </form>
        </div>

        <div class="card p-3">
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="image" />
                <div class="d-flex flex-column gap-3">
                    <div class="col-12 col-md">
                        <label for="logo" class="form-label">Logo Instansi <span class="text-danger">*</span></label>
                        <input name="logo" class="form-control @error('logo') is-invalid @enderror" type="file" id="logo" accept="image/*">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="default_logo" value="true" id="default_logo">
                            <label class="form-check-label" for="default_logo">
                                Pakai Logo Default
                            </label>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md">
                        <label for="background_image" class="form-label">Background Login Image <span class="text-danger">*</span></label>
                        <input name="background_image" class="form-control @error('background_image') is-invalid @enderror" type="file" id="background_image" accept="image/*">
                        @error('background_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="default_background" value="true" id="default_background">
                            <label class="form-check-label" for="default_background">
                                Pakai Background Default
                            </label>
                        </div>
                    </div>
                </div>
                <x-button 
                    type="submit" 
                    id="saveImageButton"
                    class="btn-primary ms-auto d-block mt-3"
                    component_type="loading"
                >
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
                        <img src="{{ safe_image_url($setting->cap_stempel, 'images', '/images/default/cap.png') }}" alt="Cap Stempel" style="max-width: 200px; max-height: 200px; object-fit: contain; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
                    </div>
                </div>
            @endif
            <form action="{{ route('settings.update', $setting->settingsid) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="tools" />
                <div class="col-12 col-md">
                    <label for="cap_stempel" class="form-label">Cap Stempel <span class="text-danger">*</span></label>
                    <input name="cap_stempel" accept="image/png,image/jpeg" class="form-control @error('cap_stempel') is-invalid @enderror" type="file" id="cap_stempel">
                    @error('cap_stempel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <i class="text-muted text-sm">Akan digunakan untuk cap surat tanda terima.</i>
                    <br />
                    <i class="text-muted text-sm">Mohon masukkan gambar yang tidak ada latar belakang (PNG transparan dianjurkan).</i>
                </div>
                <x-button 
                    type="submit" 
                    id="saveStempelButton"
                    class="btn-primary ms-auto d-block mt-3"
                    component_type="loading"
                >
                    <i class="ti ti-check"></i>
                    Simpan
                </x-button>
            </form>
        </div>
    </div>
</x-app>
