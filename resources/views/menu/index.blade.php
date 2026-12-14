@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<h1 class="h3 mb-4">Daftar Menu</h1>

<div class="row g-3">
    @foreach ($daftarMenu as $m)
    <div class="col-12 col-md-6 col-lg-4">
        <x-kartu-menu :judul="$m['nama']" :harga="$m['harga']"
                      :tersedia="$m['tersedia']"
                      :href="route('menu.show', $m['id'])">
            {{ $m['deskripsi'] }}
        </x-kartu-menu>
    </div>
    @endforeach
</div>

<div class="table-responsive mt-4">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Menu</th>
                <th>Status</th>
                <th class="text-end">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarMenu as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m['nama'] }}</td>
                <td>{{ $m['tersedia'] ? 'Tersedia' : 'Habis' }}</td>
                <td class="text-end">Rp {{ number_format($m['harga'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection