@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <h1>Hubungi Kami</h1>
    <p>WhatsApp: 0812-0000-0000</p>
    <p>Email: warung123@gmail.com<P>

    <x-notifikasi tipe="success" pesan="Pesanan berhasil dicatat." />
    <x-notifikasi tipe="warning" pesan="Stok hampir habis." />
    <x-notifikasi tipe="danger" pesan="Nama wajib diisi." />

    <button type="button" class="btn btn-danger mt-3" data-bs-toggle="modal"
            data-bs-target="#modalSyarat">Syarat dan Ketentuan</button>

    <div class="modal fade" id="modalSyarat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Pesanan diproses setelah konfirmasi. Gratis ongkir untuk jarak sampai 3 km.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>console.log('Halaman kontak dimuat');</script>
@endpush