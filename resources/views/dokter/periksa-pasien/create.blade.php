<x-layouts.app title="Pemeriksaan Pasien">
	<div class="mb-6 flex items-center gap-3">
		<a href="{{ route('periksa-pasien.index') }}" class="btn btn-square btn-ghost" aria-label="Kembali">
			<i class="fas fa-arrow-left"></i>
		</a>
		<h1 class="text-2xl font-bold text-slate-800">Pemeriksaan Pasien</h1>
	</div>

	<div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
		<h2 class="mb-4 font-bold text-slate-800">Informasi Pendaftaran</h2>
		<dl class="grid gap-4 text-sm sm:grid-cols-2">
			<div><dt class="text-slate-500">Nama pasien</dt><dd class="font-semibold">{{ $daftarPoli->pasien?->nama ?? '-' }}</dd></div>
			<div><dt class="text-slate-500">No. antrian</dt><dd class="font-semibold">{{ $daftarPoli->no_antrian }}</dd></div>
			<div><dt class="text-slate-500">Poli</dt><dd class="font-semibold">{{ $daftarPoli->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</dd></div>
			<div><dt class="text-slate-500">Keluhan</dt><dd class="font-semibold">{{ $daftarPoli->keluhan ?: '-' }}</dd></div>
		</dl>
	</div>

	<form id="periksaForm" method="POST" action="{{ route('periksa-pasien.store') }}"
		class="max-w-3xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
		@csrf
		<input type="hidden" name="id_daftar_poli" value="{{ $daftarPoli->id }}">
		<input type="hidden" name="obat_json" id="obatJson" value="[]">

		<div>
			<label for="catatan" class="mb-1 block text-sm font-semibold text-slate-700">Catatan pemeriksaan</label>
			<textarea id="catatan" name="catatan" rows="4" class="textarea textarea-bordered w-full"
				placeholder="Tuliskan hasil pemeriksaan">{{ old('catatan') }}</textarea>
			@error('catatan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
		</div>

		<fieldset>
			<legend class="mb-2 text-sm font-semibold text-slate-700">Obat yang diresepkan</legend>
			<div class="divide-y divide-slate-100 rounded-lg border border-slate-200">
				@forelse ($obats as $obat)
					<label class="flex cursor-pointer items-center justify-between gap-4 p-3 hover:bg-slate-50">
						<span class="flex items-center gap-3">
							<input type="checkbox" name="obat_ids[]" value="{{ $obat->id }}"
								data-price="{{ $obat->harga }}" class="checkbox checkbox-primary">
							<span>
								<span class="block font-medium text-slate-800">{{ $obat->nama_obat }}</span>
								<span class="text-xs text-slate-500">{{ $obat->kemasan }}</span>
							</span>
						</span>
						<span class="text-sm font-medium text-slate-700">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</span>
					</label>
				@empty
					<p class="p-4 text-sm text-slate-500">Belum ada data obat.</p>
				@endforelse
			</div>
			@error('obat_json') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
		</fieldset>

		<div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-4">
			<p class="text-sm text-slate-600">Biaya pemeriksaan: <strong>Rp 150.000</strong> + obat terpilih</p>
			<div class="flex gap-3">
				<a href="{{ route('periksa-pasien.index') }}" class="btn btn-ghost">Batal</a>
				<button type="submit" class="btn bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
					<i class="fas fa-save"></i>
					Simpan Pemeriksaan
				</button>
			</div>
		</div>
	</form>

	@push('scripts')
		<script>
			document.getElementById('periksaForm').addEventListener('submit', function () {
				const selected = Array.from(this.querySelectorAll('input[name="obat_ids[]"]:checked'));
				document.getElementById('obatJson').value = JSON.stringify(selected.map((input) => Number(input.value)));
			});
		</script>
	@endpush
</x-layouts.app>
