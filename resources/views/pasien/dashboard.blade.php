<x-layouts.app title="Pasien Dashboard">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Halo, {{ auth()->user()->nama ?? 'Pasien' }}</h1>
            <p class="mt-1 text-sm text-slate-500">Status pendaftaran dan riwayat pemeriksaan Anda.</p>
        </div>
        <a href="{{ route('pasien.daftar') }}" class="btn bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
            <i class="fas fa-plus"></i>
            Daftar Poli
        </a>
    </div>

    <section class="mb-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Total pendaftaran</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $pendaftarans->count() }}</p>
        </div>
        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm text-amber-800">Menunggu pemeriksaan</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">{{ $jumlahMenunggu }}</p>
        </div>
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-sm text-emerald-800">Selesai diperiksa</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $jumlahSelesai }}</p>
        </div>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">Status & Riwayat Pemeriksaan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead class="bg-slate-100 text-xs uppercase text-slate-500">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Poli & Jadwal</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Hasil Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftarans as $pendaftaran)
                        @php($pemeriksaan = $pendaftaran->periksas->first())
                        <tr>
                            <td class="font-semibold">{{ $pendaftaran->no_antrian }}</td>
                            <td>
                                <span class="block font-medium">{{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</span>
                                <span class="text-xs text-slate-500">
                                    {{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? 'Dokter' }}
                                    @if ($pendaftaran->jadwalPeriksa)
                                        · {{ $pendaftaran->jadwalPeriksa->hari }}
                                        {{ substr($pendaftaran->jadwalPeriksa->jam_mulai, 0, 5) }}-{{ substr($pendaftaran->jadwalPeriksa->jam_selesai, 0, 5) }}
                                    @endif
                                </span>
                            </td>
                            <td>{{ $pendaftaran->keluhan ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $pemeriksaan ? 'badge-success' : 'badge-warning' }}">
                                    {{ $pemeriksaan ? 'Selesai' : 'Menunggu' }}
                                </span>
                            </td>
                            <td class="min-w-64">
                                @if ($pemeriksaan)
                                    <p class="text-sm font-medium text-slate-800">
                                        {{ \Illuminate\Support\Carbon::parse($pemeriksaan->tgl_periksa)->format('d/m/Y H:i') }}
                                        · Rp {{ number_format((float) $pemeriksaan->biaya_periksa, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-600">{{ $pemeriksaan->catatan ?: 'Tidak ada catatan.' }}</p>
                                    @if ($pemeriksaan->detailPeriksas->isNotEmpty())
                                        <p class="mt-1 text-xs text-slate-500">
                                            Obat: {{ $pemeriksaan->detailPeriksas->map(fn ($detail) => $detail->obat?->nama_obat)->filter()->implode(', ') }}
                                        </p>
                                    @endif
                                @else
                                    <span class="text-sm text-slate-500">Belum ada hasil pemeriksaan.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">
                                <i class="fas fa-clipboard-list mb-3 block text-3xl text-slate-300"></i>
                                Belum ada pendaftaran atau riwayat pemeriksaan.
                                <a href="{{ route('pasien.daftar') }}" class="ml-1 font-semibold text-indigo-700 hover:underline">Daftar poli</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>