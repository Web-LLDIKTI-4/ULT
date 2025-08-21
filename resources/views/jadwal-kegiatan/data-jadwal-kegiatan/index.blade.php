<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Kategori Pelapor</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('jadwal-kegiatan.data') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('jadwal-kegiatan.data') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search data...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 20px;">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kegiatan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kegiatan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bersangkutan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 20px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal_kegiatan as $item)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($jadwal_kegiatan->currentPage() - 1) * $jadwal_kegiatan->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->mulai_waktu_kegiatan)->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap">{{ $item->nama_kegiatan }}</td>
                            <td class="whitespace-nowrap">{{ $item->bersangkutan }}</td>
                            <td class="whitespace-nowrap">
                                {{ $item->lokasi }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $item->keterangan }}
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <x-button type="button" class="btn-info col" onclick="window.location.href='{{ route('jadwal-kegiatan.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        id="{{ $item->id }}"
                                        class="btn-danger col" 
                                        url_route="{{ route('jadwal-kegiatan.destroy', $item->id) }}"
                                        component_type="modal_delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#{{ $item->id }}ModalConfirmDelete"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Data kegiatan tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-paginate-button :data="$jadwal_kegiatan" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>