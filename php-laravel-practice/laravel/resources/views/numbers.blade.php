@extends('layout')
@section('title', 'Ganjil Genap')
@section('content')
<h1>Ganjil Genap</h1>
<p class="sub">Genap habis dibagi 2, ganjil tidak. Di kode dipakai <code>($n &amp; 1) === 0</code> supaya bilangan negatif juga benar.</p>

<form method="get" action="{{ route('numbers') }}" class="card">
    <h3>1. Cek satu angka</h3>
    <div class="row"><div>
        <label for="number">Angka</label>
        <input id="number" type="number" name="number" value="{{ $f['number'] }}">
        @isset($f['errors']['number'])<div class="err">{{ $f['errors']['number'] }}</div>@endisset
    </div></div>
    @if ($f['single'])
        <p class="angka"><span class="big">{{ $f['single']['number'] }}</span> adalah bilangan
            <span class="tag {{ $f['single']['parity'] === 'Genap' ? 'ok' : 'bad' }}">{{ $f['single']['parity'] }}</span></p>
    @endif
    <button class="btn" type="submit">Cek</button>
</form>

<form method="get" action="{{ route('numbers') }}" class="card">
    <h3>2. Pisahkan ganjil dan genap dalam rentang</h3>
    <div class="row">
        <div><label for="from">Dari</label><input id="from" type="number" name="from" value="{{ $f['from'] }}"></div>
        <div><label for="to">Sampai</label><input id="to" type="number" name="to" value="{{ $f['to'] }}"></div>
    </div>
    @isset($f['errors']['range'])<div class="err">{{ $f['errors']['range'] }}</div>@endisset
    @if ($f['range'])
        <table>
            <tr><th>Ganjil ({{ count($f['range']['odd']) }} angka)</th><td>{{ implode(', ', $f['range']['odd']) ?: '-' }}</td></tr>
            <tr><th>Jumlah ganjil</th><td>{{ $f['range']['odd_sum'] }}</td></tr>
            <tr><th>Genap ({{ count($f['range']['even']) }} angka)</th><td>{{ implode(', ', $f['range']['even']) ?: '-' }}</td></tr>
            <tr><th>Jumlah genap</th><td>{{ $f['range']['even_sum'] }}</td></tr>
        </table>
    @endif
    <p><button class="btn" type="submit">Pisahkan</button></p>
</form>

<form method="get" action="{{ route('numbers') }}" class="card">
    <h3>3. Cek plat nomor (ganjil-genap lalu lintas, versi sederhana)</h3>
    <div class="row">
        <div><label for="plate">Plat nomor</label><input id="plate" type="text" name="plate" placeholder="B 1234 ABC" maxlength="15" value="{{ $f['plateText'] }}"></div>
        <div><label for="date">Tanggal</label><input id="date" type="date" name="date" value="{{ $f['date'] }}"></div>
    </div>
    @isset($f['errors']['plate'])<div class="err">{{ $f['errors']['plate'] }}</div>@endisset
    @if ($f['plate'])
        <p>Plat <strong>{{ $f['plate']['plate'] }}</strong>: angka terakhir {{ $f['plate']['digit'] }} ({{ $f['plate']['plate_parity'] }}).
           Tanggal {{ $f['plate']['date_label'] }} adalah tanggal {{ $f['plate']['date_parity'] }} ({{ $f['plate']['day'] }}).</p>
        <p><span class="tag {{ $f['plate']['allowed'] ? 'ok' : 'bad' }}">{{ $f['plate']['allowed'] ? 'Boleh lewat' : 'Tidak boleh lewat' }}</span></p>
    @endif
    <p class="sub">Aturan: plat ganjil lewat di tanggal ganjil, plat genap di tanggal genap. Jam berlaku, hari libur, dan kendaraan yang dikecualikan tidak dihitung.</p>
    <button class="btn" type="submit">Cek plat</button>
</form>
@endsection
