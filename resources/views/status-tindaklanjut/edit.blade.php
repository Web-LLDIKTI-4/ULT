<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('status-tindaklanjut.update', $status_tindaklanjut->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_status_tindaklanjut" class="form-label">Nama Status Tindak Lanjut</label>
                <input type="text" class="form-control @if($errors->has('nama_status_tindaklanjut')) is-invalid @endif" id="nama_status_tindaklanjut" name="nama_status_tindaklanjut" value="{{ old('nama_status_tindaklanjut', $status_tindaklanjut->nama_status_tindaklanjut) }}">
                @if($errors->has('nama_status_tindaklanjut'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_status_tindaklanjut') }}
                    </div>
                @endif
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('status-tindaklanjut.index') }}" />
        </form>
    </div>
</x-app>
