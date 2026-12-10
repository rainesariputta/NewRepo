<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Latihan Laravel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<nav><div class="in">
    <a class="brand" href="{{ route('receipt') }}">Latihan Laravel</a>
    <a href="{{ route('receipt') }}">Struk Belanja</a>
    <a href="{{ route('hotel') }}">Kamar Hotel</a>
    <a href="{{ route('numbers') }}">Ganjil Genap</a>
    <a href="{{ route('practice') }}">Latihan Dasar</a>
    <a href="{{ route('history') }}">Riwayat</a>
</div></nav>
<main>
    @if (session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
