<x-layouts.app title="Dokter Dashboard">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Antrean Pasien</h1>
            <p class="mt-1 text-sm text-slate-500">Pasien yang terdaftar pada jadwal praktik Anda.</p>
        </div>
        <a href="{{ route('periksa-pasien.index') }}" class="btn bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
            Buka daftar antrean
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <section class="mb-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Total antrean</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $daftarPasien->count() }}</p>
        </div>
        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm text-amber-800">Menunggu</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">{{ $jumlahMenunggu }}</p>
        </div>
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-sm text-emerald-800">Selesai diperiksa</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $jumlahSelesai }}</p>
        </div>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">Daftar Antrean</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead class="bg-slate-100 text-xs uppercase text-slate-500">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Poli & Jadwal</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPasien as $daftar)
                        @php($periksa = $daftar->periksas->first())
                        <tr>
                            <td class="font-semibold">{{ $daftar->no_antrian }}</td>
                            <td>{{ $daftar->pasien?->nama ?? 'Pasien tidak ditemukan' }}</td>
                            <td>
                                <span class="block">{{ $daftar->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</span>
                                <span class="text-xs text-slate-500">
                                    @if ($daftar->jadwalPeriksa)
                                        {{ $daftar->jadwalPeriksa->hari }}
                                        {{ substr($daftar->jadwalPeriksa->jam_mulai, 0, 5) }}-{{ substr($daftar->jadwalPeriksa->jam_selesai, 0, 5) }}
                                    @endif
                                </span>
                            </td>
                            <td>{{ $daftar->keluhan ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $periksa ? 'badge-success' : 'badge-warning' }}">
                                    {{ $periksa ? 'Selesai' : 'Menunggu' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    @if ($periksa)
                                        <a href="{{ route('riwayat-pasien.show', $periksa) }}" class="btn btn-sm btn-ghost">Lihat hasil</a>
                                    @else
                                        <a href="{{ route('periksa-pasien.create', $daftar->id) }}" class="btn btn-sm bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
                                            Periksa
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                <i class="fas fa-user-clock mb-3 block text-3xl text-slate-300"></i>
                                Belum ada pasien yang terdaftar pada jadwal Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>