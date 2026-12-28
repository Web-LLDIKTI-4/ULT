@php
    $notifikasi = auth()->user()->notifications();
    $belumDibaca = (clone $notifikasi)->where('is_read', false)->count();
@endphp
<div class="dropdown" id="notification-bell" data-user-id="{{ auth()->id() }}" data-last-id="{{ $notifikasi->max('id') ?? 0 }}">
    <div class="position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
        <i class="ti ti-bell" style="font-size: 20pt;"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm" id="notifCount" style="{{ $belumDibaca ? 'display: flex;' : 'display: none;' }} min-width: 10px; min-height: 10px; font-size: .8rem; align-items: center; justify-content: center;">
            <span id="notifCountValue">{{ $belumDibaca }}</span>
        </span>
    </div>
    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" aria-labelledby="notificationDropdown" style="width: 400px; overflow: auto; border-radius: 12px;">
        <div class="notification-container bg-white rounded-3">
            <div class="notification-header d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light rounded-top-3">
                <button  class="btn btn-sm btn-danger text-white" id="delete-all-read">
                    <i class="ti ti-trash"></i> Hapus yang telah dibaca
                </button>
                <button  class="btn btn-sm btn-primary text-white" id="mark-all-read">
                    <i class="ti ti-checks"></i> Tandai semua sebagai dibaca
                </button>
            </div>
            <div class="d-flex flex-column gap-2 px-2 py-2" id="notification-list" style="max-height: 300px; overflow-y: auto;">
                <!-- Notifications akan dimuat di sini -->
            </div>
        </div>
    </div>
</div>

<style>
.notification-item {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 12px 14px 10px 14px;
    margin-bottom: 6px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    transition: background 0.2s, box-shadow 0.2s;
    border-left: 4px solid #0d6efd00;
    cursor: pointer;
}
.notification-item.unread {
    background: #e9f3ff;
    /* border-left: 4px solid #0d6efd; */
}
.notification-item:hover {
    background: #e2e6ea;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
.notification-title {
    font-weight: 600;
    color: #212529;
    font-size: 1rem;
}
.notification-message {
    color: #495057;
    font-size: 0.97rem;
    margin-top: 2px;
}
.notification-time {
    color: #6c757d;
    font-size: 0.85rem;
    text-align: right;
    margin-top: 4px;
}
</style>

@push('scripts')
    <script src="{{ asset('js/notification.js') }}?v={{ filemtime(public_path('js/notification.js')) }}"></script>
@endpush
