<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $col) {
            if (!Schema::hasColumn($table, $col)) {
                return;
            }
        }

        $exists = DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$indexName]);
        if (!empty($exists)) {
            return;
        }

        $colList = implode(', ', array_map(static fn ($c) => '`' . $c . '`', $columns));
        DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$colList})");
    }

    public function up(): void
    {
        // 1. Single Source of Truth Backfill:
        // Pastikan seluruh data legacy di tabel `members` yang belum ada di `companies` tersalin sekali
        if (Schema::hasTable('members') && Schema::hasTable('companies')) {
            $now = now()->format('Y-m-d H:i:s');
            $members = DB::table('members')->orderBy('id', 'asc')->get();

            foreach ($members as $m) {
                $exists = DB::table('companies')
                    ->where('member_id', $m->id)
                    ->orWhere('no_kta', $m->npa)
                    ->exists();

                if (!$exists) {
                    $sbuRaw = trim((string) ($m->sbu ?? 'Jasa Konstruksi'));
                    if ($sbuRaw === 'Jasa Konstruksi dan Non Jasa Konstruksi') {
                        $kategoriSbu = 'NJK dan JK';
                    } elseif ($sbuRaw === 'Tidak Punya Keduanya') {
                        $kategoriSbu = 'Tidak Punya NJK dan JK';
                    } elseif ($sbuRaw === 'Non Jasa Konstruksi') {
                        $kategoriSbu = 'Non Jasa Konstruksi';
                    } else {
                        $kategoriSbu = 'Jasa Konstruksi';
                    }

                    DB::table('companies')->insert([
                        'user_id'      => 1,
                        'member_id'    => $m->id,
                        'nama_pt'      => $m->name,
                        'nama_pjbu'    => '-',
                        'no_kta'       => $m->npa,
                        'status'       => $m->status ?: 'Penuh',
                        'kualifikasi'  => $m->kualifikasi ?: 'Menengah',
                        'wilayah'      => $m->wilayah ?: 'Jakarta Selatan',
                        'kategori_sbu' => $kategoriSbu,
                        'alamat_pt'    => $m->alamat_domisili ?: '-',
                        'alamat_surat' => $m->alamat_surat ?: ($m->alamat_domisili ?: '-'),
                        'telepon'      => $m->telepon ?: '-',
                        'fax'          => $m->fax ?: '-',
                        'email'        => $m->email ?: '-',
                        'website'      => $m->website ?: '-',
                        'created_at'   => $m->created_at ?? $now,
                        'updated_at'   => $m->updated_at ?? $now,
                    ]);
                }
            }
        }

        // 2. Performance Indexes untuk query yang sering diakses di kedua aplikasi
        $this->addIndexIfMissing('companies', 'idx_companies_no_kta', ['no_kta']);
        $this->addIndexIfMissing('companies', 'idx_companies_user_id', ['user_id']);
        $this->addIndexIfMissing('companies', 'idx_companies_kualifikasi', ['kualifikasi']);
        $this->addIndexIfMissing('companies', 'idx_companies_wilayah', ['wilayah']);
        $this->addIndexIfMissing('companies', 'idx_companies_kategori_sbu', ['kategori_sbu']);

        $this->addIndexIfMissing('sbu', 'idx_sbu_company_id', ['company_id']);
        $this->addIndexIfMissing('sbu', 'idx_sbu_kode_kbli', ['kode_kbli']);

        $this->addIndexIfMissing('sbu_projects', 'idx_sbu_projects_sbu_id', ['sbu_id']);

        $this->addIndexIfMissing('mitra_kerja', 'idx_mitra_status_exp', ['status_kemitraan', 'expired_at']);
        $this->addIndexIfMissing('mitra_kerja', 'idx_mitra_slug', ['slug']);
        $this->addIndexIfMissing('mitra_kerja', 'idx_mitra_user_id', ['user_id']);

        $this->addIndexIfMissing('mitra_products', 'idx_mitra_products_mitra_id', ['mitra_id']);
        $this->addIndexIfMissing('mitra_messages', 'idx_mitra_messages_mitra_read', ['mitra_id', 'is_read']);

        $this->addIndexIfMissing('cms_berita', 'idx_cms_berita_tipe_tanggal', ['tipe', 'tanggal']);
        $this->addIndexIfMissing('cms_berita', 'idx_cms_berita_homepage_slot', ['homepage_slot']);
        $this->addIndexIfMissing('cms_berita', 'idx_cms_berita_publikasi_slot', ['publikasi_slot']);

        $this->addIndexIfMissing('sso_tokens', 'idx_sso_tokens_expires', ['expires_at']);
    }

    public function down(): void
    {
        // Non-destructive down: biarkan data perusahaan tetap utuh
    }
};
