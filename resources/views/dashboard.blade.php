<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat datang di Dashboard!</h1>
    @auth
        <p>Anda telah berhasil login sebagai: {{ Auth::user()->name }}</p>
        {{-- Tambahkan link ke admin dashboard jika user adalah admin --}}
        @if (Auth::user()->role === 'admin')
            <p><a href="{{ route('admin.dashboard') }}">Pergi ke Admin Dashboard</a></p>
        @endif
    @endauth

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>