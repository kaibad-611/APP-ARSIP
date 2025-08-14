<!-- resources/views/arsip/cetak.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Arsip</title>
    <style>
        @page {
            size: landscape;
            margin: 10mm;
        }
        body {
            font-family: "Maiandra GD", Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        tr {
            height: 110px;
        }
        td {
            border: 2px solid black;
            padding: 10px;
        }
        /* Kolom ID */
        .col-id {
            width: 80px;
            font-size: 40pt; /* diperbesar */
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            border-right: none;
            transform: rotate(-90deg); /* miring ke kiri */
        }
        /* Kolom Nama */
        .col-nama {
            font-size: 26pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            vertical-align: middle;
            border-left: none;
            border-right: none;
        }
        /* Kolom NIP */
        .col-nip {
            font-size: 22pt;
            text-align: center;
            vertical-align: middle;
            border-left: none;
        }
        /* Kolom No Arsip */
        .col-noarsip {
            width: 120px;
            font-size: 26pt;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            transform: rotate(90deg); /* miring ke kanan */
        }
    </style>
</head>
<body onload="window.print()">
    <table>
        <tbody>
            @foreach($arsip as $a)
            <tr>
                <td class="col-id">{{ $a->id_rak}}</td>
                <td class="col-nama">{{ $a->peg_nama }}</td>
                <td class="col-nip">NIP. {{ $a->peg_nip }}</td>
                <td class="col-noarsip">{{ $a->no_arsip }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
