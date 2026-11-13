@extends('layouts.app')

@section('title', 'Kelola Surat')

@section('content')
@php
    $badgeClass = function ($st) {
        $k = strtolower((string) $st);
        if (str_contains($k, 'selesai'))   return 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30';
        if (str_contains($k, 'proses'))    return 'bg-blue-500/15 text-blue-300 border-blue-500/30';
        if (str_contains($k, 'disposisi')) return 'bg-amber-500/15 text-amber-300 border-amber-500/30';
        return 'bg-slate-500/15 text-slate-300 border-slate-500/30';
    };
    $inputClass = 'block w-full px-3 py-2.5 border border-slate-700 rounded-xl bg-[#0f1629] text-slate-100 placeholder-slate-500 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 outline-none text-sm';
    $labelClass = 'block text-xs font-semibold text-slate-400 mb-1.5';
@endphp

<div class="max-w-[1400px] mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Surat</h1>
            <p class="text-slate-400 mt-1">Catat, ubah, dan arsipkan surat masuk dan surat keluar.</p>
        </div>
        <button type="button" onclick="openAdd()"
            class="bg-blue-600 text-white font-bold py-2.5 px-5 rounded-xl shadow-lg shadow-blue-900/40 hover:bg-blue-500 active:scale-[0.98] transition-all">
            + Tambah Surat
        </button>
    </div>

    {{-- Pesan --}}
    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-500/10 border-l-4 border-emerald-500 rounded-xl text-emerald-300 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-6 p-4 bg-red-500/10 border-l-4 border-red-500 rounded-xl text-red-300 text-sm font-semibold">{{ session('error') }}</div>
    @endif
    @if ($error)
        <div class="mb-6 p-4 bg-red-500/10 border-l-4 border-red-500 rounded-xl text-red-300 text-sm">
            <p class="font-semibold">Data surat tidak bisa dimuat.</p>
            <p class="mt-1 text-xs font-mono break-words">{{ $error }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-500/10 border-l-4 border-red-500 rounded-xl text-red-300 text-sm">
            <p class="font-semibold mb-1">Surat belum tersimpan, periksa isian berikut:</p>
            <ul class="list-disc ml-5 space-y-0.5">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Cari dan filter --}}
    <form method="GET" action="{{ route('letters.index') }}" class="bg-[#131a2e] border border-slate-800 rounded-2xl p-4 mb-6 flex flex-wrap gap-3 items-center">
        <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari nomor, perihal, atau pihak..."
            class="{{ $inputClass }} flex-1 min-w-[220px]">
        <select name="jenis" class="{{ $inputClass }} w-auto">
            <option value="">Semua jenis</option>
            <option value="masuk"  @selected($filters['jenis'] === 'masuk')>Surat masuk</option>
            <option value="keluar" @selected($filters['jenis'] === 'keluar')>Surat keluar</option>
        </select>
        <select name="status" class="{{ $inputClass }} w-auto">
            <option value="">Semua status</option>
            @foreach ($statuses as $st)
                <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-slate-700 text-white font-semibold py-2.5 px-5 rounded-xl hover:bg-slate-600 transition-all text-sm">Cari</button>
        @if ($filters['q'] !== '' || $filters['jenis'] !== '' || $filters['status'] !== '')
            <a href="{{ route('letters.index') }}" class="text-sm text-slate-400 hover:text-white">Reset</a>
        @endif
    </form>

    {{-- Tabel --}}
    <div class="bg-[#131a2e] border border-slate-800 rounded-[24px] p-6">
        <p class="text-xs text-slate-500 mb-4">{{ $letters->count() }} surat ditampilkan</p>

        @if ($letters->count() === 0)
            <p class="text-sm text-slate-500 py-8 text-center">Belum ada surat yang cocok.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[10px] font-black uppercase tracking-widest text-slate-500 border-b border-slate-800">
                            <th class="pb-3 pr-4">Nomor</th>
                            <th class="pb-3 pr-4">Perihal</th>
                            <th class="pb-3 pr-4">Pihak</th>
                            <th class="pb-3 pr-4">Jenis</th>
                            <th class="pb-3 pr-4">Kategori</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3 pr-4">Tanggal</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @foreach ($letters as $l)
                            <tr class="text-slate-300 hover:bg-slate-800/30">
                                <td class="py-3 pr-4 font-mono text-xs text-slate-400 whitespace-nowrap">{{ $l->nomor_surat }}</td>
                                <td class="py-3 pr-4 font-semibold text-white">
                                    {{ $l->perihal }}
                                    @if (!empty($l->lampiran_url))
                                        <a href="{{ $l->lampiran_url }}" target="_blank" rel="noopener" class="ml-1 text-blue-400 text-xs hover:underline">lampiran</a>
                                    @endif
                                </td>
                                <td class="py-3 pr-4">{{ $l->pihak }}</td>
                                <td class="py-3 pr-4 capitalize">{{ $l->jenis }}</td>
                                <td class="py-3 pr-4 capitalize">{{ $l->kategori }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass($l->status) }}">{{ $l->status ?: '-' }}</span>
                                </td>
                                <td class="py-3 pr-4 text-slate-400 whitespace-nowrap">
                                    {{ $l->tanggal_surat ? \Carbon\Carbon::parse($l->tanggal_surat)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <button type="button" data-letter="{{ json_encode($l) }}" onclick="openEdit(this)"
                                        class="text-blue-400 hover:text-blue-300 font-semibold text-xs mr-3">Edit</button>
                                    <form action="{{ route('letters.destroy', $l->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus surat {{ e($l->nomor_surat) }}? Tindakan ini tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 font-semibold text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Modal tambah / edit --}}
<div id="modal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm overflow-y-auto">
    <div class="min-h-full flex items-center justify-center p-4">
        <div class="bg-[#131a2e] border border-slate-700 rounded-[24px] w-full max-w-2xl p-8 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h3 id="modalTitle" class="text-xl font-bold text-white">Tambah Surat</h3>
                <button type="button" onclick="closeModal()" class="text-slate-500 hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <form id="letterForm" method="POST" action="{{ route('letters.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="methodField" value="PUT" disabled>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="{{ $labelClass }}">Jenis surat</label>
                        <select name="jenis" id="f_jenis" required class="{{ $inputClass }}">
                            <option value="masuk">Surat masuk</option>
                            <option value="keluar">Surat keluar</option>
                        </select>
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Nomor surat</label>
                        <input type="text" name="nomor_surat" id="f_nomor_surat" required placeholder="001/IN/XI/2026" class="{{ $inputClass }}">
                    </div>
                </div>

                <div>
                    <label class="{{ $labelClass }}">Perihal</label>
                    <input type="text" name="perihal" id="f_perihal" required class="{{ $inputClass }}">
                </div>

                <div>
                    <label class="{{ $labelClass }}">Pihak (pengirim atau penerima)</label>
                    <input type="text" name="pihak" id="f_pihak" required class="{{ $inputClass }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="{{ $labelClass }}">Kategori</label>
                        <select name="kategori" id="f_kategori" required class="{{ $inputClass }}">
                            @foreach ($kategori as $k)
                                <option value="{{ $k }}">{{ ucfirst($k) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Jalur</label>
                        <select name="jalur" id="f_jalur" required class="{{ $inputClass }}">
                            @foreach ($jalur as $j)
                                <option value="{{ $j }}">{{ ucfirst($j) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Status</label>
                        <select name="status" id="f_status" required class="{{ $inputClass }}">
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="{{ $labelClass }}">Tanggal surat</label>
                        <input type="date" name="tanggal_surat" id="f_tanggal_surat" required class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="{{ $labelClass }}">Tanggal selesai (opsional)</label>
                        <input type="date" name="tanggal_selesai" id="f_tanggal_selesai" class="{{ $inputClass }}">
                    </div>
                </div>

                <div>
                    <label class="{{ $labelClass }}">Link lampiran (opsional)</label>
                    <input type="text" name="lampiran_url" id="f_lampiran_url" placeholder="https://drive.google.com/... (atau kosongkan)" class="{{ $inputClass }}">
                </div>

                <div>
                    <label class="{{ $labelClass }}">Catatan (opsional)</label>
                    <textarea name="catatan" id="f_catatan" rows="3" class="{{ $inputClass }}"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal()" class="px-5 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 font-semibold text-sm">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-xl hover:bg-blue-500 text-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const storeUrl = @json(route('letters.store'));
    const baseUrl  = @json(url('/surat'));
    const fields   = ['jenis','nomor_surat','perihal','pihak','kategori','jalur','status','tanggal_surat','tanggal_selesai','lampiran_url','catatan'];

    function el(id) { return document.getElementById(id); }

    function showModal() { el('modal').classList.remove('hidden'); }
    function closeModal() { el('modal').classList.add('hidden'); }

    function openAdd() {
        el('modalTitle').textContent = 'Tambah Surat';
        el('letterForm').action = storeUrl;
        el('methodField').disabled = true;
        fields.forEach(f => { el('f_' + f).value = ''; });
        el('f_jenis').value = 'masuk';
        el('f_tanggal_surat').value = new Date().toISOString().slice(0, 10);
        showModal();
    }

    function openEdit(btn) {
        const l = JSON.parse(btn.dataset.letter);
        el('modalTitle').textContent = 'Edit Surat';
        el('letterForm').action = baseUrl + '/' + l.id;
        el('methodField').disabled = false;
        fields.forEach(f => { el('f_' + f).value = l[f] ?? ''; });
        showModal();
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
@endsection