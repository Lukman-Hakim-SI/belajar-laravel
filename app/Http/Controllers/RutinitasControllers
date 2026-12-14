<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RutinitasController extends Controller
{
    public function index()
    {
        $daftarRutinitas = [
            ['waktu' => '05.00', 'kegiatan' => 'Bangun tidur dan salat subuh'],
            ['waktu' => '06.00', 'kegiatan' => 'Olahraga ringan'],
            ['waktu' => '07.00', 'kegiatan' => 'Sarapan'],
            ['waktu' => '08.00', 'kegiatan' => 'Belajar / Bekerja'],
            ['waktu' => '18.00', 'kegiatan' => 'Salat maghrib dan istirahat'],
            ['waktu' => '21.00', 'kegiatan' => 'Tidur malam']
        ];
        return view('rutinitas', compact('daftarRutinitas'));
    }
}