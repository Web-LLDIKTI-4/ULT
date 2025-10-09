<x-app>
    <x-slot:title>Status pada nomor antrian {{ $status->number }}</x-slot:title>

    <x-alert />
    <div class="card p-3 mx-auto w-50">
        @if ($status)
            <div class="alert alert-success" role="alert">
                Nomor antrian {{ $status->number }} sudah dipanggil atau selesai.
            </div>
        @else
            <div class="alert alert-warning" role="alert">
                Nomor antrian {{ $status->number }} masih menunggu untuk dipanggil.
            </div>
        @endif
    </div>
</x-app>
