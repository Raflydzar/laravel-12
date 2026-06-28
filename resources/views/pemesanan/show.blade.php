<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; }
        .container { width: 90%; max-width: 1200px; margin: 30px auto; }
        .navbar { background: #ffffff; padding: 20px 5%; border-bottom: 3px solid #0d6efd; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px;}
        .navbar h1 { margin: 0; color: #0d6efd; font-size: 24px; }
        .navbar nav a { margin-left: 15px; text-decoration: none; color: #333; font-weight: bold; }
        .navbar nav a:hover { color: #0d6efd; }
        
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: #fff; font-size: 14px; }
        .btn-blue { background-color: #0d6efd; }
        .btn-blue:hover { background-color: #0b5ed7; }
        .form-card { background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border: 1px solid #eaeaea; margin-bottom: 20px;}
        .form-header { padding: 15px 20px; border-bottom: 1px solid #eaeaea; display: flex; justify-content: space-between; align-items: center;}
        .form-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
        .form-body { padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; color: #333; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        .btn-submit { width: 100%; padding: 12px; background-color: #198754; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; display: block; text-align: center; text-decoration: none;}
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        .btn-icon { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px; color: white; text-decoration: none; border: none; cursor: pointer;}
        .bg-red { background-color: #dc3545; }
        
        .alert { padding: 12px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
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

        <a href="{{ route('pemesanan') }}" class="btn btn-blue" style="margin-bottom: 20px; display: inline-block;">Kembali ke Daftar Pesanan</a>

        <div class="form-card">
            <div class="form-header">
                <h2>Detail Transaksi</h2>
                <span style="background-color: #e9ecef; padding: 5px 10px; border-radius: 4px; font-size: 14px; font-weight: bold;">
                    Order ID: #{{ $pemesanan->id }}
                </span>
            </div>
            <div class="form-body">
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pemesanan->tanggal)->format('d F Y') }}</p>
                <p><strong>Pelanggan:</strong> {{ $pemesanan->pelanggan->nama ?? 'Dihapus' }} ({{ $pemesanan->pelanggan->no_hp ?? '-' }})</p>
            </div>
        </div>

        <div class="form-card">
            <div class="form-header">
                <h2>Tambah Barang</h2>
            </div>
            <div class="form-body">
                <form action="{{ route('detailpemesanan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_pemesanan" value="{{ $pemesanan->id }}">
                    
                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 3;">
                            <label class="form-label">Pilih Barang</label>
                            <select name="id_barang" class="form-control" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_barang }} (Rp {{ number_format($b->harga, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">➕ Tambah ke Pesanan</button>
                </form>
            </div>
        </div>

        <div class="form-card">
            <div class="form-header">
                <h2>Daftar Barang (Keranjang)</h2>
            </div>
            <div class="form-body" style="padding: 0 20px 20px 20px;">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Barang</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th style="text-align: center;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($pemesanan->detailpemesanans as $detail)
                        @php 
                            $subtotal = ($detail->barang->harga ?? 0) * $detail->jumlah; 
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->barang->nama_barang ?? 'Barang Dihapus' }}</td>
                            <td>Rp {{ number_format($detail->barang->harga ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td style="text-align: center;">
                                <form action="{{ route('detailpemesanan.destroy', $detail->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon bg-red" onclick="return confirm('Hapus barang ini?')">🗑</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" style="text-align: right; font-size: 18px;">TOTAL BELANJA:</th>
                            <th colspan="2" style="font-size: 18px; color: #0d6efd;">Rp {{ number_format($total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</body>
</html>