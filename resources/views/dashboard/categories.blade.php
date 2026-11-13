@extends('layouts.app')

@section('title', 'Kategori Surat')

@section('content')
@php
    $kategori = $data['kategori'];
    $jalur    = $data['jalur'];
    $total    = $data['total'];
    $selesai  = $data['selesai'];

    $fmt      = fn($n) => number_format($n, 1, ',', '.');
    $persen   = fn($a, $b) => $b > 0 ? round($a / $b * 100, 1) : 0;

    $maksKat   = count($kategori) ? max(array_column($kategori, 'total')) : 0;
    $maksJalur = count($jalur) ? max(array_column($jalur, 'total')) : 0;

    // Kategori terbanyak & tingkat selesai tertinggi
    $terbanyak = $kategori[0] ?? null;
    $tertinggi = null;
    foreach ($kategori as $k) {
        if ($tertinggi === null || $k['persen'] > $tertinggi['persen']) {
            $tertinggi = $k;
        }
    }

    $cards = [
        ['label' => 'Total Kategori', 'value' => count($kategori), 'note' => 'Kategori surat yang dipakai', 'icon' => 'M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
        ['label' => 'Total Surat',    'value' => $total,           'note' => 'Sesuai filter yang aktif',    'icon' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['label' => 'Surat Selesai',  'value' => $selesai,         'note' => 'Surat yang sudah diselesaikan', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Jalur Masuk',    'value' => count($jalur),    'note' => 'Jalur penerimaan/pengiriman',  'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
    ];
@endphp

<div class="max-w-[1400px] mx-auto">
    {{-- Judul + filter --}}
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400 mb-2">Letter Intelligence</p>
            <h1 class="text-3xl font-bold text-white">Kategori Surat</h1>
            <p class="text-slate-400 mt-1">Perbandingan surat berdasarkan kategori dan jalur.</p>
        </div>

        <form method="GET" action="{{ route('letters.categories') }}">
            <label class="block text-[10px] text-slate-500 mb-1.5">Filter jenis</label>
            <select name="jenis" onchange="this.form.submit()"
                class="px-4 py-2.5 rounded-xl bg-[#131a2e] border border-slate-700 text-sm text-slate-200 outline-none focus:border-blue-500">
                <option value="">Semua Surat</option>
                <option value="masuk"  @selected($jenis === 'masuk')>Surat Masuk</option>
                <option value="keluar" @selected($jenis === 'keluar')>Surat Keluar</option>
            </select>
        </form>
    </div>

    @if ($data['error'])
        <div class="mb-8 p-4 bg-red-500/10 border-l-4 border-red-500 rounded-xl text-red-300 text-sm">
            <p class="font-semibold">Data kategori tidak bisa dimuat.</p>
            <p class="mt-1 text-xs font-mono break-words">{{ $data['error'] }}</p>
        </div>
    @endif

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach ($cards as $c)
            <div class="bg-[#131a2e] p-6 rounded-[24px] border border-slate-800 transition-all hover:border-slate-700">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['icon'] }}"></path></svg>
                </div>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-1">{{ $c['label'] }}</p>
                <h3 class="text-3xl font-extrabold text-white tracking-tight">{{ number_format($c['value'], 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-500 mt-2">{{ $c['note'] }}</p>
            </div>
        @endforeach
    </div>

    @if (count($kategori) === 0)
        <div class="bg-[#131a2e] p-10 rounded-[28px] border border-slate-800 text-center text-sm text-slate-500">
            Belum ada surat untuk ditampilkan.
        </div>
    @else
        {{-- Dua grafik batang --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
                <h4 class="text-lg font-bold text-white">Jumlah Surat</h4>
                <p class="text-xs text-slate-500 mb-6">Total surat per kategori.</p>
                <div class="space-y-5">
                    @foreach ($kategori as $k)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-400">{{ $k['nama'] }}</span>
                                <span class="font-bold text-white">{{ $k['total'] }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 rounded-full bg-gradient-to-r from-blue-600 to-sky-400" style="width: {{ $maksKat > 0 ? round($k['total'] / $maksKat * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
                <h4 class="text-lg font-bold text-white">Tingkat Penyelesaian</h4>
                <p class="text-xs text-slate-500 mb-6">Persentase surat selesai per kategori.</p>
                <div class="space-y-5">
                    @foreach ($kategori as $k)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-400">{{ $k['nama'] }}</span>
                                <span class="font-bold text-white">{{ $fmt($k['persen']) }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 rounded-full bg-gradient-to-r from-teal-600 to-cyan-400" style="width: {{ $k['persen'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Insights --}}
        <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800 mb-8">
            <h4 class="text-lg font-bold text-white">Kategori Insights ✦</h4>
            <p class="text-xs text-slate-500 mb-6">Temuan otomatis berdasarkan data surat.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-5 rounded-2xl bg-blue-500/5 border border-blue-500/15">
                    <p class="text-xs font-bold text-blue-400 mb-1">Kategori Terbanyak</p>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $terbanyak['nama'] }} paling banyak dipakai, yaitu {{ $terbanyak['total'] }} surat ({{ $fmt($persen($terbanyak['total'], $total)) }}% dari total).
                    </p>
                </div>
                <div class="p-5 rounded-2xl bg-blue-500/5 border border-blue-500/15">
                    <p class="text-xs font-bold text-blue-400 mb-1">Penyelesaian Tertinggi</p>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        @if ($tertinggi && $tertinggi['persen'] > 0)
                            {{ $tertinggi['nama'] }} memiliki tingkat selesai {{ $fmt($tertinggi['persen']) }}%.
                        @else
                            Belum ada kategori dengan surat yang selesai.
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Tabel detail + jalur --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
                <h4 class="text-lg font-bold text-white">Detail Kategori</h4>
                <p class="text-xs text-slate-500 mb-6">Statistik lengkap berdasarkan filter yang aktif.</p>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[10px] font-black uppercase tracking-widest text-slate-500 border-b border-slate-800">
                                <th class="pb-3 pr-4">Kategori</th>
                                <th class="pb-3 pr-4">Total</th>
                                <th class="pb-3 pr-4">Masuk</th>
                                <th class="pb-3 pr-4">Keluar</th>
                                <th class="pb-3 pr-4">Selesai</th>
                                <th class="pb-3">Persen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70">
                            @foreach ($kategori as $k)
                                <tr class="text-slate-300">
                                    <td class="py-3 pr-4 font-semibold text-white">{{ $k['nama'] }}</td>
                                    <td class="py-3 pr-4">{{ $k['total'] }}</td>
                                    <td class="py-3 pr-4">{{ $k['masuk'] }}</td>
                                    <td class="py-3 pr-4">{{ $k['keluar'] }}</td>
                                    <td class="py-3 pr-4">{{ $k['selesai'] }}</td>
                                    <td class="py-3">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border bg-emerald-500/15 text-emerald-300 border-emerald-500/30">{{ $fmt($k['persen']) }}%</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800 self-start">
                <h4 class="text-lg font-bold text-white">Surat per Jalur</h4>
                <p class="text-xs text-slate-500 mb-6">Lewat mana surat diterima atau dikirim.</p>
                <div class="space-y-5">
                    @foreach ($jalur as $j)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-400">{{ $j['nama'] }}</span>
                                <span class="font-bold text-white">{{ $j['total'] }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 rounded-full bg-gradient-to-r from-indigo-600 to-violet-400" style="width: {{ $maksJalur > 0 ? round($j['total'] / $maksJalur * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection