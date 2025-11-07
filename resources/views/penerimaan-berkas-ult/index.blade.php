<x-app>
    <x-slot:title>Data Berkas ULT</x-slot:title>

    <x-alert />
    <div class="ajax-alert-container"></div>
    <div class="card p-3">
        <x-header-button-data 
            table_id="penerimaanBerkasULTTable"
            accessName="manage-penerimaan-berkas-ult"
        />
        
        {{-- Datatables --}}
        @php
            $columns = [
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Klasifikasi Layanan'],
                ['title' => 'Nama Tamu', 'priority' => 1],
                ['title' => 'Asal Tamu', 'priority' => 2],
                ['title' => 'Tanggal'],
                ['title' => 'Tanda Terima Dokumen', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Berkas'],
                ['title' => 'Tanggal Berkas Diterima'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ];
        @endphp
        
        <x-datatable
            id="penerimaanBerkasULTTable"
            :data="$penerimaanBerkasULT"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($penerimaanBerkasULT as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ') }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->asal }}</td>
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
                        <td>
                            {{ $item->tanda_terima->nama_berkas ?? '' }}
                        </td>
                        <td>
                            @if ($item->tanggal_diterima)
                                <b>
                                    <i>Diterima Operator Persuratan :</i>
                                </b> <br />
                                {{ \Carbon\Carbon::parse($item->tanggal_diterima)->translatedFormat('d F Y, H:i') }} WIB
                            @endif
                            @if ($item->tanggal_diterima_pegawai)
                                @if ($item->tanggal_diterima)<br />@endif
                                <b>
                                    <i>Diterima Pegawai YBS : </i>
                                </b> <br />
                                {{ \Carbon\Carbon::parse($item->tanggal_diterima_pegawai)->translatedFormat('d F Y, H:i') }} WIB
                            @endif
                        </td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                accessName="manage-penerimaan-berkas-ult"
                                prefixRoute="penerimaan-berkas-ult"
                            />
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- All Modals Outside Table (For Responsive DataTables) --}}
    @foreach ($penerimaanBerkasULT as $item)
        @php
            $access = auth()->user()->getPermissionAccess('manage-penerimaan-berkas-ult');
            $itemId = $item->id;
            $showSignatureModal = $access->has_permission && 
                                  $access->can_sign_pegawai && 
                                  $item->tanda_tangan_pegawai == null;
        @endphp

        @if ($showSignatureModal)
            {{-- <x-modal-signature
                id="updateSignPegawaiModal{{ $itemId }}"
                :itemId="$itemId"
                title="Tanda Tangan Pegawai YBS"
                label="Tanda Tangan"
                description="Tanda tangan petugas yang menerima berkas"
                :action="route('penerimaan-berkas-ult.updateSignPegawai', $itemId)"
                method="PUT"
                inputName="tanda_tangan_pegawai"
                submitText="Terima"
                cancelText="Batal"
            /> --}}

            <x-modal-signature
                id="updateSignPegawaiModal{{ $itemId }}"
                itemId="{{ $itemId }}"
                title="Penerimaan Berkas ULT oleh Pegawai YBS"
                action="{{ route('penerimaan-berkas-ult.updateSignPegawai', $itemId) }}"
            />
        @endif

        {{-- Modal QR Code --}}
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

    {{-- Load SignaturePad Library --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    
    {{-- Load Signature Pad Handler (Reusable) --}}
    <script src="{{ asset('js/signature-pad-handler.js') }}"></script>

    {{-- AJAX Script untuk Update Status --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // UPDATE STATUS AJAX
            // ============================================
            // Handle update status button click
            document.querySelectorAll('.btn-update-status').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-id');
                    const route = this.getAttribute('data-route');
                    const btnIcon = this.querySelector('i');
                    const originalHTML = this.innerHTML;
                    
                    // Confirm action
                    if (!confirm('Apakah Anda yakin ingin mengubah status penerimaan berkas menjadi "Sudah Diterima" ?')) {
                        return;
                    }
                    
                    // Show loading state
                    this.disabled = true;
                    this.innerHTML = '<i class="ti ti-loader-2 ti-spin"></i>';
                    
                    // Send AJAX request
                    fetch(route, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update UI tanpa refresh
                            // Find the row
                            const row = this.closest('tr');
                            const tanggalCell = row.cells[6]; // Kolom tanggal diterima (index 6)
                            
                            // Update tanggal diterima
                            if (data.data.tanggal_diterima) {
                                tanggalCell.innerHTML = `
                                    <b><i>Diterima Operator Persuratan :</i></b> <br />
                                    ${data.data.tanggal_diterima} WIB
                                `;
                            } else {
                                tanggalCell.innerHTML = '';
                            }
                            
                            // Show success message using alert component
                            showAlert('success', data.message);
                            
                            // Hide button if status is now "Sudah Diterima"
                            if (data.data.status_penerimaan_berkas === 'Sudah Diterima') {
                                this.style.display = 'none';
                            }
                        } else {
                            showAlert('error', data.message);
                            // Restore button
                            this.disabled = false;
                            this.innerHTML = originalHTML;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('error', 'Terjadi kesalahan saat memperbarui status.');
                        // Restore button
                        this.disabled = false;
                        this.innerHTML = originalHTML;
                    });
                });
            });
            
            // Function to show alert using x-alert component style
            function showAlert(type, message) {
                // Remove existing alerts
                const existingAlerts = document.querySelectorAll('.alert-ajax');
                existingAlerts.forEach(alert => alert.remove());
                
                // Get alert container (x-alert location)
                const alertContainer = document.querySelector('.ajax-alert-container');
                
                // Create alert element matching x-alert component
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show d-flex align-items-center mb-4 alert-ajax`;
                alertDiv.setAttribute('role', 'alert');
                
                const icon = type === 'success' ? 'circle-check' : 'circle-x';
                const title = type === 'success' ? 'Sukses!' : 'Gagal!';
                
                alertDiv.innerHTML = `
                    <i class="ti ti-${icon} fs-5 me-2"></i>
                    <div>
                        <strong>${title}</strong> ${message}
                    </div>
                    <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></i>
                `;
                
                // Insert alert at the top of container
                if (alertContainer) {
                    alertContainer.insertBefore(alertDiv, alertContainer.firstChild);
                }
                
                // Auto dismiss after 5 seconds
                // setTimeout(() => {
                //     alertDiv.classList.remove('show');
                //     setTimeout(() => alertDiv.remove(), 150);
                // }, 5000);
            }
        });
    </script>
</x-app>
