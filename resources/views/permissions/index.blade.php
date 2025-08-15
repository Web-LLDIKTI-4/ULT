<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Akses Route Tersedia</x-slot:title>

    <div class="card p-3 rounded">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('permissions.index') }}" method="GET" class="d-flex flex-column flex-md-row gap-2">
                <select name="limit" class="form-select col autosize-select" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('permissions.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search permission...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 50px;">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Akses</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permissions as $permission)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($permissions->currentPage() - 1) * $permissions->perPage() }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $permission->permission_name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data izin akses tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $permissions->onEachSide(1)->links() }}
        </div>
    </div>
</x-app>