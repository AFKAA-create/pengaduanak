<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            background: #2c6cb0;
            color: white;
            height: 100vh;
            padding: 20px;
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
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: linear-gradient(135deg, #2c6cb0, #4299e1);
            color: white;
            padding: 20px;
            border-radius: 12px;
        }

        .table {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        table {
            width: 100%;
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
        }

        .selesai { background: green; }
        .proses { background: orange; }
        .menunggu { background: gray; }
        .ditolak { background: red; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🏠 Menu</h2>

    <p>Login:<br><b>{{ session('user_name') }}</b></p>

    <div class="menu">
        @yield('menu')
    </div>

    <a href="{{ route('logout') }}"
       style="display:block;margin-top:20px;padding:10px;background:red;color:white;text-align:center;">
        Logout
    </a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>