<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - KAY-A</title>
</head>
<body>
    <h1>Selamat Datang, {{ Auth::user()->username }}!</h1>
    <p>Ini adalah halaman profil Anda.</p>
    
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    
    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
</body>
</html>