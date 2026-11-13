<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Arsipin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0b1020] text-slate-100 antialiased">

<div class="min-h-screen grid lg:grid-cols-[1.05fr_1fr]">

    {{-- ===================== PANEL KIRI (BRAND) ===================== --}}
    <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden px-14 py-12 bg-gradient-to-br from-[#0d1b4c] via-[#1b2f8f] to-[#4338ca]">
        {{-- dekorasi --}}
        <div class="absolute -top-24 -right-24 w-[420px] h-[420px] rounded-full bg-white/5"></div>
        <div class="absolute top-1/3 -right-40 w-[520px] h-[520px] rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 -left-24 w-[380px] h-[380px] rounded-full bg-indigo-400/10"></div>

        {{-- logo --}}
        <a href="{{ route('landing') }}" class="relative flex items-center space-x-3 w-fit">
            <div class="w-11 h-11 rounded-xl bg-white/15 backdrop-blur border border-white/20 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <span class="block text-xl font-extrabold tracking-tight text-white leading-none">Arsipin</span>
                <span class="block text-[11px] text-blue-200/80 mt-1">Sekretariat Digital</span>
            </div>
        </a>

        {{-- headline + poin manfaat --}}
        <div class="relative max-w-md">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.25em] text-blue-200/80 mb-4">Sekretariat Digital Himpunan</p>
            <h2 class="text-5xl font-extrabold leading-[1.1] tracking-tight text-white">
                Mulai kelola<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-indigo-200">surat himpunan.</span>
            </h2>
            <p class="mt-5 text-blue-100/80 leading-relaxed">
                Buat akun untuk mencatat, memantau, dan mengarsipkan surat masuk dan surat keluar dalam satu dasbor yang rapi.
            </p>

            <div class="mt-10 space-y-3">
                @php
                    $poin = [
                        ['Catat surat masuk dan keluar', 'Nomor, perihal, pihak, kategori, dan lampiran dalam satu form.', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['Pantau alur empat tahap',   'Diterima, Didisposisi, Diproses, hingga Selesai.',               'M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z'],
                        ['Lihat insight sekilas',     'Grafik status, kategori, dan tren bulanan di dasbor.',            'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ];
                @endphp
                @foreach ($poin as [$judul, $isi, $ikon])
                    <div class="flex items-start space-x-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-sky-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $ikon }}"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ $judul }}</p>
                            <p class="text-xs text-blue-100/70 mt-0.5 leading-relaxed">{{ $isi }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="relative text-[11px] text-blue-200/60">Pendaftaran untuk pengurus himpunan &middot; Arsipin</p>
    </aside>

    {{-- ===================== PANEL KANAN (FORM) ===================== --}}
    <main class="relative flex flex-col px-6 sm:px-12 py-8">
        <div class="flex items-center justify-between">
            <a href="{{ route('landing') }}" class="inline-flex items-center text-sm font-semibold text-slate-400 hover:text-white transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke beranda
            </a>

            {{-- logo kecil, hanya tampil di layar kecil --}}
            <div class="flex lg:hidden items-center space-x-2">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <span class="font-extrabold text-white">Arsipin</span>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center py-10">
            <div class="w-full max-w-[420px]">

                {{-- tab Masuk / Daftar --}}
                <div class="grid grid-cols-2 p-1 rounded-2xl bg-[#131a2e] border border-slate-800 mb-9">
                    <a href="{{ route('login') }}" class="text-center py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="text-center py-2.5 rounded-xl text-sm font-bold bg-blue-600 text-white shadow-lg shadow-blue-900/40">Daftar</a>
                </div>

                <p class="text-[11px] font-extrabold uppercase tracking-[0.25em] text-blue-400 mb-3">Akun baru</p>
                <h1 class="text-3xl font-extrabold tracking-tight text-white">Buat akun Arsipin</h1>
                <p class="mt-2 text-sm text-slate-400">Buat akun untuk mengakses dasbor sekretariat.</p>

                {{-- pesan --}}
                @if (session('success'))
                    <div class="mt-6 p-4 bg-emerald-500/10 border-l-4 border-emerald-500 rounded-xl text-emerald-300 text-sm font-semibold">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mt-6 p-4 bg-red-500/10 border-l-4 border-red-500 rounded-xl flex items-center text-red-300 text-sm font-semibold">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form id="registerForm" method="POST" action="{{ route('register.process') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">Nama lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-500">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                placeholder="Nama lengkap Anda"
                                class="block w-full pl-11 pr-4 py-3.5 rounded-xl bg-[#0f1629] border border-slate-700 text-slate-100 placeholder-slate-600 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">Alamat email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-500">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="sekretaris@himpunan.id"
                                class="block w-full pl-11 pr-4 py-3.5 rounded-xl bg-[#0f1629] border border-slate-700 text-slate-100 placeholder-slate-600 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-400 mb-2">Kata sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-500">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                class="block w-full pl-11 pr-12 py-3.5 rounded-xl bg-[#0f1629] border border-slate-700 text-slate-100 placeholder-slate-600 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all">
                            <button type="button" onclick="togglePassword('password', this)" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-blue-400 transition-colors">
                                <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-400 mb-2">Konfirmasi kata sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-500">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                                placeholder="Ulangi kata sandi"
                                class="block w-full pl-11 pr-12 py-3.5 rounded-xl bg-[#0f1629] border border-slate-700 text-slate-100 placeholder-slate-600 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 transition-all">
                            <button type="button" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-blue-400 transition-colors">
                                <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <button id="submitBtn" type="submit"
                        class="w-full flex items-center justify-center space-x-2 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold text-sm shadow-lg shadow-blue-900/40 hover:from-blue-500 hover:to-indigo-500 active:scale-[0.99] transition-all">
                        <span>Buat Akun</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-400">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-blue-400 hover:text-blue-300">Masuk di sini</a>
                </p>
            </div>
        </div>

        <p class="text-center text-[10px] text-slate-600 font-medium uppercase tracking-widest">&copy; {{ date('Y') }} Arsipin &middot; Data simulasi</p>
    </main>
</div>

<script>
    const EYE_OPEN = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
    const EYE_OFF  = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />';

    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon  = button.querySelector('.eye-icon');
        const show  = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.innerHTML = show ? EYE_OFF : EYE_OPEN;
    }

    document.getElementById('registerForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.querySelector('span').textContent = 'Memproses...';
        btn.classList.add('opacity-70', 'pointer-events-none');
    });
</script>
</body>
</html>