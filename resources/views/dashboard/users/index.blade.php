<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Pengguna</x-slot:title>

    <div class="card p-3">
        <div class="d-flex flex-col flex-md-row justify-content-between mb-5">
            <x-button
                type="button"
                class="btn-primary"
                onclick="window.location.href='#'">
                Tambah Pengguna
            </x-button>
            <div class="d-flex gap-2">
                <x-button
                    type="button"
                    class="btn-success"
                    onclick="window.location.href='#'">
                    <i class="ti ti-file-import"></i> Import Excel
                </x-button>
                <x-button
                    type="button"
                    class="btn-danger"
                    onclick="window.location.href='#'">
                    <i class="ti ti-file-export"></i> Export Excel
                </x-button>
            </div>
        </div>
        <div class="d-flex flex-col flex-md-row justify-content-between mb-3">
            <form action="{{ route('dashboard.users.index') }}" method="GET" class="ms-2">
                <select name="limit" class="form-select" onchange="this.form.submit()" style="min-width:90px;">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('dashboard.users.index') }}" method="GET" class="d-flex align-items-end gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search users...">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
        <table class="min-w-full table table-bordered divide-y divide-gray-200">
            <thead>
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Foto Profile
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Name
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Email
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Role
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <img src="{{ safe_image_url($user->foto, 'foto_profiles', 'images/avatar.png') }}" alt="{{ $user->name }}" class="rounded-circle" style="width: 40px; height: 40px;">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $user->roles->jenis_role ?? '-' }}
                        </td>
                        <td class="d-flex flex-col flex-md gap-3 px-6 py-4 whitespace-nowrap">
                            <x-button
                                type="button"
                                class="btn-primary"
                                onclick="window.location.href='#'">
                                Edit
                            </x-button>
                            <x-button
                                type="button"
                                class="btn-danger"
                                onclick="if(confirm('Are you sure you want to delete this user?')) { window.location.href='#'; }">
                                Delete
                            </x-button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Data pengguna tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
</x-app>
