<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />

    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Informasi Role -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="jenis_role" class="form-label">Nama Role <span class="text-danger">*</span></label>
                        <input type="text" 
                            name="jenis_role" 
                            id="jenis_role" 
                            class="form-control @if($errors->has('jenis_role')) is-invalid @endif" 
                            placeholder="Contoh: Administrator, Staff, Manager" 
                            value="{{ old('jenis_role', $role->jenis_role) }}"
                            required>
                        @error('jenis_role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <x-select-multiple
                            name="permissions"
                            label="Pilih Hak Akses"
                            placeholder="Pilih hak akses..."
                            :options="$permissions->map(fn($p) => ['id' => $p->id, 'text' => $p->permission_name])->toArray()"
                            :selected="old('permissions', $role->permissions->pluck('id')->toArray())"
                            required
                            searchable
                            clearable
                            wrapperClass=""
                        />
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Detail Hak Akses CRUD -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm table-hover align-middle mb-0 tabel-hak-akses">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th style="min-width: 200px;">Hak Akses</th>
                                <th class="text-center" style="width: 100px;">
                                    <span class="d-none d-md-inline">Tambah</span>
                                    <span class="d-md-none">+</span>
                                </th>
                                <th class="text-center" style="width: 100px;">
                                    <span class="d-none d-md-inline">Lihat</span>
                                    <span class="d-md-none">👁</span>
                                </th>
                                <th class="text-center" style="width: 100px;">
                                    <span class="d-none d-md-inline">Ubah</span>
                                    <span class="d-md-none">✏</span>
                                </th>
                                <th class="text-center" style="width: 100px;">
                                    <span class="d-none d-md-inline">Hapus</span>
                                    <span class="d-md-none">🗑</span>
                                </th>
                                <th class="text-center" style="width: 120px;">
                                    <span class="d-none d-md-inline">Status Berkas</span>
                                    <span class="d-md-none">📄</span>
                                </th>
                                <th class="text-center" style="width: 120px;">
                                    <span class="d-none d-md-inline">Tanda Tangan</span>
                                    <span class="d-md-none">✍</span>
                                </th>
                                <th class="text-center" style="width: 120px;">
                                    <span class="d-none d-md-inline">Tampilan Dashboard</span>
                                    <span class="d-md-none" title="Tampilan Dashboard">📊</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="crudAccessBody">
                            @foreach ($permissions as $permission)
                            @php
                                // Get permission access specific to this role
                                $access = \App\Models\PermissionAccess::where('roleid', $role->id)
                                    ->where('permissionsid', $permission->id)
                                    ->first();
                            @endphp
                            <tr class="permission-row" 
                                data-permission-id="{{ $permission->id }}"
                                data-permission-name="{{ strtolower($permission->permission_name) }}"
                                style="display: none;">
                                <td>{{ $permission->permission_name }}</td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input" 
                                        name="permission_accesses[{{ $permission->id }}][can_create]" 
                                        value="1"
                                        {{ old('permission_accesses.'.$permission->id.'.can_create', $access?->can_create ?? false) ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input"
                                        name="permission_accesses[{{ $permission->id }}][can_show]" 
                                        value="1"
                                        {{ old('permission_accesses.'.$permission->id.'.can_show', $access?->can_show ?? false) ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input"
                                        name="permission_accesses[{{ $permission->id }}][can_update]" 
                                        value="1"
                                        {{ old('permission_accesses.'.$permission->id.'.can_update', $access?->can_update ?? false) ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input"
                                        name="permission_accesses[{{ $permission->id }}][can_delete]" 
                                        value="1"
                                        {{ old('permission_accesses.'.$permission->id.'.can_delete', $access?->can_delete ?? false) ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    @if(strtolower($permission->group_name) === 'manage-penerimaan-berkas-ult' || strtolower($permission->group_name) === 'manage-penerimaan-berkas-non-ult')
                                        <input type="checkbox" 
                                            class="form-check-input"
                                            name="permission_accesses[{{ $permission->id }}][can_update_status_penerimaan_berkas]" 
                                            value="1"
                                            {{ old('permission_accesses.'.$permission->id.'.can_update_status_penerimaan_berkas', $access?->can_update_status_penerimaan_berkas ?? false) ? 'checked' : '' }}>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(strtolower($permission->group_name) === 'manage-penerimaan-berkas-ult' || strtolower($permission->group_name) === 'manage-penerimaan-berkas-non-ult')
                                        <input type="checkbox" 
                                            class="form-check-input"
                                            name="permission_accesses[{{ $permission->id }}][can_sign_pegawai]" 
                                            value="1"
                                            {{ old('permission_accesses.'.$permission->id.'.can_sign_pegawai', $access?->can_sign_pegawai ?? false) ? 'checked' : '' }}>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($permission->punyaDashboard())
                                        <input type="checkbox" 
                                            class="form-check-input"
                                            name="permission_accesses[{{ $permission->id }}][can_view_dashboard]" 
                                            value="1"
                                            aria-label="Tampilkan grafik {{ $permission->permission_name }} di dashboard"
                                            @checked(old('permission_accesses.'.$permission->id.'.can_view_dashboard', $access?->can_view_dashboard ?? false))>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div id="noPermissionMessage" class="text-center text-muted py-4">
                    <p class="mb-0">Pilih hak akses terlebih dahulu untuk mengatur detail CRUD</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="m-4">
                <x-button-control-form backUrl="{{ route('roles.index') }}" />
            </div>
        </div>
    </form>

    <style>
        /* Semua kolom hak akses muat tanpa digeser di layar laptop */
        .table-responsive .table.tabel-hak-akses > :not(caption) > tr > * { padding-inline: .5rem !important; letter-spacing: normal; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const crudAccessBody = document.getElementById('crudAccessBody');
            const noPermissionMessage = document.getElementById('noPermissionMessage');
            
            // Function to get selected permission IDs
            function getSelectedPermissions() {
                const hiddenInputs = document.querySelectorAll('input[name="permissions[]"]');
                return Array.from(hiddenInputs).map(input => input.value);
            }
            
            // Function to update visible rows based on selected permissions
            function updateCrudAccessTable() {
                const selectedIds = getSelectedPermissions();
                const rows = crudAccessBody.querySelectorAll('.permission-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const permissionId = row.dataset.permissionId;
                    const isSelected = selectedIds.includes(permissionId);
                    
                    if (isSelected) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Show/hide message
                if (visibleCount === 0) {
                    noPermissionMessage.style.display = 'block';
                } else {
                    noPermissionMessage.style.display = 'none';
                }
            }
            
            // Find the hidden inputs container for permissions
            const selectMultipleContainer = document.querySelector('[data-name="permissions"]');
            if (selectMultipleContainer) {
                const componentId = selectMultipleContainer.id;
                const hiddenContainer = document.getElementById(componentId + '_hidden');
                
                if (hiddenContainer) {
                    const observer = new MutationObserver(updateCrudAccessTable);
                    observer.observe(hiddenContainer, {
                        childList: true,
                        subtree: true
                    });
                }
            }
            
            // Initial update
            setTimeout(updateCrudAccessTable, 300);
        });
    </script>
</x-app>
