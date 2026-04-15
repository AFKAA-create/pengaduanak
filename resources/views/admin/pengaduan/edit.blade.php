<form action="{{ route('pengaduan.update', $pengaduan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $pengaduan->nama }}">
    <input type="text" name="judul" value="{{ $pengaduan->judul }}">

    <button type="submit">Update</button>
</form>