<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-tambah {
            background: #2ecc71;
        }

        .btn-logout {
            background: #e74c3c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #2c3e50;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        img {
            border-radius: 6px;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
        }

        .menunggu { background: orange; }
        .proses { background: blue; }
        .selesai { background: green; }

        .aksi a {
            margin: 0 3px;
        }

        .btn-detail { background: #3498db; }
        .btn-hapus { background: #e74c3c; }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <div class="header">
            <h2>📋 Dashboard Pengaduan Siswa</h2>

            <div>
                <a href="#" class=" btn-tambah"></a>
                <a href="{{ route('siswa.pengaduan.create') }}" class="btn btn-tambah">+ Tambah</a>
                
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengaduans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>

                    <td>
                        <span class="badge {{ $item->status }}">
                            {{ $item->status }}
                        </span>
                    </td>

                    <td>
                        <img src="{{ asset('storage/'.$item->foto) }}" width="70">
                    </td>

                    <td class="aksi">
                       <a href="{{ route('siswa.pengaduan.show', $item->id) }}" class="btn btn-edit">
                            Detail
                        </a>

                     <form action="{{ route('siswa.pengaduan.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus" onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5">Belum ada pengaduan</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

</body>
</html>