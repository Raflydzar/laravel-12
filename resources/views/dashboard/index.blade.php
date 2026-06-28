<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background-color: #f4f6f9; }
        .container { width: 90%; max-width: 1200px; margin: 30px auto; }
        .navbar { background: #ffffff; padding: 20px 5%; border-bottom: 3px solid #0d6efd; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px;}
        .navbar h1 { margin: 0; color: #0d6efd; font-size: 24px; }
        .navbar nav a { margin-left: 15px; text-decoration: none; color: #333; font-weight: bold; }
        .navbar nav a:hover { color: #0d6efd; }
        
        /* Dashboard Card Styles */
        .grid-container { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { flex: 1; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eaeaea; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { margin: 0 0 10px 0; color: #6c757d; font-size: 16px; }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #0d6efd; margin: 0; }
        
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: #fff; font-size: 14px; display: inline-block; }
        .btn-blue { background-color: #0d6efd; }
        .btn-blue:hover { background-color: #0b5ed7; }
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
        <h2 style="margin-bottom: 20px; color: #333;">Selamat Datang di Sistem POS</h2>
        
        <div class="grid-container">
            <div class="stat-card">
                <h3>Total Pelanggan</h3>
                <p class="number">{{ $total_pelanggan }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Barang</h3>
                <p class="number">{{ $total_barang }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Pesanan</h3>
                <p class="number">{{ $total_pemesanan }}</p>
            </div>
        </div>

        <div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eaeaea; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0;">Aksi Cepat</h3>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('pemesanan.create') }}" class="btn btn-blue">➕ Buat Pesanan Baru</a>
                <a href="{{ route('barang.create') }}" class="btn btn-blue" style="background-color: #198754;">➕ Tambah Barang</a>
                <a href="{{ route('pelanggan.create') }}" class="btn btn-blue" style="background-color: #ffc107; color: black;">➕ Tambah Pelanggan</a>
            </div>
        </div>
    </div>
</body>
</html>