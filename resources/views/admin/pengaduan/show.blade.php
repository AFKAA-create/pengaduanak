@if(session('success'))
    <p style="color: green; font-weight: bold; text-align:center;">
        {{ session('success') }}
    </p>
@endif

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>

    <style>
        body {
            font-family: sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 700px;
            margin: auto;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
        }

        textarea, select {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .btn {
            background: blue;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 10px;
            color: blue;
        }

        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .menunggu { background: gray; color: white; }
        .proses { background: orange; color: white; }
        .selesai { background: green; color: white; }
        .ditolak { background: red; color: white; }
    </style>
</head>
<body>

<a href="{{ route('admin.pengaduan.index') }}" class="btn-back">← Kembali</a>

<div class="card">

    <h2>Detail Pengaduan</h2>

    <p><b>Nama:</b> {{ $pengaduan->user->name }}</p>
    <p><b>Judul:</b> {{ $pengaduan->judul }}</p>
    <p><b>Kategori:</b> {{ $pengaduan->kategori }}</p>
    <p><b>Lokasi:</b> {{ $pengaduan->lokasi }}</p>
    <p><b>Deskripsi:</b> {{ $pengaduan->deskripsi }}</p>

    <hr>

    <h3>Tanggapan Admin</h3>

    @if($pengaduan->tanggapan_admin)
        <p>{{ $pengaduan->tanggapan_admin }}</p>
    @else
        <p style="color: gray;">Belum ada tanggapan</p>
    @endif

    <hr>

    <h3>Tanggapan Admin</h3>
    @if($pengaduan->tanggapan_admin)
        <p>{{ $pengaduan->tanggapan_admin }}</p>
    @else
        <p style="color: gray;">Belum ada tanggapan</p>
    @endif

    <p>
        <b>Status Sekarang:</b>
        <span class="status {{ $pengaduan->status }}">
            {{ $pengaduan->status }}
        </span>
    </p>

    <hr>

    <h3>Tanggapi Pengaduan</h3>

    <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
        @csrf
        @method('PUT')

      <div class="form-group">
    <label>Status</label>

    <select name="status" required>
    <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
    <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Proses</option>
    <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
    <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
</select>
</div>

        <div class="form-group">
            <label>Tanggapan Admin</label>
            <textarea name="tanggapan_admin" rows="4" required>{{ $pengaduan->tanggapan_admin }}</textarea>
        </div>

        <button type="submit" class="btn">Simpan</button>
    </form>

</div>

</body>
</html>