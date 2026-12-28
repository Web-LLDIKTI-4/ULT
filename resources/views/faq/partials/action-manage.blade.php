<div class="d-flex gap-2">
    @include('faq.partials.action-detail')
    <x-button-control-data
        :item="$faq"
        prefixRoute="faq"
        accessName="manage-faq"
        :useDataAttribute="true"
    />
</div>
