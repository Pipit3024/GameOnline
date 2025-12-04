<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk • Gamestore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; }
        body, html {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        }

        .card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 28px;
            width: 100%;
            max-width: 440px;
            padding: 2.8rem 2.2rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.12);
            text-align: center;
        }

        .title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 0.5rem;
        }
        .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        label {
            display: block;
            text-align: left;
            color: #374151;
            font-weight: 600;
            font-size: 0.92rem;
            margin-bottom: 0.5rem;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.95rem 1.2rem;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            color: #1e293b;
            font-size: 0.98rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.15);
        }
        input::placeholder, textarea::placeholder { color: #94a3b8; }

        .current-image {
            margin: 0.8rem 0 1.5rem;
            text-align: center;
        }
        .current-image img {
            max-width: 180px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 1rem;
            background: #3b82f6;
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 25px rgba(59,130,246,0.25);
            margin-bottom: 0.8rem;
        }
        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-3px);
        }

        .btn-secondary {
            width: 100%;
            padding: 1rem;
            background: #e2e8f0;
            color: #475569;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            border-radius: 14px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-secondary:hover {
            background: #cbd5e1;
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 2.2rem;
            color: #94a3b8;
            font-size: 0.78rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1 class="title">Edit Produk</h1>
        <p class="subtitle">Perbarui informasi produk</p>

        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Nama Produk</label>
            <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}" required placeholder="Nama produk">

            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}" {{ old('kategori_id', $produk->kategori_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>

            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" required min="0">

            <label>Stock Produk</label>
            <input type="number" name="stock" value="{{ old('stock', $produk->stock) }}" required min="0">

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" placeholder="Deskripsi produk...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

            <label>Foto Saat Ini</label>
            <div class="current-image">
                @if ($produk->foto)
                    <img src="{{ asset('storage/' . $produk->foto) }}" alt="Foto produk">
                @else
                    <p class="text-gray-500 text-sm">Belum ada foto</p>
                @endif
            </div>

            <label>Ganti Foto (kosongkan jika tidak ingin ganti)</label>
            <input type="file" name="foto" accept="image/*">

            <label>Link Itch.io</label>
            <input type="text" name="link_itch" 
            value="{{ old('link_itch', $produk->link_itch) }}"
            placeholder="https://itch.io/...">


            <button type="submit" class="btn-primary mt-3">Update Produk</button>
            <a href="{{ route('admin.produk.index') }}" class="btn-secondary">Batal</a>
        </form>

        <div class="footer">
            © 2025 Gamestore. Dibuat dengan Laravel
        </div>
    </div>
</div>

</body>
</html>