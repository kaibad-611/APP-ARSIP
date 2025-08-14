<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Kelompok Arsip</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        body {
            font-family: "Maiandra GD", Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        td {
            border: 1pt solid black;
            vertical-align: top;
            padding: 0;
            page-break-inside: avoid; /* jangan sampai kepotong */
        }
        .no {
            height: 38mm;
            text-align: center;
            font-size: 36pt;
            font-weight: bold;
            border-bottom: 1pt solid black;
            page-break-inside: avoid;
        }
        .list {
            padding: 8mm 10mm;
            page-break-inside: avoid;
        }
        ol {
            margin: 0;
            padding-left: 8mm;
            list-style-position: outside;
        }
        li {
            font-size: 12pt;
            text-transform: uppercase;
            margin-bottom: 2mm;
        }
        .gap {
            width: 5mm;
            border: none !important;
        }
    </style>
</head>
<body>

@php
    $keys = $arsip->keys()->toArray();
@endphp

@for($i = 0; $i < count($keys); $i += 2)
<table>
    <tr>
        {{-- Kotak kiri --}}
        <td style="width: 48%;">
            <div class="no">{{ $keys[$i] }}</div>
            <div class="list">
                <ol>
                    @foreach($arsip[$keys[$i]] as $item)
                        <li>{{ strtoupper($item->peg_nama) }}</li>
                    @endforeach
                </ol>
            </div>
        </td>

        {{-- Kolom pemisah --}}
        <td class="gap"></td>

        {{-- Kotak kanan --}}
        <td style="width: 48%;">
            @if(isset($keys[$i+1]))
                <div class="no">{{ $keys[$i+1] }}</div>
                <div class="list">
                    <ol>
                        @foreach($arsip[$keys[$i+1]] as $item)
                            <li>{{ strtoupper($item->peg_nama) }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </td>
    </tr>
</table>
<br>
@endfor

<script>
    window.onload = function() {
        window.print();
    }
</script>

</body>
</html>
