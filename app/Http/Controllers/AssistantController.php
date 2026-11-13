<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * AI Assistant versi rule-based (tanpa AI sungguhan).
 * Pertanyaan dicocokkan ke kata kunci, jawabannya sudah ditentukan atau dihitung dari tabel letters.
 */
class AssistantController extends Controller
{
    private const STATUSES = ['Diterima', 'Didisposisi', 'Diproses', 'Selesai'];

    public function index()
    {
        return view('dashboard.assistant', ['chips' => $this->defaultChips()]);
    }

    public function ask(Request $request): JsonResponse
    {
        $text = mb_substr(trim((string) $request->input('message', '')), 0, 200);

        if ($text === '') {
            return response()->json([
                'reply' => 'Silakan ketik pertanyaan Anda, atau pilih salah satu pertanyaan cepat di bawah.',
                'chips' => $this->defaultChips(),
            ]);
        }

        $q = $this->normalize($text);

        try {
            $reply = $this->answer($q);
        } catch (\Throwable $e) {
            report($e);
            $reply = 'Maaf, data surat belum bisa diambil saat ini. Coba lagi sebentar, atau cek storage/logs/laravel.log.';
        }

        return response()->json(['reply' => $reply, 'chips' => $this->defaultChips()]);
    }

    // ==========================================
    // PENCOCOKAN PERTANYAAN
    // ==========================================

    private function answer(string $q): string
    {
        // 1. Cari surat: "cari undangan seminar"
        if (preg_match('/^cari\s+(.+)$/u', $q, $m)) {
            return $this->searchLetters($m[1]);
        }

        // 2. Sapaan singkat
        if (mb_strlen($q) <= 20 && preg_match('/\b(halo|hai|hi|hello|pagi|siang|sore|malam)\b/u', $q)) {
            return "Halo! Saya Asisten Arsipin. Saya bisa menjawab seputar cara memakai Arsipin dan menghitung data surat Anda.\n\nCoba pilih pertanyaan cepat di bawah, atau ketik \"bantuan\" untuk melihat daftar topik.";
        }

        $f = $this->parseFilters($q);
        $adaFilter = $f['jenis'] || $f['status'] || $f['not_selesai'] || $f['period'];
        $sebutSurat = $this->has($q, ['surat']);

        $tanyaJumlah = $this->has($q, ['berapa', 'jumlah', 'total']);
        $tanyaDaftar = $this->has($q, ['daftar', 'tampilkan', 'terbaru', 'terakhir', 'surat apa', 'masih', 'belum']);

        // 3. Rincian kategori (angka kategori bukan angka surat)
        if ($this->has($q, ['kategori']) && $this->has($q, ['berapa', 'jumlah', 'terbanyak', 'paling', 'rincian', 'per kategori'])) {
            return $this->categoryBreakdown($f);
        }

        // 4. Ringkasan
        if ($this->has($q, ['ringkasan', 'rangkuman', 'statistik', 'rekap', 'overview'])) {
            return $this->summary($f);
        }

        // 5. Hitung surat
        if ($tanyaJumlah && ($sebutSurat || $adaFilter)) {
            return $this->countLetters($f);
        }

        // 6. Daftar surat
        if ($tanyaDaftar && ($sebutSurat || $adaFilter)) {
            return $this->listLetters($f, $this->has($q, ['terbaru', 'terakhir']));
        }

        // 7. FAQ statis
        $faq = $this->matchFaq($q);
        if ($faq !== null) {
            return $faq;
        }

        return "Maaf, saya belum paham pertanyaan itu. Saya hanya menjawab topik yang sudah ditentukan.\n\n"
            . $this->topicList();
    }

    private function has(string $q, array $words): bool
    {
        foreach ($words as $w) {
            if (str_contains($q, $w)) {
                return true;
            }
        }
        return false;
    }

    private function normalize(string $t): string
    {
        $t = mb_strtolower($t);
        $t = preg_replace('/[^\p{L}\p{N}\s\/]+/u', ' ', $t);
        return trim(preg_replace('/\s+/u', ' ', $t));
    }

    // ==========================================
    // FILTER DARI KALIMAT (jenis, status, periode)
    // ==========================================

    private function parseFilters(string $q): array
    {
        $f = ['jenis' => null, 'status' => null, 'not_selesai' => false, 'period' => null];

        $masuk  = str_contains($q, 'masuk');
        $keluar = str_contains($q, 'keluar');
        if ($masuk && !$keluar) $f['jenis'] = 'masuk';
        if ($keluar && !$masuk) $f['jenis'] = 'keluar';

        if ($this->has($q, ['belum selesai', 'belum rampung', 'belum beres'])) {
            $f['not_selesai'] = true;
        } elseif (str_contains($q, 'selesai')) {
            $f['status'] = 'Selesai';
        } elseif ($this->has($q, ['disposisi'])) {
            $f['status'] = 'Didisposisi';
        } elseif ($this->has($q, ['proses'])) {
            $f['status'] = 'Diproses';
        } elseif ($this->has($q, ['diterima'])) {
            $f['status'] = 'Diterima';
        }

        if (str_contains($q, 'bulan ini')) {
            $f['period'] = [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString(), 'bulan ini'];
        } elseif (str_contains($q, 'bulan lalu')) {
            $b = now()->startOfMonth()->subMonth();
            $f['period'] = [$b->copy()->startOfMonth()->toDateString(), $b->copy()->endOfMonth()->toDateString(), 'bulan lalu'];
        } elseif (str_contains($q, 'tahun ini')) {
            $f['period'] = [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString(), 'tahun ini'];
        }

        return $f;
    }

    private function baseQuery(array $f)
    {
        $query = DB::table('letters');

        if ($f['jenis']) {
            $query->where('jenis', $f['jenis']);
        }
        if ($f['status']) {
            $query->whereRaw('lower(status) = ?', [mb_strtolower($f['status'])]);
        }
        if ($f['not_selesai']) {
            $query->whereRaw("coalesce(lower(status), '') <> ?", ['selesai']);
        }
        if ($f['period']) {
            $query->whereBetween('tanggal_surat', [$f['period'][0], $f['period'][1]]);
        }

        return $query;
    }

    private function describe(array $f): string
    {
        $s = 'surat';
        if ($f['jenis']) $s .= ' ' . $f['jenis'];
        if ($f['status']) $s .= ' berstatus ' . $f['status'];
        if ($f['not_selesai']) $s .= ' yang belum selesai';
        if ($f['period']) $s .= ' pada ' . $f['period'][2];
        return $s;
    }

    private function formatLetter($r): string
    {
        $tgl = $r->tanggal_surat ? Carbon::parse($r->tanggal_surat)->format('d/m/Y') : '-';
        $st  = trim((string) $r->status) !== '' ? $r->status : 'Tanpa status';
        return "• {$r->nomor_surat} · {$r->perihal} ({$r->pihak}) · {$st} · {$tgl}";
    }

    // ==========================================
    // JAWABAN DARI DATA (LIVE)
    // ==========================================

    private function countLetters(array $f): string
    {
        $perJenis = $this->baseQuery($f)
            ->selectRaw('jenis, count(*) as n')
            ->groupBy('jenis')
            ->pluck('n', 'jenis');

        $total  = (int) $perJenis->sum();
        $uraian = $this->describe($f);

        if ($total === 0) {
            return "Tidak ada {$uraian}.";
        }

        $out = "Ada {$total} {$uraian}.";
        if (!$f['jenis']) {
            $out .= ' (' . (int) ($perJenis['masuk'] ?? 0) . ' masuk, ' . (int) ($perJenis['keluar'] ?? 0) . ' keluar)';
        }
        return $out;
    }

    private function listLetters(array $f, bool $terbaru): string
    {
        $limit = 8;
        $total = $this->baseQuery($f)->count();
        $uraian = $this->describe($f);

        if ($total === 0) {
            return "Tidak ada {$uraian}.";
        }

        $rows = $this->baseQuery($f)
            ->orderByDesc('tanggal_surat')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        $judul = $terbaru ? "Surat terbaru ({$uraian}):" : "Daftar {$uraian}:";
        $out = $judul . "\n" . $rows->map(fn($r) => $this->formatLetter($r))->implode("\n");

        if ($total > $limit) {
            $out .= "\n\nMenampilkan {$limit} dari {$total}. Daftar lengkap ada di menu Kelola Surat.";
        }
        return $out;
    }

    private function summary(array $f): string
    {
        $rows = $this->baseQuery($f)
            ->selectRaw("jenis, coalesce(nullif(trim(status), ''), 'Tanpa status') as st, count(*) as n")
            ->groupBy('jenis', 'st')
            ->get();

        $total = (int) $rows->sum('n');
        if ($total === 0) {
            return 'Tidak ada ' . $this->describe($f) . '.';
        }

        $masuk  = (int) $rows->where('jenis', 'masuk')->sum('n');
        $keluar = (int) $rows->where('jenis', 'keluar')->sum('n');

        $perStatus = [];
        foreach ($rows as $r) {
            $nama = ucfirst(mb_strtolower($r->st));
            $perStatus[$nama] = ($perStatus[$nama] ?? 0) + (int) $r->n;
        }

        $out = "Ringkasan " . $this->describe($f) . ":\n• Total: {$total} ({$masuk} masuk, {$keluar} keluar)";
        foreach (self::STATUSES as $s) {
            $out .= "\n• {$s}: " . ($perStatus[$s] ?? 0);
            unset($perStatus[$s]);
        }
        foreach ($perStatus as $nama => $n) {
            $out .= "\n• {$nama}: {$n}";
        }

        $selesai = $rows->filter(fn($r) => mb_strtolower($r->st) === 'selesai')->sum('n');
        $out .= "\n\nTingkat selesai: " . round($selesai / $total * 100, 1) . '%.';

        return $out;
    }

    private function categoryBreakdown(array $f): string
    {
        $rows = $this->baseQuery($f)
            ->selectRaw("lower(coalesce(nullif(trim(kategori), ''), 'tanpa kategori')) as k, count(*) as n")
            ->groupBy('k')
            ->orderByDesc('n')
            ->get();

        if ($rows->isEmpty()) {
            return 'Belum ada data kategori.';
        }

        $total = (int) $rows->sum('n');
        $out = 'Ada ' . $rows->count() . " kategori dari {$total} surat:";
        foreach ($rows->take(6) as $r) {
            $out .= "\n• " . ucfirst($r->k) . ": {$r->n} surat";
        }
        $out .= "\n\nPaling banyak: " . ucfirst($rows->first()->k) . '.';

        return $out;
    }

    private function searchLetters(string $kata): string
    {
        $kata = trim($kata);
        if (mb_strlen($kata) < 2) {
            return 'Kata pencarian terlalu pendek. Contoh: "cari undangan seminar".';
        }

        $like = '%' . addcslashes($kata, '%_\\') . '%';

        $rows = DB::table('letters')
            ->where(function ($w) use ($like) {
                $w->where('nomor_surat', 'ilike', $like)
                  ->orWhere('perihal', 'ilike', $like)
                  ->orWhere('pihak', 'ilike', $like);
            })
            ->orderByDesc('tanggal_surat')
            ->limit(6)
            ->get();

        if ($rows->isEmpty()) {
            return "Tidak ada surat yang cocok dengan \"{$kata}\".";
        }

        return "Hasil pencarian \"{$kata}\":\n" . $rows->map(fn($r) => $this->formatLetter($r))->implode("\n");
    }

    // ==========================================
    // FAQ STATIS
    // ==========================================

    private function matchFaq(string $q): ?string
    {
        $best  = null;
        $skor  = 0;

        foreach ($this->faq() as $item) {
            $s = 0;
            foreach ($item['keys'] as $k) {
                if (str_contains($q, $k)) {
                    $s += mb_strlen($k);
                }
            }
            if ($s > $skor) {
                $skor = $s;
                $best = $item['reply'];
            }
        }

        return $best;
    }

    private function topicList(): string
    {
        return "Topik yang bisa Anda tanyakan:\n"
            . "• Cara menambah, mengubah, dan menghapus surat\n"
            . "• Arti status surat dan alur surat\n"
            . "• Kategori dan jalur surat\n"
            . "• Cara mencari surat (atau ketik: cari <kata>)\n"
            . "• Notifikasi email dan lampiran\n"
            . "• Jumlah surat, contoh: \"berapa surat masuk bulan ini?\"\n"
            . "• Daftar surat, contoh: \"surat yang masih diproses\"\n"
            . "• Ringkasan surat dan kategori terbanyak";
    }

    private function faq(): array
    {
        return [
            [
                'keys' => ['bantuan', 'help', 'topik', 'bisa apa', 'menu'],
                'reply' => "Saya Asisten Arsipin, berbasis aturan (bukan AI), jadi jawabannya pasti dan hanya seputar Arsipin.\n\n" . $this->topicList(),
            ],
            [
                'keys' => ['tambah', 'menambah', 'input', 'catat', 'buat surat', 'bikin surat', 'simpan surat'],
                'reply' => "Cara menambah surat:\n1. Buka menu Kelola Surat.\n2. Klik tombol \"+ Tambah Surat\".\n3. Isi jenis, nomor surat, perihal, pihak, kategori, jalur, status, dan tanggal surat (wajib). Tanggal selesai, link lampiran, dan catatan boleh dikosongkan.\n4. Klik Simpan.",
            ],
            [
                'keys' => ['edit', 'ubah', 'mengubah', 'hapus', 'menghapus', 'revisi', 'perbarui', 'update'],
                'reply' => "Untuk mengubah atau menghapus surat, buka Kelola Surat lalu pakai tombol Edit atau Hapus di kolom Aksi pada baris surat yang dimaksud. Hapus meminta konfirmasi dan tidak bisa dibatalkan.",
            ],
            [
                'keys' => ['arti status', 'status surat', 'status', 'diterima', 'disposisi', 'diproses', 'tahap'],
                'reply' => "Ada 4 status surat, berurutan sesuai tahapnya:\n• Diterima: surat sudah tercatat di sekretariat.\n• Didisposisi: surat sudah diteruskan ke pihak yang menanganinya.\n• Diproses: surat sedang ditindaklanjuti.\n• Selesai: surat sudah tuntas ditangani.",
            ],
            [
                'keys' => ['alur', 'funnel', 'tahapan surat', 'perjalanan surat'],
                'reply' => "Halaman Alur Surat menampilkan perjalanan surat lewat 4 tahap (Diterima, Didisposisi, Diproses, Selesai) dalam bentuk funnel. Angkanya kumulatif: tiap tahap menghitung surat yang sudah mencapai tahap itu atau lebih jauh. Anda bisa memfilternya untuk surat masuk atau surat keluar saja.",
            ],
            [
                'keys' => ['kategori', 'jalur', 'jenis surat'],
                'reply' => "Halaman Kategori Surat mengelompokkan surat berdasarkan kategori (misalnya permohonan, undangan, pemberitahuan, sponsor, internal) dan jalur (langsung, email, whatsapp), lengkap dengan jumlah masuk, keluar, dan persentase selesai. Angka di sana adalah jumlah kategori, sedangkan total surat ada di Kelola Surat dan Overview.",
            ],
            [
                'keys' => ['cari', 'mencari', 'pencarian', 'filter', 'temukan'],
                'reply' => "Di Kelola Surat ada kolom pencarian (nomor, perihal, atau pihak) dan filter jenis serta status. Di chat ini Anda juga bisa mengetik \"cari <kata>\", contohnya \"cari undangan\".",
            ],
            [
                'keys' => ['lampiran', 'link', 'tautan', 'drive', 'file'],
                'reply' => "Lampiran diisi berupa link (misalnya Google Drive) yang diawali https://. Kolom ini boleh dikosongkan. Kalau ada lampiran, tautannya muncul di samping perihal pada tabel Kelola Surat.",
            ],
            [
                'keys' => ['notifikasi', 'email', 'gmail', 'n8n', 'pemberitahuan otomatis'],
                'reply' => "Setiap surat ditambah, diubah, atau dihapus, Arsipin mengirim notifikasi ke email lewat n8n. Kalau pengiriman gagal, surat tetap tersimpan seperti biasa.",
            ],
            [
                'keys' => ['export', 'ekspor', 'unduh', 'download', 'cetak', 'csv', 'pdf', 'laporan'],
                'reply' => "Fitur export laporan belum tersedia di Arsipin. Untuk sementara, data bisa dilihat dan difilter di Kelola Surat.",
            ],
            [
                'keys' => ['keluar akun', 'logout', 'log out', 'sign out', 'login', 'masuk akun', 'daftar akun', 'password', 'sandi'],
                'reply' => "Tombol Keluar ada di bagian bawah sidebar dan akan membawa Anda kembali ke beranda. Untuk masuk lagi, klik Masuk di beranda dan login dengan akun Anda.",
            ],
            [
                'keys' => ['arsipin', 'aplikasi ini', 'tentang', 'fungsi', 'kegunaan'],
                'reply' => "Arsipin adalah sekretariat digital himpunan untuk mencatat dan memantau surat masuk dan surat keluar. Menunya: Overview (ringkasan dan grafik), Kategori Surat, Alur Surat, Kelola Surat, dan AI Assistant ini.",
            ],
            [
                'keys' => ['overview', 'dashboard', 'grafik', 'beranda dashboard'],
                'reply' => "Overview menampilkan ringkasan total surat, surat masuk, surat keluar, dan surat selesai, plus grafik per bulan, per status, per kategori, dan daftar surat terbaru.",
            ],
            [
                'keys' => ['ai', 'chatbot', 'bot', 'pintar', 'siapa kamu', 'siapa anda'],
                'reply' => "Saya asisten berbasis aturan, bukan AI. Saya hanya menjawab topik yang sudah ditentukan dan menghitung data langsung dari tabel surat. Ketik \"bantuan\" untuk melihat daftar topiknya.",
            ],
        ];
    }

    private function defaultChips(): array
    {
        return [
            'Berapa total surat?',
            'Surat yang masih diproses',
            'Surat terbaru',
            'Ringkasan surat',
            'Apa arti status surat?',
            'Cara menambah surat',
        ];
    }
}