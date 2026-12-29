{{-- Modal detail FAQ, dibuka oleh tombol .btn-detail-faq.
     Ditaruh di akhir body: di dalam elemen yang punya transform, modal ikut bergeser dan berkedip. --}}
@pushOnce('scripts')
<div class="modal fade" id="modalDetailFaq" tabindex="-1" aria-labelledby="modalDetailFaqLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 text-break" id="modalDetailFaqLabel"></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="faqJawaban" class="text-break"></div>
                <div id="faqPratinjau" class="mt-3"></div>
                <a id="faqFile" href="#" target="_blank" class="d-none mt-3 text-break"><i class="ti ti-file-text me-1" aria-hidden="true"></i><span></span></a>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.btn-detail-faq', function () {
        const { pertanyaan, jawaban, file, namaFile, jenis } = this.dataset;
        const pratinjau = $('#faqPratinjau').empty();

        $('#modalDetailFaqLabel').text(pertanyaan);
        // Jawaban sudah di-escape di server oleh format_text()
        $('#faqJawaban').html(jawaban);
        $('#faqFile').attr('href', file || '#').toggleClass('d-none', !file).toggleClass('d-inline-block', !!file).find('span').text(namaFile);

        // Dokumen baru dimuat saat modal dibuka
        if (jenis === 'pdf') {
            $('<iframe>', { src: file, title: namaFile, class: 'w-100 border rounded' }).css('height', '65vh').appendTo(pratinjau);
        } else if (jenis === 'gambar') {
            $('<img>', { src: file, alt: pertanyaan, class: 'img-fluid rounded' }).appendTo(pratinjau);
        }

        $('#modalDetailFaq').modal('show');
    });

    $(document).on('hidden.bs.modal', '#modalDetailFaq', () => $('#faqPratinjau').empty());
</script>
@endPushOnce
