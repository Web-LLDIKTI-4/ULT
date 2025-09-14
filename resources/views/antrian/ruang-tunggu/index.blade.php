<x-app>
    <x-slot:title>Ruang Tunggu</x-slot:title>

    <x-alert />
    <div class="d-flex flex-wrap gap-3 justify-content-center">
        {{-- Datables --}}
        @forelse ($lokets as $loket)
            <div class="card p-3 col-12 col-md-5">
                <h3 class="text-center">{{ $loket->name }}</h3>
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <h1 class="text-primary display-6">
                        {{ optional($loket->queues->first())->number ?? 'Tidak Ada Antrian' }}
                    </h1>
                    @if ($loket->is_active)
                        @if ($loket->servingQueue)
                            <div class="alert alert-success">Sedang Melayani</div>
                        @else
                            <div class="alert alert-danger">Tidak Melayani</div>
                        @endif
                    @else
                        <div class="alert alert-secondary">Tidak Aktif</div>
                    @endif
                </div>
            </div>
        @empty
            <div class="alert alert-danger text-center col-12">Tidak Ada Loket</div>
        @endforelse
    </div>
</x-app>