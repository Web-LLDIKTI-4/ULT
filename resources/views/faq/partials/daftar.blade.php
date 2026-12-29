{{-- Isi dropdown FAQ di topbar, dimuat saat dibuka --}}
@forelse ($faq as $item)
    <li class="faq-item">
        <span>{{ $item->pertanyaan }}</span>
        <button
            type="button"
            class="btn btn-sm btn-outline-primary btn-detail-faq"
            data-pertanyaan="{{ $item->pertanyaan }}"
            data-jawaban="{{ format_text($item->jawaban) }}"
            data-file="{{ $item->fileUrl() }}"
            data-nama-file="{{ $item->nama_file }}"
            data-jenis="{{ $item->jenisPratinjau() }}"
            aria-label="Lihat detail: {{ $item->pertanyaan }}"
        >Lihat detail</button>
    </li>
@empty
    <li class="faq-pesan">
        Belum ada pertanyaan.
        @can('create', App\Models\Faq::class)
            <a href="{{ route('faq.create') }}">Tambah FAQ</a>
        @endcan
    </li>
@endforelse
