<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register Siswa</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.card {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.card h2 {
    text-align: center;
    margin-bottom: 20px;
}

.input-group {
    margin-bottom: 15px;
}

.input-group input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
}

.input-group input:focus {
    border-color: #16a34a;
}

.btn {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #16a34a;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.btn:hover {
    background: #15803d;
}

.error {
    color: red;
    font-size: 14px;
    margin-bottom: 10px;
    text-align: center;
}

.link {
    text-align: center;
    margin-top: 15px;
}

.link a {
    text-decoration: none;
    color: #0c4692;
}
</style>
</head>

<body>

<div class="card">
    <h2>Register Siswa</h2>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <div class="input-group">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
        </div>

        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn">Register</button>
    </form>

    <div class="link">
        <a href="/login">Sudah punya akun? Login</a>
    </div>
</div>

</body>
</html>
