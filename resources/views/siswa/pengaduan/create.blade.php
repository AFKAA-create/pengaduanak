<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengaduan</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .card {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input, select, textarea {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px;
        }

        button {
            background: green;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Tambah Pengaduan</h2>

    @if ($errors->any())
        <div style="color:red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="judul" placeholder="Judul" required>

        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="fasilitas">Fasilitas</option>
            <option value="kebersihan">Kebersihan</option>
            <option value="lainnya">Lainnya</option>
        </select>

        <input type="text" name="lokasi" placeholder="Lokasi" required>

        <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>

        <input type="file" name="foto" required>

        <button type="submit">Kirim</button>
    </form>
</div>

</body>
</html>