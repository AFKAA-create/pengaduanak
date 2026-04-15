<h2>Detail Pengaduan</h2>

<p><b>Judul:</b> {{ $pengaduan->judul }}</p>
<p><b>Kategori:</b> {{ $pengaduan->kategori }}</p>
<p><b>Lokasi:</b> {{ $pengaduan->lokasi }}</p>
<p><b>Deskripsi:</b> {{ $pengaduan->deskripsi }}</p>
<p><b>Status:</b> {{ $pengaduan->status }}</p>

<img src="{{ asset('storage/'.$pengaduan->foto) }}" width="200">

<br><br>
<a href="{{ route('siswa.pengaduan.index') }}">Kembali</a>