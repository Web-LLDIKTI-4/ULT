{{-- Tombol FAQ di topbar, otomatis tampil untuk role dengan hak akses Manajemen FAQ --}}
@can('viewAny', App\Models\Faq::class)
    <li class="nav-item dropdown hidden-caret me-3" id="faqTopbar" data-url="{{ route('dashboard.faq') }}">
        <button type="button" class="faq-tombol" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="FAQ" aria-label="FAQ">
            <i class="ti ti-help-circle" aria-hidden="true"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end faq-panel">
            <h2 class="faq-judul">FAQ</h2>
            <input type="search" class="form-control faq-cari" placeholder="Cari pertanyaan atau jawaban" aria-label="Cari pertanyaan atau jawaban">
            <ul class="faq-gulir"><li class="faq-pesan">Memuat…</li></ul>
            <p class="faq-pesan faq-kosong" role="status" hidden>Tidak ada pertanyaan yang cocok. Coba kata lain.</p>
        </div>
    </li>

    @include('faq.partials.modal-detail')

    @push('scripts')
        <script>
            (function () {
                const topbar = document.getElementById('faqTopbar');
                const tombol = topbar.querySelector('.faq-tombol');
                const cari = topbar.querySelector('.faq-cari');
                const gulir = topbar.querySelector('.faq-gulir');
                const kosong = topbar.querySelector('.faq-kosong');
                const teks = (html) => new DOMParser().parseFromString(html, 'text/html').body.textContent;
                let daftar = [];
                let dimuat = false;

                function saring() {
                    const kata = cari.value.trim().toLowerCase();
                    daftar.forEach(({ item, isi }) => item.hidden = !isi.includes(kata));
                    kosong.hidden = !daftar.length || daftar.some(({ item }) => !item.hidden);
                }

                // Dimuat sekali saat pertama dibuka, dicoba lagi jika gagal
                async function muat() {
                    if (dimuat) return;
                    dimuat = true;
                    try {
                        const respons = await fetch(topbar.dataset.url, { headers: { Accept: 'application/json' } });
                        if (!respons.ok) throw new Error(respons.status);
                        gulir.innerHTML = await respons.text();
                        daftar = [...gulir.querySelectorAll('.faq-item')].map((item) => {
                            const { pertanyaan, jawaban } = item.querySelector('.btn-detail-faq').dataset;
                            return { item, isi: `${pertanyaan} ${teks(jawaban)}`.toLowerCase() };
                        });
                        saring();
                    } catch {
                        dimuat = false;
                        gulir.innerHTML = '<li class="faq-pesan">FAQ gagal dimuat. Tutup lalu buka lagi, atau muat ulang halaman.</li>';
                    }
                }

                tombol.addEventListener('show.bs.dropdown', muat);
                cari.addEventListener('input', saring);
                gulir.addEventListener('click', (e) => {
                    if (e.target.closest('.btn-detail-faq')) bootstrap.Dropdown.getOrCreateInstance(tombol).hide();
                });
            })();
        </script>
    @endpush
@endcan
