<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function beranda()
    {
        return view('beranda');
    }

    public function profil()
    {
        return view('profil');
    }

    public function kegiatan()
    {
        $kegiatan = [
            ['judul' => 'Belajar Dasar Robotik', 'tanggal' => '2026-10-05', 'deskripsi' => 'Belajar tentang robotik, cara kerja robot dan komponen-komponennya.'],
            ['judul' => 'Pemrograman Robot', 'tanggal' => '2026-10-06', 'deskripsi' => 'Belajar pemrograman robot agar robot dapat bergerak dan menjalankan perintah.'],
            ['judul' => 'Merakit Robot SPM NXT Brick', 'tanggal' => '2026-10-07', 'deskripsi' => 'Merakit robot SPM NXT Brick.'],
            ['judul' => 'komponen Arduino', 'tanggal' => '2026-10-08', 'deskripsi' => 'Mempelajari komponen-komponen yang digunakan dalam Arduino'],
            ['judul' => 'Desain Mekanik Robot', 'tanggal' => '2026-10-09', 'deskripsi' => 'Belajar desain mekanik robot yang dapat bergerak dan melakukan tugas lainnya.'],
        ];

        return view('kegiatan', compact('kegiatan'));
    }

    public function kontak()
    {
        return view('kontak');
    }
}