<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('platform-pengaduan.update', $platform_pengaduan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_platform" class="form-label">Nama Platform</label>
                <input type="text" class="form-control @error('nama_platform') is-invalid @enderror" id="nama_platform" name="nama_platform" value="{{ old('nama_platform', $platform_pengaduan->nama_platform) }}">
                @error('nama_platform')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('platform-pengaduan.index') }}" />
        </form>
    </div>
</x-app>
