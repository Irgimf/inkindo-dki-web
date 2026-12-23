<?php

namespace App\Http\Controllers;

use App\Support\SbuCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MemberController extends Controller
{
    private const DIRECTORY_CACHE_KEY = 'members_directory_sot_v1';
    private const DIRECTORY_CACHE_TTL = 60; // seconds

    /**
     * Strictly verify that the authenticated user is an Admin or Super Admin.
     */
    private function isAdmin(): bool
    {
        if (!Auth::check()) {
            return false;
        }
        $user = Auth::user();
        return $user !== null && in_array((string) ($user->role ?? ''), ['admin', 'super_admin'], true);
    }

    /**
     * Map Laravel SBU label to CodeIgniter `kategori_sbu` format.
     */
    private function mapSbuToCi4(string $sbu): string
    {
        $sbu = trim($sbu);
        if ($sbu === 'Jasa Konstruksi dan Non Jasa Konstruksi' || $sbu === 'NJK dan JK') {
            return 'NJK dan JK';
        }
        if ($sbu === 'Tidak Punya Keduanya' || $sbu === 'Tidak Punya NJK dan JK') {
            return 'Tidak Punya NJK dan JK';
        }
        if ($sbu === 'Non Jasa Konstruksi') {
            return 'Non Jasa Konstruksi';
        }
        return 'Jasa Konstruksi';
    }

    /**
     * Map CodeIgniter `kategori_sbu` format to public web display label.
     */
    private function mapCi4ToWebSbu(?string $kategori): string
    {
        $kat = trim((string) $kategori);
        if ($kat === 'NJK dan JK' || $kat === 'Jasa Konstruksi dan Non Jasa Konstruksi') {
            return 'Jasa Konstruksi dan Non Jasa Konstruksi';
        }
        if ($kat === 'Tidak Punya NJK dan JK' || $kat === 'Tidak Punya Keduanya') {
            return 'Tidak Punya Keduanya';
        }
        if ($kat === 'Non Jasa Konstruksi') {
            return 'Non Jasa Konstruksi';
        }
        return 'Jasa Konstruksi';
    }

    private function resolveJenisSbu(?string $jenisSbu, string $kodeKbli = '', string $companyKategori = 'Jasa Konstruksi'): string
    {
        $kat = trim($companyKategori);
        if ($kat === 'Non Jasa Konstruksi') {
            return 'Non Jasa Konstruksi';
        }
        if ($kat === 'Jasa Konstruksi') {
            return 'Jasa Konstruksi';
        }

        $jenis = trim((string) $jenisSbu);
        if ($jenis === 'Non Jasa Konstruksi' || strtoupper($jenis) === 'NJK') {
            return 'Non Jasa Konstruksi';
        }
        if ($jenis === 'Jasa Konstruksi' || strtoupper($jenis) === 'JK') {
            return 'Jasa Konstruksi';
        }

        $kode = strtoupper(trim($kodeKbli));
        if ($kode !== '' && (preg_match('/^[0-9]/', $kode) || str_starts_with($kode, 'NJK') || str_starts_with($kode, 'SC') || str_starts_with($kode, 'MS'))) {
            return 'Non Jasa Konstruksi';
        }
        return 'Jasa Konstruksi';
    }

    /**
     * Format a single company row with its preloaded SBU and project rows for the frontend.
     */
    private function formatCompanyForFrontend(object $comp, array $sbuRows = [], array $experienceRows = []): array
    {
        $sbuItems = [];
        $hasJk = false;
        $hasNjk = false;
        $sectorMap = [];

        foreach ($sbuRows as $s) {
            $kode = (string) ($s->kode_kbli ?? '');
            $jenis = $this->resolveJenisSbu($s->jenis_sbu ?? null, $kode, 'NJK dan JK');
            $isNjk = ($jenis === 'Non Jasa Konstruksi');
            if ($isNjk) {
                $hasNjk = true;
            } else {
                $hasJk = true;
            }
            $sec = SbuCatalog::resolveSector($kode, $jenis);
            $sectorMap[$sec['code']] = $sec;

            $sbuItems[] = [
                'code'         => trim($kode . ' - ' . ($s->judul_kbli ?? ''), ' -'),
                'kode_kbli'    => $kode,
                'judul_kbli'   => (string) ($s->judul_kbli ?? ''),
                'jenis'        => $isNjk ? 'Jasa Non Konstruksi' : 'Jasa Konstruksi',
                'sektor_code'  => $sec['code'],
                'sektor_label' => $sec['label'],
                'kelas'        => $s->kualifikasi ?: ($comp->kualifikasi ?: 'Menengah'),
                'masaBerlaku'  => !empty($s->masa_berlaku) ? date('d-m-Y', strtotime((string) $s->masa_berlaku)) : '-',
                'subbidang'    => [],
            ];
        }

        $sbuCategories = [];
        if ($hasJk) {
            $sbuCategories[] = 'Jasa Konstruksi';
        }
        if ($hasNjk) {
            $sbuCategories[] = 'Jasa Non Konstruksi';
        }

        if ($hasJk && $hasNjk) {
            $sbuDisplay = 'Jasa Konstruksi & Jasa Non Konstruksi';
        } elseif ($hasJk) {
            $sbuDisplay = 'Jasa Konstruksi';
        } elseif ($hasNjk) {
            $sbuDisplay = 'Jasa Non Konstruksi';
        } else {
            $sbuDisplay = '-';
        }

        $fmtDate = static function (?string $raw): string {
            $v = trim((string) $raw);
            if ($v === '') {
                return '';
            }
            $months = [
                '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
                '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
                '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
            ];
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m)) {
                return ((int) $m[3]) . ' ' . ($months[$m[2]] ?? $m[2]) . ' ' . $m[1];
            }
            if (preg_match('/^(\d{4})-(\d{2})$/', $v, $m)) {
                return ($months[$m[2]] ?? $m[2]) . ' ' . $m[1];
            }
            return $v;
        };

        $experiences = [];
        foreach ($experienceRows as $e) {
            $rawStr = (string) ($e->nilai_proyek ?? '');
            $rawNoDec = preg_replace('/[,\.]\d{2}$/', '', trim($rawStr));
            $rawNilai = preg_replace('/[^0-9]/', '', $rawNoDec ?? '');
            $nilaiAngka = $rawNilai !== '' ? (int) $rawNilai : 0;
            $formattedNilai = $rawNilai !== ''
                ? 'Rp ' . number_format((float) $rawNilai, 0, ',', '.')
                : ($rawStr ?: '-');
            $formattedNilaiAngkaOnly = $rawNilai !== ''
                ? number_format((float) $rawNilai, 0, ',', '.')
                : ($rawStr ?: '-');

            $tglKontrakFmt = $fmtDate($e->tgl_kontrak ?? ($e->tanggal_mulai ?? ''));
            $tglBastFmt    = $fmtDate($e->tgl_bast ?? ($e->tanggal_selesai ?? ''));

            $experiences[] = [
                'id'                   => (int) $e->id,
                'nama_pekerjaan'       => (string) ($e->nama_pekerjaan ?? '-'),
                'lokasi'               => (string) ($e->lokasi ?? ''),
                'pemberi_tugas'        => (string) ($e->pemberi_tugas ?? ''),
                'alamat_pemberi_tugas' => (string) ($e->alamat_pemberi_tugas ?? ''),
                'no_kontrak'           => (string) ($e->no_kontrak ?? ''),
                'tgl_kontrak'          => $tglKontrakFmt,
                'no_bast'              => (string) ($e->no_bast ?? ''),
                'tgl_bast'             => $tglBastFmt,
                'nilai_proyek'         => $formattedNilai,
                'nilai_proyek_rp'      => $formattedNilaiAngkaOnly,
                'nilai_proyek_angka'   => $nilaiAngka,
                'tanggal_mulai'        => (string) ($e->tanggal_mulai ?? ''),
                'tanggal_selesai'      => (string) ($e->tanggal_selesai ?? ''),
                'tahun_proyek'         => (string) ($e->tahun_proyek ?: '-'),
                'lama_proyek'          => (string) ($e->lama_proyek ?: '-'),
            ];
        }

        $slug = trim((string) ($comp->slug ?? ''));
        if ($slug === '') {
            $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', (string) ($comp->nama_pt ?? 'perusahaan')) ?? '', '-'));
            if ($slug === '') {
                $slug = (string) $comp->id;
            }
        }

        return [
            'id'                  => (int) $comp->id,
            'slug'                => $slug,
            'target_url'          => '/perusahaan/' . rawurlencode($slug),
            'name'                => (string) ($comp->nama_pt ?? ''),
            'nama_pjbu'           => (string) ($comp->nama_pjbu ?: '-'),
            'npa'                 => (string) ($comp->no_kta ?? ''),
            'status'              => (string) ($comp->status ?: 'Penuh'),
            'kualifikasi'         => (string) ($comp->kualifikasi ?: 'Menengah'),
            'wilayah'             => (string) ($comp->wilayah ?: 'Jakarta Selatan'),
            'sbu'                 => $sbuDisplay,
            'has_jk'              => $hasJk,
            'has_njk'             => $hasNjk,
            'sbu_categories'      => $sbuCategories,
            'sectors'             => array_keys($sectorMap),
            'sub_kodes'           => array_values(array_unique(array_filter(array_map(static fn ($it) => (string) ($it['kode_kbli'] ?? ''), $sbuItems)))),
            'sector_details'      => array_values($sectorMap),
            'alamat_domisili'     => (string) ($comp->alamat_pt ?: '-'),
            'alamat_surat'        => (string) ($comp->alamat_surat ?: ($comp->alamat_pt ?: '-')),
            'telepon'             => (string) ($comp->telepon ?: '-'),
            'fax'                 => (string) ($comp->fax ?: '-'),
            'email'               => (string) ($comp->email ?: '-'),
            'website'             => (string) ($comp->website ?: '-'),
            'logo'                => ltrim((string) ($comp->logo ?? ''), '/'),
            'deskripsi'           => (string) ($comp->deskripsi ?? ''),
            'nama_pic'            => (string) ($comp->nama_pic ?? ''),
            'no_pic'              => (string) ($comp->no_pic ?? ''),
            'company_profile_pdf' => ltrim((string) ($comp->company_profile_pdf ?? ''), '/'),
            'sbuItems'            => $sbuItems,
            'experiences'         => $experiences,
        ];
    }

    /**
     * Sync SBU items array into the `sbu` table for a given company (Single Source of Truth).
     */
    private function syncCompanySbus(int $companyId, int $ownerUserId, string $kategoriSbu, string $defaultKualifikasi, array $sbuItems): void
    {
        $now = now()->format('Y-m-d H:i:s');
        $desiredKblis = [];

        foreach ($sbuItems as $item) {
            $kelas = $item['kelas'] ?? $defaultKualifikasi;
            $masaBerlaku = (!empty($item['masaBerlaku']) && $item['masaBerlaku'] !== '-') ? $item['masaBerlaku'] : null;
            if ($masaBerlaku !== null && preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $masaBerlaku, $dm)) {
                $masaBerlaku = "{$dm[3]}-{$dm[2]}-{$dm[1]}";
            }
            $itemJenis = $item['jenis'] ?? null;
            $subbidangs = $item['subbidang'] ?? [];

            if (!empty($subbidangs) && is_array($subbidangs)) {
                foreach ($subbidangs as $sub) {
                    $parts = explode(' - ', (string) $sub, 2);
                    $kode = trim($parts[0] ?? '');
                    $judul = trim($parts[1] ?? (string) $sub);
                    if ($kode !== '') {
                        $desiredKblis[$kode] = [
                            'jenis_sbu'    => $this->resolveJenisSbu($itemJenis, $kode, $kategoriSbu),
                            'kode_kbli'    => $kode,
                            'judul_kbli'   => $judul,
                            'kualifikasi'  => $kelas,
                            'masa_berlaku' => $masaBerlaku,
                        ];
                    }
                }
            } elseif (!empty($item['code'])) {
                $parts = explode(' - ', (string) $item['code'], 2);
                $kode = trim($parts[0] ?? '');
                $judul = trim($parts[1] ?? (string) $item['code']);
                if ($kode !== '') {
                    $desiredKblis[$kode] = [
                        'jenis_sbu'    => $this->resolveJenisSbu($itemJenis, $kode, $kategoriSbu),
                        'kode_kbli'    => $kode,
                        'judul_kbli'   => $judul,
                        'kualifikasi'  => $kelas,
                        'masa_berlaku' => $masaBerlaku,
                    ];
                }
            }
        }

        $existingSbus = DB::table('sbu')->where('company_id', $companyId)->get();
        $existingByKode = [];
        foreach ($existingSbus as $sbuRow) {
            $existingByKode[$sbuRow->kode_kbli] = $sbuRow;
        }

        foreach ($desiredKblis as $kode => $kbliData) {
            if (isset($existingByKode[$kode])) {
                DB::table('sbu')->where('id', $existingByKode[$kode]->id)->update([
                    'jenis_sbu'    => $kbliData['jenis_sbu'],
                    'judul_kbli'   => $kbliData['judul_kbli'],
                    'kualifikasi'  => $kbliData['kualifikasi'],
                    'masa_berlaku' => $kbliData['masa_berlaku'],
                    'updated_at'   => $now,
                ]);
            } else {
                DB::table('sbu')->insert([
                    'user_id'      => $ownerUserId,
                    'company_id'   => $companyId,
                    'jenis_sbu'    => $kbliData['jenis_sbu'],
                    'kode_kbli'    => $kbliData['kode_kbli'],
                    'judul_kbli'   => $kbliData['judul_kbli'],
                    'kualifikasi'  => $kbliData['kualifikasi'],
                    'masa_berlaku' => $kbliData['masa_berlaku'],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }

        $removedSbuIds = [];
        foreach ($existingByKode as $kode => $sbuRow) {
            if (!isset($desiredKblis[$kode])) {
                $removedSbuIds[] = (int) $sbuRow->id;
            }
        }

        if (!empty($removedSbuIds)) {
            DB::table('sbu_projects')->whereIn('sbu_id', $removedSbuIds)->delete();
            DB::table('sbu')->whereIn('id', $removedSbuIds)->delete();
        }
    }

    /**
     * Extract comparable completion sort key (YYYYMMDD) from an experience row.
     */
    private function extractExperienceCompletionKey(object $e): string
    {
        $bast = trim((string) ($e->tgl_bast ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $bast, $m)) {
            return $m[1] . $m[2] . $m[3];
        }

        $end = trim((string) ($e->tanggal_selesai ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $end, $m)) {
            return $m[1] . $m[2] . $m[3];
        }
        if (preg_match('/^(\d{4})-(\d{2})$/', $end, $m)) {
            return $m[1] . $m[2] . '31';
        }

        $kontrak = trim((string) ($e->tgl_kontrak ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $kontrak, $m)) {
            return $m[1] . $m[2] . $m[3];
        }

        $start = trim((string) ($e->tanggal_mulai ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $start, $m)) {
            return $m[1] . $m[2] . $m[3];
        }
        if (preg_match('/^(\d{4})-(\d{2})$/', $start, $m)) {
            return $m[1] . $m[2] . '01';
        }

        $haystack = trim((string) ($e->tahun_proyek ?? '') . ' ' . (string) ($e->lama_proyek ?? ''));
        if ($haystack !== '' && preg_match_all('/\b((?:19|20)\d{2})\b/', $haystack, $ym) && !empty($ym[1])) {
            $maxYear = max(array_map('intval', $ym[1]));
            return $maxYear . '0000';
        }

        return '00000000';
    }

    /**
     * Sort experience rows descending by completion year/date (newest finished first).
     */
    private function sortExperiencesDesc(array $rows): array
    {
        usort($rows, function (object $a, object $b): int {
            $ka = $this->extractExperienceCompletionKey($a);
            $kb = $this->extractExperienceCompletionKey($b);
            $cmp = strcmp($kb, $ka);
            if ($cmp !== 0) {
                return $cmp;
            }
            return ((int) ($b->id ?? 0)) <=> ((int) ($a->id ?? 0));
        });
        return $rows;
    }

    /**
     * Return all members and summary statistics as JSON from the Single Source of Truth (`companies`, `sbu`, `sbu_projects`).
     * Uses 3 batch queries + short-TTL caching (eliminating N+1 queries and per-request Schema checks).
     */
    public function index(): JsonResponse
    {
        $companies = DB::table('companies')->orderBy('id', 'asc')->get();
        $companyIds = $companies->pluck('id')->all();

        $sbusByCompany = [];
        $experiencesByCompany = [];

        if (!empty($companyIds)) {
            $allSbus = DB::table('sbu')
                ->whereIn('company_id', $companyIds)
                ->orderBy('id', 'asc')
                ->get();

            foreach ($allSbus as $s) {
                $sbusByCompany[(int) $s->company_id][] = $s;
            }

            if (Schema::hasTable('company_experiences')) {
                $allExps = DB::table('company_experiences')
                    ->whereIn('company_id', $companyIds)
                    ->get();
                foreach ($allExps as $e) {
                    $experiencesByCompany[(int) $e->company_id][] = $e;
                }
                foreach ($experiencesByCompany as $cid => $expList) {
                    $experiencesByCompany[$cid] = $this->sortExperiencesDesc($expList);
                }
            }
        }

        $total = $companies->count();
        $besarCount = 0;
        $menengahCount = 0;
        $kecilCount = 0;
        $formatted = [];

        foreach ($companies as $comp) {
            $kual = (string) ($comp->kualifikasi ?? '');
            if ($kual === 'Besar') {
                $besarCount++;
            } elseif ($kual === 'Menengah') {
                $menengahCount++;
            } elseif ($kual === 'Kecil') {
                $kecilCount++;
            }

            $cId = (int) $comp->id;
            $formatted[] = $this->formatCompanyForFrontend(
                $comp,
                $sbusByCompany[$cId] ?? [],
                $experiencesByCompany[$cId] ?? []
            );
        }

        return response()->json([
            'success'        => true,
            'is_admin'       => $this->isAdmin(),
            'sector_catalog' => SbuCatalog::getSectorsByCategory(),
            'stats'          => [
                'total'          => $total,
                'besar_count'    => $besarCount,
                'menengah_count' => $menengahCount,
                'kecil_count'    => $kecilCount,
                'besar_pct'      => $total > 0 ? round(($besarCount / $total) * 100) : 0,
                'menengah_pct'   => $total > 0 ? round(($menengahCount / $total) * 100) : 0,
                'kecil_pct'      => $total > 0 ? round(($kecilCount / $total) * 100) : 0,
            ],
            'members'        => $formatted,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function showCompany(string $slug): JsonResponse
    {
        $row = null;
        if (Schema::hasColumn('companies', 'slug')) {
            $row = DB::table('companies')->where('slug', $slug)->first();
        }
        if (!$row && is_numeric($slug)) {
            $row = DB::table('companies')->where('id', (int) $slug)->first();
        }
        if (!$row) {
            $all = DB::table('companies')->get();
            foreach ($all as $c) {
                $computed = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', (string) ($c->nama_pt ?? '')) ?? '', '-'));
                if ($computed === strtolower($slug)) {
                    $row = $c;
                    break;
                }
            }
        }

        if (!$row) {
            return response()->json(['message' => 'Profil perusahaan tidak ditemukan.'], 404);
        }

        $sbus = DB::table('sbu')->where('company_id', $row->id)->orderBy('id', 'asc')->get()->all();
        $exps = Schema::hasTable('company_experiences')
            ? $this->sortExperiencesDesc(
                DB::table('company_experiences')->where('company_id', $row->id)->get()->all()
            )
            : [];

        return response()->json([
            'company' => $this->formatCompanyForFrontend($row, $sbus, $exps),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function storeCompanyMessage(Request $request, string $slug): JsonResponse
    {
        if (!Schema::hasTable('company_messages')) {
            return response()->json(['message' => 'Layanan pesan perusahaan belum tersedia.'], 500);
        }

        $row = null;
        if (Schema::hasColumn('companies', 'slug')) {
            $row = DB::table('companies')->where('slug', $slug)->first();
        }
        if (!$row && is_numeric($slug)) {
            $row = DB::table('companies')->where('id', (int) $slug)->first();
        }
        if (!$row) {
            return response()->json(['message' => 'Perusahaan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'nama_perusahaan'  => ['required', 'string', 'max:255'],
            'email_perusahaan' => ['required', 'email', 'max:150'],
            'no_telepon'       => ['required', 'string', 'max:100'],
            'nama_pic'         => ['required', 'string', 'max:150'],
            'pesan'            => ['required', 'string', 'max:3000'],
        ]);

        DB::table('company_messages')->insert([
            'company_id'       => (int) $row->id,
            'nama_perusahaan'  => trim($validated['nama_perusahaan']),
            'email_perusahaan' => trim($validated['email_perusahaan']),
            'no_telepon'       => trim($validated['no_telepon']),
            'nama_pic'         => trim($validated['nama_pic']),
            'pesan'            => trim($validated['pesan']),
            'is_read'          => 0,
            'created_at'       => now(),
        ]);

        return response()->json([
            'status'  => 'ok',
            'message' => 'Pesan Anda telah berhasil dikirim ke dashboard ' . $row->nama_pt . '.',
        ], 201);
    }

    /**
     * Store a newly created member directly into `companies` and `sbu` (Admin only).
     */
    public function store(Request $request): JsonResponse
    {
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Admin Kesekretariatan yang dapat menambah data anggota.',
            ], 403);
        }

        $validated = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'npa'                     => ['required', 'string', 'max:100', 'unique:companies,no_kta'],
            'status'                  => ['required', 'string', 'max:50'],
            'kualifikasi'             => ['required', 'in:Besar,Menengah,Kecil'],
            'wilayah'                 => ['required', 'string', 'max:100'],
            'sbu'                     => ['required', 'string', 'max:150'],
            'alamat_domisili'         => ['nullable', 'string'],
            'alamat_surat'            => ['nullable', 'string'],
            'telepon'                 => ['nullable', 'string', 'max:100'],
            'fax'                     => ['nullable', 'string', 'max:100'],
            'email'                   => ['nullable', 'string', 'max:150'],
            'website'                 => ['nullable', 'string', 'max:255'],
            'sbu_items'               => ['nullable', 'array'],
            'sbu_items.*.code'        => ['required_with:sbu_items', 'string', 'max:255'],
            'sbu_items.*.kelas'       => ['nullable', 'string', 'max:50'],
            'sbu_items.*.masaBerlaku' => ['nullable', 'string', 'max:50'],
            'sbu_items.*.subbidang'   => ['nullable', 'array'],
        ], [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'npa.required'  => 'Nomor Anggota (NPA) wajib diisi.',
            'npa.unique'    => 'Nomor Anggota (NPA) tersebut sudah terdaftar.',
        ]);

        $now = now()->format('Y-m-d H:i:s');
        $kategoriSbu = $this->mapSbuToCi4($validated['sbu']);
        $ownerId = (int) (Auth::id() ?: 1);

        $companyId = DB::transaction(function () use ($validated, $kategoriSbu, $ownerId, $now) {
            $id = (int) DB::table('companies')->insertGetId([
                'user_id'      => $ownerId,
                'nama_pt'      => $validated['name'],
                'nama_pjbu'    => '-',
                'no_kta'       => $validated['npa'],
                'status'       => $validated['status'] ?: 'Penuh',
                'kualifikasi'  => $validated['kualifikasi'],
                'wilayah'      => $validated['wilayah'],
                'kategori_sbu' => $kategoriSbu,
                'alamat_pt'    => $validated['alamat_domisili'] ?? '-',
                'alamat_surat' => $validated['alamat_surat'] ?? ($validated['alamat_domisili'] ?? '-'),
                'telepon'      => $validated['telepon'] ?? '-',
                'fax'          => $validated['fax'] ?? '-',
                'email'        => $validated['email'] ?? '-',
                'website'      => $validated['website'] ?? '-',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);

            if (!empty($validated['sbu_items']) && is_array($validated['sbu_items'])) {
                $this->syncCompanySbus($id, $ownerId, $kategoriSbu, $validated['kualifikasi'], $validated['sbu_items']);
            }

            return $id;
        });

        Cache::forget(self::DIRECTORY_CACHE_KEY);

        $comp = DB::table('companies')->where('id', $companyId)->first();
        $sbus = DB::table('sbu')->where('company_id', $companyId)->orderBy('id', 'asc')->get()->all();

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil ditambahkan.',
            'member'  => $comp ? $this->formatCompanyForFrontend($comp, $sbus, []) : null,
        ], 201);
    }

    /**
     * Update the specified company & its SBUs in database (Admin only).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Admin Kesekretariatan yang dapat mengubah data anggota.',
            ], 403);
        }

        $existing = DB::table('companies')->where('id', $id)->first();
        if (!$existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'npa'                     => ['required', 'string', 'max:100', 'unique:companies,no_kta,' . $id],
            'status'                  => ['required', 'string', 'max:50'],
            'kualifikasi'             => ['required', 'in:Besar,Menengah,Kecil'],
            'wilayah'                 => ['required', 'string', 'max:100'],
            'sbu'                     => ['required', 'string', 'max:150'],
            'alamat_domisili'         => ['nullable', 'string'],
            'alamat_surat'            => ['nullable', 'string'],
            'telepon'                 => ['nullable', 'string', 'max:100'],
            'fax'                     => ['nullable', 'string', 'max:100'],
            'email'                   => ['nullable', 'string', 'max:150'],
            'website'                 => ['nullable', 'string', 'max:255'],
            'sbu_items'               => ['nullable', 'array'],
            'sbu_items.*.code'        => ['required_with:sbu_items', 'string', 'max:255'],
            'sbu_items.*.kelas'       => ['nullable', 'string', 'max:50'],
            'sbu_items.*.masaBerlaku' => ['nullable', 'string', 'max:50'],
            'sbu_items.*.subbidang'   => ['nullable', 'array'],
        ], [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'npa.required'  => 'Nomor Anggota (NPA) wajib diisi.',
            'npa.unique'    => 'Nomor Anggota (NPA) tersebut sudah digunakan anggota lain.',
        ]);

        $now = now()->format('Y-m-d H:i:s');
        $kategoriSbu = $this->mapSbuToCi4($validated['sbu']);
        $ownerId = (int) ($existing->user_id ?: (Auth::id() ?: 1));

        DB::transaction(function () use ($id, $validated, $kategoriSbu, $ownerId, $now) {
            DB::table('companies')->where('id', $id)->update([
                'nama_pt'      => $validated['name'],
                'no_kta'       => $validated['npa'],
                'status'       => $validated['status'] ?: 'Penuh',
                'kualifikasi'  => $validated['kualifikasi'],
                'wilayah'      => $validated['wilayah'],
                'kategori_sbu' => $kategoriSbu,
                'alamat_pt'    => $validated['alamat_domisili'] ?? '-',
                'alamat_surat' => $validated['alamat_surat'] ?? ($validated['alamat_domisili'] ?? '-'),
                'telepon'      => $validated['telepon'] ?? '-',
                'fax'          => $validated['fax'] ?? '-',
                'email'        => $validated['email'] ?? '-',
                'website'      => $validated['website'] ?? '-',
                'updated_at'   => $now,
            ]);

            if (array_key_exists('sbu_items', $validated) && is_array($validated['sbu_items'])) {
                $this->syncCompanySbus($id, $ownerId, $kategoriSbu, $validated['kualifikasi'], $validated['sbu_items']);
            }
        });

        Cache::forget(self::DIRECTORY_CACHE_KEY);

        $comp = DB::table('companies')->where('id', $id)->first();
        $sbus = DB::table('sbu')->where('company_id', $id)->orderBy('id', 'asc')->get()->all();

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil diperbarui.',
            'member'  => $comp ? $this->formatCompanyForFrontend($comp, $sbus, []) : null,
        ]);
    }

    /**
     * Remove the specified company, its SBUs, and its SBU projects (Admin only).
     */
    public function destroy(int $id): JsonResponse
    {
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Admin Kesekretariatan yang dapat menghapus data anggota.',
            ], 403);
        }

        $existing = DB::table('companies')->where('id', $id)->first();
        if (!$existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.',
            ], 404);
        }

        DB::transaction(function () use ($id) {
            $sbuIds = DB::table('sbu')->where('company_id', $id)->pluck('id')->all();
            if (!empty($sbuIds)) {
                DB::table('sbu_projects')->whereIn('sbu_id', $sbuIds)->delete();
                DB::table('sbu')->whereIn('id', $sbuIds)->delete();
            }
            DB::table('companies')->where('id', $id)->delete();
        });

        Cache::forget(self::DIRECTORY_CACHE_KEY);

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil dihapus.',
        ]);
    }
}
