<x-app>
    <x-slot:title>Daftar Layanan Antrian</x-slot:title>
    <x-slot:breadcrumb>Ubah Loket Antrian</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('antrian.loket.update', $loket->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Loket <span class="text-danger">*</span></label>
                <input type="text" class="form-control select2-single @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $loket->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 flex-fill">
                    <label for="serviceid" class="form-label">Layanan <span class="text-danger">*</span></label>
                    <select id="serviceid" name="serviceid" class="form-select  select2-single @error('serviceid') is-invalid @enderror">
                        <option value="" disabled selected>-- Pilih Layanan --</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" {{ old('serviceid', $loket->serviceid) == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('serviceid')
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
                            {{ old('is_active', $loket->is_active) == '1' ? 'checked' : '' }}>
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
                    class="btn-primary ms-auto d-block"
                    id="submitLayananAntrian"
                    component_type="loading"    
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button 
                    type="button" 
                    class="btn-danger" 
                    onclick="window.location.href='{{ route('antrian.loket.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>