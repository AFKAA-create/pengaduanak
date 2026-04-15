<h2>Tambah Pengaduan</h2>

{{-- INI TARUH DI SINI --}}
@if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- BARU FORM --}}
<form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <select name="kategori" required>
    <option value="">-- Pilih Kategori --</option>
    <option value="fasilitas">Fasilitas</option>
    <option value="kebersihan">Kebersihan</option>
    <option value="lainnya">Lainnya</option>
</select>
<br><br>

    <input type="text" name="judul" placeholder="Judul"><br><br>

    <input type="file" name="foto"><br><br>

    <button type="submit">Kirim</button>
</form>