<x-app>
    <x-slot:title>Edit Data</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <form action="{{ route('buku-register-pelayanan-informasi-publik.update', $data->id) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')
            <div class="col">
                <label for="nomor_register" class="form-label">Nomor Register <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    name="nomor_register" 
                    id="nomor_register" 
                    class="form-control @error('nomor_register') is-invalid @enderror" 
                    value="{{ old('nomor_register', $data->nomor_register) }}"  
                />
                @error('nomor_register')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="nama_pemohon" class="form-label">Nama Pemohon <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="nama_pemohon" 
                        id="nama_pemohon" 
                        class="form-control @error('nama_pemohon') is-invalid @enderror" 
                        value="{{ old('nama_pemohon', $data->nama_pemohon) }}" 
 
                    />
                    @error('nama_pemohon')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="kontak_pemohon" class="form-label">Kontak Pemohon <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="kontak_pemohon" 
                        id="kontak_pemohon" 
                        class="form-control @error('kontak_pemohon') is-invalid @enderror" 
                        value="{{ old('kontak_pemohon', $data->kontak_pemohon) }}" 
 
                    />
                    @error('kontak_pemohon')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div class="">
                <label for="kategoriinformasiid" class="form-label">Kategori Informasi <span class="text-danger">*</span></label>
                <select class="form-select select2-single @error('kategoriinformasiid') is-invalid @enderror" id="kategoriinformasiid" name="kategoriinformasiid">
                    <option value="">- Pilih Kategori Informasi -</option>
                    @foreach ($kategoriInformasi as $item)
                        <option value="{{ $item->id }}" {{ old('kategoriinformasiid', $data->kategoriinformasiid) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori_informasi }}
                        </option>
                    @endforeach
                </select>
                @error('kategoriinformasiid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="asal_pemohon" class="form-label">Asal Pemohon <span class="text-danger">*</span></label>
                <textarea 
                    name="asal_pemohon" 
                    id="asal_pemohon" 
                    class="form-control @error('asal_pemohon') is-invalid @enderror" 
                    rows="3"
                >{{ old('asal_pemohon', $data->asal_pemohon) }}</textarea>
                @error('asal_pemohon')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="informasi_yang_diminta" class="form-label">Informasi yang Diminta <span class="text-danger">*</span></label>
                <textarea 
                    name="informasi_yang_diminta" 
                    id="informasi_yang_diminta" 
                    class="form-control @error('informasi_yang_diminta') is-invalid @enderror" 
                    rows="3"
                >{{ old('informasi_yang_diminta', $data->informasi_yang_diminta) }}</textarea>
                @error('informasi_yang_diminta')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="tujuan_permintaan_informasi" class="form-label">Tujuan Permintaan Informasi <span class="text-danger">*</span></label>
                <textarea 
                    name="tujuan_permintaan_informasi" 
                    id="tujuan_permintaan_informasi" 
                    class="form-control @error('tujuan_permintaan_informasi') is-invalid @enderror" 
                    rows="3"
                >{{ old('tujuan_permintaan_informasi', $data->tujuan_permintaan_informasi) }}</textarea>
                @error('tujuan_permintaan_informasi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="waktu_permintaan_informasi" class="form-label">Waktu Permintaan Informasi <span class="text-danger">*</span></label>
                    <input 
                        type="date" 
                        name="waktu_permintaan_informasi" 
                        id="waktu_permintaan_informasi" 
                        class="form-control @error('waktu_permintaan_informasi') is-invalid @enderror" 
                        value="{{ old('waktu_permintaan_informasi', $data->waktu_permintaan_informasi) }}" 
 
                    />
                    @error('waktu_permintaan_informasi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="waktu_dan_tanggapan_permohonan" class="form-label">Waktu dan Tanggapan Permohonan <span class="text-danger">*</span></label>
                    <input 
                        type="date" 
                        name="waktu_dan_tanggapan_permohonan" 
                        id="waktu_dan_tanggapan_permohonan" 
                        class="form-control @error('waktu_dan_tanggapan_permohonan') is-invalid @enderror" 
                        value="{{ old('waktu_dan_tanggapan_permohonan', $data->waktu_dan_tanggapan_permohonan) }}" 
 
                    />
                    @error('waktu_dan_tanggapan_permohonan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div>
                <label for="waktu_penyelesaian_permintaan_informasi" class="form-label">
                    Waktu Penyelesaian Permintaan Informasi (Hari Kerja)
                    <small class="text-muted">(Auto-calculated)</small>
                </label>
                <div class="input-group">
                    <input 
                        type="number" 
                        name="waktu_penyelesaian_permintaan_informasi" 
                        id="waktu_penyelesaian_permintaan_informasi" 
                        class="form-control @error('waktu_penyelesaian_permintaan_informasi') is-invalid @enderror" 
                        value="{{ old('waktu_penyelesaian_permintaan_informasi', $data->waktu_penyelesaian_permintaan_informasi) }}" 
                        readonly
                        style="background-color: #e9ecef;"
                    />
                    <span class="input-group-text">hari</span>
                </div>
                @error('waktu_penyelesaian_permintaan_informasi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="waktu_penerimaan_keberatan" class="form-label">Waktu Penerimaan Keberatan</label>
                <input 
                    type="date" 
                    name="waktu_penerimaan_keberatan" 
                    id="waktu_penerimaan_keberatan" 
                    class="form-control @error('waktu_penerimaan_keberatan') is-invalid @enderror" 
                    value="{{ old('waktu_penerimaan_keberatan', $data->waktu_penerimaan_keberatan) }}" 

                />
                @error('waktu_penerimaan_keberatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="alasan_pengajuan_keberatan" class="form-label">Alasan Pengajuan Keberatan</label>
                <textarea 
                    name="alasan_pengajuan_keberatan" 
                    id="alasan_pengajuan_keberatan" 
                    class="form-control @error('alasan_pengajuan_keberatan') is-invalid @enderror" 
                    rows="3"
                >{{ old('alasan_pengajuan_keberatan', $data->alasan_pengajuan_keberatan) }}</textarea>
                @error('alasan_pengajuan_keberatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="waktu_pemberian_dan_tanggapan_dan_keberatan" class="form-label">Waktu Pemberian dan Tanggapan dan Keberatan</label>
                <input 
                    type="date" 
                    name="waktu_pemberian_dan_tanggapan_dan_keberatan" 
                    id="waktu_pemberian_dan_tanggapan_dan_keberatan" 
                    class="form-control @error('waktu_pemberian_dan_tanggapan_dan_keberatan') is-invalid @enderror" 
                    value="{{ old('waktu_pemberian_dan_tanggapan_dan_keberatan', $data->waktu_pemberian_dan_tanggapan_dan_keberatan) }}" 

                />
                @error('waktu_pemberian_dan_tanggapan_dan_keberatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div>
                <label for="waktu_penyelesaian_keberatan" class="form-label">
                    Waktu Penyelesaian Keberatan (Hari Kerja)
                    <small class="text-muted">(Auto-calculated)</small>
                </label>
                <div class="input-group">
                    <input 
                        type="number" 
                        name="waktu_penyelesaian_keberatan" 
                        id="waktu_penyelesaian_keberatan" 
                        class="form-control @error('waktu_penyelesaian_keberatan') is-invalid @enderror" 
                        value="{{ old('waktu_penyelesaian_keberatan', $data->waktu_penyelesaian_keberatan) }}" 
                        readonly
                        style="background-color: #e9ecef;"
                    />
                    <span class="input-group-text">hari</span>
                </div>
                @error('waktu_penyelesaian_keberatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <span class="fw-bold">Sengketa Informasi Publik</span>
            <div class="d-flex flex-column flex-md-row gap-3">
                <div class="col">
                    <label for="komisi_informasi" class="form-label">Komisi Informasi</label>
                    <input 
                        type="text" 
                        name="komisi_informasi" 
                        id="komisi_informasi" 
                        class="form-control @error('komisi_informasi') is-invalid @enderror" 
                        value="{{ old('komisi_informasi', $data->komisi_informasi) }}" 
 
                    />
                    @error('komisi_informasi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="ptun_banding" class="form-label">PTUN (Banding)</label>
                    <input 
                        type="text" 
                        name="ptun_banding" 
                        id="ptun_banding" 
                        class="form-control @error('ptun_banding') is-invalid @enderror" 
                        value="{{ old('ptun_banding', $data->ptun_banding) }}" 
 
                    />
                    @error('ptun_banding')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="ma_kasasi" class="form-label">MA (Kasasi)</label>
                    <input 
                        type="text" 
                        name="ma_kasasi" 
                        id="ma_kasasi" 
                        class="form-control @error('ma_kasasi') is-invalid @enderror" 
                        value="{{ old('ma_kasasi', $data->ma_kasasi) }}" 
 
                    />
                    @error('ma_kasasi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div>
                <label class="form-label" for="status_permohonan">Status Permohonan <span class="text-danger">*</span></label>
                <select 
                    name="status_permohonan" 
                    id="status_permohonan"
                    class="form-select select2-single @error('status_permohonan') is-invalid @enderror"
                >
                    <option value="">Pilih Status Permohonan</option>
                    <option value="Selesai" {{ old('status_permohonan', $data->status_permohonan) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Belum Selesai" {{ old('status_permohonan', $data->status_permohonan) == 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
                </select>
                @error('status_permohonan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('buku-register-pelayanan-informasi-publik.index') }}" />
        </form>
    </div>

    <script>
        // Function to calculate working days (exclude Saturday and Sunday)
        function calculateWorkingDays(startDate, endDate) {
            if (!startDate || !endDate) {
                return '';
            }

            const start = new Date(startDate);
            const end = new Date(endDate);

            if (end < start) {
                return 0;
            }

            let workingDays = 0;
            let current = new Date(start);

            while (current <= end) {
                const dayOfWeek = current.getDay();
                // Skip Saturday (6) and Sunday (0)
                if (dayOfWeek !== 0 && dayOfWeek !== 6) {
                    workingDays++;
                }
                current.setDate(current.getDate() + 1);
            }

            return workingDays;
        }

        // Auto-calculate waktu_penyelesaian_permintaan_informasi
        function updatePenyelesaianPermintaan() {
            const waktuPermintaan = document.getElementById('waktu_permintaan_informasi').value;
            const waktuTanggapan = document.getElementById('waktu_dan_tanggapan_permohonan').value;
            const days = calculateWorkingDays(waktuPermintaan, waktuTanggapan);
            document.getElementById('waktu_penyelesaian_permintaan_informasi').value = days;
        }

        // Auto-calculate waktu_penyelesaian_keberatan
        function updatePenyelesaianKeberatan() {
            const waktuKeberatan = document.getElementById('waktu_penerimaan_keberatan').value;
            const waktuPemberian = document.getElementById('waktu_pemberian_dan_tanggapan_dan_keberatan').value;
            const days = calculateWorkingDays(waktuKeberatan, waktuPemberian);
            document.getElementById('waktu_penyelesaian_keberatan').value = days;
        }

        // Add event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // For waktu_penyelesaian_permintaan_informasi
            document.getElementById('waktu_permintaan_informasi').addEventListener('change', updatePenyelesaianPermintaan);
            document.getElementById('waktu_dan_tanggapan_permohonan').addEventListener('change', updatePenyelesaianPermintaan);

            // For waktu_penyelesaian_keberatan
            document.getElementById('waktu_penerimaan_keberatan').addEventListener('change', updatePenyelesaianKeberatan);
            document.getElementById('waktu_pemberian_dan_tanggapan_dan_keberatan').addEventListener('change', updatePenyelesaianKeberatan);

            // Initial calculation if values exist
            updatePenyelesaianPermintaan();
            updatePenyelesaianKeberatan();
        });
    </script>
</x-app>