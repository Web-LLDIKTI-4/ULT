<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>

    <x-alert />
    @error('file')
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
        <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
        <div>
            <strong>Gagal!</strong> {{ $message }}
        </div>
        <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
    </div>
    @enderror
    <div class="card p-3">
        <x-header-button-data 
            :is_import="true"
            :is_export="true"
            :create_route="'ult.create'" 
            :import_route="'ult.import'" 
            title="Import Data Layanan ULT"
            accept=".xlsx,.zip"
            label="Pilih file Excel/ZIP"
            :template="'template_layanan-ult.xlsx'"
            :template_zip="'template_layanan-ult.zip'"
            table_id="ultTable"
            :export_route="'ult.export'" 
            :mapping_data="[
                'jenis_layanan' => [
                    'collection' => $jenis_layanan,
                    'keyField' => 'id',
                    'nameField' => 'nama_layanan',
                    'paramName' => 'jenislayananid'
                ]
            ]"
            accessName="manage-ult"
        />
        
        {{-- Datatables --}}
        @php
            $columns = [
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Tamu', 'priority' => 1],
                ['title' => 'Asal Tamu', 'priority' => 2],
                ['title' => 'Jenis Layanan'],
                ['title' => 'Tanggal'],
                ['title' => 'Dokumen', 'orderable' => false, 'searchable' => false],
            ];
            
            if (auth()->user()->hasPermission('update-status-penerimaan-berkas-ult')) {
                $columns[] = ['title' => 'Tanggal Berkas Diterima'];
            }
            
            $columns[] = ['title' => 'Aksi', 'orderable' => false, 'searchable' => false];
            $columns[] = ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'];
        @endphp
        
        <x-datatable
            id="ultTable"
            :data="$layananULT"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 3,
                    'label' => 'Jenis Layanan',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Jenis Layanan',
                    'options' => collect($jenis_layanan)->mapWithKeys(function($item) {
                        return [$item->nama_layanan => ['display' => $item->nama_layanan]];
                    })->toArray()
                ]
            ]"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($layananULT as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->asal }}</td>
                        <td>{{ $item->jenis_layanan->nama_layanan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="text-left text-md-center">
                            @if($item->dokumen === 'YA')
                                <x-button 
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalQRCode{{ $item->id }}"
                                    type="button" 
                                    class="btn btn-secondary"
                                >
                                    <i class="ti ti-qrcode"></i>
                                </x-button>
                            @else
                                <x-button 
                                    type="button" 
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Dokumen tidak tersedia"
                                >
                                    <i class="ti ti-alert-triangle"></i>
                                </x-button>
                            @endif
                        </td>
                        @if (auth()->user()->hasPermission('update-status-penerimaan-berkas-ult'))
                            <td>
                                @if ($item->tanggal_diterima)
                                    {{ \Carbon\Carbon::parse($item->tanggal_diterima)->translatedFormat('d F Y, H:i') }} WIB
                                @endif
                            </td>
                        @endif
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                accessName="manage-ult"
                                prefixRoute="ult"
                            />
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    <!-- Modal Array -->
    @foreach ($layananULT as $item)
        <!-- Modal Delete Confirmation -->
        <x-modal-delete id="modalDeleteData{{ $item->id }}" url_route="{{ route('ult.destroy', $item->id) }}" />

        <!-- Modal QR Code -->
        <div class="modal fade" id="modalQRCode{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header mb-3">
                        <h5 class="modal-title" id="modalQRCodeLabel{{ $item->id }}">Tanda Terima Dokumen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex flex-column justify-content-center align-items-center" style="height: 300px;">
                        <!-- Menampilkan QR Code -->
                        <div id="qrCodeContainer{{ $item->id }}" class="text-center mb-1">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode(route('tanda-terima.download', $item->id)) }}&size=200x200" alt="QR Code" class="mb-3">
                        </div>
                        <p class="text-center fs-6">Scan QR code untuk melihat tanda terima penerimaan berkas dalam bentuk PDF.</p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</x-app>
