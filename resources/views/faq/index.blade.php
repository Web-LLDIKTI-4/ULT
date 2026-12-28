<x-app>
    <x-slot:title>FAQ</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data
            :create_route="'faq.create'"
            table_id="faqTable"
            accessName="manage-faq"
        />

        @include('faq.partials.table', ['ajax' => route('faq.getData')])
    </div>

    <x-modal
        id="modalDataDelete"
        action=""
        :isDelete="true"
        method="DELETE"
    />

    <script>
        function showDeleteModal(id) {
            const modal = $('#modalDataDelete');
            modal.find('form').attr('action', '{{ url('faq') }}/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
