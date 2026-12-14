<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Poliklinik AndreGantenk">
    <title>Poliklinik AndreGantenk</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bengkot.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">
    <header class="relative z-10 border-b border-blue-100 bg-white/95">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8 lg:px-10" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Poliklinik Sehat Bersama">
                <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Bengkot" class="h-12 w-12 object-contain">
                <span>
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">Poliklinik</span>
                    <span class="block text-xs font-semibold tracking-wide text-blue-700">SEHAT BERSAMA ANDRE GANTENK</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-blue-50 hover:text-blue-800">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white shadow-md shadow-blue-200 transition hover:bg-blue-800 sm:px-5">
                    <span>Daftar Pasien</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section class="relative isolate overflow-hidden bg-gradient-to-br from-white via-blue-50 to-sky-100">
            <div class="pointer-events-none absolute -right-36 -top-32 -z-10 h-[34rem] w-[34rem] rounded-full border-[5rem] border-white/60"></div>
            <div class="pointer-events-none absolute right-16 top-16 -z-10 h-24 w-24 rounded-full bg-blue-200/50 blur-2xl"></div>

            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[1.05fr_0.95fr] lg:px-10 lg:py-24">
                <div class="max-w-2xl">
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-blue-200 bg-white/80 px-4 py-2 text-sm font-bold text-blue-800 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> 
                        Pelayanan Kesehatan Yang Jos
                    </div>

                    <h1 class="text-4xl font-extrabold leading-[1.12] tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                        Kesehatan Anda,<br>
                        <span class="text-blue-700">prioritas kami.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">
                        Dapatkan pelayanan medis yang ramah dan terpercaya. Daftar poli, pilih jadwal dokter, dan pantau riwayat pemeriksaan Anda dengan mudah.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-3 rounded-xl bg-blue-700 px-7 py-4 text-base font-bold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5 hover:bg-blue-800">
                            Mulai Daftar
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-200 bg-white px-7 py-4 text-base font-bold text-blue-800 transition hover:border-blue-300 hover:bg-blue-50">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Masuk ke Akun
                        </a>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 text-sm font-semibold text-slate-600">
                        <span class="inline-flex items-center gap-2"><i class="fa-solid fa-circle-check text-blue-600"></i> Dokter profesional</span>
                        <span class="inline-flex items-center gap-2"><i class="fa-solid fa-circle-check text-blue-600"></i> Pendaftaran mudah</span>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl">
                    <div class="absolute -inset-5 rounded-[2.5rem] bg-blue-200/50 blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-white bg-white p-5 shadow-2xl shadow-blue-200/70 sm:p-7">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Selamat datang di</p>
                                <h2 class="mt-1 text-xl font-extrabold text-slate-900">Poliklinik Sehat Bersama AndreGantenk</h2>
                            </div>
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                                <i class="fa-solid fa-heart-pulse text-2xl"></i>
                            </span>
                        </div>

                        <div class="relative mt-6 overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 via-blue-600 to-sky-500 p-7 text-white sm:p-9">
                            <div class="absolute -right-8 -top-10 h-48 w-48 rounded-full border-[2rem] border-white/10"></div>
                            <div class="absolute -bottom-16 right-20 h-40 w-40 rounded-full bg-sky-300/20 blur-xl"></div>
                            <div class="relative">
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/30 backdrop-blur">
                                    <i class="fa-solid fa-stethoscope text-3xl"></i>
                                </div>
                                <p class="mt-8 text-sm font-bold uppercase tracking-[0.18em] text-blue-100">Peduli. Melayani. Menyembuhkan.</p>
                                <p class="mt-3 max-w-sm text-2xl font-extrabold leading-snug sm:text-3xl">Langkah sehat dimulai dari pelayanan yang tepat.</p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-blue-50 p-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </span>
                                <p class="mt-3 font-bold text-slate-900">Daftar Poli</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Pilih jadwal yang sesuai untuk Anda.</p>
                            </div>
                            <div class="rounded-2xl bg-sky-50 p-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-sky-700 shadow-sm">
                                    <i class="fa-solid fa-user-doctor"></i>
                                </span>
                                <p class="mt-3 font-bold text-slate-900">Dokter Terpercaya</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Perawatan dengan perhatian sepenuh hati.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:px-10 lg:py-16">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-blue-700">Mudah dan nyaman</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Layanan untuk perjalanan sehat Anda</h2>
                <p class="mt-4 leading-7 text-slate-600">Semua yang Anda butuhkan untuk mendapatkan pelayanan kesehatan dalam satu tempat.</p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <i class="fa-solid fa-calendar-plus text-xl"></i>
                    </span>
                    <h3 class="mt-5 text-lg font-extrabold text-slate-900">Pendaftaran praktis</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Daftarkan diri ke poli dan lihat nomor antrean Anda secara mudah.</p>
                </article>
                <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700">
                        <i class="fa-solid fa-user-doctor text-xl"></i>
                    </span>
                    <h3 class="mt-5 text-lg font-extrabold text-slate-900">Jadwal dokter</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Temukan jadwal praktik dan pilih waktu kunjungan yang tersedia.</p>
                </article>
                <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700">
                        <i class="fa-solid fa-file-medical text-xl"></i>
                    </span>
                    <h3 class="mt-5 text-lg font-extrabold text-slate-900">Riwayat pemeriksaan</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Lihat kembali catatan pemeriksaan, resep, dan informasi biaya Anda.</p>
                </article>
            </div>
        </section>

        <section class="px-5 pb-14 sm:px-8 lg:px-10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 rounded-3xl bg-blue-700 px-7 py-9 text-center text-white shadow-xl shadow-blue-200 sm:px-10 md:flex-row md:text-left">
                <div>
                    <h2 class="text-2xl font-extrabold sm:text-3xl">Siap memulai langkah sehat?</h2>
                    <p class="mt-2 text-sm leading-6 text-blue-100">Buat akun pasien dan daftar ke poli yang Anda butuhkan.</p>
                </div>
                <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center gap-3 rounded-xl bg-white px-6 py-3.5 font-extrabold text-blue-800 transition hover:bg-blue-50">
                    Daftar Sekarang
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-blue-100 bg-blue-50/60">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-center text-sm text-slate-500 sm:px-8 md:flex-row md:items-center md:justify-between md:text-left lg:px-10">
            <p class="font-bold text-slate-700">Poliklinik Sehat Bersama AndreGantenk</p>
            <p>&copy; {{ date('Y') }} Poliklinik. Melayani dengan sepenuh hati.</p>
        </div>
    </footer>
</body>
</html>
