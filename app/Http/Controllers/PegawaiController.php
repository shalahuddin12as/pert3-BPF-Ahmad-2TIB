<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        // --- Data Statis (Sama seperti sebelumnya) ---
        $nama = 'Ahmad Shalahuddin';
        $tanggalLahir = '2003-04-15';
        $hobi = [
            'Membaca Buku',
            'Coding',
            'Bermain Game',
            'Naik Gunung',
            'Menonton Film'
        ];
        $targetWisuda = '2028-08-31';
        $semesterSaatIni = 3;
        $citaCita = 'Menjadi seorang Software Engineer profesional';

        $umur = Carbon::parse($tanggalLahir)->age;
        $sisaWaktuStudi = Carbon::now()->diffInDays(Carbon::parse($targetWisuda), false);
        
        $infoSemester = '';
        if ($semesterSaatIni <= 3) {
            $infoSemester = 'Masih Awal, Kejar TAK';
        } else {
            $infoSemester = 'Jangan main-main, kurang-kurangi main game!';
        }

        // --- Menyusun data untuk dikirim ke view ---
        $data = [
            'name' => $nama,
            'my_age' => $umur,
            'hobbies' => $hobi,
            'tgl_harus_wisuda' => $targetWisuda,
            'time_to_study_left' => $sisaWaktuStudi,
            'current_semester' => $semesterSaatIni,
            'semester_info' => $infoSemester,
            'future_goal' => $citaCita,
        ];

        // ❗️ PERUBAHAN DI SINI ❗️
        // Kita tidak lagi mengembalikan JSON, tetapi mengirim array $data ke view 'home'
        return view('home', $data);
    }
}