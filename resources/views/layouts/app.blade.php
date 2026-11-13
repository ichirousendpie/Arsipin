<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Arsipin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    <script>
        // Warna default grafik supaya terbaca di dark mode
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(148, 163, 184, 0.15)';
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    </script>
</head>
<body class="bg-[#0b1020] text-slate-100">

    @php
        $namaAdmin = session('admin_nama', 'Guest');

        // Menu dikelompokkan. Kalau route belum ada, link jadi '#' dan muncul label "segera".
        $menu = [
            'Workspace' => [
                ['label' => 'Overview',       'route' => 'overview',          'match' => 'overview*',    'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                ['label' => 'Kategori Surat', 'route' => 'letters.categories', 'match' => 'kategori*',    'icon' => 'M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                ['label' => 'Alur Surat',     'route' => 'letters.flow',       'match' => 'alur-surat*',  'icon' => 'M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z'],
                ['label' => 'Kelola Surat',   'route' => 'letters.index',      'match' => 'surat*',       'icon' => 'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
            ],
            'Intelligence' => [
                ['label' => 'AI Assistant',   'route' => 'assistant',          'match' => 'assistant*',   'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
            ],
        ];
    @endphp

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-72 bg-[#0f1629] border-r border-slate-800 flex flex-col fixed h-full z-10">
            <div class="p-8 pb-4">
                <div class="flex items-center space-x-3 mb-10">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-900/40">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <span class="block text-xl font-extrabold tracking-tight text-white leading-none">Arsipin</span>
                        <span class="block text-[10px] text-slate-500 mt-1">Sekretariat Digital</span>
                    </div>
                </div>

                @foreach ($menu as $grup => $items)
                    <p class="px-4 mb-3 {{ $loop->first ? '' : 'mt-8' }} text-[10px] font-black uppercase tracking-[0.2em] text-slate-600">{{ $grup }}</p>
                    <nav class="space-y-1.5">
                        @foreach ($items as $item)
                            @php
                                $ada   = \Illuminate\Support\Facades\Route::has($item['route']);
                                $href  = $ada ? route($item['route']) : '#';
                                $aktif = $ada && Request::is($item['match']);
                            @endphp
                            <a href="{{ $href }}"
                               class="flex items-center px-4 py-3 rounded-xl text-sm transition-all {{ $aktif ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40 font-semibold' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 font-medium' }}">
                                <svg class="w-[18px] h-[18px] mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"></path></svg>
                                <span>{{ $item['label'] }}</span>
                                @unless ($ada)
                                    <span class="ml-auto text-[9px] font-bold uppercase tracking-widest text-slate-500">segera</span>
                                @endunless
                            </a>
                        @endforeach
                    </nav>
                @endforeach
            </div>

            <div class="mt-auto p-8 pt-4">
                <div class="mb-4 p-4 rounded-2xl bg-gradient-to-br from-blue-600/15 to-indigo-600/10 border border-blue-500/10">
                    <p class="text-xs font-bold text-white">Arsip rapi, surat terpantau</p>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Pantau surat masuk dan keluar dari satu tempat.</p>
                </div>

                {{-- Keluar: form POST + CSRF supaya logout tidak kepicu tanpa sengaja --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-red-500/10 text-red-400 rounded-xl font-bold hover:bg-red-500/20 transition-all">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten utama --}}
        <div class="flex-1 ml-72">
            <header class="h-20 bg-[#0b1020]/80 backdrop-blur-md border-b border-slate-800 sticky top-0 z-10 px-10 flex items-center justify-between">
                {{-- Breadcrumb --}}
                <div class="flex items-center text-xs">
                    <span class="text-slate-500">Workspace</span>
                    <span class="mx-2 text-slate-700">/</span>
                    <span class="font-semibold text-slate-200">@yield('title', 'Dashboard')</span>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-bold text-white">{{ $namaAdmin }}</p>
                        <p class="text-[10px] text-slate-500">Pengurus Himpunan</p>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-full border-2 border-slate-700 shadow-sm flex items-center justify-center text-white font-bold text-sm">
                        {{ mb_strtoupper(mb_substr($namaAdmin, 0, 2)) }}
                    </div>
                </div>
            </header>

            <div class="p-10">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>