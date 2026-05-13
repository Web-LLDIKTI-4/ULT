<x-app>
    <x-slot:title>Data Berkas Non ULT</x-slot:title>

    <x-alert />
    <div class="ajax-alert-container"></div>
    <div class="card p-3">
        <x-header-button-data 
            table_id="berkasNonULTTable"
            accessName="manage-penerimaan-berkas-non-ult"
            :create_route="'penerimaan-berkas-non-ult.create'"
        />
        
        {{-- Datatables Server-Side dengan Yajra --}}
        @php
            $columns = [
                [
                    'title' => 'No.', 
                    'data' => 'DT_RowIndex', 
                    'name' => 'DT_RowIndex',
                    'priority' => 1,
                    'orderable' => false, 
                    'searchable' => false, 
                    'className' => 'text-center'
                ],
                ['title' => 'Nama Pengirim', 'data' => 'nama_pengirim', 'name' => 'nama_pengirim', 'priority' => 1, 'defaultContent' => ''],
                ['title' => 'Tujuan Penerima', 'data' => 'tujuan_penerima', 'name' => 'tujuan_penerima', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Nama Penerima', 'data' => 'nama_penerima', 'name' => 'nama_penerima', 'defaultContent' => ''],
                ['title' => 'Tanggal Surat Masuk', 'data' => 'tanggal_surat_masuk', 'name' => 'tanggal_surat_masuk', 'defaultContent' => ''],
                ['title' => 'Nama Berkas', 'data' => 'nama_berkas', 'name' => 'nama_berkas', 'defaultContent' => ''],
                ['title' => 'Nama Penerima Berkas', 'data' => 'nama_penerima_berkas', 'name' => 'nama_penerima_berkas', 'defaultContent' => ''],
                ['title' => 'Tanggal Berkas Diterima', 'data' => 'tanggal_diterima_display', 'name' => 'tanggal_diterima', 'defaultContent' => ''],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="berkasNonULTTable"
            :ajax="route('penerimaan-berkas-non-ult.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 4,
                    'label' => 'Periode',
                    'type' => 'select',
                    'width' => '1',
                    'placeholder' => false,
                    'default' => $currentYear,
                    'options' => $tahun_options
                ],
            ]"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>

    <!-- Modal Delete (Single Modal untuk Server-Side) -->
    <x-modal 
        id="modalDataDelete" 
        action="" 
        :isDelete="true"
        method="DELETE"
    />

    <!-- Modal Tanda Tangan Pegawai (Single Modal untuk Server-Side) -->
    <x-modal
        id="modalUpdateSignPegawai" 
        title="Tanda Tangan Pegawai"
        action=""
        method="PUT"
    >
        <div class="mb-3">
            <label for="modal_nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
            <input type="text" 
                    class="form-control" 
                    id="modal_nama_berkas" 
                    name="nama_berkas" 
                    placeholder="Masukkan nama berkas"
                    required>
        </div>

        <div class="mb-3">
            <label for="modal_nama_penerima_berkas" class="form-label">Nama Penerima Berkas <span class="text-danger">*</span></label>
            <select class="form-select select2-single @error('nama_penerima_berkas') is-invalid @enderror" 
                    id="modal_nama_penerima_berkas" 
                    name="nama_penerima_berkas" 
                    required>
                <option value="">- Pilih Nama Penerima Berkas -</option>
                @foreach($tujuanPenerimaBerkas as $tujuan)
                    <option value="{{ $tujuan->tujuan_penerima }}">
                        {{ $tujuan->tujuan_penerima }}
                    </option>
                @endforeach
            </select>
            @error('nama_penerima_berkas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="modal_tanda_tangan_pegawai" class="form-label">Tanda Tangan Pegawai <span class="text-danger">*</span></label>
            <small class="text-muted d-block mb-2">Tanda tangan petugas yang menerima berkas. <span id="signature_status_text" class="badge bg-secondary">Belum ada tanda tangan</span></small>
            <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:175px; background:#f8f9fa; position:relative; cursor:crosshair;">
                <canvas id="tanda-tangan-pad-modal" width="350" height="175" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>
                <input type="hidden" name="tanda_tangan_pegawai" id="modal_tanda_tangan_pegawai">
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
            </button>
        </div>
    </x-modal>

    {{-- Load SignaturePad Library --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    
    {{-- Load Signature Pad Handler (Reusable) --}}
    <script src="{{ asset('js/signature-pad-handler.js') }}"></script>

    {{-- Define modal functions in inline script --}}
    <script>
        // Helper function to load signature with retry mechanism
        function loadSignatureToCanvas(signatureData, retryCount = 0) {
            const maxRetries = 5;
            const canvas = document.getElementById('tanda-tangan-pad-modal');
            const canvasId = canvas ? canvas.id : null;
            const signaturePads = window.SignaturePadHandler ? window.SignaturePadHandler.getPads() : {};
            let signaturePad = canvasId ? signaturePads[canvasId] : null;
            
            // If signature pad doesn't exist, try to initialize it manually
            if (!signaturePad && canvas && window.SignaturePad && retryCount === 0) {
                try {
                    const rect = canvas.getBoundingClientRect();
                    const ratio = Math.max(window.devicePixelRatio || 1, 1);
                    canvas.width = rect.width * ratio;
                    canvas.height = rect.height * ratio;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(ratio, ratio);
                    
                    signaturePad = new SignaturePad(canvas, {
                        backgroundColor: 'rgba(255, 255, 255, 0)',
                        penColor: 'rgb(0, 0, 0)',
                        minWidth: 0.5,
                        maxWidth: 2.5,
                        throttle: 16,
                        minDistance: 5
                    });
                    
                    // Store in SignaturePadHandler if available
                    if (window.SignaturePadHandler) {
                        const pads = window.SignaturePadHandler.getPads();
                        pads[canvasId] = signaturePad;
                    }
                    
                    // Add event listener to update hidden input
                    signaturePad.addEventListener('endStroke', function() {
                        const input = document.getElementById('modal_tanda_tangan_pegawai');
                        if (input && !signaturePad.isEmpty()) {
                            input.value = signaturePad.toDataURL('image/png');
                        }
                    });
                } catch (error) {
                    // Silent error
                }
            }
            
            if (signaturePad && signatureData && signatureData.trim() !== '') {
                try {
                    signaturePad.fromDataURL(signatureData);
                    
                    // Mark canvas as having previous signature to prevent clearing
                    if (canvas) {
                        canvas.setAttribute('data-signature-value', signatureData);
                        canvas.setAttribute('data-has-signature', 'true');
                    }
                } catch (error) {
                    if (retryCount < maxRetries) {
                        setTimeout(function() {
                            loadSignatureToCanvas(signatureData, retryCount + 1);
                        }, 200);
                    }
                }
            } else if (retryCount < maxRetries) {
                setTimeout(function() {
                    loadSignatureToCanvas(signatureData, retryCount + 1);
                }, 200);
            }
        }
        
        // Define modal functions globally IMMEDIATELY
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("penerimaan-berkas-non-ult") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };

        window.showSignatureModal = function(id, namaBerkas, namaPenerimaBarkas, tandaTanganPegawai) {
            const updateUrl = '{{ url("penerimaan-berkas-non-ult") }}/' + id + '/update-sign-pegawai';
            $('#modalUpdateSignPegawai form').attr('action', updateUrl);
            $('#modal_nama_berkas').val(namaBerkas || '');
            
            // Store the previous signature data for loading into canvas
            window._previousSignatureData = tandaTanganPegawai || '';
            
            // Set badge status and hidden input immediately based on signature data
            if (window._previousSignatureData && window._previousSignatureData.trim() !== '') {
                $('#signature_status_text').text('Tanda tangan sudah ada').removeClass('bg-secondary').addClass('bg-success');
                $('#modal_tanda_tangan_pegawai').val(window._previousSignatureData);
            } else {
                $('#signature_status_text').text('Belum ada tanda tangan').removeClass('bg-success').addClass('bg-secondary');
                $('#modal_tanda_tangan_pegawai').val('');
            }
            
            // Wait for modal to be shown, then set values
            $('#modalUpdateSignPegawai').one('shown.bs.modal', function () {
                // Initialize or reinitialize Select2 if needed
                if (!$('#modal_nama_penerima_berkas').hasClass('select2-hidden-accessible')) {
                    $('#modal_nama_penerima_berkas').select2({
                        dropdownParent: $('#modalUpdateSignPegawai'),
                        width: '100%'
                    });
                }
                
                // Set select value
                if (namaPenerimaBarkas) {
                    $('#modal_nama_penerima_berkas').val(namaPenerimaBarkas).trigger('change');
                } else {
                    $('#modal_nama_penerima_berkas').val('').trigger('change');
                }
                
                // Load previous signature into canvas if exists
                if (window._previousSignatureData && window._previousSignatureData.trim() !== '') {
                    // Wait longer to ensure signature-pad-handler.js has finished initializing
                    setTimeout(function() {
                        loadSignatureToCanvas(window._previousSignatureData);
                    }, 300);
                }
            });
            
            $('#modalUpdateSignPegawai').modal('show');
        };
    </script>

    {{-- AJAX Script untuk Update Status --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // HANDLE FORM SUBMISSION FOR SIGNATURE MODAL
            // ============================================
            $('#modalUpdateSignPegawai').on('hidden.bs.modal', function() {
                // Clear form when modal is closed
                $(this).find('form')[0].reset();
                $('#modal_tanda_tangan_pegawai').val('');
                // Reset Select2 if initialized
                if ($('#modal_nama_penerima_berkas').hasClass('select2-hidden-accessible')) {
                    $('#modal_nama_penerima_berkas').val('').trigger('change');
                }
                // Reset signature status badge
                $('#signature_status_text').text('Belum ada tanda tangan').removeClass('bg-success').addClass('bg-secondary');
                // Clear previous signature data
                window._previousSignatureData = '';
            });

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
                            // Show success message using alert component
                            showAlert('success', data.message);
                            
                            // Reload DataTable untuk refresh data
                            $('#berkasNonULTTable').DataTable().ajax.reload(null, false);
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
            }
        });
    </script>
</x-app>
