<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title') - Laravel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<nav><div class="in">
    <a class="brand" href="{{ route('receipt') }}">Laravel</a>
    <a href="{{ route('receipt') }}" @class(['on' => request()->routeIs('receipt*')])>Struk Belanja</a>
    <a href="{{ route('hotel') }}" @class(['on' => request()->routeIs('hotel*')])>Kamar Hotel</a>
    <a href="{{ route('numbers') }}" @class(['on' => request()->routeIs('numbers')])>Ganjil Genap</a>
    <a href="{{ route('practice') }}" @class(['on' => request()->routeIs('practice')])>Dasar</a>
    <a href="{{ route('history') }}" @class(['on' => request()->routeIs('history')])>Riwayat</a>
</div></nav>
<main>
    @if (session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
