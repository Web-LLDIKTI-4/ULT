<x-app>
    <x-slot:title>Manajemen Jabatan Pengguna</x-slot:title>
    <x-slot:breadcrumb>Tambah Data</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('roles.store') }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            <div>
                <label for="jenis_role" class="form-label">Nama Role<span class="text-danger">*</span></label>
                <input type="text" name="jenis_role" id="jenis_role" class="form-control @if($errors->has('jenis_role')) is-invalid @endif" placeholder="Masukkan Nama Role" value="{{ old('jenis_role') }}">
                @error('jenis_role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="permissions" class="form-label">Pilih Hak Akses<span class="text-danger">*</span></label>
                @if ($errors->has('permissions'))
                    <div class="invalid-feedback d-block">{{ $errors->first('permissions') }}</div>
                @endif

                <div class="row">
                    @foreach ($permissions as $index => $permission)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission_{{ $permission->id }}">
                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                    {{ $permission->permission_name }}
                                </label>
                            </div>
                        </div>
                        @if(($index + 1) % 3 == 0)
                            </div><div class="row">
                        @endif
                    @endforeach
                </div>
            </div>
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