<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Barang</title>
</head>
<body>
    <h2 align="center">Daftar Barang</h2>
    <hr>
    <table border="1" cellspacing="0" align="center">
        <tr>
            <th>No.</th>
            <th>Nama Barang</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
        @foreach($data as $i => $p)
        <tr>
            <th>{{ $i+1 }}</th>
            <th>{{ $p->nama_barang }}</th>
            <th>{{ $p->deskripsi }}</th>
            <th>{{ $p->harga }}</th>
            <th>{{ $p->stok }}</th>
            <th>{{ $p->foto }}</th>
            <th></th>
        </tr>
        @endforeach
    </table>
</body>
</html>