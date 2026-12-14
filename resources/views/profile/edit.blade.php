<x-layouts.app title="Profil & Password">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Profil & Ganti Password</h1>
        <p class="mt-1 text-sm text-slate-500">Akun: {{ auth()->user()->nama }} ({{ ucfirst(auth()->user()->role) }})</p>
    </div>

    <form method="POST" action="{{ route('profile.password.update') }}"
        class="max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="mb-1 block text-sm font-semibold">Password saat ini</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                required class="input input-bordered w-full">
            @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-semibold">Password baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password"
                required class="input input-bordered w-full">
            <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold">Konfirmasi password baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                autocomplete="new-password" required class="input input-bordered w-full">
        </div>

        <button type="submit" class="btn bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
            Simpan Password
        </button>
    </form>
</x-layouts.app>
