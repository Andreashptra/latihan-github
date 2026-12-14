<x-layouts.app title="Detail Riwayat Pemeriksaan">
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('pasien.riwayat.index') }}" class="btn btn-square btn-ghost" aria-label="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Detail Riwayat Pemeriksaan</h1>
    </div>

    <div class="space-y-5">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-bold text-slate-800">Informasi Pendaftaran</h2>
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Nama pasien</dt><dd class="font-semibold">{{ $pendaftaran->pasien->nama }}</dd></div>
                <div><dt class="text-slate-500">No. antrean</dt><dd class="font-semibold">{{ $pendaftaran->no_antrian }}</dd></div>
                <div><dt class="text-slate-500">Poli</dt><dd class="font-semibold">{{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Dokter</dt><dd class="font-semibold">{{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Tanggal pemeriksaan</dt><dd class="font-semibold">{{ \Illuminate\Support\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</dd></div>
                <div><dt class="text-slate-500">Keluhan</dt><dd>{{ $pendaftaran->keluhan ?: '-' }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-3 font-bold text-slate-800">Catatan Dokter</h2>
            <p class="whitespace-pre-line text-sm text-slate-700">{{ $periksa->catatan ?: 'Tidak ada catatan.' }}</p>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-bold text-slate-800">Daftar Obat</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500">
                        <tr><th>Nama Obat</th><th>Kemasan</th><th>Harga</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($periksa->detailPeriksas as $detail)
                            @if ($detail->obat)
                                <tr>
                                    <td class="font-medium">{{ $detail->obat->nama_obat }}</td>
                                    <td>{{ $detail->obat->kemasan }}</td>
                                    <td>Rp {{ number_format((float) $detail->obat->harga, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-slate-500">Tidak ada obat yang diresepkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="flex items-center justify-between rounded-xl bg-indigo-50 p-5">
            <span class="font-bold text-slate-700">Total biaya</span>
            <span class="text-xl font-bold text-[#2d4499]">
                Rp {{ number_format((float) $periksa->biaya_periksa, 0, ',', '.') }}
            </span>
        </div>
    </div>
</x-layouts.app>
