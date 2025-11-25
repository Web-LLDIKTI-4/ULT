<x-app>
    <x-slot:title>Edit Data</x-slot:title>
                
    <x-alert />
    {{-- @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                <strong>Gagal!</strong> Ada beberapa masalah dengan input Anda.
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @endif --}}
    @php
        $isOpPersuratan = empty($berkasNonULT->nama_berkas) && auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult')
    @endphp
    <div class="card p-3">
        <form action="{{ route('penerimaan-berkas-non-ult.update', $berkasNonULT->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-4">
            @csrf
            @method('PUT')
            
            {{-- ===== INFORMASI DASAR ===== --}}
            <div class="d-flex flex-column flex-md-row gap-3 mt-3">
                <div class="col">
                    <label for="nama_penerima" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                    <select class="form-select @error('nama_penerima') is-invalid @enderror @if($isOpPersuratan) bg-light @else select2-single @endif" id="nama_penerima" name="nama_penerima" @if($isOpPersuratan) style="pointer-events:none;" @endif>
                        <option value="">-- Pilih Nama Penerima --</option>
                        @foreach($namaPenerimaBerkas as $item)
                            <option value="{{ $item->id }}" {{ old('nama_penerima', $berkasNonULT->namapenerimaid) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_penerima }}
                            </option>
                        @endforeach
                    </select>
                    @error('nama_penerima')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="tanggal_surat_masuk" class="form-label">Tanggal Surat Masuk <span class="text-danger">*</span></label>
                    <input type="datetime-local" class="form-control @error('tanggal_surat_masuk') is-invalid @enderror @if($isOpPersuratan) bg-light @endif" id="tanggal_surat_masuk" name="tanggal_surat_masuk" placeholder="Masukkan tanggal masuk" value="{{ old('tanggal_surat_masuk', $berkasNonULT->tanggal_surat_masuk) }}" @if($isOpPersuratan) readonly @endif />
                    @error('tanggal_surat_masuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-3 mt-3">
                <div class="col">
                    <label for="nama_pengirim" class="form-label">Nama Pengirim <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_pengirim') is-invalid @enderror @if($isOpPersuratan) bg-light @endif" id="nama_pengirim" name="nama_pengirim" placeholder="Masukkan nama lengkap" value="{{ old('nama_pengirim', $berkasNonULT->nama_pengirim) }}" @if($isOpPersuratan) readonly @endif />
                    @error('nama_pengirim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="tujuan_penerima" class="form-label">Tujuan Penerima <span class="text-danger">*</span></label>
                    <select class="form-select @error('tujuan_penerima') is-invalid @enderror @if($isOpPersuratan) bg-light @else select2-single @endif" id="tujuan_penerima" name="tujuan_penerima" @if($isOpPersuratan) style="pointer-events:none;" @endif>
                        <option value="">-- Pilih Tujuan Penerima --</option>
                        @foreach($tujuanPenerimaBerkas as $item)
                            <option value="{{ $item->id }}" {{ old('tujuan_penerima', $berkasNonULT->tujuanpenerimaid) == $item->id ? 'selected' : '' }}>
                                {{ $item->tujuan_penerima }}
                            </option>
                        @endforeach
                    </select>
                    @error('tujuan_penerima')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <label for="asal_pengirim" class="form-label">Asal Pengirim <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('asal_pengirim') is-invalid @enderror @if($isOpPersuratan) bg-light @endif" id="asal_pengirim" name="asal_pengirim" placeholder="Masukkan Asal Pengirim" value="{{ old('asal_pengirim', $berkasNonULT->asal_pengirim) }}"  @if($isOpPersuratan) readonly @endif />
                @error('asal_pengirim')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if (empty($berkasNonULT->nama_berkas) && auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult'))
                <div>
                    <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" id="nama_berkas" name="nama_berkas" placeholder="Masukkan Nama Berkas" value="{{ old('nama_berkas', $berkasNonULT->nama_berkas) }}" required />
                    @error('nama_berkas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif
                    
            {{-- Tanda Tangan --}}
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border rounded p-3">
                        <label for="tanda_tangan" class="form-label">Tanda Tangan <span class="text-danger">*</span></label>
                        <small class="text-muted d-block mb-2">Tanda tangan petugas yang menerima berkas</small>
                        @error('tanda_tangan')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        
                        <div style="border:2px solid #ddd; border-radius:8px; width:100%; height:300px; background:#f8f9fa; position:relative; cursor:crosshair;">
                            <canvas id="tanda-tangan-pad" width="300" height="300" style="width:100%;height:100%; border-radius:6px; display:block; touch-action: none; cursor:crosshair; position:absolute; top:0; left:0;"></canvas>

                            @if($isOpPersuratan)
                                <canvas id="tanda-tangan-pad" width="300" height="300" style="position:absolute; top:0; left:0; width:100%; height:100%;
                                    background:rgba(255,255,255,0.0); cursor:not-allowed;
                                    border-radius:6px;"></canvas>
                            @endif
                            <input type="hidden" name="tanda_tangan" id="tanda_tangan" value="{{ old('tanda_tangan', $berkasNonULT->tanda_tangan) }}">
                        </div>
                        @if(!$isOpPersuratan)
                            <button type="button" class="btn btn-outline-secondary btn-sm mt-2 clear-signature">
                                <i class="ti ti-refresh me-1"></i>Tanda Tangan Ulang
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Button --}}
            <x-button-control-form backUrl="{{ route('penerimaan-berkas-non-ult.index') }}" />
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <script>
        // ============================================
        // SIGNATURE PAD CONFIGURATION
        // ============================================
        let signaturePad = null;

        function resizeCanvas(canvas, pad) {
            if (!canvas) return;
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const rect = canvas.getBoundingClientRect();
            
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            
            const ctx = canvas.getContext('2d');
            ctx.scale(ratio, ratio);
            
            if (pad) {
                pad.clear();
                const data = pad.toData();
                if (data.length > 0) {
                    pad.fromData(data);
                }
            }
        }

        function initializeSignaturePad() {
            const canvas = document.getElementById('tanda-tangan-pad');
            const input = document.getElementById('tanda_tangan');
            const existingSignature = @json($berkasNonULT->tanda_tangan ?? null);
            const oldSignature = @json(old('tanda_tangan'));

            if (canvas && !signaturePad) {
                canvas.style.width = '100%';
                canvas.style.height = '300px';
                canvas.width = 300;
                canvas.height = 300;
                
                signaturePad = new SignaturePad(canvas, {
                    backgroundColor: 'rgba(255, 255, 255, 0)',
                    penColor: 'rgb(0, 0, 0)',
                    minWidth: 0.5,
                    maxWidth: 2.5,
                    throttle: 16,
                    minDistance: 5
                });
                
                // Prioritize old signature (from validation error) over existing signature
                const signatureToLoad = oldSignature || existingSignature;
                
                // Load signature if available
                if (signatureToLoad) {
                    signaturePad.fromDataURL(signatureToLoad);
                    if (input) input.value = signatureToLoad;
                }
                
                setTimeout(() => {
                    if (signaturePad) {
                        resizeCanvas(canvas, signaturePad);
                        // Reload signature after resize
                        if (signatureToLoad) {
                            signaturePad.fromDataURL(signatureToLoad);
                        }
                    }
                }, 50);
                
                signaturePad.addEventListener('endStroke', function() {
                    if (input && !signaturePad.isEmpty()) {
                        input.value = signaturePad.toDataURL('image/png');
                    }
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Initialize signature pad
            initializeSignaturePad();

            // Resize handler
            window.addEventListener('resize', () => {
                const canvas = document.getElementById('tanda-tangan-pad');
                if (canvas && signaturePad) {
                    resizeCanvas(canvas, signaturePad);
                }
            });

            // Clear signature button
            document.addEventListener('click', function(e) {
                if (e.target.closest('.clear-signature')) {
                    if (signaturePad) {
                        signaturePad.clear();
                        const input = document.getElementById('tanda_tangan');
                        if (input) input.value = '';
                    }
                }
            });

            // Form submit handler
            const form = document.querySelector('form[action="{{ route('penerimaan-berkas-non-ult.update', $berkasNonULT->id) }}"]');
            if (form) {
                form.addEventListener('submit', function (e) {
                    const input = document.getElementById('tanda_tangan');
                    if (input && signaturePad && !signaturePad.isEmpty()) {
                        input.value = signaturePad.toDataURL('image/png');
                    }
                });
            }
        });
    </script>
</x-app>
