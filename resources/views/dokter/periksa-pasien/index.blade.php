<x-layouts.app title="Periksa Pasien">
	<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
		<div>
			<h1 class="text-2xl font-bold text-slate-800">Periksa Pasien</h1>
			<p class="mt-1 text-sm text-slate-500">Daftar pasien yang terdaftar pada jadwal Anda.</p>
		</div>
		<a href="{{ route('riwayat-pasien.index') }}" class="btn btn-ghost">
			<i class="fas fa-clock-rotate-left"></i>
			Riwayat Pemeriksaan
		</a>
	</div>

	<div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
		<table class="table table-zebra w-full">
			<thead class="bg-slate-100 text-xs uppercase text-slate-500">
				<tr>
					<th>No. Antrian</th>
					<th>Nama Pasien</th>
					<th>Poli</th>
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
						<td>{{ $daftar->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</td>
						<td>{{ $daftar->keluhan ?: '-' }}</td>
						<td>
							<span class="badge {{ $periksa ? 'badge-success' : 'badge-warning' }}">
								{{ $periksa ? 'Sudah diperiksa' : 'Menunggu' }}
							</span>
						</td>
						<td>
							<div class="flex justify-end">
								@if ($periksa)
									<a href="{{ route('riwayat-pasien.show', $periksa) }}" class="btn btn-sm btn-ghost">
										Lihat hasil
									</a>
								@else
									<a href="{{ route('periksa-pasien.create', $daftar->id) }}"
										class="btn btn-sm bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
										<i class="fas fa-stethoscope"></i>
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
</x-layouts.app>
