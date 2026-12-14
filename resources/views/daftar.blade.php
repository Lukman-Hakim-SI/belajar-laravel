@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<h1 class="h3 mb-3">Menu Hari Ini</h1>

<ul>
@forelse ($menu as $m)
    <li>
        {{ $loop->iteration }}.
        @if ($m['stok'] === 0)
            <s>{{ $m['nama'] }}</s>
        @else
            {{ $m['nama'] }}
        @endif
        - Rp {{ number_format($m['harga'], 0, ',', '.') }}
        @if ($loop->first)
            <strong class="text-danger">TERLARIS</strong>
        @endif
        @if ($m['stok'] === 0)
            <strong>(HABIS)</strong>
        @elseif ($m['stok'] < 10)
            <em>(tinggal {{ $m['stok'] }})</em>
        @endif
    </li>
@empty
    <li>Belum ada menu hari ini.</li>
@endforelse
</ul>

<p>Total menu: {{ count($menu) }}</p>
@endsection