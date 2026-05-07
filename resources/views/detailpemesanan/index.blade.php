<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan</title>
</head>
<body>
    <h2 align="center">Detail Pemesanan</h2>
    <hr>
    <table border="1" cellspacing="0" align="center">
        <tr>
            <th>No.</th>
            <th>Pelanggan</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
        @foreach($data as $i => $p)
        <tr>
            <th>{{ $i+1 }}</th>
            <th>{{ $p->pemesanan->id_pelanggan }}</th>
            <th>{{ $p->barang->nama_barang }}</th>
            <th>{{ $p->jumlah }}</th>
            <th></th>
        </tr>
        @endforeach
    </table>
</body>
</html>