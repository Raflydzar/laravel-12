<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan</title>
</head>
<body>
    <h2 align="center">Daftar Pelanggan</h2>
    <hr>
    <table border="1" cellspacing="0" align="center">
        <tr>
            <th>No.</th>
            <th>Nama Pelanggan</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>
        @foreach($data as $i => $p)
        <tr>
            <th>{{ $i+1 }}</th>
            <th>{{ $p->nama }}</th>
            <th>{{ $p->no_hp }}</th>
            <th></th>
        </tr>
        @endforeach
    </table>
</body>
</html>