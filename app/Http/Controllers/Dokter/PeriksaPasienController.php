<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function dashboard()
    {
        $daftarPasien = $this->daftarPasienDokter();
        $jumlahMenunggu = $daftarPasien->filter(fn ($daftar) => $daftar->periksas->isEmpty())->count();
        $jumlahSelesai = $daftarPasien->count() - $jumlahMenunggu;

        return view('dokter.dashboard', compact('daftarPasien', 'jumlahMenunggu', 'jumlahSelesai'));
    }

    public function index()
    {
        $daftarPasien = $this->daftarPasienDokter();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    private function daftarPasienDokter()
    {
        return DaftarPoli::with(['pasien', 'jadwalPeriksa.dokter.poli', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) {
                $query->where('id_dokter', Auth::id());
            })
            ->orderBy('no_antrian')
            ->get();
    }

    public function create($id)
    {
        $daftarPoli = DaftarPoli::whereHas('jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->with(['pasien', 'jadwalPeriksa.dokter.poli'])->findOrFail($id);

        abort_if($daftarPoli->periksas()->exists(), 409, 'Pemeriksaan untuk pasien ini sudah tercatat.');

        $obats = Obat::orderBy('nama_obat')->get();

        return view('dokter.periksa-pasien.create', compact('daftarPoli', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_daftar_poli' => ['required', 'integer', 'exists:daftar_poli,id'],
            'obat_json' => ['required', 'json'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        $daftarPoli = DaftarPoli::whereHas('jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->findOrFail($validated['id_daftar_poli']);

        if ($daftarPoli->periksas()->exists()) {
            return redirect()->route('periksa-pasien.index')->with('error', 'Pasien ini sudah diperiksa.');
        }

        $obatIds = json_decode($validated['obat_json'], true);
        if (!is_array($obatIds) || count(array_filter($obatIds, fn ($id) => filter_var($id, FILTER_VALIDATE_INT) === false)) > 0) {
            throw ValidationException::withMessages(['obat_json' => 'Pilihan obat tidak valid.']);
        }

        $obatIds = array_values(array_unique(array_map('intval', $obatIds)));
        $obats = Obat::whereIn('id', $obatIds)->get();
        if ($obats->count() !== count($obatIds)) {
            throw ValidationException::withMessages(['obat_json' => 'Salah satu obat yang dipilih tidak tersedia.']);
        }

        DB::transaction(function () use ($daftarPoli, $validated, $obats) {
            $periksa = $daftarPoli->periksas()->create([
                'tgl_periksa' => now(),
                'catatan' => $validated['catatan'] ?? null,
                'biaya_periksa' => 150000 + $obats->sum('harga'),
            ]);

            foreach ($obats as $obat) {
                $periksa->detailPeriksas()->create(['id_obat' => $obat->id]);
            }
        });

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}