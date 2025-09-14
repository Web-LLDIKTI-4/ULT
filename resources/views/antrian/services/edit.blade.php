<x-app>
    <x-slot:title>Daftar Layanan Antrian</x-slot:title>
    <x-slot:breadcrumb>Ubah Layanan Antrian</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('antrian.services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Layanan Antrian</label>
                <input type="text" class="form-control bg-light @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $service->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 flex-fill">
                    <label for="prefix" class="form-label">Prefix</label>
                    <input type="text" class="form-control bg-light @error('prefix') is-invalid @enderror" id="prefix" name="prefix" value="{{ old('prefix', $service->prefix) }}">
                    @error('prefix')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 flex-fill">
                    <label for="padding" class="form-label">Padding</label>
                    <input type="number" class="form-control bg-light @error('padding') is-invalid @enderror" id="padding" name="padding" value="{{ old('padding', $service->padding) }}">
                    @error('padding')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 flex-fill">
                    <label for="is_active" class="form-label">Status Loket</label>
                    <input type="hidden" name="is_active" value="0">
                    <div class="form-check form-switch">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="is_active" 
                            name="is_active" 
                            value="1" 
                            {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktifkan</label>
                    </div>
                    @if ($errors->has('is_active'))
                        @foreach ($errors->get('is_active') as $message)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @endforeach
                    @endif
                </div>
            </div>
            
            <div class="d-flex gap-3 justify-content-end">
                <x-button 
                    type="submit"
                    class="btn-primary"
                    id="updateLayananAntrian"
                    component_type="loading"    
                >
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('antrian.services.index') }}'">
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>