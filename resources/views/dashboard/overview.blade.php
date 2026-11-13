@extends('layouts.app')

@section('title', 'Overview')

@section('content')
@php
    $s = $data['summary'];

    $warnaStatus = ['#64748b', '#f59e0b', '#3b82f6', '#10b981', '#a855f7', '#ec4899', '#14b8a6'];

    $badgeClass = function ($st) {
        $k = strtolower((string) $st);
        if (str_contains($k, 'selesai'))   return 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30';
        if (str_contains($k, 'proses'))    return 'bg-blue-500/15 text-blue-300 border-blue-500/30';
        if (str_contains($k, 'disposisi')) return 'bg-amber-500/15 text-amber-300 border-amber-500/30';
        return 'bg-slate-500/15 text-slate-300 border-slate-500/30';
    };

    $persen = fn($a, $b) => $b > 0 ? round($a / $b * 100, 1) : 0;
    $fmt    = fn($n) => number_format($n, 1, ',', '.');

    $kategori   = $data['kategori'] ?? [];
    $maksKat    = count($kategori) ? max($kategori) : 0;
    $topKategori = count($kategori) ? array_key_first($kategori) : null;
    $totalStatus = array_sum($data['status']);

    $cards = [
        ['label' => 'Total Surat',   'value' => $s['total'],   'note' => 'Seluruh surat tercatat',                          'icon' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['label' => 'Surat Masuk',   'value' => $s['masuk'],   'note' => $fmt($persen($s['masuk'], $s['total'])) . '% dari total',   'icon' => 'M19 14l-7 7m0 0l-7-7m7 7V3'],
        ['label' => 'Surat Keluar',  'value' => $s['keluar'],  'note' => $fmt($persen($s['keluar'], $s['total'])) . '% dari total',  'icon' => 'M5 10l7-7m0 0l7 7m-7-7v18'],
        ['label' => 'Surat Selesai', 'value' => $s['selesai'], 'note' => $fmt($persen($s['selesai'], $s['total'])) . '% tingkat penyelesaian', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
@endphp

<div class="max-w-[1400px] mx-auto">
    {{-- Judul halaman --}}
    <div class="mb-8">
        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400 mb-2">Letter Intelligence</p>
        <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
        <p class="text-slate-400 mt-1">Pantau perkembangan surat masuk dan surat keluar himpunan.</p>
    </div>

    @if ($data['sample'])
        <div class="mb-8 p-4 bg-amber-500/10 border-l-4 border-amber-500 rounded-xl text-amber-300 text-sm">
            <p class="font-semibold">Menampilkan data contoh karena database belum tersambung.</p>
            @if (!empty($data['reason']))
                <p class="mt-1 text-xs text-amber-200/80 font-mono break-words">{{ $data['reason'] }}</p>
            @endif
        </div>
    @endif

    {{-- Banner sambutan --}}
    <div class="relative overflow-hidden mb-8 p-8 rounded-[28px] bg-gradient-to-br from-[#1e3a8a] via-[#1d4ed8] to-[#4f46e5] shadow-xl shadow-blue-950/40">
        <div class="absolute -right-16 -top-16 w-72 h-72 rounded-full bg-white/10"></div>
        <div class="absolute right-24 -bottom-24 w-64 h-64 rounded-full bg-white/5"></div>
        <div class="relative">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-200 mb-3">Welcome to Arsipin ✦</p>
            <h2 class="text-3xl font-extrabold text-white mb-3">Arsip surat, dibuat sederhana.</h2>
            <p class="text-blue-100 max-w-xl leading-relaxed text-sm">Pantau surat masuk dan keluar, lihat posisi tiap surat di alurnya, dan temukan insight penting dalam satu dasbor.</p>
        </div>
    </div>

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

    {{-- Distribusi status & surat per kategori --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
            <h4 class="text-lg font-bold text-white">Distribusi Status</h4>
            <p class="text-xs text-slate-500 mb-6">Posisi surat di alur saat ini.</p>

            @if ($totalStatus === 0)
                <p class="text-sm text-slate-500">Belum ada data.</p>
            @else
                <div class="flex items-center gap-8">
                    <div class="relative w-[170px] h-[170px] shrink-0">
                        <canvas id="statusChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-extrabold text-white">{{ number_format($totalStatus, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-slate-500">Total Surat</span>
                        </div>
                    </div>

                    <ul class="flex-1 space-y-3 text-sm">
                        @foreach ($data['status'] as $nama => $jumlah)
                            <li class="flex items-center justify-between">
                                <span class="flex items-center text-slate-400">
                                    <span class="w-2.5 h-2.5 rounded-full mr-3" style="background: {{ $warnaStatus[$loop->index % count($warnaStatus)] }}"></span>
                                    {{ $nama }}
                                </span>
                                <span class="font-bold text-white">{{ $fmt($persen($jumlah, $totalStatus)) }}%</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
            <h4 class="text-lg font-bold text-white">Surat per Kategori</h4>
            <p class="text-xs text-slate-500 mb-6">Perbandingan jumlah surat tiap kategori.</p>

            @if (count($kategori) === 0)
                <p class="text-sm text-slate-500">Belum ada data.</p>
            @else
                <div class="space-y-5">
                    @foreach ($kategori as $nama => $jumlah)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-400">{{ $nama }}</span>
                                <span class="font-bold text-white">{{ $jumlah }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 rounded-full bg-gradient-to-r from-blue-600 to-sky-400" style="width: {{ $maksKat > 0 ? round($jumlah / $maksKat * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Volume per bulan --}}
    <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800 mb-8">
        <div class="mb-6">
            <h4 class="text-lg font-bold text-white">Volume Surat per Bulan</h4>
            <p class="text-xs text-slate-500">6 bulan terakhir</p>
        </div>
        <div class="h-[300px]"><canvas id="monthlyChart"></canvas></div>
    </div>

    {{-- Quick insights --}}
    <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800 mb-8">
        <h4 class="text-lg font-bold text-white">Quick Insights ✦</h4>
        <p class="text-xs text-slate-500 mb-6">Ringkasan otomatis berdasarkan data surat.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="p-5 rounded-2xl bg-blue-500/5 border border-blue-500/15">
                <p class="text-xs font-bold text-blue-400 mb-1">Tingkat Penyelesaian</p>
                <p class="text-xs text-slate-400 leading-relaxed">
                    {{ $fmt($persen($s['selesai'], $s['total'])) }}% surat sudah selesai, yaitu {{ $s['selesai'] }} dari {{ $s['total'] }} surat.
                </p>
            </div>
            <div class="p-5 rounded-2xl bg-blue-500/5 border border-blue-500/15">
                <p class="text-xs font-bold text-blue-400 mb-1">Kategori Terbanyak</p>
                <p class="text-xs text-slate-400 leading-relaxed">
                    @if ($topKategori)
                        Kategori {{ $topKategori }} paling banyak, dengan {{ $kategori[$topKategori] }} surat.
                    @else
                        Belum ada data kategori.
                    @endif
                </p>
            </div>
        </div>

        <a href="{{ route('letters.flow') }}" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-blue-900/40 transition-all">
            Lihat Alur Surat →
        </a>
    </div>

    {{-- Surat terbaru --}}
    <div class="bg-[#131a2e] p-8 rounded-[28px] border border-slate-800">
        <h4 class="text-lg font-bold text-white mb-6">Surat Terbaru</h4>

        @if (count($data['recent']) === 0)
            <p class="text-sm text-slate-500">Belum ada surat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[10px] font-black uppercase tracking-widest text-slate-500 border-b border-slate-800">
                            <th class="pb-3 pr-4">Nomor</th>
                            <th class="pb-3 pr-4">Perihal</th>
                            <th class="pb-3 pr-4">Pihak</th>
                            <th class="pb-3 pr-4">Jenis</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @foreach ($data['recent'] as $r)
                            <tr class="text-slate-300">
                                <td class="py-3 pr-4 font-mono text-xs text-slate-400">{{ $r['nomor_surat'] ?? '-' }}</td>
                                <td class="py-3 pr-4 font-semibold text-white">{{ $r['perihal'] ?? '-' }}</td>
                                <td class="py-3 pr-4">{{ $r['pihak'] ?? '-' }}</td>
                                <td class="py-3 pr-4 capitalize">{{ $r['jenis'] ?? '-' }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass($r['status'] ?? '') }}">{{ $r['status'] ?: '-' }}</span>
                                </td>
                                <td class="py-3 text-slate-400">
                                    {{ !empty($r['tanggal_surat']) ? \Carbon\Carbon::parse($r['tanggal_surat'])->format('d/m/Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: @json($data['monthly']['labels']),
            datasets: [
                { label: 'Surat Masuk',  data: @json($data['monthly']['masuk']),  backgroundColor: '#3b82f6', borderRadius: 6 },
                { label: 'Surat Keluar', data: @json($data['monthly']['keluar']), backgroundColor: '#818cf8', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } },
            scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    const statusEl = document.getElementById('statusChart');
    if (statusEl) {
        new Chart(statusEl, {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($data['status'])),
                datasets: [{
                    data: @json(array_values($data['status'])),
                    backgroundColor: @json($warnaStatus),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
@endsection