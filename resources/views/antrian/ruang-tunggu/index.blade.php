<x-app>
    <x-slot:title>Ruang Tunggu</x-slot:title>

    <x-alert />
    @if ($loket)
        <div class="card w-100 w-md-50 p-3 mx-auto" style="max-width:600px;">
            <h3 class="text-center">{{ $loket->name }}</h3>
            <div class="d-flex flex-column justify-content-center align-items-center">
                <h1 class="text-primary display-6">
                    {{ $loket->servingQueue->number ?? 'Tidak Ada Antrian' }}
                </h1>
                @if ($loket->is_active)
                    @if ($loket->servingQueue)
                        <div class="alert alert-success">Sedang Melayani</div>
                    @else
                        <div class="alert alert-danger">Tidak Sedang Melayani</div>
                    @endif
                @else
                    <div class="alert alert-secondary">Tidak Aktif</div>
                @endif
            </div>
            @if ($loket->is_active)
                @if (!$loket->servingQueue)
                    <x-button 
                        type="button" 
                        id="btnCalled"
                        class="btn-success col text-white"
                        onclick="window.location.href='{{ route('antrian.loket.called', $loket->id) }}'">
                        Panggil Antrian Berikutnya
                    </x-button>
                @else
                    <x-button 
                        type="button" 
                        class="btn-success col text-white"
                        onclick="window.location.href='{{ route('antrian.loket.finished', $loket->id) }}'">
                        Selesai Melayani
                    </x-button>
                @endif
            @endif
        </div>
    @else
        <div class="alert alert-danger text-center">Tidak Ada Loket</div>
    @endif
</x-app>
