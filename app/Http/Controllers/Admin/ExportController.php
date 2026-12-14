<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TableExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    private const DOCTOR_HEADINGS = ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'];

    private const PATIENT_HEADINGS = ['Nama Pasien', 'No. RM', 'Email', 'No. KTP', 'No. HP', 'Alamat'];

    private const MEDICINE_HEADINGS = ['Nama Obat', 'Kemasan', 'Stok', 'Harga'];

    public function dokterExcel(): BinaryFileResponse
    {
        return $this->excel($this->dokterRows(), self::DOCTOR_HEADINGS, 'data-dokter.xlsx');
    }

    public function dokterPdf(): Response
    {
        return $this->pdf('Data Dokter', self::DOCTOR_HEADINGS, $this->dokterRows(), 'data-dokter.pdf');
    }

    public function pasienExcel(): BinaryFileResponse
    {
        return $this->excel($this->pasienRows(), self::PATIENT_HEADINGS, 'data-pasien.xlsx');
    }

    public function pasienPdf(): Response
    {
        return $this->pdf('Data Pasien', self::PATIENT_HEADINGS, $this->pasienRows(), 'data-pasien.pdf');
    }

    public function obatExcel(): BinaryFileResponse
    {
        return $this->excel($this->obatRows(), self::MEDICINE_HEADINGS, 'data-obat.xlsx');
    }

    public function obatPdf(): Response
    {
        return $this->pdf('Data Obat', self::MEDICINE_HEADINGS, $this->obatRows(), 'data-obat.pdf');
    }

    private function dokterRows(): array
    {
        return User::where('role', 'dokter')
            ->with('poli')
            ->orderBy('nama')
            ->get()
            ->map(fn (User $dokter) => [
                $dokter->nama,
                $dokter->email,
                $dokter->no_ktp,
                $dokter->no_hp,
                $dokter->alamat,
                $dokter->poli?->nama_poli,
            ])
            ->all();
    }

    private function pasienRows(): array
    {
        return User::where('role', 'pasien')
            ->orderBy('nama')
            ->get()
            ->map(fn (User $pasien) => [
                $pasien->nama,
                $pasien->no_rm,
                $pasien->email,
                $pasien->no_ktp,
                $pasien->no_hp,
                $pasien->alamat,
            ])
            ->all();
    }

    private function obatRows(): array
    {
        return Obat::orderBy('nama_obat')
            ->get()
            ->map(fn (Obat $obat) => [
                $obat->nama_obat,
                $obat->kemasan,
                $obat->stok,
                $obat->harga,
            ])
            ->all();
    }

    private function excel(array $rows, array $headings, string $filename): BinaryFileResponse
    {
        return Excel::download(new TableExport($rows, $headings), $filename);
    }

    private function pdf(string $title, array $headings, array $rows, string $filename): Response
    {
        return Pdf::loadView('exports.table', compact('title', 'headings', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }
}
