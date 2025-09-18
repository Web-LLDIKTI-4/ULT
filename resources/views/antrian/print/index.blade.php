<x-app>
    <x-slot:title>Cetak Antrian</x-slot:title>

    <x-alert />
    <div class="card p-3 w-full md:w-50 d-flex flex-column gap-3" id="fullscreen">
        <div class="d-flex justify-content-between">
            <h5 class="card-title text-center">Cetak Antrian</h5>
            <x-button type="button" id="fullscreenButton" component_type="icon" title="Fullscreen">
                <i class="ti ti-maximize"></i>
            </x-button>
        </div>
        <form action="{{ route('antrian.print.struk') }}" method="POST" class="d-flex flex-column flex-md-row gap-3 align-items-center">
            @csrf
            {{-- <div class="col">
                <select name="serviceid" id="serviceid" class="form-select @error('serviceid') is-invalid @enderror">
                    <option value="" disabled selected>-- Pilih Layanan --</option>
                    @foreach ($services as $item)
                        <option value="{{ $item->id }}" {{ old('serviceid') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                    @endforeach
                </select>
                @error('serviceid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div> --}}
            <x-button type="submit" id="cetakButton" class="btn btn-primary col" component_type="loading">Cetak</x-button>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fullscreenButton = document.getElementById('fullscreenButton');
            const fullscreenElement = document.getElementById('fullscreen');

            fullscreenButton.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    fullscreenElement.requestFullscreen();
                    fullscreenButton.innerHTML = '<i class="ti ti-minimize"></i>';
                } else {
                    document.exitFullscreen();
                    fullscreenButton.innerHTML = '<i class="ti ti-maximize"></i>';
                }

                console.log('Fullscreen toggled');
            });
        });
    </script>
</x-app>