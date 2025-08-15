<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Jabatan Pengguna</x-slot:title>
    <x-slot:breadcrumb>Ubah Jabatan</x-slot:breadcrumb>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="jenis_role" class="form-label">Jenis Role</label>
                <input type="text" name="jenis_role" id="jenis_role" class="form-control @if($errors->has('jenis_role')) is-invalid @endif" placeholder="Masukkan Nama Role" value="{{ old('jenis_role', $role->jenis_role) }}">
                @error('jenis_role')
                    <div class="invalid-feedback">{{ $message }} </div>
                @enderror
            </div>
            <div class="">
                <label for="permissions" class="form-label">Pilih Hak Akses</label>
                <div class="row">
                    @foreach ($permissions as $index => $permission)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission_{{ $permission->id }}" @if($role->permissions->contains($permission->id)) checked @endif>
                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                    {{ $permission->permission_name }}
                                </label>
                            </div>
                        </div>
                        @if(($index + 1) % 5 == 0)
                            </div><div class="row">
                        @endif
                    @endforeach
                </div>
                @error('permissions')
                    <div class="invalid-feedback">{{ $message }} </div>
                @enderror
            </div>
            <div class="d-flex justify-content-end mt-3 gap-3">
                <x-button
                    type="submit"
                    id="submitRoleButton"
                    class="btn-custom"
                    theme_color="{{ $setting->theme_color }}"
                    component_type="loading"
                >
                    Simpan
                </x-button>
                <x-button type="button" class="btn-custom btn-danger" onclick="window.location.href='{{ route('roles.index') }}'">Batal</x-button>
            </div>
        </form>
    </div>
</x-app>