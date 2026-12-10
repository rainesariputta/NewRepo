@extends('layout')
@section('title', 'Kamar Hotel')
@section('content')
<h1>{{ \Core\Settings::HOTEL_NAME }}</h1>
<p class="sub">Masukkan uang dan lama menginap untuk melihat kamar yang bisa dipesan.</p>

@error('book')<div class="alert bad">{{ $message }}</div>@enderror

<form method="get" action="{{ route('hotel') }}" class="card">
    <div class="row">
        <div>
            <label for="money">Uang Anda (Rp)</label>
            <input id="money" type="number" name="money" min="0" value="{{ $f['money'] }}">
            @isset($f['errors']['money'])<div class="err">{{ $f['errors']['money'] }}</div>@endisset
        </div>
        <div>
            <label for="nights">Berapa malam?</label>
            <input id="nights" type="number" name="nights" min="1" value="{{ $f['nights'] }}">
            @isset($f['errors']['nights'])<div class="err">{{ $f['errors']['nights'] }}</div>@endisset
        </div>
    </div>
    <button class="btn" type="submit">Cek kamar</button>
</form>

<div class="card">
@if ($f['analysis'] === null)
    <table>
        <thead><tr><th>Kamar</th><th class="num">Harga / malam</th></tr></thead>
        <tbody>
        @foreach ($f['rooms'] as $room)
            <tr><td>{{ $room['name'] }}</td><td class="num">{{ \Core\Money::format($room['price']) }}</td></tr>
        @endforeach
        </tbody>
    </table>
@else
    @if (collect($f['analysis'])->where('affordable', true)->isEmpty())
        <div class="alert bad">Ruangan tidak tersedia untuk anggaran ini. Tambah uang atau kurangi jumlah malam.</div>
    @endif
    <table>
        <thead><tr><th>Kamar</th><th class="num">Harga / malam</th><th class="num">Total {{ $f['nights'] }} malam</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($f['analysis'] as $r)
            <tr>
                <td>{{ $r['name'] }}</td>
                <td class="num">{{ \Core\Money::format($r['price']) }}</td>
                <td class="num">{{ \Core\Money::format($r['total']) }}</td>
                <td>
                    @if ($r['affordable'])<span class="tag ok">Bisa dipesan</span>
                    @else<span class="tag bad">Kurang {{ \Core\Money::format(-$r['gap']) }}</span>@endif
                </td>
                <td class="num">
                    @if ($r['affordable'])
                        <form method="post" action="{{ route('hotel.book') }}">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $r['id'] }}">
                            <input type="hidden" name="money" value="{{ $f['money'] }}">
                            <input type="hidden" name="nights" value="{{ $f['nights'] }}">
                            <button class="btn ghost" type="submit">Pesan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
</div>
@endsection
