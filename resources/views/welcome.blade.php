<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $setting->app_name . ' - ' . $setting->instansi }}</title>
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    {{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>
<style>
    a {
        text-decoration: none;
        font-size: 12pt;
        font-weight: semibold;
    }
    .custom-underline {
        position: relative;
        color: #6c757d;
        transition: color 0.3s ease;
    }
    
    .custom-underline:hover {
        color: {{ $setting->theme_color }};
    }

    .custom-underline:hover span {
        width: 100% !important;

    }
    
    .custom-hover {
        transition: all 0.3s ease-in-out;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .custom-hover:hover {
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        scale: 1.05;
    }
</style>
<body>
    <header class="bg-white w-100 shadow-sm py-3 px-4 px-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" alt="Logo" class="img-fluid mb-2 mb-md-0" style="max-width: 50px; width: 100%; height: 100%;" />
            <!-- Hamburger button for mobile -->
            <button class="d-md-none btn border-0 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Toggle navigation">
                <i class="ti ti-menu-2" style="font-size: 1.5rem;"></i>
            </button>
            <!-- Desktop Navigation menu -->
            <nav class="d-none d-md-flex flex-row gap-5 align-items-center w-auto">
                <a href="#home" class="custom-underline position-relative" style="padding-bottom: 4px;">
                    Beranda
                    <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
                </a>
                <a href="#statistics" class="custom-underline position-relative" style="padding-bottom: 4px;">
                    Grafik Statistik Pengaduan
                    <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
                </a>
                <x-button
                    type="button"
                    class="btn-custom p-3"
                    theme_color="{{ $setting->theme_color }}"
                    onclick="location.href='{{ route('login') }}'"
                >
                    <i class="ti ti-user"></i> Masuk ke Dashboard
                </x-button>
            </nav>
        </div>
    </header>

    <!-- Mobile Sidebar Menu -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileSidebarLabel">{{ $setting->app_name }}</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-3">
            <a href="#home" class="custom-underline position-relative" style="padding-bottom: 4px;">
                Beranda
                <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
            </a>
            <a href="#statistics" class="custom-underline position-relative" style="padding-bottom: 4px;">
                Grafik Statistik Pengaduan
                <span class="position-absolute start-0 bottom-0 rounded" style="height:3px; background-color: {{ $setting->theme_color }}; width:0; transition:width .1s;"></span>
            </a>
            <x-button
                type="button"
                class="btn-custom p-3 w-full"
                theme_color="{{ $setting->theme_color }}"
                onclick="location.href='{{ route('login') }}'"
            >
                <i class="ti ti-user"></i> Masuk ke Dashboard
            </x-button>
        </div>
    </div>

    <main class="d-flex flex-column gap-5 my-5 mx-3 mx-md-5" data-aos="fade-up" data-aos-duration="1000">
        <section id="hero" class="d-flex flex-column flex-md-row align-items-center justify-content-between text-white" style="background-color: {{ $setting->theme_color }}; border-radius: 20px; padding: 30px 15px;" id="home">
            <div class="flex-grow-1 text-center text-md-start mb-4 mb-md-0">
                <h1 class="fw-bold mb-3 text-white fs-2 fs-md-1">Selamat Datang di {{ $setting->app_name }} {{ $setting->instansi }}</h1>
                <p class="text-white" style="font-size: 1.1rem;">
                    Sistem Pengelolaan Pengaduan dan Pengajuan Audiensi yang mudah, cepat, dan terintegrasi. Dapatkan informasi statistik pengaduan, ajukan audiensi, dan pantau status layanan Anda di satu tempat.
                </p>
            </div>
            <div class="text-center ms-md-5">
                <img src="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}" alt="Hero Image" class="img-fluid" style="max-width: 120px; width: 100%; border-radius: 15px; background-color: white;" />
            </div>
        </section>
        <section class="d-flex flex-column flex-md-row gap-3" id="statistics">
            <div class="card p-3 col" data-aos="fade-right" data-aos-duration="1000">
                <h5 class="text-muted text-center mb-3">Jumlah Pengaduan Per Bulan Tahun {{ date('Y') }}</h5>
                <div id="chart-line-total-layanan-per-bulan"></div>
            </div>
            <div class="card p-3 col" data-aos="fade-left" data-aos-duration="1000">
                <h5 class="text-muted text-center mb-3">5 Kategori Pengaduan Tertinggi</h5>
                <div id="chart-bar-top-kategori-pelapor"></div>
            </div>  
        </section>
        <section id="panduan">
            <div class="card p-4 mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-3 text-primary">List Panduan</h4>
                    <form action="{{ route('index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="query" class="form-control" placeholder="Cari panduan...">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>
                </div>
                <ol class="list-group list-style-none">
                    @forelse ($panduan as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2">
                            <span class="text-start">
                                {{ $item->judul }}
                                <br />
                                <span class="d-none d-md-block text-truncate" style="max-width: 500px;">{{ $item->deskripsi }}</span>
                            </span>
                            <span>
                                <a href="{{ route('panduan.detail', $item->id) }}" class="btn btn-sm btn-primary">
                                    <i class="ti ti-file-text"></i> Lihat Panduan
                                </a>
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-center">
                            <span class="text-muted">Tidak ada panduan yang ditemukan.</span>
                        </li>
                    @endforelse
                </ol>
                <x-paginate-button :data="$panduan" theme_color="{{ $setting->theme_color }}" />
            </div>
        </section>
    </main>
    <div class="container-fluid bg-light">
        <div class="row p-5">
            <div class="col-12 col-md-6 mb-4 mb-md-0">
                <h2>Fitur Utama</h2>
                <ul class="list-unstyled">
                    <li><i class="ti ti-check"></i> Pengajuan Audiensi Mudah</li>
                    <li><i class="ti ti-check"></i> Statistik Pengaduan</li>
                </ul>
            </div>
            <div class="col-12 col-md-6">
                <h2>Hubungi Kami</h2>
                <p>Jika Anda memiliki pertanyaan atau butuh bantuan, silakan hubungi kami di:</p>
                <ul class="list-unstyled">
                    <li><i class="ti ti-phone"></i> +62 123 4567 890</li>
                    <li><i class="ti ti-mail"></i> info@example.com</li>
                    <li><i class="ti ti-brand-instagram"></i> layananterpadu69</li>
                </ul>
            </div>
        </div>
    </div>
</body>

    {{-- Tabler UI --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
        duration: 1000, // lama animasi (ms)
        once: true,     // hanya sekali animasi, tidak berulang
        });
    </script>

    <script>
        // Line Chart Total Pengajuan Tiap Bulan Tahun Ini
        document.addEventListener("DOMContentLoaded", function () {
            // Data layanan bulanan dari controller
            const layananBulanan = @json($layanan_bulanan);
            const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-total-layanan-per-bulan'), {
                chart: {
                    type: "area",
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                },
                stroke: {
                    width: 3,
                    curve: "straight",
                },
                series: [{
                    name: "Jumlah Layanan",
                    data: layananBulanan
                }],
                xaxis: {
                    categories: monthLabels,
                    labels: { style: { fontSize: '1rem' } }
                },
                colors: ["#0d6dfc"],
                tooltip: { theme: 'dark' },
                legend: { show: false }
            })).render();
        });
        
        // Bar Chart Top 5 Kategori Pelapor
        document.addEventListener("DOMContentLoaded", function () {
            // Data kategori pelapor 5 terbanyak, contoh dari controller:
            // $topKategori = [['nama_kategori'=>'Instansi','jumlah'=>12], ...]
            const topKategori = @json($kategori);
            const kategoriLabels = topKategori.map(item => item.nama_kategori);
            const kategoriData = topKategori.map(item => item.jumlah);

            window.ApexCharts && (new ApexCharts(document.getElementById('chart-bar-top-kategori-pelapor'), {
                chart: {
                    type: "bar",
                    toolbar: { show: false },
                    fontFamily: 'inherit',
                    parentHeightOffset: 0,
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        distributed: true,
                        barHeight: '60%'
                    }
                },
                dataLabels: { enabled: true },
                series: [{
                    name: "Jumlah",
                    data: kategoriData
                }],
                xaxis: {
                    categories: kategoriLabels,
                    labels: { style: { fontSize: '1rem' } }
                },
                colors: [
                    "#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"
                ],
                tooltip: { theme: 'dark' },
                legend: { show: false }
            })).render();
        });
    </script>
</html>