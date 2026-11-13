@extends('layouts.app')

@section('title', 'Alur Surat')

@section('content')
@php
    $stages = $data['stages'];
    $total  = $data['total'];
    $fmt    = fn($n) => number_format($n, 1, ',', '.');

    $warna = [
        'from-[#4338ca] to-[#2563eb]',
        'from-[#2563eb] to-[#3b82f6]',
        'from-[#3b82f6] to-[#38bdf8]',
        'from-[#0d9488] to-[#14b8a6]',
    ];

    $icons = [
        'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
        'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    ];

    // Tahap (sebelum Selesai) dengan surat paling banyak yang tertahan
    $tertahan = null;
    foreach (array_slice($stages, 0, 3) as $st) {
        if ($tertahan === null || $st['sekarang'] > $tertahan['sekarang']) {
            $tertahan = $st;
        }
    }
    $selesaiPersen = count($stages) ? end($stages)['persen'] : 0;
@endphp

<div class="max-w-[1400px] mx-auto">
    {{-- Judul + filter --}}
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400 mb-2">Letter Intelligence</p>
            <h1 class="text-3xl font-bold text-white">Alur Surat</h1>
            <p class="text-slate-400 mt-1">Pantau perjalanan surat dari diterima hingga selesai.</p>
        </div>

        <form method="GET" action="{{ route('letters.flow') }}">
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
            <p class="font-semibold">Data alur tidak bisa dimuat.</p>
            <p class="mt-1 text-xs font-mono break-words">{{ $data['error'] }}</p>
        </div>
    @endif

    {{-- Kartu per tahap --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach ($stages as $i => $st)
            <div class="bg-[#131a2e] p-6 rounded-[24px] border border-slate-800 transition-all hover:border-slate-700">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons[$i] }}"></path></svg>
                </div>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-1">{{ $st['nama'] }}</p>
                <h3 class="text-3xl font-extrabold text-white tracking-tight">{{ number_format($st['jumlah'], 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-500 mt-2">
                    {{ $i === 0 ? 'Basis seluruh surat dalam alur' : $fmt($st['persen']) . '% dari total surat' }}
                </p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Funnel --}}
        <div class="lg:col-span-2 bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
            <h4 class="text-lg font-bold text-white">Funnel Surat</h4>
            <p class="text-xs text-slate-500 mb-8">Berapa surat yang sudah mencapai tiap tahap.</p>

            @if ($total === 0)
                <p class="text-sm text-slate-500 py-10 text-center">Belum ada surat di dalam alur.</p>
            @else
                @foreach ($stages as $i => $st)
                    <div class="mx-auto rounded-2xl bg-gradient-to-br {{ $warna[$i] }} text-center py-5 shadow-lg shadow-black/30"
                         style="width: {{ max($st['persen'], 45) }}%">
                        <p class="text-xs font-bold text-white/90">{{ $st['nama'] }}</p>
                        <p class="text-4xl font-extrabold text-white leading-tight">{{ number_format($st['jumlah'], 0, ',', '.') }}</p>
                        <p class="text-[11px] font-semibold text-white/80">{{ $fmt($st['persen']) }}% dari total</p>
                    </div>

                    @if (!$loop->last)
                        <div class="text-center py-2.5 text-[11px] text-slate-500">
                            <span class="block text-blue-400 text-sm leading-none mb-0.5">↓</span>
                            {{ number_format($st['sekarang'], 0, ',', '.') }} surat masih di tahap {{ $st['nama'] }}
                        </div>
                    @endif
                @endforeach

                <p class="text-center text-[11px] text-slate-500 mt-8">
                    Persentase dihitung terhadap total surat sesuai filter yang aktif.
                </p>
            @endif
        </div>

        {{-- Insight --}}
        <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800 self-start">
            <h4 class="text-lg font-bold text-white">Funnel Insights</h4>
            <p class="text-xs text-slate-500 mb-6">Tahap yang perlu diperhatikan.</p>

            <div class="space-y-4">
                <div class="p-5 rounded-2xl bg-blue-500/5 border border-blue-500/15">
                    <p class="text-xs font-bold text-blue-400 mb-1">Tahap Paling Menumpuk</p>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        @if ($tertahan && $tertahan['sekarang'] > 0)
                            {{ $tertahan['nama'] }}: {{ $tertahan['sekarang'] }} surat masih berhenti di tahap ini.
                        @else
                            Tidak ada surat yang tertahan di tahap awal.
                        @endif
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-blue-500/5 border border-blue-500/15">
                    <p class="text-xs font-bold text-blue-400 mb-1">Tingkat Penyelesaian</p>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $fmt($selesaiPersen) }}% surat dalam alur sudah berstatus selesai.
                    </p>
                </div>

                @if ($data['luar'] > 0)
                    <div class="p-5 rounded-2xl bg-amber-500/5 border border-amber-500/15">
                        <p class="text-xs font-bold text-amber-400 mb-1">Di Luar Alur</p>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            {{ $data['luar'] }} surat berstatus di luar alur:
                            @foreach ($data['luar_status'] as $nama => $jumlah)
                                {{ $nama }} ({{ $jumlah }}){{ $loop->last ? '.' : ',' }}
                            @endforeach
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection