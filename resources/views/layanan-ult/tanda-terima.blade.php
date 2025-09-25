<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Layanan ULT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .page {
            margin: 0;
            padding: 0;
        }

        .container {
            margin: 0 20px;
        }

        .header img {
            max-width: 200px;
            height: auto;
        }

        .header,
        .footer {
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
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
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
                            Laman https://lldikti4.id/
                        </p>
                    </td>
                </tr>
            </table>
            <hr style="border: 1px solid black; margin-top: 5px; margin-bottom: 10px;">

            <!-- <hr style="border: 2px solid black; width: 100%; margin-top: 5px;"> -->
        </div>

        <div class="content">
            <table>
                <tr>
                    <td class="judul" colspan="3">TANDA TERIMA BERKAS/DOKUMEN</td>
                </tr>
            </table>

            <table>
                <tr>
                    <td width="30"></td>
                    <td width="150">Telah Diterima Dari</td>
                    <td>: {{ $setting->instansi }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nama Penerima</td>
                    <td>: {{ $tanda_terima->layananULT->nama }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Tanggal Terima</td>
                    <td>: {{ $tanda_terima->layananULT->tanggal }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nama Berkas</td>
                    <td>: {{ $tanda_terima->nama_berkas }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Jumlah Berkas</td>
                    <td>: {{ $tanda_terima->jumlah_berkas }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kelengkapan</td>
                    <td>: {{ $tanda_terima->kelengkapan }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kekurangan</td>
                    <td>: {!! format_text($tanda_terima->kekurangan) ?: '-' !!}</td>
                </tr>
            </table>

            <br>
            <!-- Tanggal di atas kanan -->
            <div style="text-align: right;">
                <b>Bandung, {{ now()->locale('id')->translatedFormat('d F Y') }}</b>
            </div>
            
            <!-- Tabel tanda tangan -->
            <table style="width: 100%; border: none;">
                <!-- Baris 1: Nama jabatan -->
                <tr>
                    <td style="width: 50%; text-align: left;">
                        <b>Yang menyerahkan,</b>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <b>Nama Penerima</b>
                    </td>
                </tr>
            
                <!-- Baris 2: Spasi kosong untuk jarak tanda tangan -->
                <tr>
                    <td style="height:50px; position: relative;">
                        <div style="position: relative; width:240px; height:100px;">
                            <!-- Stempel (di belakang) -->
                            @if($tanda_terima->layananULT->signature && $defaultStempel)
                            <img src="{{ $stempelImage ?? '/images/' . $defaultStempel }}" alt="Cap"
                                 style="position:absolute; left:15px; top:-30px; max-height:170px; z-index:1; opacity:.75;">
                            @endif
                            <!-- Tanda Tangan (di depan) -->
                            <img src="{{ $tanda_terima->layananULT->signature }}" alt="Signature"
                                 style="position:absolute; left:0px; top:-20px; max-height:150px; z-index:2;">
                        </div>
                    </td>
                    <td style="text-align: right;">TTD</td>
                </tr>
            
                <!-- Baris 3: Garis tanda tangan -->
                <tr>
                   <td style="text-align: left;">
                        <div>{{$tanda_terima->layananULT->user->name}}</div>
                    </td>
                    <td style="text-align: right;">
                        <div >{{ $tanda_terima->layananULT->nama }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>