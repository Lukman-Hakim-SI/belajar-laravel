<h1>{{ $warung }}</h1>
<p>Pemilik: {{ $nama }}</p>

@if ($buka)
    <p>Status: BUKA ({{ $jamBuka }})</p>
@else
    <p>Status: TUTUP, sampai jumpa besok!</p>
@endif

{{-- Komentar Blade tidak tampil di HTML --}}
<p>Tahun: {{ date('Y') }}</p>
<p>Slogan: {{ $slogan ?? 'Murah, enak, dan ramah' }}</p>