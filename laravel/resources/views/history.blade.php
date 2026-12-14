@extends('layout')
@section('title', 'Riwayat')
@section('content')
<h1>Riwayat</h1>
<p class="sub">50 hasil terakhir yang disimpan (struk dan pemesanan kamar).</p>
<div class="card">
@if ($records->isEmpty())
    <p class="sub">Belum ada data. Hitung struk atau pesan kamar lalu simpan.</p>
@else
    <table>
        <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="num">Total</th></tr></thead>
        <tbody>
        @foreach ($records as $r)
            <tr>
                <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $r->type === 'receipt' ? 'Struk' : 'Kamar' }}</td>
                <td>{{ $r->label }}</td>
                <td class="num">{{ \Core\Money::format($r->total) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
</div>
@endsection
