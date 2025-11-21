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
                ['title' => 'Nama Tamu', 'priority' => 1],
                ['title' => 'Asal Tamu', 'priority' => 2],
                ['title' => 'Klasifikasi Layanan'],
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
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->asal }}</td>
                        <td>{{ $item->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ') }}</td>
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
            $showSignatureModal = $access->has_permission && $access->can_sign_pegawai;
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
                berkasValue="{{ old('nama_berkas', $item->tanda_terima->nama_berkas ?? '') }}"
                :tujuanPenerimaBerkas="$tujuanPenerimaBerkas"
                penerimaBerkasValue="{{ old('nama_penerima_berkas', $item->nama_penerima_berkas ?? '') }}"
                signatureValue="{{ $item->tanda_tangan_pegawai ?? '' }}"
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

    {{-- Cleanup Modal Instances After Submit to Prevent Error --}}
    @once
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cleanup all signature modals after page reload (after form submit)
            document.querySelectorAll('.modal[id*="updateSignPegawaiModal"]').forEach(function(modalEl) {
                // When modal is fully hidden, cleanup everything
                modalEl.addEventListener('hidden.bs.modal', function() {
                    // Remove all modal backdrops
                    document.querySelectorAll('.modal-backdrop').forEach(bd => bd.remove());
                    
                    // Reset body state
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    
                    // Dispose the modal instance
                    const instance = bootstrap.Modal.getInstance(modalEl);
                    if (instance) {
                        instance.dispose();
                    }
                });
            });
        });
    </script>
    @endonce

    {{-- AJAX Script untuk Update Status --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // UPDATE STATUS AJAX (Using Event Delegation for DataTables Responsive)
            // ============================================
            // Use event delegation to handle buttons in both main table and child rows
            document.addEventListener('click', function(event) {
                // Check if clicked element has the btn-update-status class
                if (event.target.closest('.btn-update-status')) {
                    const button = event.target.closest('.btn-update-status');
                    const itemId = button.getAttribute('data-id');
                    const route = button.getAttribute('data-route');
                    const btnIcon = button.querySelector('i');
                    const originalHTML = button.innerHTML;
                    
                    // Confirm action
                    if (!confirm('Apakah Anda yakin ingin mengubah status penerimaan berkas menjadi "Sudah Diterima" ?')) {
                        return;
                    }
                    
                    // Show loading state
                    button.disabled = true;
                    button.innerHTML = '<i class="ti ti-loader-2 ti-spin"></i>';
                    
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
                            // Find the row - could be in main table or child row
                            let row = button.closest('tr');
                            let tanggalCell = null;
                            
                            // Check if we're in a child row (DataTables responsive)
                            if (row && row.classList.contains('child')) {
                                // Find the parent row by matching data-id or item ID
                                const table = document.getElementById('penerimaanBerkasULTTable');
                                const mainRows = table.querySelectorAll('tbody tr:not(.child)');
                                
                                for (let mainRow of mainRows) {
                                    // Try to find matching row by checking if next sibling is the child row
                                    if (mainRow.nextElementSibling === row) {
                                        tanggalCell = mainRow.cells[7]; // Kolom tanggal diterima (index 7)
                                        break;
                                    }
                                }
                            } else if (row) {
                                // We're in the main table row
                                tanggalCell = row.cells[7]; // Kolom tanggal diterima (index 7)
                            }
                            
                            // Update tanggal diterima if we found the cell
                            if (tanggalCell && data.data.tanggal_diterima) {
                                tanggalCell.innerHTML = `
                                    <b><i>Diterima Operator Persuratan :</i></b> <br />
                                    ${data.data.tanggal_diterima} WIB
                                `;
                            }
                            
                            // Show success message using alert component
                            showAlert('success', data.message);
                            
                            // Hide button if status is now "Sudah Diterima"
                            if (data.data.status_penerimaan_berkas === 'Sudah Diterima') {
                                button.style.display = 'none';
                            }
                        } else {
                            showAlert('error', data.message);
                            // Restore button
                            button.disabled = false;
                            button.innerHTML = originalHTML;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('error', 'Terjadi kesalahan saat memperbarui status.');
                        // Restore button
                        button.disabled = false;
                        button.innerHTML = originalHTML;
                    });
                }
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
