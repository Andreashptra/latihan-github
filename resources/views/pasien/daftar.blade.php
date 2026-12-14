<x-layouts.app title="Daftar Poli">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Daftar Poli</h1>
        <p class="mt-1 text-sm text-slate-500">Pilih poli dan jadwal dokter untuk mendaftar pemeriksaan.</p>
    </div>

    @if ($jadwals->isEmpty())
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada jadwal dokter aktif. Silakan coba kembali setelah jadwal tersedia.
        </div>
    @else
        <form method="POST" action="{{ route('pasien.daftar.submit') }}"
            class="max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label for="id_poli" class="mb-1 block text-sm font-semibold text-slate-700">Poli</label>
                <select id="id_poli" name="id_poli" required class="select select-bordered w-full">
                    <option value="">Pilih poli</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" @selected(old('id_poli') == $poli->id)>
                            {{ $poli->nama_poli }}
                        </option>
                    @endforeach
                </select>
                @error('id_poli') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="id_jadwal" class="mb-1 block text-sm font-semibold text-slate-700">Jadwal Dokter</label>
                <select id="id_jadwal" name="id_jadwal" required class="select select-bordered w-full">
                    <option value="">Pilih jadwal</option>
                    @foreach ($jadwals as $jadwal)
                        <option value="{{ $jadwal->id }}" data-poli="{{ $jadwal->dokter?->id_poli }}"
                            @selected(old('id_jadwal') == $jadwal->id)>
                            {{ $jadwal->dokter?->nama ?? 'Dokter' }} · {{ $jadwal->hari }} ·
                            {{ substr($jadwal->jam_mulai, 0, 5) }}-{{ substr($jadwal->jam_selesai, 0, 5) }}
                        </option>
                    @endforeach
                </select>
                @error('id_jadwal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="keluhan" class="mb-1 block text-sm font-semibold text-slate-700">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="4" class="textarea textarea-bordered w-full"
                    placeholder="Tuliskan keluhan Anda">{{ old('keluhan') }}</textarea>
                @error('keluhan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
                <i class="fas fa-paper-plane"></i>
                Kirim Pendaftaran
            </button>
        </form>
    @endif

    @push('scripts')
        <script>
            const poliSelect = document.getElementById('id_poli');
            const jadwalSelect = document.getElementById('id_jadwal');

            if (poliSelect && jadwalSelect) {
                const filterJadwal = () => {
                    for (const option of jadwalSelect.options) {
                        if (!option.value) continue;

                        const matchesPoli = option.dataset.poli === poliSelect.value;
                        option.hidden = !matchesPoli;
                        option.disabled = !matchesPoli;

                        if (!matchesPoli && option.selected) jadwalSelect.value = '';
                    }
                };

                poliSelect.addEventListener('change', filterJadwal);
                filterJadwal();
            }
        </script>
    @endpush
</x-layouts.app>