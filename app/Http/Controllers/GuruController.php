<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\HeadRaport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    /**
     * Dashboard Utama Guru / Pendidik.
     */
    public function index()
    {
        $guru = Auth::user();
        $kelompok = str_contains(strtolower($guru->kode_login . ' ' . $guru->nama_lengkap), 'tata')
            || in_array(strtolower($guru->kode_login), ['g001', 'guru'])
            ? 'KB'
            : 'TK';

        $daftarSiswa = Anak::whereRaw('UPPER(kelompok) LIKE ?', [$kelompok . '%'])
            ->orderBy('nama_anak', 'asc')
            ->get();
        $totalSiswa = $daftarSiswa->count();
        $raporSaya = HeadRaport::where('dibuat_oleh', $guru->id_pengguna)->count();

        return view('guru.dashboard', compact('guru', 'totalSiswa', 'raporSaya', 'daftarSiswa', 'kelompok'));
    }
}
