<x-app app_name="{{ $setting->app_name }}" logo_instansi="{{ $setting->logo_large }}" logo_icon="{{ $setting->logo_small }}" theme_color="{{ $setting->theme_color }}">
    <x-slot:title>Dashboard</x-slot:title>

    {{-- Main Content --}}
    <div class="card p-3">
        Welcome to the Dashboard!
    </div>
</x-app>