<td>
    <!-- DETAIL -->
    <a href="{{ route('siswa.pengaduan.show', $item->id) }}" class="btn btn-edit">
        Detail
    </a>

    <!-- HAPUS -->
    <form action="{{ route('siswa.pengaduan.destroy', $item->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-hapus" onclick="return confirm('Yakin hapus?')">
            Hapus
        </button>
    </form>
</td>