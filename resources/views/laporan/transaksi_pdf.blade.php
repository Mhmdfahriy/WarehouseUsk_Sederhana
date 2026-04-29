<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <center>
        <h3>LAPORAN INVENTORY</h3>
        <p>Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </center>

    <strong>1. Barang Masuk</strong>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Supplier</th>
                <th>Awal</th>
                <th>Masuk</th>
                <th>Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangMasuk as $i => $m)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($m->tanggal_masuk)) }}</td>
                <td class="text-left">{{ $m->barang->name }}</td>
                <td class="text-left">{{ $m->supplier->name }}</td>
                <td>{{ $m->barang->stok_saat_ini - $m->jumlah_masuk }}</td>
                <td>+{{ $m->jumlah_masuk }}</td>
                <td>{{ $m->barang->stok_saat_ini }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <strong>2. Barang Keluar</strong>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Tujuan</th>
                <th>Awal</th>
                <th>Keluar</th>
                <th>Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangKeluar as $i => $k)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($k->tanggal_keluar)) }}</td>
                <td class="text-left">{{ $k->barang->name }}</td>
                <td class="text-left">{{ $k->tujuan }}</td>
                <td>{{ $k->barang->stok_saat_ini + $k->jumlah_keluar }}</td>
                <td>-{{ $k->jumlah_keluar }}</td>
                <td>{{ $k->barang->stok_saat_ini }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>