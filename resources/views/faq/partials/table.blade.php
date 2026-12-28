{{-- Tabel FAQ + modal detail di halaman kelola FAQ --}}
<x-datatable
    id="faqTable"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
        ['data' => 'pertanyaan', 'name' => 'pertanyaan', 'title' => 'Pertanyaan'],
        ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'width' => '10%'],
    ]"
    :ajax="$ajax"
    :server-side="true"
    :custom-search="true"
    :custom-length="true"
    :length-options="[5, 10, 25, 50, 100]"
    :paging="true"
    themeColor="{{ $setting->theme_color }}"
    :ordering="true"
    :responsive="true"
/>

@include('faq.partials.modal-detail')
