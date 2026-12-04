<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WaliController extends Controller
{
    /**
     * Dashboard Utama Wali Murid.
     */
    public function showAnak($id)
    {
        $wali = Auth::user();
        $anak = $wali->anak()->where('anak.id_anak', $id)->with(['rapor.periode'])->firstOrFail();

        return view('wali.anak', compact('wali', 'anak'));
    }

    public function updateAnak(Request $request, $id)
    {
        $wali = Auth::user();
        $anak = $wali->anak()->where('anak.id_anak', $id)->firstOrFail();
        $data = $request->validate([
            'nama_anak' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string|max:2000',
            'nama_panggilan' => 'nullable|string|max:255',
            'usia' => 'nullable|string|max:255',
            'berat_badan' => 'nullable|string|max:255',
            'tinggi_badan' => 'nullable|string|max:255',
            'lingkar_kepala' => 'nullable|string|max:255',
            'anak_ke' => 'nullable|integer|min:1|max:25',
            'jumlah_saudara' => 'nullable|integer|min:0|max:25',
            'cita_cita' => 'nullable|string|max:255',
            'hobby' => 'nullable|string|max:255',
            'riwayat_penyakit' => 'nullable|string|max:2000',
            'makanan_dihindari' => 'nullable|string|max:2000',
            'minuman_dihindari' => 'nullable|string|max:2000',
            'nama_ayah' => 'nullable|string|max:255', 'ttl_ayah' => 'nullable|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255', 'pendidikan_ayah' => 'nullable|string|max:255',
            'pendapatan_ayah' => 'nullable|string|max:255', 'usia_ayah' => 'nullable|string|max:255',
            'alamat_ayah' => 'nullable|string|max:2000', 'no_hp_ayah' => 'nullable|string|max:50',
            'nama_ibu' => 'nullable|string|max:255', 'ttl_ibu' => 'nullable|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255', 'pendidikan_ibu' => 'nullable|string|max:255',
            'pendapatan_ibu' => 'nullable|string|max:255', 'usia_ibu' => 'nullable|string|max:255',
            'alamat_ibu' => 'nullable|string|max:2000', 'no_hp_ibu' => 'nullable|string|max:50',
        ]);
        $anak->update($data);

        return redirect()->route('wali.anak.show', $anak->id_anak)->with('success', 'Data ananda berhasil diperbarui.');
    }

    public function index()
    {
        /** @var \App\Models\Pengguna $wali */
        $wali = Auth::user();
        $anakList = $wali->anak()->with(['rapor' => function ($query) {
            $query->with('periode')->latest('id_rapor');
        }])->get();

        return view('wali.dashboard', compact('wali', 'anakList'));
    }
}
