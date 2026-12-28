<div class="d-flex justify-content-center gap-2">
    @can('transfer', $item)
        @if ($punyaData)
            <button
                type="button"
                class="btn btn-sm btn-warning btn-transfer-data"
                data-id="{{ $item->id }}"
                data-nama="{{ $item->name }}"
                data-url="{{ route('users.transferSummary', $item->id) }}"
                title="Transfer Data"
            >
                <i class="ti ti-transfer"></i>
            </button>
        @else
            {{-- Tombol disabled tidak memicu tooltip, jadi peringatannya dipasang di pembungkus --}}
            <span
                class="d-inline-block transfer-kosong"
                tabindex="0"
                data-bs-title="{{ $item->name }} tidak memiliki data untuk ditransfer."
            >
                <button type="button" class="btn btn-sm btn-secondary pe-none" aria-label="Transfer Data tidak tersedia, pengguna tidak memiliki data" disabled>
                    <i class="ti ti-transfer"></i>
                </button>
            </span>
        @endif
    @endcan
    <x-button-control-data
        :item="$item"
        prefixRoute="users"
        accessName="manage-users"
        :useDataAttribute="true"
    />
</div>
