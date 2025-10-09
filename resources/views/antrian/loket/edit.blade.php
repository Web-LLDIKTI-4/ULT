<x-app>
    <x-slot:title>Daftar Layanan Antrian</x-slot:title>
    <x-slot:breadcrumb>Ubah Loket Antrian</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('antrian.loket.update', $loket->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="mb-3 col">
                    <label for="name" class="form-label">Nama Loket <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $loket->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 col">
                    <label for="userid" class="form-label">Operator <span class="text-danger">*</span></label>
                    <select id="userid" name="userid" class="form-select select2-single @error('userid') is-invalid @enderror">
                        <option value="" disabled selected>-- Pilih Operator --</option>
                        @foreach ($operators as $item)
                            <option value="{{ $item->id }}" {{ old('userid', $loket->userid) == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('userid')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @push('scripts')
                <script>
                    $(document).ready(function() {
                        $('#userid').select2({
                            placeholder: "-- Pilih Operator --",
                            allowClear: true,
                            width: '100%'
                        });
                    });
                </script>
                @endpush
            </div>
            <div class="mb-3">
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
            
            <div class="d-flex gap-3 justify-content-end">
                <x-button 
                    type="submit"
                    class="btn-primary ms-auto d-block"
                    id="updateLoket"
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
