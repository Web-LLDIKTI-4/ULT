{{-- Klasifikasi Layanan & Standar Pelayanan Publik dalam satu dropdown, dikelompokkan per kategori --}}
@php
    $opsiLayanan = $klasifikasi_layanan
        ->map(fn ($item) => ['id' => 'klasifikasi:' . $item->id, 'text' => $item->nama_klasifikasi, 'group' => 'Klasifikasi Layanan'])
        ->concat($standar_pelayanan->map(fn ($item) => ['id' => 'standar:' . $item->id, 'text' => $item->nama, 'group' => 'Standar Pelayanan Publik', 'warna' => 'oranye']));

    $terpilih = isset($layananULT)
        ? $layananULT->klasifikasi_layanan->map(fn ($item) => 'klasifikasi:' . $item->id)
            ->concat($layananULT->standar_pelayanan->map(fn ($item) => 'standar:' . $item->id))->all()
        : [];
@endphp
<x-select-multiple
    name="pilihan_layanan"
    id="pilihan_layanan"
    label="Klasifikasi Layanan"
    note="Klasifikasi Layanan dan Standar Pelayanan Publik"
    placeholder="Pilih Klasifikasi Layanan"
    :options="$opsiLayanan"
    :selected="old('pilihan_layanan', $terpilih)"
    :required="true"
    :searchable="true"
    :clearable="true"
    theme-color="{{ $setting->theme_color ?? '#007bff' }}"
    wrapper-class=""
/>
