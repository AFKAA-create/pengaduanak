<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f4f6f9;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background: #2c6cb0;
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
            background: #1a4f8b;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        .card {
            background: linear-gradient(135deg, #2c6cb0, #4299e1);
            color: white;
            padding: 20px;
            border-radius: 12px;
        }

        .card h3 {
            margin: 0;
            font-size: 14px;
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

        .selesai { background: green; }
        .proses { background: orange; }
        .menunggu { background: gray; }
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
    <h2>🏠 Menu Admin</h2>

    <p>Login:<br><b>{{ session('user_name') }}</b></p>

    <div class="menu">
        <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('admin.pengaduan.index') }}">Data Pengaduan</a>
    </div>

    <a href="{{ route('logout') }}" 
       style="display:block; margin-top:20px; padding:10px; background:red; color:white; text-align:center; border-radius:6px;">
        Logout
    </a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2>📊 Dashboard Admin</h2>

    <div class="cards">
        <div class="card">
            <h3>Total Pengaduan</h3>
            <h1>{{ $total ?? 0 }}</h1>
        </div>

        <div class="card">
            <h3>Menunggu</h3>
            <h1>{{ $menunggu ?? 0 }}</h1>
        </div>

        <div class="card">
            <h3>Diproses</h3>
            <h1>{{ $proses ?? 0 }}</h1>
        </div>

        <div class="card">
            <h3>Selesai</h3>
            <h1>{{ $selesai ?? 0 }}</h1>
        </div>

        <div class="card">
            <h3>Ditolak</h3>
            <h1>{{ $ditolak ?? 0 }}</h1>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table">
        <h3>🔄 Pengaduan Terbaru</h3>

        <table>
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latest ?? [] as $item)
                <tr>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->judul ?? '-' }}</td>
                    <td>{{ $item->created_at ? date('d M Y', strtotime($item->created_at)) : '-' }}</td>
                    <td>
                        <span class="badge {{ $item->status ?? 'menunggu' }}">
                            {{ ucfirst($item->status ?? 'menunggu') }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.pengaduan.show', $item->id) }}" class="btn">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">
                        🔍 Tidak ada data pengaduan terbaru
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>