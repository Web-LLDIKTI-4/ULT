<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Layanan ULT</title>
    <style>
        @font-face {
            font-family: 'Signature';
            src: url("{{ str_replace('\\', '/', $signatureFontPath) }}");
            font-weight: normal;
            font-style: normal;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            position: relative;
            min-height: 100vh;
        }

        .page {
            margin: 0;
            padding: 0;
        }

        .container {
            margin: 0 20px;
            padding-bottom: 100px; /* Space for footer */
            min-height: calc(100vh - 100px);
        }

        .header img {
            max-width: 200px;
            height: auto;
        }

        .header {
            text-align: center;
            margin: 10px 0;
        }

        .content {
            margin-top: 20px;
        }

        .content table {
            width: 100%;
            margin-bottom: 20px;
        }

        .content table td {
            padding: 8px;
        }

        .content .judul {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
        }

        .content .nomor {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        /* Tambahan untuk tata letak rapi & simetris */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .data-table td {
            padding: 6px 8px;
            vertical-align: top;
        }

        .data-table td.label {
            width: 40%;
        }

        .sign-table {
            width: 100%;
            table-layout: fixed;
            margin-top: 8px;
            position: relative;
        }

        .sign-table td {
            width: 50%;
            vertical-align: top;
            padding: 0;
            position: relative;
        }

        .sign-table td.left {
            text-align: left;
            padding-left: 0;
        }

        .sign-table td.right {
            text-align: right;
            padding-right: 0;
        }

        /* .sign-title {
            font-weight: bold;
        } */

        .sign-box {
            position: absolute;
            width: 260px;
            height: 120px;
        }

        .sign-box-left {
            left: 0;
            top: 0;
        }

        .sign-box-right {
            right: 0;
            top: 0;
        }

        .sign-stamp {
            position: absolute;
            left: 30px;
            top: -10px;
            max-height: 140px;
            z-index: 2;
            opacity: .75;
        }

        .sign-stamp-right {
            left: auto;
            right: 30px;
        }

        .sign-img {
            position: absolute;
            z-index: 1;
            object-fit: cover;
            object-position: center center;
        }

        .sign-img-not-square {
            left: -50px;
            top: -50px;
            width: 500px;
            height: auto;
        }

        .sign-img-right-not-square {
            left: -50px;
            top: -50px;
            right: -150px;
            width: 600px;
            height: auto;
        }

        .sign-img-square {
            left: -50px;
            top: -50px;
            width: 250px;
            height: 250px;
        }

        .sign-img-right-square {
            top: -50px;
            right: -50px;
            width: 250px;
            height: 250px;
        }

        .sign-name {
            margin-top: 100px;
            display: block;
            min-width: 260px;
            position: absolute;
            left: 0;
        }

        .sign-name-right {
            text-align: right;
            right: 0;
            left: auto;
        }
        .width-titik-2 {
            width: 5%;
        }
        
        .signature-font {
            font-family: 'Signature', cursive !important;
            font-size: 25px;
            font-weight: normal;
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- <div class="header">
            <table width="100%" style="font-family: 'Times New Roman', Times, serif;">
                <tr>
                    <td style="width: 15%; text-align: center;">
                        <img src="{{ $image }}" style="width: 160px;">
                    </td>
                    <td style="width: 85%; text-align: center;">
                        <p style="font-size: 16pt;  margin: 0;">
                           KEMENTERIAN PENDIDIKAN TINGGI, SAINS,
                        </p>
                        <p style="font-size: 16pt;margin: 0;">
                            DAN TEKNOLOGI
                        </p>
                         <p style="font-size: 13pt; font-weight: bold; margin: 0;">
                            LEMBAGA LAYANAN PENDIDIKAN TINGGI WILAYAH IV
                        </p>
                        <p style="font-size: 12pt; margin: 0;">
                            Alamat Jalan Khp Hasan Mustopa Nomor 38 Kota Bandung 40124
                        </p>
                        <p style="font-size: 12pt; margin: 0;">
                            Telepon (022) 7275630
                        </p>
                        <p style="font-size: 12pt; margin: 0;">
                            Laman https://lldikti4.kemdiktisaintek.go.id
                        </p>
                    </td>
                </tr>
            </table>
            <hr style="border: 1px solid black; margin-top: 5px; margin-bottom: 10px;">
        </div> -->

        <div class="content">
            <table>
                <tr>
                    <td class="judul" colspan="3">
                        TANDA TERIMA BERKAS/DOKUMEN 
                        @if (strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar')
                            SURAT KELUAR
                        @else
                            SURAT MASUK
                        @endif
                        <br> 
                        DI UNIT LAYANAN TERPADU 
                        <br> 
                        {{ strtoupper($setting->instansi) }}</td>
                </tr>
            </table>

            <!-- Tabel data ringkas (simetris) -->
            <table class="data-table">
                <tr>
                    <td class="label">
                        @if (strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar')
                            Diserahkan Oleh
                        @else
                            Telah Diterima Dari
                        @endif
                    </td>
                    <td class="width-titik-2">:</td>
                    <td>
                        @if (strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar')
                            {{ $tanda_terima->layananULT->petugas_penerima ? $tanda_terima->layananULT->tujuan_penerima_berkas->tujuan_penerima : $tanda_terima->layananULT->user->name }}
                        @else
                            {{ $tanda_terima->layananULT->nama }}
                        @endif
                        {{-- {{ strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar' ? $tanda_terima->layananULT->user->name : $tanda_terima->layananULT->nama }} --}}
                    </td>
                </tr>
                <tr>
                    <td class="label">Nama Penerima</td>
                    <td class="width-titik-2">:</td>
                    <td>
                        @if (strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar')
                            {{ $tanda_terima->layananULT->nama }}
                        @else
                            {{ $tanda_terima->layananULT->petugas_penerima ? $tanda_terima->layananULT->tujuan_penerima_berkas->tujuan_penerima : $tanda_terima->layananULT->user->name }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Tanggal Terima</td>
                    <td class="width-titik-2">:</td>
                    <td>{{ \Carbon\Carbon::parse($tanda_terima->layananULT->tanggal)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Berkas</td>
                    <td class="width-titik-2">:</td>
                    <td>{{ $tanda_terima->nama_berkas }}</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Berkas</td>
                    <td class="width-titik-2">:</td>
                    <td>{{ $tanda_terima->jumlah_berkas }}</td>
                </tr>
                <tr>
                    <td class="label">Lampiran Berkas</td>
                    <td class="width-titik-2">:</td>
                    <td>{!! format_text($tanda_terima->lampiran) ?: '-' !!}</td>
                </tr>
                <tr>
                    <td class="label">Kelengkapan Berkas</td>
                    <td class="width-titik-2">:</td>
                    <td>{{ $tanda_terima->kelengkapan }}</td>
                </tr>
                <tr>
                    <td class="label">Kekurangan Berkas</td>
                    <td class="width-titik-2">:</td>
                    <td>{!! format_text($tanda_terima->kekurangan) ?: '-' !!}</td>
                </tr>
            </table>

            <br>
            <div style="text-align: right;">
                Bandung, {{ now()->locale('id')->translatedFormat('d F Y') }}
            </div>
            
            <!-- Tabel tanda tangan simetris -->
            <table class="sign-table">
                <tr>
                    <td class="left"><span class="sign-title">Yang {{ strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar' ? 'menerima' : 'menyerahkan' }},</span></td>
                    <td class="right"><span class="sign-title">{{ strtolower(str_replace(' ', '-', $tanda_terima->layananULT->jenis_layanan->nama_layanan)) == 'penyerahan-surat-keluar' ? 'Menyerahkan' : 'Penerima' }},</span></td>
                </tr>
                <tr>
                    <td class="left">
                        <div class="sign-box sign-box-left signature-font">
                            @if(!empty($tanda_terima->layananULT->signature_tamu) && $tanda_terima->layananULT->signature_otomatis_tamu !== 'YA')
                                @php
                                    $signature = $tanda_terima->layananULT->signature_tamu;
                                    $isSquare = false;
                                    
                                    // Cek apakah base64 atau path file
                                    if (str_starts_with($signature, 'data:image')) {
                                        // Jika base64, extract dan cek dimensi
                                        try {
                                            preg_match('/data:image\/(\w+);base64,(.*)/', $signature, $matches);
                                            if (isset($matches[2])) {
                                                $imageData = base64_decode($matches[2]);
                                                $image = imagecreatefromstring($imageData);
                                                if ($image !== false) {
                                                    $w = imagesx($image);
                                                    $h = imagesy($image);
                                                    $isSquare = ($w == $h);
                                                    imagedestroy($image);
                                                }
                                            }
                                        } catch (\Exception $e) {
                                            \Log::warning('Error checking base64 image dimensions: ' . $e->getMessage());
                                        }
                                    } else {
                                        // Jika path file biasa
                                        $imgPath = public_path(str_replace(url('/'), '', $signature));
                                        if (file_exists($imgPath)) {
                                            try {
                                                [$w, $h] = getimagesize($imgPath);
                                                $isSquare = ($w == $h);
                                            } catch (\Exception $e) {
                                                \Log::warning('Error checking file image dimensions: ' . $e->getMessage());
                                            }
                                        }
                                    }
                                @endphp
                                <img class="sign-img {{ $isSquare ? 'sign-img-not-square' : 'sign-img-square' }}" 
                                    src="{{ $signature }}" 
                                    alt="TTD Menyerahkan">
                            @else
                                {{ signature($tanda_terima->layananULT->nama) }}
                            @endif
                        </div>
                    </td>
                    <td class="right">
                        <div class="sign-box sign-box-right signature-font">
                            {{-- {{ $tanda_terima->layananULT->petugas_penerima ? signature($tanda_terima->layananULT->tujuan_penerima_berkas->tujuan_penerima) : signature($tanda_terima->layananULT->user->name) }}
                            <img class="sign-stamp sign-stamp-right" src="{{ $stempelImage }}" alt="Cap"> --}}
                            @if(!empty($stempelImage))
                                <img class="sign-stamp sign-stamp-right" src="{{ $stempelImage }}" alt="Cap">
                            @endif
                            @if(!empty($tanda_terima->layananULT->signature_petugas) && $tanda_terima->layananULT->signature_otomatis_petugas !== 'YA')
                                @php
                                    $signature2 = $tanda_terima->layananULT->signature_petugas;
                                    $isSquare2 = false;
                                    
                                    // Cek apakah base64 atau path file
                                    if (str_starts_with($signature2, 'data:image')) {
                                        // Jika base64, extract dan cek dimensi
                                        try {
                                            preg_match('/data:image\/(\w+);base64,(.*)/', $signature2, $matches);
                                            if (isset($matches[2])) {
                                                $imageData = base64_decode($matches[2]);
                                                $image = imagecreatefromstring($imageData);
                                                if ($image !== false) {
                                                    $w2 = imagesx($image);
                                                    $h2 = imagesy($image);
                                                    $isSquare2 = ($w2 == $h2);
                                                    imagedestroy($image);
                                                }
                                            }
                                        } catch (\Exception $e) {
                                            \Log::warning('Error checking base64 image dimensions: ' . $e->getMessage());
                                        }
                                    } else {
                                        // Jika path file biasa
                                        $imgPath2 = public_path(str_replace(url('/'), '', $signature2));
                                        if (file_exists($imgPath2)) {
                                            try {
                                                [$w2, $h2] = getimagesize($imgPath2);
                                                $isSquare2 = ($w2 == $h2);
                                            } catch (\Exception $e) {
                                                \Log::warning('Error checking file image dimensions: ' . $e->getMessage());
                                            }
                                        }
                                    }
                                @endphp
                                <img class="sign-img {{ $isSquare2 ? 'sign-img-right-not-square' : 'sign-img-right-square' }}" 
                                    src="{{ $signature2 }}" 
                                    alt="TTD Penerima">
                            @else
                                {{ signature($tanda_terima->layananULT->petugas_penerima ? $tanda_terima->layananULT->tujuan_penerima_berkas->tujuan_penerima : $tanda_terima->layananULT->user->name) }}
                            @endif
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="left">
                        <div class="sign-name">
                            <b>{{ $tanda_terima->layananULT->nama }}</b>
                        </div>
                    </td>
                    <td class="right">
                        <div class="sign-name sign-name-right">
                            <b>{{ $tanda_terima->layananULT->petugas_penerima ? $tanda_terima->layananULT->tujuan_penerima_berkas->tujuan_penerima : $tanda_terima->layananULT->user->name }}</b>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer" style="position: fixed; bottom: 0; left: 0; right: 0; margin: 0 20px; border-top: 1px solid #ddd; padding: 15px 0; background: white; font-size: 11px; color: #666;">
            <table width="100%">
                <tr>
                    <td style="text-align: left;">
                        <strong>Unit Layanan Terpadu</strong><br>
                        {{ $setting->instansi_singkatan }}<br>
                    </td>
                    <td style="text-align: right; font-style: italic;">
                        {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
