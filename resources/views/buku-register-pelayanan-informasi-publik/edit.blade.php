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
                <label for="alamat_pemohon" class="form-label">Alamat Pemohon <span class="text-danger">*</span></label>
                <textarea 
                    name="alamat_pemohon" 
                    id="alamat_pemohon" 
                    class="form-control @error('alamat_pemohon') is-invalid @enderror" 
                    rows="3"
                >{{ old('alamat_pemohon', $data->alamat_pemohon) }}</textarea>
                @error('alamat_pemohon')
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
                    <label for="tanggal_permintaan_informasi" class="form-label">Tanggal Permintaan Informasi <span class="text-danger">*</span></label>
                    <input 
                        type="date" 
                        name="tanggal_permintaan_informasi" 
                        id="tanggal_permintaan_informasi" 
                        class="form-control @error('tanggal_permintaan_informasi') is-invalid @enderror" 
                        value="{{ old('tanggal_permintaan_informasi', $data->tanggal_permintaan_informasi) }}" 
 
                    />
                    @error('tanggal_permintaan_informasi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="col">
                    <label for="tanggal_tanggapan_permohonan" class="form-label">Tanggal Tanggapan Permohonan <span class="text-danger">*</span></label>
                    <input 
                        type="date" 
                        name="tanggal_tanggapan_permohonan" 
                        id="tanggal_tanggapan_permohonan" 
                        class="form-control @error('tanggal_tanggapan_permohonan') is-invalid @enderror" 
                        value="{{ old('tanggal_tanggapan_permohonan', $data->tanggal_tanggapan_permohonan) }}" 
 
                    />
                    @error('tanggal_tanggapan_permohonan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <div>
                <label for="tanggal_penerimaan_keberatan" class="form-label">Tanggal Penerimaan Keberatan</label>
                <input 
                    type="date" 
                    name="tanggal_penerimaan_keberatan" 
                    id="tanggal_penerimaan_keberatan" 
                    class="form-control @error('tanggal_penerimaan_keberatan') is-invalid @enderror" 
                    value="{{ old('tanggal_penerimaan_keberatan', $data->tanggal_penerimaan_keberatan) }}" 

                />
                @error('tanggal_penerimaan_keberatan')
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
                <label for="tanggal_pemberian_dan_tanggapan" class="form-label">Tanggal Pemberian dan Tanggapan</label>
                <input 
                    type="date" 
                    name="tanggal_pemberian_dan_tanggapan" 
                    id="tanggal_pemberian_dan_tanggapan" 
                    class="form-control @error('tanggal_pemberian_dan_tanggapan') is-invalid @enderror" 
                    value="{{ old('tanggal_pemberian_dan_tanggapan', $data->tanggal_pemberian_dan_tanggapan) }}" 

                />
                @error('tanggal_pemberian_dan_tanggapan')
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

            {{-- Button --}}
            <div class="d-flex justify-content-end gap-3">
                <x-button id="saveBukuRegister" type="submit" class="btn-primary" component_type="loading">
                    <i class="ti ti-check me-1"></i>
                    Simpan
                </x-button>
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('buku-register-pelayanan-informasi-publik.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </form>
    </div>
</x-app>