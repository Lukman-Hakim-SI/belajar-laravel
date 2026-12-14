<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PesanController extends Controller
{
    private array $daftarMenu = ['Nasi Goreng', 'Mie Ayam', 'Es Teh', 'Soto Ayam'];

    public function create()
    {
        return view('pesan', ['daftarMenu' => $this->daftarMenu]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'min:3', 'max:50'],
            'email'   => ['required', 'email'],
            'telepon' => ['required', 'numeric', 'digits_between:10,13'],
            'menu'    => ['required', 'in:' . implode(',', $this->daftarMenu)],
            'jumlah'  => ['required', 'integer', 'min:1', 'max:20'],
            'metode'  => ['required', 'in:Tunai,Transfer,QRIS'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            // Pesan untuk Nama
            'nama.required'          => 'Nama wajib diisi, ya.',
            'nama.min'               => 'Nama minimal :min huruf.',
            'nama.max'               => 'Nama maksimal :max huruf.',

            // Pesan untuk Email
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email belum benar.',

            // Pesan untuk Telepon
            'telepon.required'       => 'Nomor telepon wajib diisi.',
            'telepon.numeric'        => 'Nomor telepon harus berupa angka.',
            'telepon.digits_between' => 'Nomor telepon harus 10 sampai 13 digit.',

            // Pesan untuk Menu
            'menu.required'          => 'Menu wajib dipilih.',
            'menu.in'                => 'Menu yang dipilih tidak tersedia.',

            // Pesan untuk Jumlah
            'jumlah.required'        => 'Jumlah pesanan wajib diisi.',
            'jumlah.integer'         => 'Jumlah harus berupa angka.',
            'jumlah.min'             => 'Minimal pesanan :min porsi.',
            'jumlah.max'             => 'Maksimal :max porsi per pesanan.',

            // Pesan untuk Metode Pembayaran
            'metode.required'        => 'Pilih metode pembayaran.',
            'metode.in'              => 'Metode pembayaran tidak tersedia.',
        ]);

        return redirect()->route('pesan.create')->with('success',
            "Terima kasih, {$validated['nama']}! Pesanan "
            . "{$validated['jumlah']} porsi {$validated['menu']} kami catat.");
    }
}