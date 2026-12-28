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
                <img id="faqGambar" src="" alt="" class="img-fluid rounded mt-3 d-none">
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.btn-detail-faq', function () {
        const { pertanyaan, jawaban, gambar } = this.dataset;

        $('#modalDetailFaqLabel').text(pertanyaan);
        // Jawaban sudah di-escape di server oleh format_text()
        $('#faqJawaban').html(jawaban);
        $('#faqGambar').attr({ src: gambar, alt: pertanyaan }).toggleClass('d-none', !gambar);
        $('#modalDetailFaq').modal('show');
    });
</script>
@endPushOnce
