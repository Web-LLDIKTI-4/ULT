<x-app>
    <x-slot:title>Tambah Data</x-slot:title>

    <x-alert />

    {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}
    
    <div class="card p-3">
        <form action="{{ route('roles.store') }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="jenis_role" class="form-label">Nama Role<span class="text-danger">*</span></label>
                    <input type="text" name="jenis_role" id="jenis_role" class="form-control @if($errors->has('jenis_role')) is-invalid @endif" placeholder="Masukkan Nama Role" value="{{ old('jenis_role') }}">
                    @error('jenis_role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <x-select-multiple
                    name="permissions"
                    label="Pilih Hak Akses"
                    placeholder="Pilih hak akses..."
                    :options="$permissions->map(fn($p) => ['id' => $p->id, 'text' => $p->permission_name])->toArray()"
                    :selected="old('permissions', [])"
                    required
                    searchable
                    clearable
                    wrapperClass="col"
                />
            </div>
            
            <div>
                <label for="permission_accesses" class="form-label">Hak Akses (Opsional)</label>
                <p class="text-muted small mb-2">Hanya menampilkan hak akses yang dipilih di atas</p>
                
                <div class="table-responsive border rounded-3">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 30%">HAK AKSES</th>
                                <th class="text-center" style="width: 14%">Menambahkan</th>
                                <th class="text-center" style="width: 14%">Tampilkan / Detail</th>
                                <th class="text-center" style="width: 14%">Memperbarui</th>
                                <th class="text-center" style="width: 14%">Menghapus</th>
                                <th class="text-center" style="width: 14%">Update Status Berkas</th>
                                <th class="text-center" style="width: 14%">Tanda Tangan Pegawai</th>
                            </tr>
                        </thead>
                        <tbody id="crudAccessBody">
                            @foreach ($permissions as $permission)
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
                                        {{ old("permission_accesses.{$permission->id}.can_create") ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input" 
                                        name="permission_accesses[{{ $permission->id }}][can_show]" 
                                        value="1"
                                        {{ old("permission_accesses.{$permission->id}.can_show") ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input" 
                                        name="permission_accesses[{{ $permission->id }}][can_update]" 
                                        value="1"
                                        {{ old("permission_accesses.{$permission->id}.can_update") ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" 
                                        class="form-check-input" 
                                        name="permission_accesses[{{ $permission->id }}][can_delete]" 
                                        value="1"
                                        {{ old("permission_accesses.{$permission->id}.can_delete") ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    @if(strtolower($permission->group_name) === 'manage-penerimaan-berkas-ult' || strtolower($permission->group_name) === 'manage-penerimaan-berkas-non-ult')
                                        <input type="checkbox" 
                                            class="form-check-input" 
                                            name="permission_accesses[{{ $permission->id }}][can_update_status_penerimaan_berkas]" 
                                            value="1"
                                            {{ old("permission_accesses.{$permission->id}.can_update_status_penerimaan_berkas") ? 'checked' : '' }}>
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
                                            {{ old("permission_accesses.{$permission->id}.can_sign_pegawai") ? 'checked' : '' }}>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div id="noPermissionMessage" class="text-center text-muted py-3">
                        <i class="ti ti-info-circle"></i> Tidak ada hak aksese yang dipilih
                    </div>
                </div>
            </div>
            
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
            
            <div class="d-flex justify-content-end mt-3 gap-3">
                <x-button
                    type="submit"
                    id="submitRoleButton"
                    class="btn-primary"
                    component_type="loading"
                >
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('roles.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>
