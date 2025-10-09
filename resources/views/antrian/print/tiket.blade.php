<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Antrian</title>
    <style>
        body {
            width: 80mm;
            height: 100mm;
            font-family: sans-serif;
            text-align: center;
        }

        h1 {
            font-size: 24pt;
            margin: 10px 0;
        }

        .divider {
            margin: 10px 0;
            border-top: 1px dashed #000;
        }
    </style>
</head>

<body>
    <h2>LLDIKTI Wilayah IV</h2>
    <p>Unit Layanan Terpadu</p>
    <div class="divider"></div>
    <h3>NOMOR ANTRIAN</h3>
    <h2>{{ $queue->number }}</h2>
    <p>{{ $queue->created_at->format('d-m-Y H:i') }}</p>
    <div class="divider"></div>
    <p>Terima kasih</p>

    <script>
        window.onload = function () {
            window.print();

            window.onafterprint = function () {
                window.close();
            };

            setTimeout(function () {
                window.close();
            }, 3000); // sebagai fallback
        };
    </script>
</body>

</html>
