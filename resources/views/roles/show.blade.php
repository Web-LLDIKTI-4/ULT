<x-app>
    <x-slot:title>Detail Role</x-slot:title>

    <x-alert />

    <div class="card p-3 rounded">
        {{-- Role Information --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="text-muted small mb-1">Nama Role</label>
                    <h4 class="mb-0">{{ $role->jenis_role }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="text-muted small mb-1">Dibuat Pada</label>
                    <p class="mb-0">
                        <i class="ti ti-calendar me-1"></i>
                        {{ $role->created_at->format('d M Y H:i') }}
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="text-muted small mb-1">Terakhir Diubah</label>
                    <p class="mb-0">
                        <i class="ti ti-clock me-1"></i>
                        {{ $role->updated_at->format('d M Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

        <hr>

        {{-- Permissions Section --}}
        <div class="mb-4">
            <h5 class="mb-3">
                <i class="ti ti-key me-2"></i>
                Hak Akses ({{ $role->permissions->count() }})
            </h5>

            @if($role->permissions->isEmpty())
                <div class="alert alert-info">
                    <i class="ti ti-info-circle me-2"></i>
                    Role ini belum memiliki hak akses.
                </div>
            @else
                <div class="row g-3">
                    @foreach($role->permissions as $permission)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="badge bg-primary rounded-circle p-2 me-2">
                                            <i class="ti ti-lock"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $permission->permission_name }}</h6>
                                            <small class="text-muted">{{ $permission->group_name }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <hr>

        {{-- CRUD Access Section --}}
        <div class="mb-4">
            <h5 class="mb-3">
                <i class="ti ti-settings me-2"></i>
                Akses CRUD per Hak Akses
            </h5>

            @if($role->permissions->isEmpty())
                <div class="alert alert-info">
                    <i class="ti ti-info-circle me-2"></i>
                    Tidak ada akses CRUD karena belum ada hak akses.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 40%">Hak Akses</th>
                                <th class="text-center" style="width: 13.75%">
                                    <i class="ti ti-plus me-1"></i>Menambahkan
                                </th>
                                <th class="text-center" style="width: 13.75%">
                                    <i class="ti ti-eye me-1"></i>Menampilkan / Detail
                                </th>
                                <th class="text-center" style="width: 13.75%">
                                    <i class="ti ti-pencil me-1"></i>Mengubah
                                </th>
                                <th class="text-center" style="width: 13.75%">
                                    <i class="ti ti-trash me-1"></i>Menghapus
                                </th>
                                <th class="text-center" style="width: 13.75%">
                                    <i class="ti ti-trash me-1"></i>Mengubah Status Berkas ULT
                                </th>
                                <th class="text-center" style="width: 13.75%">
                                    <i class="ti ti-chart-bar me-1"></i>Tampilan Dashboard
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($role->permissions as $index => $permission)
                                @php
                                    $access = $permissionAccesses->get($permission->id);
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $permission->permission_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $permission->group_name }}</small>
                                    </td>
                                    <td class="text-center">
                                        @if($access && $access->can_create)
                                            <span class="badge bg-success">
                                                <i class="ti ti-check"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="ti ti-x"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($access && $access->can_show)
                                            <span class="badge bg-success">
                                                <i class="ti ti-check"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="ti ti-x"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($access && $access->can_update)
                                            <span class="badge bg-success">
                                                <i class="ti ti-check"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="ti ti-x"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($access && $access->can_delete)
                                            <span class="badge bg-success">
                                                <i class="ti ti-check"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="ti ti-x"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($access && ($access->can_update_status_penerimaan_berkas ?? false))
                                            <span class="badge bg-success">
                                                <i class="ti ti-check"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="ti ti-x"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (! $permission->punyaDashboard())
                                            <span class="text-muted">-</span>
                                        @elseif ($access?->can_view_dashboard)
                                            <span class="badge bg-success">
                                                <i class="ti ti-check"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="ti ti-x"></i> No
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        
        {{-- Action Buttons --}}
        <x-button-control-show
            :item="$role"
            accessName="manage-roles"
            :prefixRoute="'roles'"
        />
    </div>
</x-app>