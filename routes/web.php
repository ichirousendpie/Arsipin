<?php

use App\Http\Controllers\AssistantController;
use App\Http\Middleware\EnsureSupabaseLogin;
use App\Services\N8nNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Route login, daftar, dan logout (Supabase Auth) ada di routes/auth.php
require __DIR__.'/auth.php';


// ==========================================
// LANDING PAGE (SEBELUM LOGIN)
// ==========================================
// Didaftarkan setelah auth.php, jadi menimpa route '/' lama kalau ada di sana.

Route::get('/', function () {
    // Yang sudah login langsung ke dashboard
    if (session('admin_id') || session('user_id') || session('admin_nama')) {
        return redirect()->route('overview');
    }

    return view('landing');
})->name('landing');

// Halaman login dipindah dari '/' ke '/login' karena '/' sekarang landing page.
Route::get('/login', function () {
    if (session('admin_id') || session('user_id') || session('admin_nama')) {
        return redirect()->route('overview');
    }

    return view('auth.login');
})->name('login');


// ==========================================
// HELPER: POSISI SURAT DI ALUR
// ==========================================

// Satu-satunya daftar status resmi. Urutannya = urutan tahap di alur surat.
function letterStatuses(): array
{
    return ['Diterima', 'Didisposisi', 'Diproses', 'Selesai'];
}

// 0 = Diterima, 1 = Didisposisi, 2 = Diproses, 3 = Selesai, -1 = status tidak dikenal
function letterStageIndex($l): int
{
    $s = strtolower(trim((string) $l->status));

    if (str_contains($s, 'selesai'))   return 3;
    if (str_contains($s, 'proses'))    return 2;
    if (str_contains($s, 'disposisi')) return 1;
    if (str_contains($s, 'terima'))    return 0;

    return -1;
}


// ==========================================
// DATA OVERVIEW
// ==========================================

function getLetterOverview()
{
    try {
        $letters = DB::table('letters')->orderByDesc('tanggal_surat')->get();
    } catch (\Throwable $e) {
        return [
            'sample'   => true,
            'reason'   => mb_substr($e->getMessage(), 0, 220),
            'summary'  => ['total' => 0, 'masuk' => 0, 'keluar' => 0, 'selesai' => 0],
            'status'   => [],
            'kategori' => [],
            'monthly'  => ['labels' => [], 'masuk' => [], 'keluar' => []],
            'recent'   => [],
        ];
    }

    $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    $labels = [];
    $masuk  = [];
    $keluar = [];

    for ($i = 5; $i >= 0; $i--) {
        $bulan = now()->startOfMonth()->subMonths($i);
        $kunci = $bulan->format('Y-m');

        $labels[] = $namaBulan[$bulan->month - 1];

        $jumlahMasuk  = 0;
        $jumlahKeluar = 0;

        foreach ($letters as $l) {
            if (substr((string) $l->tanggal_surat, 0, 7) === $kunci) {
                if (strtolower((string) $l->jenis) === 'masuk') {
                    $jumlahMasuk++;
                }
                if (strtolower((string) $l->jenis) === 'keluar') {
                    $jumlahKeluar++;
                }
            }
        }

        $masuk[]  = $jumlahMasuk;
        $keluar[] = $jumlahKeluar;
    }

    // Status & kategori dinormalkan (huruf kecil semua lalu huruf pertama besar)
    // supaya "draft" dan "Draft" tidak terhitung dua kali.
    $status   = [];
    $kategori = [];
    $selesai  = 0;

    foreach ($letters as $l) {
        $st   = trim((string) $l->status);
        $nama = $st !== '' ? ucfirst(mb_strtolower($st)) : 'Tanpa status';
        $status[$nama] = ($status[$nama] ?? 0) + 1;

        if (letterStageIndex($l) === 3) {
            $selesai++;
        }

        $kt   = trim((string) $l->kategori);
        $namaKt = $kt !== '' ? ucfirst(mb_strtolower($kt)) : 'Tanpa kategori';
        $kategori[$namaKt] = ($kategori[$namaKt] ?? 0) + 1;
    }
    arsort($kategori);

    $recent = [];
    foreach ($letters->take(5) as $r) {
        $recent[] = (array) $r;
    }

    return [
        'sample'  => false,
        'reason'  => null,
        'summary' => [
            'total'   => $letters->count(),
            'masuk'   => $letters->filter(fn($l) => strtolower((string) $l->jenis) === 'masuk')->count(),
            'keluar'  => $letters->filter(fn($l) => strtolower((string) $l->jenis) === 'keluar')->count(),
            'selesai' => $selesai,
        ],
        'status'   => $status,
        'kategori' => $kategori,
        'monthly'  => ['labels' => $labels, 'masuk' => $masuk, 'keluar' => $keluar],
        'recent'   => $recent,
    ];
}


// ==========================================
// DATA ALUR SURAT (FUNNEL)
// ==========================================

function getLetterFlow(string $jenis = ''): array
{
    $nama = letterStatuses();

    try {
        $letters = DB::table('letters')
            ->when(in_array($jenis, ['masuk', 'keluar'], true), fn($q) => $q->where('jenis', $jenis))
            ->get();
    } catch (\Throwable $e) {
        return [
            'error' => mb_substr($e->getMessage(), 0, 220),
            'stages' => [], 'total' => 0, 'luar' => 0, 'luar_status' => [],
        ];
    }

    $posisi     = [0, 0, 0, 0]; // jumlah surat per posisi saat ini
    $luar       = 0;
    $luarStatus = [];

    foreach ($letters as $l) {
        $i = letterStageIndex($l);

        if ($i < 0) {
            $luar++;
            $st = trim((string) $l->status);
            $k  = $st !== '' ? ucfirst(mb_strtolower($st)) : 'Tanpa status';
            $luarStatus[$k] = ($luarStatus[$k] ?? 0) + 1;
            continue;
        }

        $posisi[$i]++;
    }

    // Funnel kumulatif: surat yang sudah mencapai tahap ini atau lebih jauh
    $base   = array_sum($posisi);
    $stages = [];
    foreach ($nama as $i => $n) {
        $sampai = array_sum(array_slice($posisi, $i));
        $stages[] = [
            'nama'     => $n,
            'jumlah'   => $sampai,
            'sekarang' => $posisi[$i],
            'persen'   => $base > 0 ? round($sampai / $base * 100, 1) : 0,
        ];
    }

    arsort($luarStatus);

    return [
        'error' => null,
        'stages' => $stages,
        'total' => $base,
        'luar' => $luar,
        'luar_status' => $luarStatus,
    ];
}


// ==========================================
// DATA KATEGORI SURAT
// ==========================================

function getLetterCategories(string $jenis = ''): array
{
    try {
        $letters = DB::table('letters')
            ->when(in_array($jenis, ['masuk', 'keluar'], true), fn($q) => $q->where('jenis', $jenis))
            ->get();
    } catch (\Throwable $e) {
        return [
            'error' => mb_substr($e->getMessage(), 0, 220),
            'kategori' => [], 'jalur' => [], 'total' => 0, 'selesai' => 0,
        ];
    }

    $kelompok = function (string $field) use ($letters) {
        $rows = [];

        foreach ($letters as $l) {
            $v    = trim((string) $l->{$field});
            $nama = $v !== '' ? ucfirst(mb_strtolower($v)) : 'Tanpa ' . $field;

            $rows[$nama] ??= ['nama' => $nama, 'total' => 0, 'masuk' => 0, 'keluar' => 0, 'selesai' => 0];

            $rows[$nama]['total']++;

            $j = strtolower((string) $l->jenis);
            if ($j === 'masuk')  $rows[$nama]['masuk']++;
            if ($j === 'keluar') $rows[$nama]['keluar']++;

            if (letterStageIndex($l) === 3) {
                $rows[$nama]['selesai']++;
            }
        }

        foreach ($rows as &$r) {
            $r['persen'] = $r['total'] > 0 ? round($r['selesai'] / $r['total'] * 100, 1) : 0;
        }
        unset($r);

        usort($rows, fn($a, $b) => $b['total'] <=> $a['total']);

        return $rows;
    };

    $selesai = 0;
    foreach ($letters as $l) {
        if (letterStageIndex($l) === 3) $selesai++;
    }

    return [
        'error'    => null,
        'kategori' => $kelompok('kategori'),
        'jalur'    => $kelompok('jalur'),
        'total'    => $letters->count(),
        'selesai'  => $selesai,
    ];
}


// ==========================================
// ATURAN INPUT SURAT
// ==========================================

function cleanLetterInput(Request $request): void
{
    $lampiran = trim((string) $request->input('lampiran_url', ''));

    // Tanda strip atau teks kosong dianggap tidak ada lampiran
    if (in_array($lampiran, ['-', '--', '—', 'n/a', 'N/A'], true)) {
        $lampiran = '';
    }

    $request->merge(['lampiran_url' => $lampiran === '' ? null : $lampiran]);
}

function letterRules(): array
{
    return [
        'jenis'           => ['required', 'in:masuk,keluar'],
        'nomor_surat'     => ['required', 'string', 'max:100'],
        'perihal'         => ['required', 'string', 'max:255'],
        'pihak'           => ['required', 'string', 'max:150'],
        'kategori'        => ['required', 'string', 'max:100'],
        'jalur'           => ['required', 'string', 'max:100'],
        'tanggal_surat'   => ['required', 'date'],
        'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_surat'],
        'status'          => ['required', 'in:' . implode(',', letterStatuses())],
        'lampiran_url'    => ['nullable', 'url', 'max:500'],
        'catatan'         => ['nullable', 'string', 'max:1000'],
    ];
}

function letterMessages(): array
{
    return [
        'required'                       => ':attribute wajib diisi.',
        'url'                            => ':attribute harus berupa link yang valid (diawali https://).',
        'date'                           => ':attribute bukan tanggal yang valid.',
        'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal surat.',
        'in'                             => ':attribute tidak valid.',
        'max'                            => ':attribute terlalu panjang.',
    ];
}


// ==========================================
// HALAMAN DASHBOARD (WAJIB LOGIN)
// ==========================================

Route::middleware(EnsureSupabaseLogin::class)->group(function () {

    // ---- /home: arahkan ke dashboard ----
    Route::get('/home', function () {
        return redirect()->route('overview');
    })->name('home');

    Route::get('/overview', function () {
        return view('dashboard.overview', ['data' => getLetterOverview()]);
    })->name('overview');

    // ---- Kategori Surat ----
    Route::get('/kategori', function (Request $request) {
        $jenis = (string) $request->query('jenis', '');

        return view('dashboard.categories', [
            'data'  => getLetterCategories($jenis),
            'jenis' => $jenis,
        ]);
    })->name('letters.categories');

    // ---- Alur Surat ----
    Route::get('/alur-surat', function (Request $request) {
        $jenis = (string) $request->query('jenis', '');

        return view('dashboard.flow', [
            'data'  => getLetterFlow($jenis),
            'jenis' => $jenis,
        ]);
    })->name('letters.flow');

    // ---- AI Assistant (rule-based, tanpa AI) ----
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
    Route::post('/assistant/ask', [AssistantController::class, 'ask'])->name('assistant.ask');

    // ---- Kelola Surat: daftar ----
    Route::get('/surat', function (Request $request) {
        $q     = trim((string) $request->query('q', ''));
        $jenis = (string) $request->query('jenis', '');
        $stat  = (string) $request->query('status', '');

        $error   = null;
        $letters = collect();
        $opsi    = ['status' => [], 'kategori' => [], 'jalur' => []];

        try {
            $letters = DB::table('letters')
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($w) use ($q) {
                        $w->where('nomor_surat', 'ilike', "%{$q}%")
                          ->orWhere('perihal', 'ilike', "%{$q}%")
                          ->orWhere('pihak', 'ilike', "%{$q}%");
                    });
                })
                ->when(in_array($jenis, ['masuk', 'keluar'], true), fn($query) => $query->where('jenis', $jenis))
                ->when($stat !== '', fn($query) => $query->whereRaw('lower(status) = ?', [mb_strtolower($stat)]))
                ->orderByDesc('tanggal_surat')
                ->orderByDesc('created_at')
                ->limit(300)
                ->get();

            $opsi = [
                'status'   => DB::table('letters')->whereNotNull('status')->distinct()->pluck('status')->all(),
                'kategori' => DB::table('letters')->whereNotNull('kategori')->distinct()->pluck('kategori')->all(),
                'jalur'    => DB::table('letters')->whereNotNull('jalur')->distinct()->pluck('jalur')->all(),
            ];
        } catch (\Throwable $e) {
            $error = mb_substr($e->getMessage(), 0, 250);
        }

        // Gabungkan pilihan bawaan dengan nilai yang sudah ada di tabel
        $gabung = fn(array $bawaan, array $ada) => array_values(array_unique(array_merge($bawaan, array_filter($ada))));

        return view('dashboard.letters', [
            'letters'  => $letters,
            'filters'  => ['q' => $q, 'jenis' => $jenis, 'status' => $stat],
            'error'    => $error,
            'statuses' => letterStatuses(),
            'kategori' => $gabung(['permohonan', 'undangan', 'pemberitahuan', 'sponsor', 'internal'], $opsi['kategori']),
            'jalur'    => $gabung(['langsung', 'email', 'whatsapp'], $opsi['jalur']),
        ]);
    })->name('letters.index');

    // ---- Tambah surat ----
    Route::post('/surat', function (Request $request) {
        cleanLetterInput($request);
        $data = $request->validate(letterRules(), letterMessages());

        $data['id']         = (string) Str::uuid();
        $data['created_at'] = now();

        // Isi created_by hanya kalau id user di sesi berbentuk UUID
        $uid = session('admin_id') ?? session('user_id');
        if (is_string($uid) && Str::isUuid($uid)) {
            $data['created_by'] = $uid;
        }

        try {
            DB::table('letters')->insert($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . mb_substr($e->getMessage(), 0, 200));
        }

        // Kabari n8n (kegagalan di sini tidak mempengaruhi hasil simpan)
        N8nNotifier::send('letter.created', $data);

        return redirect()->route('letters.index')->with('success', 'Surat berhasil ditambahkan.');
    })->name('letters.store');

    // ---- Edit surat ----
    Route::put('/surat/{id}', function (Request $request, string $id) {
        cleanLetterInput($request);
        $data = $request->validate(letterRules(), letterMessages());

        $sebelumnya = null;

        try {
            $row        = DB::table('letters')->where('id', $id)->first();
            $sebelumnya = $row ? (array) $row : null;

            DB::table('letters')->where('id', $id)->update($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui: ' . mb_substr($e->getMessage(), 0, 200));
        }

        // Kabari n8n, termasuk data sebelum diubah supaya perubahan status bisa dideteksi
        N8nNotifier::send('letter.updated', array_merge(['id' => $id], $data), $sebelumnya);

        return redirect()->route('letters.index')->with('success', 'Surat berhasil diperbarui.');
    })->name('letters.update');

    // ---- Hapus surat ----
    Route::delete('/surat/{id}', function (string $id) {
        $terhapus = null;

        try {
            $row      = DB::table('letters')->where('id', $id)->first();
            $terhapus = $row ? (array) $row : null;

            DB::table('letters')->where('id', $id)->delete();
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus: ' . mb_substr($e->getMessage(), 0, 200));
        }

        // Kabari n8n dengan data surat yang baru saja dihapus
        if ($terhapus !== null) {
            N8nNotifier::send('letter.deleted', $terhapus);
        }

        return redirect()->route('letters.index')->with('success', 'Surat berhasil dihapus.');
    })->name('letters.destroy');
});