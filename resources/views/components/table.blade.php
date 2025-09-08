@props(
    [
        'data' => []
    ]
)

<div class="table-responsive border rounded-3 overflow-hidden">
    <table class="table table-sm mb-0">
        {{ $slot }}
    </table>
</div>
<x-paginate-button :data="$data" />
