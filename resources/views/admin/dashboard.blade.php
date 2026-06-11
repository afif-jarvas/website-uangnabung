<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Selamat datang di Admin Dashboard!</h1>
    <p>Di sini Anda bisa mengelola konten web.</p>

    <ul>
        <li><a href="#">Kelola Pengguna</a></li>
        <li><a href="#">Edit Artikel</a></li>
        <li><a href="#">Pengaturan Situs</a></li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>