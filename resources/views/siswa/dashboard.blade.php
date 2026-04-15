<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f1f5f9;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background: #16a34a;
            color: white;
            height: 100vh;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .menu a {
            display: block;
            padding: 10px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .menu a.active {
            background: #15803d;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
        }

        .card {
            background: linear-gradient(135deg, #16a34a, #4ade80);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .card h3 {
            font-size: 13px;
            margin: 0;
        }

        .card h1 {
            margin-top: 10px;
        }

        .table {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        thead {
            background: #e2e8f0;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
        }

        .menunggu { background: gray; }
        .proses { background: orange; }
        .selesai { background: green; }
        .ditolak { background: red; }

        .btn {
            color: blue;
            text-decoration: none;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🎓 Menu Siswa</h2>

    <p>Login:<br><b>{{ session('user_name') }}</b></p>

    <div class="menu">
        <a href="{{ route('siswa.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('siswa.pengaduan.index') }}">Pengaduan Saya</a>
        <a href="{{ route('siswa.pengaduan.create') }}">Buat Pengaduan</a>
    </div>

    <a href="{{ route('logout') }}"
       style="display:block; margin-top:20px; padding:10px; background:red; color:white; text-align:center; border-radius:6px;">
        Logout
    </a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2>📊 Dashboard Siswa</h2>

    <div class="cards">
        <div class="card">
            <h3>Total</h3>
            <h1>{{ $total }}</h1>
        </div>

        <div class="card">
            <h3>Menunggu</h3>
            <h1>{{ $menunggu }}</h1>
        </div>

        <div class="card">
            <h3>Diproses</h3>
            <h1>{{ $proses }}</h1>
        </div>

        <div class="card">
            <h3>Selesai</h3>
            <h1>{{ $selesai }}</h1>
        </div>

        <div class="card">
            <h3>Ditolak</h3>
            <h1>{{ $ditolak }}</h1>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table">
        <h3>📌 Pengaduan Terakhir</h3>

        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latest as $item)
                <tr>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $item->status }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('siswa.pengaduan.show', $item->id) }}" class="btn">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">Belum ada pengaduan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>