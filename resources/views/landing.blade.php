<!DOCTYPE html>
<html lang="id" class="scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsipin - Sekretariat Digital Himpunan</title>
    <meta name="description" content="Catat surat masuk dan keluar himpunan, pantau posisinya di tiap tahap, dan arsipkan dengan rapi.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        html { scroll-padding-top: 5rem; }
    </style>
</head>
<body class="bg-[#0b1020] text-slate-100 antialiased">

    @php
        $hasRoute = fn($n) => \Illuminate\Support\Facades\Route::has($n);
        // Pakai nama route kalau ada, kalau tidak pakai alamat langsung
        $urlMasuk  = $hasRoute('login')    ? route('login')    : url('/login');
        $urlDaftar = $hasRoute('register') ? route('register') : url('/register');
        $fokus = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0b1020]';
    @endphp

    {{-- Cahaya latar --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-40 -left-32 w-[480px] h-[480px] rounded-full bg-blue-600/15 blur-3xl"></div>
        <div class="absolute top-1/3 -right-40 w-[520px] h-[520px] rounded-full bg-indigo-600/15 blur-3xl"></div>
    </div>

    {{-- Navigasi --}}
    <header class="sticky top-0 z-20 bg-[#0b1020]/80 backdrop-blur-md border-b border-slate-800/70">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#" class="flex items-center gap-3 {{ $fokus }} rounded-lg">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-900/40">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight">Arsipin</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-400">
                <a href="#fitur" class="hover:text-white transition-colors {{ $fokus }} rounded">Fitur</a>
                <a href="#alur" class="hover:text-white transition-colors {{ $fokus }} rounded">Alur surat</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ $urlMasuk }}" class="px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors {{ $fokus }} rounded-lg">Masuk</a>
                <a href="{{ $urlDaftar }}" class="px-4 py-2 text-sm font-bold bg-blue-600 hover:bg-blue-500 rounded-xl shadow-lg shadow-blue-900/40 transition-colors {{ $fokus }}">Daftar</a>
            </div>
        </div>
    </header>

    <main class="relative">

        {{-- Hero --}}
        <section class="max-w-6xl mx-auto px-6 pt-16 pb-24 md:pt-24 grid lg:grid-cols-[1.05fr_0.95fr] gap-14 items-center">
            <div>
                <p class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-slate-700 bg-slate-900/60 text-xs font-semibold text-slate-300 mb-7">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Sekretariat digital untuk himpunan mahasiswa
                </p>

                <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold tracking-tight leading-[1.08] text-white">
                    Tidak ada surat yang hilang di meja sekretariat.
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-slate-400 max-w-xl">
                    Arsipin mencatat surat masuk dan keluar himpunan, menunjukkan posisinya di setiap tahap, dan menyimpan arsipnya dengan rapi di satu dasbor.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ $urlDaftar }}" class="px-6 py-3.5 font-bold bg-blue-600 hover:bg-blue-500 rounded-xl shadow-lg shadow-blue-900/40 transition-colors {{ $fokus }}">Buat akun sekretariat</a>
                    <a href="#fitur" class="px-6 py-3.5 font-semibold rounded-xl border border-slate-700 text-slate-200 hover:bg-slate-800/60 transition-colors {{ $fokus }}">Lihat fitur</a>
                </div>
            </div>

            {{-- Kartu contoh: perjalanan satu surat --}}
            <div class="relative" aria-label="Contoh tampilan perjalanan satu surat">
                <div aria-hidden="true" class="absolute inset-x-6 -bottom-4 h-full rounded-3xl bg-indigo-500/10 border border-indigo-400/10"></div>

                <div class="relative rounded-3xl bg-[#131a2e] border border-slate-700/60 p-6 sm:p-7 shadow-2xl shadow-black/40">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-mono text-xs text-slate-500">012/IN/XI/2026</p>
                            <h2 class="mt-1.5 text-lg font-bold text-white leading-snug">Permohonan Proposal Kegiatan Tahunan</h2>
                            <p class="mt-1 text-sm text-slate-400">Dari Wakil Dekan III</p>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-amber-500/15 text-amber-300 border-amber-500/30">Didisposisi</span>
                    </div>

                    {{-- Jalur tahap --}}
                    <div class="relative mt-9">
                        <div class="absolute left-[12.5%] right-[12.5%] top-[13px] h-0.5 bg-slate-700"></div>
                        <div class="absolute left-[12.5%] w-[25%] top-[13px] h-0.5 bg-gradient-to-r from-blue-500 to-indigo-400"></div>

                        <ol class="relative grid grid-cols-4 text-center text-[11px] font-semibold">
                            <li class="flex flex-col items-center gap-2 text-slate-300">
                                <span class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                Diterima
                            </li>
                            <li class="flex flex-col items-center gap-2 text-white">
                                <span class="relative w-7 h-7 rounded-full bg-indigo-500 ring-4 ring-indigo-500/25">
                                    <span class="absolute inset-0 rounded-full bg-indigo-400/50 motion-safe:animate-ping"></span>
                                </span>
                                Didisposisi
                            </li>
                            <li class="flex flex-col items-center gap-2 text-slate-500">
                                <span class="w-7 h-7 rounded-full bg-[#0b1020] border-2 border-slate-700"></span>
                                Diproses
                            </li>
                            <li class="flex flex-col items-center gap-2 text-slate-500">
                                <span class="w-7 h-7 rounded-full bg-[#0b1020] border-2 border-slate-700"></span>
                                Selesai
                            </li>
                        </ol>
                    </div>

                    {{-- Catatan perjalanan --}}
                    <ul class="mt-8 pt-5 border-t border-slate-800 space-y-3 text-sm">
                        <li class="flex gap-3"><span class="w-12 shrink-0 text-slate-500">9 Nov</span><span class="text-slate-300">Surat diterima dan dicatat sekretaris.</span></li>
                        <li class="flex gap-3"><span class="w-12 shrink-0 text-slate-500">10 Nov</span><span class="text-slate-300">Didisposisikan ke Ketua Umum.</span></li>
                    </ul>
                </div>

                <p class="relative mt-6 text-center text-xs text-slate-600">Contoh tampilan dengan data simulasi</p>
            </div>
        </section>

        {{-- Fitur --}}
        <section id="fitur" class="max-w-6xl mx-auto px-6 py-20">
            <div class="max-w-2xl mb-12">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">Semua yang dibutuhkan sekretariat, tanpa ribet.</h2>
                <p class="mt-4 text-slate-400 leading-relaxed">Dari mencatat surat sampai membaca pola di baliknya, semuanya ada di satu tempat.</p>
            </div>

            <div class="grid md:grid-cols-6 gap-5">
                {{-- Kelola surat --}}
                <article class="md:col-span-4 rounded-3xl bg-[#131a2e] border border-slate-800 p-7">
                    <h3 class="text-xl font-bold text-white">Kelola surat</h3>
                    <p class="mt-2 text-sm text-slate-400 max-w-md leading-relaxed">Catat, ubah, dan cari surat masuk maupun keluar. Filter berdasarkan jenis atau status kapan saja.</p>

                    <div class="mt-6 rounded-2xl bg-[#0b1020] border border-slate-800 divide-y divide-slate-800 text-sm">
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <div class="min-w-0"><p class="font-semibold text-white truncate">Permohonan Dana Kegiatan</p><p class="text-xs text-slate-500">Dekanat Fakultas</p></div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-slate-500/15 text-slate-300 border-slate-500/30">Diterima</span>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <div class="min-w-0"><p class="font-semibold text-white truncate">Undangan Seminar Nasional</p><p class="text-xs text-slate-500">Mitra Industri</p></div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-blue-500/15 text-blue-300 border-blue-500/30">Diproses</span>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <div class="min-w-0"><p class="font-semibold text-white truncate">Pemberitahuan Jadwal Ruang</p><p class="text-xs text-slate-500">Bagian Sarpras Kampus</p></div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-emerald-500/15 text-emerald-300 border-emerald-500/30">Selesai</span>
                        </div>
                    </div>
                </article>

                {{-- Alur surat --}}
                <article class="md:col-span-2 rounded-3xl bg-gradient-to-br from-[#1e3a8a] via-[#1d4ed8] to-[#4f46e5] p-7 shadow-xl shadow-blue-950/40">
                    <h3 class="text-xl font-bold text-white">Alur surat</h3>
                    <p class="mt-2 text-sm text-blue-100 leading-relaxed">Lihat di tahap mana surat menumpuk.</p>
                    <div class="mt-7 space-y-2.5" aria-hidden="true">
                        <div class="h-8 rounded-lg bg-white/90 w-full"></div>
                        <div class="h-8 rounded-lg bg-white/70 w-[72%]"></div>
                        <div class="h-8 rounded-lg bg-white/50 w-[48%]"></div>
                        <div class="h-8 rounded-lg bg-white/30 w-[30%]"></div>
                    </div>
                </article>

                {{-- Kategori --}}
                <article class="md:col-span-2 rounded-3xl bg-[#131a2e] border border-slate-800 p-7">
                    <h3 class="text-xl font-bold text-white">Kategori dan jalur</h3>
                    <p class="mt-2 text-sm text-slate-400 leading-relaxed">Bandingkan jumlah dan tingkat selesai tiap kategori.</p>
                    <div class="mt-6 space-y-4" aria-hidden="true">
                        <div class="h-2 rounded-full bg-slate-800"><div class="h-2 rounded-full bg-gradient-to-r from-blue-600 to-sky-400 w-[86%]"></div></div>
                        <div class="h-2 rounded-full bg-slate-800"><div class="h-2 rounded-full bg-gradient-to-r from-blue-600 to-sky-400 w-[58%]"></div></div>
                        <div class="h-2 rounded-full bg-slate-800"><div class="h-2 rounded-full bg-gradient-to-r from-blue-600 to-sky-400 w-[34%]"></div></div>
                    </div>
                </article>

                {{-- AI Assistant --}}
                <article class="md:col-span-4 rounded-3xl bg-[#131a2e] border border-slate-800 p-7 flex flex-col sm:flex-row sm:items-center gap-6">
                    <div class="flex-1">
                        <div class="flex items-center gap-3">
                            <h3 class="text-xl font-bold text-white">AI Assistant</h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">Segera hadir</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-400 leading-relaxed">Tanya dengan bahasa sehari-hari, misalnya surat mana yang belum selesai bulan ini, dan dapatkan jawabannya dari data surat Anda.</p>
                    </div>
                    <div class="sm:w-64 rounded-2xl bg-[#0b1020] border border-slate-800 px-4 py-3 text-sm text-slate-400" aria-hidden="true">
                        Surat apa yang masih didisposisi?
                    </div>
                </article>
            </div>
        </section>

        {{-- Alur: urutan nyata --}}
        <section id="alur" class="max-w-6xl mx-auto px-6 py-20">
            <div class="max-w-2xl mb-12">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">Satu alur untuk setiap surat.</h2>
                <p class="mt-4 text-slate-400 leading-relaxed">Setiap surat melewati empat tahap yang sama, jadi semua pengurus tahu posisinya tanpa perlu bertanya.</p>
            </div>

            <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['Diterima',    'Surat dicatat begitu masuk, lengkap dengan nomor, pengirim, dan kategori.'],
                    ['Didisposisi', 'Ketua atau pengurus terkait menentukan siapa yang menangani.'],
                    ['Diproses',    'Surat ditindaklanjuti: dibalas, dihadiri, atau diurus sesuai kebutuhan.'],
                    ['Selesai',     'Surat tuntas dan tersimpan sebagai arsip yang mudah dicari.'],
                ] as $i => $tahap)
                    <li class="rounded-2xl bg-[#131a2e] border border-slate-800 p-6">
                        <span class="w-9 h-9 rounded-full bg-blue-600/15 border border-blue-500/30 text-blue-300 text-sm font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                        <h3 class="mt-5 font-bold text-white">{{ $tahap[0] }}</h3>
                        <p class="mt-2 text-sm text-slate-400 leading-relaxed">{{ $tahap[1] }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Ajakan --}}
        <section class="max-w-6xl mx-auto px-6 pt-10 pb-24">
            <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-br from-[#1e3a8a] via-[#1d4ed8] to-[#4f46e5] px-8 py-16 text-center shadow-2xl shadow-blue-950/50">
                <div aria-hidden="true" class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-white/10"></div>
                <div aria-hidden="true" class="absolute -left-24 -bottom-28 w-72 h-72 rounded-full bg-white/5"></div>

                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white max-w-2xl mx-auto">Mulai rapikan arsip surat himpunan Anda.</h2>
                    <p class="mt-4 text-blue-100 max-w-lg mx-auto">Buat akun, catat surat pertama, dan lihat alurnya langsung di dasbor.</p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ $urlDaftar }}" class="px-6 py-3.5 font-bold bg-white text-blue-700 rounded-xl shadow-lg hover:bg-blue-50 transition-colors {{ $fokus }}">Buat akun</a>
                        <a href="{{ $urlMasuk }}" class="px-6 py-3.5 font-semibold text-white rounded-xl border border-white/30 hover:bg-white/10 transition-colors {{ $fokus }}">Sudah punya akun? Masuk</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative border-t border-slate-800/70">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-3">
                <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <span class="font-semibold text-slate-300">Arsipin</span>
            </div>
            <p>© 2026 Arsipin. Data pada halaman ini adalah simulasi.</p>
            <a href="#" class="hover:text-slate-300 transition-colors {{ $fokus }} rounded">Kembali ke atas</a>
        </div>
    </footer>

</body>
</html>