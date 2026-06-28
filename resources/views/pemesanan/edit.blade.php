<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan</title>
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
        .btn-submit { width: 100%; padding: 12px; background-color: #0d6efd; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('pemesanan') }}" class="btn btn-blue">Kembali ke Daftar</a>
        </div>
        <div class="form-card">
            <div class="form-header">
                <h2>Edit Data Pemesanan</h2>
            </div>
            <div class="form-body">
                <form action="{{ route('pemesanan.update', $pemesanan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Nama Pelanggan</label>
                        <select name="id_pelanggan" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggan as $plg)
                                <option value="{{ $plg->id }}" {{ $pemesanan->id_pelanggan == $plg->id ? 'selected' : '' }}>
                                    {{ $plg->nama }} ({{ $plg->no_hp }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Pesanan</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ $pemesanan->tanggal }}" required>
                    </div>
                    <button type="submit" class="btn-submit">Update Data Pemesanan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>