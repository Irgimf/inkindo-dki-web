<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MitraController extends Controller
{
    private function refreshExpiredMitra(): void
    {
        // Hindari write-on-read (UPDATE di setiap GET request); jalankan maksimal 1x per jam
        if (Cache::has('mitra_expired_checked_v1')) {
            return;
        }
        Cache::put('mitra_expired_checked_v1', true, 3600);

        if (!Schema::hasTable('mitra_kerja') || !Schema::hasColumn('mitra_kerja', 'expired_at')) {
            return;
        }

        DB::table('mitra_kerja')
            ->where('status_kemitraan', 'active')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<', date('Y-m-d'))
            ->update(['status_kemitraan' => 'expired']);
    }

    public function index(): JsonResponse
    {
        $this->refreshExpiredMitra();

        $result = Cache::remember('mitra_directory_v1', 60, function () {
            if (!Schema::hasTable('mitra_kerja')) {
                return [];
            }

            $query = DB::table('mitra_kerja')
                ->where('status_kemitraan', 'active')
                ->where(function ($q) {
                    $q->whereNull('expired_at')
                      ->orWhere('expired_at', '>=', date('Y-m-d'));
                })
                ->orderBy('id', 'asc');

            $mitraRows = $query->get();
            $productsByMitra = [];

            $mitraIds = $mitraRows->pluck('id')->all();
            if (!empty($mitraIds) && Schema::hasTable('mitra_products')) {
                $productRows = DB::table('mitra_products')
                    ->whereIn('mitra_id', $mitraIds)
                    ->orderBy('id', 'asc')
                    ->get();
                foreach ($productRows as $prod) {
                    $mId = (int) $prod->mitra_id;
                    $productsByMitra[$mId][] = [
                        'id'               => (int) $prod->id,
                        'nama_produk'      => $prod->nama_produk,
                        'kategori_produk'  => $prod->kategori_produk ?: 'Produk Unggulan',
                        'deskripsi_produk' => $prod->deskripsi_produk ?: '-',
                        'spesifikasi'      => $prod->spesifikasi ?: '-',
                        'gambar_produk'    => ltrim((string) ($prod->gambar_produk ?: ''), '/'),
                    ];
                }
            }

            $bulanIndo = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];

            $items = [];
            foreach ($mitraRows as $row) {
                $mId = (int) $row->id;
                $rawDate = $row->approved_at ?? $row->updated_at ?? $row->created_at ?? null;
                $tanggalIso = $rawDate ? substr((string) $rawDate, 0, 10) : date('Y-m-d');
                $ts = strtotime($tanggalIso);
                $tanggalLabel = $ts
                    ? ((int) date('d', $ts) . ' ' . ($bulanIndo[(int) date('n', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts))
                    : 'Mitra Resmi';

                $items[] = [
                    'id'               => $mId,
                    'nama_perusahaan'  => $row->nama_perusahaan,
                    'slug'             => $row->slug,
                    'kategori_bisnis'  => $row->kategori_bisnis ?: 'Mitra Strategis Konstruksi & Konsultansi',
                    'logo'             => ltrim((string) ($row->logo ?: 'assets/logo-inkindo.webp'), '/'),
                    'deskripsi'        => $row->deskripsi ?: '-',
                    'alamat'           => $row->alamat ?: '-',
                    'telepon'          => $row->telepon ?: '-',
                    'email'            => $row->email ?: '-',
                    'website'          => $row->website ?: '-',
                    'durasi_tahun'     => (int) ($row->durasi_tahun ?? 1),
                    'status_kemitraan' => $row->status_kemitraan ?? 'active',
                    'expired_at'       => $row->expired_at ?? null,
                    'tanggal'          => $tanggalIso,
                    'tanggal_label'    => $tanggalLabel,
                    'target_url'       => '/mitra-kerja/' . rawurlencode((string) $row->slug),
                    'products'         => $productsByMitra[$mId] ?? [],
                ];
            }

            return $items;
        });

        return response()->json(['mitra' => $result]);
    }

    public function show(string $slug): JsonResponse
    {
        if (!Schema::hasTable('mitra_kerja')) {
            return response()->json(['message' => 'Data Mitra Kerja tidak ditemukan.'], 404);
        }

        $this->refreshExpiredMitra();

        $row = DB::table('mitra_kerja')->where('slug', $slug)->first();
        if (!$row && is_numeric($slug)) {
            $row = DB::table('mitra_kerja')->where('id', (int) $slug)->first();
        }

        if (!$row) {
            return response()->json(['message' => 'Mitra Kerja tidak ditemukan.'], 404);
        }

        $status = $row->status_kemitraan ?? 'active';
        $expiredAt = $row->expired_at ?? null;
        $isExpired = ($status === 'expired') || ($expiredAt && $expiredAt < date('Y-m-d'));

        if ($status !== 'active' || $isExpired) {
            return response()->json([
                'inactive'         => true,
                'status_kemitraan' => $isExpired ? 'expired' : $status,
                'expired_at'       => $expiredAt,
                'nama_perusahaan'  => $row->nama_perusahaan,
                'message'          => $isExpired
                    ? 'Masa berlaku kerjasama Mitra Kerja ini telah berakhir (Expired). Halaman web profil mitra dinonaktifkan secara otomatis.'
                    : 'Halaman profil Mitra Kerja ini sedang menunggu verifikasi/persetujuan Admin atau sedang tidak aktif.',
            ], 403);
        }

        $products = [];
        if (Schema::hasTable('mitra_products')) {
            $prodRows = DB::table('mitra_products')->where('mitra_id', $row->id)->orderBy('id', 'asc')->get();
            foreach ($prodRows as $prod) {
                $products[] = [
                    'id'               => (int) $prod->id,
                    'nama_produk'      => $prod->nama_produk,
                    'kategori_produk'  => $prod->kategori_produk ?: 'Produk Unggulan',
                    'deskripsi_produk' => $prod->deskripsi_produk ?: '-',
                    'spesifikasi'      => $prod->spesifikasi ?: '-',
                    'gambar_produk'    => ltrim((string) ($prod->gambar_produk ?: $row->logo), '/'),
                ];
            }
        }

        $otherQuery = DB::table('mitra_kerja')
            ->where('id', '!=', $row->id)
            ->orderBy('id', 'asc');

        if (Schema::hasColumn('mitra_kerja', 'status_kemitraan')) {
            $otherQuery->where('status_kemitraan', 'active');
        }
        if (Schema::hasColumn('mitra_kerja', 'expired_at')) {
            $otherQuery->where(function ($q) {
                $q->whereNull('expired_at')
                  ->orWhere('expired_at', '>=', date('Y-m-d'));
            });
        }

        $otherRows = $otherQuery->get();
        $others = [];
        foreach ($otherRows as $o) {
            $others[] = [
                'id'              => (int) $o->id,
                'nama_perusahaan' => $o->nama_perusahaan,
                'slug'            => $o->slug,
                'kategori_bisnis' => $o->kategori_bisnis ?: 'Mitra Kerja',
                'logo'            => ltrim((string) ($o->logo ?: 'assets/logo-inkindo.webp'), '/'),
            ];
        }

        return response()->json([
            'inactive' => false,
            'mitra' => [
                'id'               => (int) $row->id,
                'nama_perusahaan'  => $row->nama_perusahaan,
                'slug'             => $row->slug,
                'kategori_bisnis'  => $row->kategori_bisnis ?: 'Mitra Strategis Konstruksi & Konsultansi',
                'logo'             => ltrim((string) ($row->logo ?: 'assets/logo-inkindo.webp'), '/'),
                'deskripsi'        => $row->deskripsi ?: '-',
                'alamat'           => $row->alamat ?: '-',
                'telepon'          => $row->telepon ?: '-',
                'email'            => $row->email ?: '-',
                'website'          => $row->website ?: '-',
                'durasi_tahun'     => (int) ($row->durasi_tahun ?? 1),
                'status_kemitraan' => $status,
                'expired_at'       => $expiredAt,
                'products'         => $products,
            ],
            'other_mitra' => $others,
        ]);
    }

    public function storeMessage(Request $request, string $slug): JsonResponse
    {
        if (!\Illuminate\Support\Facades\Auth::check()) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu untuk mengirim pesan ke Mitra Kerja.',
            ], 401);
        }

        if (!Schema::hasTable('mitra_kerja') || !Schema::hasTable('mitra_messages')) {
            return response()->json(['message' => 'Layanan pesan belum tersedia.'], 500);
        }

        $row = DB::table('mitra_kerja')->where('slug', $slug)->first();
        if (!$row && is_numeric($slug)) {
            $row = DB::table('mitra_kerja')->where('id', (int) $slug)->first();
        }

        if (!$row) {
            return response()->json(['message' => 'Mitra Kerja tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'nama_perusahaan'  => ['required', 'string', 'max:255'],
            'email_perusahaan' => ['required', 'email', 'max:150'],
            'no_telepon'       => ['required', 'string', 'max:100'],
            'nama_pic'         => ['required', 'string', 'max:150'],
            'pesan'            => ['required', 'string', 'max:3000'],
        ]);

        DB::table('mitra_messages')->insert([
            'mitra_id'         => $row->id,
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
            'message' => 'Pesan Anda telah berhasil dikirim ke dashboard ' . $row->nama_perusahaan . '.',
        ], 201);
    }
}