<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; }
        .container { width: 90%; max-width: 1200px; margin: 30px auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: #fff; font-size: 14px; }
        .btn-blue { background-color: #0d6efd; }
        .form-card { background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border: 1px solid #eaeaea; }
        .form-header { padding: 15px 20px; border-bottom: 1px solid #eaeaea; }
        .form-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
        .form-body { padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; color: #333; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        .btn-submit { width: 100%; padding: 12px; background-color: #0d6efd; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; display: block; text-align: center; text-decoration: none;}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('barang') }}" class="btn btn-blue">Kembali ke Daftar</a>
        </div>

        <div class="form-card">
            <div class="form-header">
                <h2>Detail Barang</h2>
            </div>
            <div class="form-body">
                <div class="form-group">
                    <label class="form-label">Foto Barang</label>
                    <div style="background-color: #e9ecef; padding: 10px; border-radius: 4px; text-align: center;">
                        @if($barang->foto)
                            <img src="{{ asset('images/' . $barang->foto) }}" alt="Foto Barang" style="max-width: 250px; border-radius: 4px;">
                        @else
                            <p style="margin: 0; color: #6c757d;">Tidak ada foto</p>
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Barang</label>
                    <div class="form-control" style="background-color: #e9ecef;">{{ $barang->nama_barang }}</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <div class="form-control" style="background-color: #e9ecef; min-height: 60px;">{{ $barang->deskripsi ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga</label>
                    <div class="form-control" style="background-color: #e9ecef;">Rp {{ number_format($barang->harga, 0, ',', '.') }}</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Sisa Stok</label>
                    <div class="form-control" style="background-color: #e9ecef;">{{ $barang->stok }} Pcs</div>
                </div>

                <a href="{{ route('barang.edit', $barang->id) }}" class="btn-submit" style="margin-top: 20px;">Edit Data Ini</a>
            </div>
        </div>
    </div>
</body>
</html>