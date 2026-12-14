@extends('layout')
@section('title', 'Struk Belanja')
@section('content')
@php($max = \Core\Settings::MAX_ITEMS)
<h1>{{ \Core\Settings::STORE_NAME }}</h1>
<p class="sub">Isi 1 sampai {{ $max }} barang lalu tekan Hitung. Baris kosong diabaikan.</p>

<form method="get" action="{{ route('receipt') }}" class="card">
    @isset($f['errors']['general'])<div class="alert bad">{{ $f['errors']['general'] }}</div>@endisset
    <table>
        <thead><tr><th>#</th><th>Nama barang</th><th>Harga (Rp)</th><th>Jumlah</th></tr></thead>
        <tbody>
        @for ($i = 0; $i < $max; $i++)
            <tr>
                <td>{{ $i + 1 }}</td>
                @foreach (['name' => 'text', 'price' => 'number', 'quantity' => 'number'] as $field => $type)
                    <td>
                        <input type="{{ $type }}" name="items[{{ $i }}][{{ $field }}]"
                               value="{{ $f['rows'][$i][$field] ?? ($field === 'quantity' ? 1 : '') }}">
                        @isset($f['errors']["$i.$field"])<div class="err">{{ $f['errors']["$i.$field"] }}</div>@endisset
                    </td>
                @endforeach
            </tr>
        @endfor
        </tbody>
    </table>
    <p style="margin-top:16px"><button class="btn" type="submit">Hitung</button></p>
</form>

@if ($f['result'])
    @php($r = $f['result'])
    <div class="card">
        <table>
            <thead><tr><th>Barang</th><th class="num">Harga</th><th class="num">Qty</th><th class="num">Jumlah</th></tr></thead>
            <tbody>
            @foreach ($r['items'] as $it)
                <tr><td>{{ $it['name'] }}</td><td class="num">{{ \Core\Money::format($it['price']) }}</td>
                    <td class="num">{{ $it['quantity'] }}</td><td class="num">{{ \Core\Money::format($it['line_total']) }}</td></tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="3">Subtotal</td><td class="num">{{ \Core\Money::format($r['subtotal']) }}</td></tr>
                @if ($r['discount'] > 0)
                    <tr><td colspan="3">Diskon {{ \Core\Settings::DISCOUNT_PERCENT }}%</td><td class="num">- {{ \Core\Money::format($r['discount']) }}</td></tr>
                @endif
                <tr><td colspan="3">PPN {{ \Core\Settings::VAT_PERCENT }}%</td><td class="num">{{ \Core\Money::format($r['tax']) }}</td></tr>
                <tr class="total"><td colspan="3">TOTAL BAYAR</td><td class="num">{{ \Core\Money::format($r['total']) }}</td></tr>
            </tfoot>
        </table>

        <form method="post" action="{{ route('receipt.save') }}" style="margin-top:16px">
            @csrf
            @foreach ($r['items'] as $i => $it)
                <input type="hidden" name="items[{{ $i }}][name]" value="{{ $it['name'] }}">
                <input type="hidden" name="items[{{ $i }}][price]" value="{{ $it['price'] }}">
                <input type="hidden" name="items[{{ $i }}][quantity]" value="{{ $it['quantity'] }}">
            @endforeach
            <button class="btn ghost" type="submit">Simpan ke riwayat</button>
        </form>
    </div>
@endif
@endsection
