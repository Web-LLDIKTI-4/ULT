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

    <!-- Modal Array -->
    @foreach ($penerimaanBerkasULT as $item)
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

    {{-- Load SignaturePad Library --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    {{-- Signature Pad Script --}}
    <script>
        // ============================================
        // SIGNATURE PAD CONFIGURATION (Multiple Pads)
        // ============================================
        let signaturePads = {}; // Store multiple signature pads by canvas ID

        function resizeCanvas(canvas, pad) {
            if (!canvas || !pad) return;
            
            // Save current signature data
            const data = pad.toData();
            
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const rect = canvas.getBoundingClientRect();
            
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            
            const ctx = canvas.getContext('2d');
            ctx.scale(ratio, ratio);
            
            // Restore signature
            if (data && data.length > 0) {
                pad.fromData(data);
            }
        }

        function initializeSignaturePad(canvasId, inputId) {
            const canvas = document.getElementById(canvasId);
            const input = document.getElementById(inputId);

            if (!canvas) {
                console.error('Canvas not found:', canvasId);
                return null;
            }

            console.log('Initializing signature pad:', canvasId);

            // Get actual size
            const rect = canvas.getBoundingClientRect();
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            
            const ctx = canvas.getContext('2d');
            ctx.scale(ratio, ratio);
            
            // Create signature pad
            const pad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(0, 0, 0)',
                minWidth: 0.5,
                maxWidth: 2.5,
                throttle: 16,
                minDistance: 5
            });
            
            // Capture signature on stroke end
            pad.addEventListener('endStroke', function() {
                if (input && !pad.isEmpty()) {
                    input.value = pad.toDataURL('image/png');
                    console.log('Signature captured for:', inputId);
                }
            });
            
            console.log('Signature pad initialized:', canvasId);
            return pad;
        }
    </script>

    {{-- AJAX Script untuk Update Status --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // INITIALIZE SIGNATURE PAD WHEN MODAL OPENS
            // ============================================
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('shown.bs.modal', function() {
                    const canvas = this.querySelector('canvas[id^="tanda-tangan-pad"]');
                    const input = this.querySelector('input[name="tanda_tangan_pegawai"]');
                    
                    if (canvas && input) {
                        const canvasId = canvas.id;
                        const inputId = input.id;
                        
                        console.log('Modal opened, initializing:', canvasId);
                        
                        // Clear if already exists
                        if (signaturePads[canvasId]) {
                            signaturePads[canvasId].clear();
                            input.value = '';
                        }
                        
                        // Initialize new pad
                        signaturePads[canvasId] = initializeSignaturePad(canvasId, inputId);
                        
                        // Resize after a brief delay
                        setTimeout(() => {
                            if (signaturePads[canvasId]) {
                                resizeCanvas(canvas, signaturePads[canvasId]);
                            }
                        }, 100);
                    }
                });
            });

            // ============================================
            // CLEAR SIGNATURE BUTTON
            // ============================================
            document.addEventListener('click', function(e) {
                if (e.target.closest('.clear-signature')) {
                    e.preventDefault();
                    const modal = e.target.closest('.modal');
                    
                    if (modal) {
                        const canvas = modal.querySelector('canvas[id^="tanda-tangan-pad"]');
                        const input = modal.querySelector('input[name="tanda_tangan_pegawai"]');
                        
                        if (canvas && signaturePads[canvas.id]) {
                            signaturePads[canvas.id].clear();
                            if (input) input.value = '';
                            console.log('Signature cleared:', canvas.id);
                        }
                    }
                }
            });

            // ============================================
            // CLEAR ON MODAL CLOSE
            // ============================================
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('hidden.bs.modal', function() {
                    const canvas = this.querySelector('canvas[id^="tanda-tangan-pad"]');
                    const input = this.querySelector('input[name="tanda_tangan_pegawai"]');
                    
                    if (canvas && signaturePads[canvas.id]) {
                        signaturePads[canvas.id].clear();
                        if (input) input.value = '';
                        console.log('Modal closed, signature cleared:', canvas.id);
                    }
                });
            });

            // ============================================
            // FORM SUBMIT - VALIDATE SIGNATURE
            // ============================================
            document.querySelectorAll('form[action*="updateSignPegawai"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    const modal = this.closest('.modal');
                    if (modal) {
                        const canvas = modal.querySelector('canvas[id^="tanda-tangan-pad"]');
                        const input = modal.querySelector('input[name="tanda_tangan_pegawai"]');
                        
                        if (canvas && input && signaturePads[canvas.id]) {
                            const pad = signaturePads[canvas.id];
                            
                            if (!pad.isEmpty()) {
                                input.value = pad.toDataURL('image/png');
                                console.log('Form submitted with signature');
                            } else {
                                e.preventDefault();
                                alert('Silakan tanda tangan terlebih dahulu!');
                                return false;
                            }
                        }
                    }
                });
            });

            // ============================================
            // WINDOW RESIZE HANDLER
            // ============================================
            window.addEventListener('resize', () => {
                Object.keys(signaturePads).forEach(canvasId => {
                    const canvas = document.getElementById(canvasId);
                    const pad = signaturePads[canvasId];
                    if (canvas && pad) {
                        resizeCanvas(canvas, pad);
                    }
                });
            });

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
                                tanggalCell.textContent = data.data.tanggal_diterima + ' WIB';
                            } else {
                                tanggalCell.textContent = '';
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
