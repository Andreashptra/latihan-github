<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $pendaftarans = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas' => fn ($query) => $query
                    ->with('detailPeriksas.obat')
                    ->orderByDesc('tgl_periksa'),
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', compact('pendaftarans'));
    }

    public function show($id)
    {
        $pendaftaran = DaftarPoli::where('id_pasien', Auth::id())
            ->whereHas('periksas')
            ->with([
                'pasien',
                'jadwalPeriksa.dokter.poli',
                'periksas' => fn ($query) => $query
                    ->with('detailPeriksas.obat')
                    ->orderByDesc('tgl_periksa'),
            ])
            ->findOrFail($id);

        $periksa = $pendaftaran->periksas->first();
        abort_if(! $periksa, 404);

        return view('pasien.riwayat.show', compact('pendaftaran', 'periksa'));
    }
}
