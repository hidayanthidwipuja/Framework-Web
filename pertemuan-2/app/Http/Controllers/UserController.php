<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Kita buat sebuah fungsi/method untuk menampilkan profil
    public function showProfile()
    {
        // 1. Siapkan data yang ingin ditampilkan
        $nama = 'Hidayanthi Dwi Puja';
        $pekerjaan = 'Web Developer';
        $skills = ['PHP', 'Laravel', 'JavaScript', 'CSS'];

        // 2. Kirim data tersebut ke view 'home'
        return view('home', [
            'nama_pengguna' => $nama,
            'pekerjaan_pengguna' => $pekerjaan,
            'skills_pengguna' => $skills
        ]);
    }
}