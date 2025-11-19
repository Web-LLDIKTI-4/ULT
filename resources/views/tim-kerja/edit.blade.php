<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <form action="{{ route('tim-kerja.update', $tim_kerja->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_tim" class="form-label">Nama PIC Tim Kerja</label>
                <input type="text" class="form-control @if($errors->has('nama_tim')) is-invalid @endif" id="nama_tim" name="nama_tim" value="{{ old('nama_tim', $tim_kerja->nama_tim) }}">
                @if($errors->has('nama_tim'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nama_tim') }}
                    </div>
                @endif
            </div>
            
            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('tim-kerja.index') }}" />
        </form>
    </div>
</x-app>
