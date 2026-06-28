<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background-color: #f4f6f9; }
        .container { width: 90%; max-width: 1200px; margin: 30px auto; }
        
        /* Navbar Style */
        .navbar { background: #ffffff; padding: 20px 5%; border-bottom: 3px solid #0d6efd; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar h1 { margin: 0; color: #0d6efd; font-size: 24px; }
        .navbar nav a { margin-left: 15px; text-decoration: none; color: #333; font-weight: bold; }
        .navbar nav a:hover { color: #0d6efd; }
        
        /* Table & Button Style */
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: #fff; font-size: 14px; display: inline-block; }
        .btn-blue { background-color: #0d6efd; }
        .btn-blue:hover { background-color: #0b5ed7; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        
        /* Action Buttons */
        .btn-icon { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px; color: white; text-decoration: none; border: none; cursor: pointer;}
        .bg-green { background-color: #198754; }
        .bg-yellow { background-color: #ffc107; color: black; }
        .bg-red { background-color: #dc3545; }
        
        /* Alerts */
        .alert { padding: 12px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .alert-error { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    </style>
</head>
<body>
    <header class="navbar">
        <h1>Toko Madura</h1>
        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('pelanggan') }}">Pelanggan</a>
            <a href="{{ route('barang') }}">Barang</a>
            <a href="{{ route('pemesanan') }}">Pemesanan</a>
    
            <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-left: 15px;">
            @csrf
            <button type="submit" style="background: none; border: none; cursor: pointer; color: #dc3545; font-weight: bold; font-family: sans-serif; font-size: 14px;">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">✔ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">⚠ {{ session('error') }}</div>
        @endif

        <div style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
            <div style="margin-bottom: 20px;">
                <a href="{{ route('barang.create') }}" class="btn btn-blue">Add New Data</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($b->foto)
                                <img src="{{ asset('images/' . $b->foto) }}" alt="Foto" width="50" style="border-radius: 4px;">
                            @else
                                <span style="color: gray; font-size: 12px;">No Foto</span>
                            @endif
                        </td>
                        <td>{{ $b->nama_barang }}</td>
                        <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td>{{ $b->stok }}</td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 5px; justify-content: center;">
                                <a href="{{ route('barang.show', $b->id) }}" class="btn-icon bg-green">👁</a>
                                <a href="{{ route('barang.edit', $b->id) }}" class="btn-icon bg-yellow">✎</a>
                                
                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon bg-red" onclick="return confirm('Yakin ingin menghapus barang ini?')">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>