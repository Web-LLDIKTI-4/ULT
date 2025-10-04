<x-app>
    <x-slot:title>Data Pengaduan</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        {{-- OPERATOR PENGADUAN dan SUPERADMIN --}}
        <div class="d-flex justify-content-end gap-3 mb-5">
            @if (auth()->user()->roleid === 3 || auth()->user()->roleid === 1)
                <x-button 
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
                <x-modal-file-import 
                    action="{{ route('pengaduan.import') }}" 
                    id="modalFileImport" 
                    title="Import Data Pengaduan" 
                    accept=".xlsx,.xls,.zip" 
                    label="Pilih file Excel/ZIP"
                    template_link_zip="{{ asset('templates/template_pengaduan_zip.zip') }}"
                    template_link="{{ asset('templates/template_pengaduan.xlsx') }}"
                />
            @endif

            @if (auth()->user()->roleid === 3 || auth()->user()->roleid === 1 || auth()->user()->roleid === 5)
                {{-- Tombol Export disinkronkan dengan filter aktif --}}
                <x-button 
                    type="button"
                    class="btn-success"
                    onclick="window.location.href='{{ request()->fullUrlWithQuery(['export' => 1, 'page' => null]) }}'">
                    <i class="ti ti-file-export"></i> Export
                </x-button>
            @endif
        </div>
        <x-filtering 
            :route="route('pengaduan.index')"
            :filters="[
                [
                    'type' => 'select',
                    'name' => 'statuspengaduanid',
                    'placeholder' => 'Semua Status Pengaduan',
                    'options' => $status_pengaduan,
                    'display_field' => 'nama_status_pengaduan',
                    'class' => 'w-100 w-md-auto pe-5'
                ],
                [
                    'type' => 'select',
                    'name' => 'platformid',
                    'placeholder' => 'Semua Platform Pengaduan',
                    'options' => $platform_pengaduan,
                    'display_field' => 'nama_platform',
                    'class' => 'w-100 w-md-auto pe-5'
                ]
            ]"
        />

        <!-- Datatable -->
        <x-datatable 
            id="pengaduanTable"
            :data="$pengaduan"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'Identitas Pelapor', 'priority' => 2],
                ['title' => 'Asal / Nama Instansi / Nama PT', 'priority' => 3],
                ['title' => 'Tanggal Pengaduan', 'priority' => 4],
                ['title' => 'Platform Pengaduan', 'priority' => 5],
                ['title' => 'Status', 'priority' => 6],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'priority' => 7],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($pengaduan as $index => $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->identitas_pelapor }}</td>
                        <td>{{ $item->nama_instansi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d F Y') }} WIB</td>
                        <td>{{ $item->platform_pengaduan->nama_platform ?? '' }}</td>
                        <td>
                            @if($item->statuspengaduanid == 1)
                                <span class="badge bg-success">Buka</span>
                            @else
                                <span class="badge bg-danger">Tutup</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-start justify-content-md-center">
                                <button type="button" class="btn btn-info btn-sm" onclick="window.location.href='{{ route('pengaduan.detail', $item->id) }}'" title="Lihat Detail">
                                    <i class="ti ti-eye"></i>
                                </button>
                                @if (auth()->user()->roleid === 3 || auth()->user()->roleid === 1)
                                    <button type="button" class="btn btn-primary btn-sm" onclick="window.location.href='{{ route('pengaduan.edit', $item->id) }}'" title="Edit">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalDeleteData{{ $item->id }}" title="Hapus">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $pengaduan->appends(request()->query())->links() }}
        </div>
    </div>
    
    <!-- Modal Array -->
    @foreach ($pengaduan as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('pengaduan.destroy', $item->id) }}" />
    @endforeach
</x-app>