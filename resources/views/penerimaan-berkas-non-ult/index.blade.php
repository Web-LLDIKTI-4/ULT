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

    {{-- Load SignaturePad Library --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    
    {{-- Load Signature Pad Handler (Reusable) --}}
    <script src="{{ asset('js/signature-pad-handler.js') }}"></script>

    {{-- Define modal functions in inline script --}}
    <script>
        // Define modal functions globally IMMEDIATELY
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("penerimaan-berkas-non-ult") }}/' + id;
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };
    </script>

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
