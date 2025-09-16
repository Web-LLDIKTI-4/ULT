<x-app>
    <x-slot:title>Ruang Tunggu</x-slot:title>

    <x-alert />
    <div class="d-flex flex-wrap gap-3 justify-content-center">
        {{-- Datables --}}
        @forelse ($lokets as $item)
            <div class="card p-3 col-12 col-md-5">
                <h3 class="text-center">{{ $item->name }}</h3>
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <h1 class="text-primary display-6">
                        {{ $item->servingQueue->number ?? 'Tidak Ada Antrian' }}
                    </h1>
                    @if ($item->is_active)
                        @if ($item->servingQueue)
                            <div class="alert alert-success">Sedang Melayani</div>
                        @else
                            <div class="alert alert-danger">Tidak Sedang Melayani</div>
                        @endif
                    @else
                        <div class="alert alert-secondary">Tidak Aktif</div>
                    @endif
                </div>
                @if ($item->is_active && $item->services->is_active)
                    {{-- Loket atau Layanan aktif --}}
                    @if (!$item->servingQueue)
                        {{-- Loket tidak sedang melayani, tampilkan tombol "called" --}}
                        <x-button 
                            type="button" 
                            id="btnCalled"
                            class="btn-success col text-white"
                            component_type="loading"
                            onclick="window.location.href='{{ route('antrian.loket.called', $item->id) }}'">
                            Panggil Antrian Berikutnya
                        </x-button>
                    @else
                        <x-button 
                            type="button" 
                            class="btn-success col text-white"
                            onclick="window.location.href='{{ route('antrian.loket.finished', $item->id) }}'">
                            Selesai Melayani
                        </x-button>
                    @endif
                @endif
            </div>
        @empty
            <div class="alert alert-danger text-center col-12">Tidak Ada Loket</div>
        @endforelse
    </div>
</x-app>