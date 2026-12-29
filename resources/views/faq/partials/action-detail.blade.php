<button
    type="button"
    class="btn btn-sm btn-info btn-detail-faq"
    data-pertanyaan="{{ $faq->pertanyaan }}"
    data-jawaban="{{ format_text($faq->jawaban) }}"
    data-file="{{ $faq->fileUrl() }}"
    data-nama-file="{{ $faq->nama_file }}"
    data-jenis="{{ $faq->jenisPratinjau() }}"
    title="Lihat Detail"
>
    <i class="ti ti-eye"></i>
</button>
