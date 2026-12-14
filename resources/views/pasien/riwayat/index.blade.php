<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h1>
        <p class="mt-1 text-sm text-slate-500">Daftar pendaftaran Anda, dimulai dari yang terbaru.</p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="table table-zebra w-full">
            <thead class="bg-slate-100 text-xs uppercase text-slate-500">
                <tr>
                    <th>Tanggal Daftar</th>
                    <th>Poli & Dokter</th>
                    <th>Jadwal</th>
                    <th>No. Antrean</th>
                    <th>Status Pemeriksaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $pendaftaran)
                    @php($periksa = $pendaftaran->periksas->first())
                    <tr>
                        <td>{{ $pendaftaran->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            <span class="block font-semibold">{{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</span>
                            <span class="text-xs text-slate-500">{{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? '-' }}</span>
                        </td>
                        <td>
                            @if ($pendaftaran->jadwalPeriksa)
                                {{ $pendaftaran->jadwalPeriksa->hari }},
                                {{ substr($pendaftaran->jadwalPeriksa->jam_mulai, 0, 5) }}-{{ substr($pendaftaran->jadwalPeriksa->jam_selesai, 0, 5) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="font-semibold">{{ $pendaftaran->no_antrian }}</td>
                        <td>
                            <span class="badge {{ $periksa ? 'badge-success' : 'badge-warning' }}">
                                {{ $periksa ? 'Selesai diperiksa' : 'Menunggu pemeriksaan' }}
                            </span>
                        </td>
                        <td>
                            @if ($periksa)
                                <a href="{{ route('pasien.riwayat.show', $pendaftaran) }}"
                                    class="btn btn-sm bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
                                    Detail
                                </a>
                            @else
                                <span class="text-sm text-slate-400">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">Belum ada riwayat pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
