<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru</title>
</head>
<body>
    <h1>Daftar Akun Baru</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/register') }}" method="POST">
        @csrf <div>
            <label for="name">Nama Lengkap</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
        </div>
        <div>
            <label for="email">Alamat Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password">Password (Minimal 8 karakter)</label><br>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <label for="password_confirmation">Konfirmasi Password</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <br>
        <button type="submit">DAFTAR SEKARANG</button>
    </form>
    <p>Sudah punya akun? <a href="{{ url('/login') }}">MASUK DI SINI</a></p>
</body>
</html>