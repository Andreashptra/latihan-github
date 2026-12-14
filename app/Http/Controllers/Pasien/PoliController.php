<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function dashboard()
    {
        $pendaftarans = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas' => fn ($query) => $query
                    ->with('detailPeriksas.obat')
                    ->orderByDesc('tgl_periksa'),
            ])
            ->latest()
            ->get();

        $jumlahMenunggu = $pendaftarans->filter(fn ($pendaftaran) => $pendaftaran->periksas->isEmpty())->count();
        $jumlahSelesai = $pendaftarans->count() - $jumlahMenunggu;

        return view('pasien.dashboard', compact('pendaftarans', 'jumlahMenunggu', 'jumlahSelesai'));
    }

    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwals = JadwalPeriksa::with('dokter', 'dokter.poli')
            ->where('status', 'aktif')
            ->get();

        return view('pasien.daftar', compact('user', 'polis', 'jadwals'));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_poli' => ['required', 'exists:poli,id'],
            'id_jadwal' => ['required', 'exists:jadwal_periksa,id'],
            'keluhan' => ['nullable', 'string'],
        ]);

        $jadwal = JadwalPeriksa::where('status', 'aktif')->findOrFail($validated['id_jadwal']);
        abort_unless($jadwal->dokter?->id_poli == $validated['id_poli'], 422);

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $jadwal->id)->count();

        DaftarPoli::create([
            'id_pasien' => Auth::id(),
            'id_jadwal' => $jadwal->id,
            'keluhan' => $validated['keluhan'] ?? null,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()->route('pasien.daftar')->with('success', 'Berhasil mendaftar ke poli.');
    }
}
