@extends('layout')
@section('title', 'Latihan Dasar')
@section('content')
@php($v = $f['values'])
<h1>Latihan Dasar</h1>
<p class="sub">Padanan base2, base4, dan base5 dari latihan Python.</p>

<form method="get" action="{{ route('practice') }}">
    <div class="card">
        <h3>1. Operator perbandingan</h3>
        <div class="row">
            <div><label for="x">X</label><input id="x" type="number" name="x" value="{{ $v['x'] }}"></div>
            <div><label for="y">Y</label><input id="y" type="number" name="y" value="{{ $v['y'] }}"></div>
        </div>
        <table><tbody>
        @foreach ($f['compare'] as $expression => $result)
            <tr><td>{{ $expression }}</td><td><span class="tag {{ $result ? 'ok' : 'bad' }}">{{ $result ? 'True' : 'False' }}</span></td></tr>
        @endforeach
        </tbody></table>
    </div>

    <div class="card">
        <h3>2. Penjumlahan bertahap (a = a + langkah)</h3>
        <div class="row">
            <div><label for="start">Nilai awal</label><input id="start" type="number" name="start" value="{{ $v['start'] }}"></div>
            <div><label for="step">Langkah</label><input id="step" type="number" name="step" value="{{ $v['step'] }}"></div>
            <div><label for="times">Diulang (kali)</label><input id="times" type="number" name="times" min="0" max="50" value="{{ $v['times'] }}"></div>
        </div>
        <p>{{ implode(' → ', $f['steps']) }}</p>
    </div>

    <div class="card">
        <h3>3. Bilangan genap (perulangan while)</h3>
        <div class="row">
            <div><label for="from">Dari</label><input id="from" type="number" name="from" min="0" value="{{ $v['from'] }}"></div>
            <div><label for="to">Sampai</label><input id="to" type="number" name="to" min="0" value="{{ $v['to'] }}"></div>
        </div>
        <p>{{ implode(', ', $f['evens']) ?: '(tidak ada)' }}</p>
    </div>

    <button class="btn" type="submit">Hitung ulang</button>
</form>
@endsection
