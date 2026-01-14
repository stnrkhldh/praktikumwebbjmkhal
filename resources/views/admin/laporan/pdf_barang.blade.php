<!DOCTYPE html>
<html lang="id">

<head>
    <title>Laporan Barang</title>
    <style>
        /* Tampilan Standar */
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        /* Tampilan Khusus Saat Dicetak */
        @media print {

            /* Sembunyikan tombol cetak jika ada */
            .no-print {
                display: none;
            }

            /* Pastikan background warna tabel tercetak */
            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <center>
        <h2>Laporan Data Barang</h2>
    </center>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->kode ?? '-' }}</td>
                    <td>{{ $item->nama ?? $item->nama_barang }}</td>
                    <td>{{ $item->stok }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>
