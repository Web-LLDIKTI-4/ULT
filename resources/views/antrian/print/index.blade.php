<x-app>
    <x-slot:title>Cetak Antrian</x-slot:title>

    <x-alert />
    <div class="card p-3 w-full md:w-50 d-flex flex-column gap-3 justify-content-center align-items-center min-vh-100" id="fullscreen">
        <span class="position-absolute end-0">
            <x-button type="button" id="fullscreenButton" component_type="icon" title="Fullscreen">
                <i class="ti ti-maximize"></i>
            </x-button>
        </span>
        <div class="d-flex justify-content-center align-items-center position-relative w-100">
            <h5 class="card-title text-center m-0 flex-grow-1">Cetak Antrian</h5>
        </div>
        <form action="{{ route('antrian.print.struk') }}" method="POST" class="d-flex flex-column flex-md-row gap-3 align-items-center" id="cetakForm">
            @csrf
            <x-button type="submit" id="cetakButton" class="btn btn-primary" component_type="loading">Cetak</x-button>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fullscreenButton = document.getElementById('fullscreenButton');
            const fullscreenElement = document.getElementById('fullscreen');
            const cetakForm = document.getElementById('cetakForm');
            const cetakButton = document.getElementById('cetakButton');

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

            cetakForm.addEventListener('submit', function (e) {
                e.preventDefault();
                cetakButton.disabled = true;
                cetakButton.innerHTML = 'Memproses...';
                fetch(cetakForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                    },
                    body: new FormData(cetakForm)
                })
                .then(response => response.json())
                .then(data => {
                    // Tampilkan notifikasi atau lakukan sesuatu dengan data
                    // alert('Cetak berhasil!');
                })
                .catch(error => {
                    console.log(error.message)
                    // alert('Terjadi kesalahan saat mencetak!');
                })
                .finally(() => {
                    cetakButton.disabled = false;
                    cetakButton.innerHTML = 'Cetak';
                });
            });
        });
    </script>
</x-app>
