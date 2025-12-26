<!DOCTYPE html>
<html>
<head>
    <title>Nomor Antrian</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            width: 80mm; /* Standard thermal paper width */
        }
        .ticket {
            text-align: center;
        }
        .header {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .number {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0;
        }
        .counter {
            font-size: 14px;
            margin-bottom: 10px;
        }
        .info {
            font-size: 12px;
            margin-top: 15px;
        }
        .date {
            font-size: 12px;
            margin-top: 10px;
        }
        hr {
            border: 1px dashed #000;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            RUMAH SAKIT SEHAT SELALU
        </div>
        <hr>
        <div class="number">
            {{ $antrian->nomor_antrian }}
        </div>
        <div class="counter">
            {{ $antrian->loket->nama_loket }}
        </div>
        <hr>
        <div class="date">
            {{ $antrian->created_at->format('d/m/Y H:i') }}
        </div>
        <div class="info">
            Mohon tunggu nomor anda dipanggil
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>
</html>