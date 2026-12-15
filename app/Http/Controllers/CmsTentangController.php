<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CmsTentangController extends Controller
{
    private function defaultProfile(): array
    {
        return [
            'hero_title'       => 'Tentang Kami',
            'hero_subtitle'    => 'Mengenal lebih dekat profil organisasi, sejarah panjang, visi & misi, kode etik kehormatan profesi, serta struktur kepengurusan DPP INKINDO DKI Jakarta.',
            'hero_image'       => 'assets/jakarta3.webp',
            'sejarah_heading'  => 'Sejarah INKINDO DKI Jakarta',
            'sejarah_content'  => implode("\n\n", [
                'INKINDO (Ikatan Nasional Konsultan Indonesia) merupakan asosiasi perusahaan konsultan independen yang didirikan pada tanggal 29 Juni 1979, sebagai hasil fusi antara IKINDO (Ikatan Konsultan Indonesia) dan PKTPI (Persatuan Konsultan Teknik Pembangunan Indonesia). Anggota INKINDO tersebar di 33 provinsi di seluruh Indonesia dan total memiliki anggota 7000 perusahaan konsultan.',
                'INKINDO DKI Jakarta terletak di Provinsi Daerah Khusus Ibukota Jakarta, sekarang memiliki anggota aktif 900 perusahaan, merupakan INKINDO provinsi terbesar diantara 33 provinsi di Indonesia. Anggota INKINDO DKI Jakarta dikelompokan dalam 3 (tiga) kualifikasi : Besar (20%), Menengah (45%), dan Kecil (35%). Beberapa anggota INKINDO DKI Jakarta telah menangani banyak proyek-proyek terkemuka, di Indonesia dan di manca negara.',
            ]),
            'sejarah_image'    => 'assets/hero-bg.webp',
            'visimisi_heading' => 'Visi & Misi',
            'visimisi_bg_image'=> 'assets/jakarta3.webp',
            'visi_title'       => 'Visi',
            'visi_text'        => 'Gerak Cepat Memajukan Anggota yang Berkelanjutan.',
            'misi_title'       => 'Misi',
            'misi_items'       => [
                'Meningkatkan pelayanan yang proaktif, cepat, mudah, dan terjangkau.',
                'Memperkuat kapasitas dan kolaborasi antara Anggota (pelatihan, akses informasi dan permodalan, SDM).',
                'Memperkuat peran sebagai mitra strategis pemerintah, swasta dan sinergi dengan DPN INKINDO, DPP provinsi lain, mitra kerja, serta asosiasi.',
                'Membina Anggota dalam menghadapi dinamika regulasi.',
                'Menjadikan INKINDO DKI sebagai organisasi yang inovatif, adaptif, transparan dan akuntabel.',
            ],
            'kode_etik_heading'  => 'Kode Etik',
            'kode_etik_subtitle' => 'Dengan menjunjung tinggi Etika Ikatan Nasional Konsultan Indonesia sebagai dasar yang dinamis untuk melayani sesama manusia, maka tiap Anggota Ikatan Nasional Konsultan Indonesia wajib untuk:',
            'kode_etik_items'    => [
                'Menjunjung tinggi kehormatan, kemuliaan, dan nama baik profesi konsultan dalam hubungan kerja dengan pemberi tugas sesama rekan konsultan dan masyarakat.',
                'Bertindak jujur, tidak memihak, serta penuh dedikasi melayani pemberi tugas dan masyarakat.',
                'Tukar menukar pengetahuan bidang keahlian secara wajar dengan rekan konsultan dan kelompok profesi serta meningkatkan pengetahuan masyarakat terhadap profesi konsultan sehingga dapat lebih menghayati karya konsultan.',
                'Menghormati prinsip pemberian imbalan jasa yang layak dan memadai bagi konsultan, sehingga dapat dipertanggungjawabkan secara profesional dan moral yang menjamin dapat dilaksanakannya tugas yang dipercayakan memenuhi semua persyaratan yang terkait dengan keahlian, kompetensi, dan integritas tinggi.',
                'Menghargai dan menghormati reputasi profesional rekan konsultan dan setiap perjanjian kerja yang berhubungan dengan profesinya.',
                'Mendapatkan tugas terutama berdasarkan standar keahlian profesional tanpa melalui cara-cara persaingan yang tidak sehat.',
                'Bekerjasama sebagai konsultan hanya dengan rekan konsultan atau tenaga ahli lain yang memiliki integritas tinggi.',
                'Menjalankan asas pembangunan berkelanjutan dalam semua aspek pelayanan jasa konsultan sebagai bagian integral dari tanggungjawabnya terhadap sesama, lingkungan kehidupan yang luas, dan generasi yang akan datang.',
            ],
        ];
    }

    private function defaultUnits(): array
    {
        return [
            ['slug' => 'dpph', 'nama' => 'DPPH', 'deskripsi' => 'Dewan Pengurus Provinsi Harian INKINDO DKI Jakarta — Masa Bakti 2026 - 2030', 'intro_text' => null, 'icon' => 'account_balance', 'urutan' => 1],
            ['slug' => 'dkp', 'nama' => 'DKP', 'deskripsi' => 'Dewan Kehormatan Provinsi INKINDO DKI Jakarta — Masa Bakti 2026 - 2030', 'intro_text' => null, 'icon' => 'gavel', 'urutan' => 2],
            ['slug' => 'dpop', 'nama' => 'DPOP', 'deskripsi' => 'Dewan Pertimbangan Organisasi Provinsi INKINDO DKI Jakarta — Masa Bakti 2026 - 2030', 'intro_text' => null, 'icon' => 'manage_accounts', 'urutan' => 3],
            ['slug' => 'dppl', 'nama' => 'DPPL', 'deskripsi' => 'Dewan Pengurus Provinsi Lengkap INKINDO DKI Jakarta — Masa Bakti 2026 - 2030', 'intro_text' => null, 'icon' => 'account_tree', 'urutan' => 4],
            ['slug' => 'badan', 'nama' => 'Badan Badan', 'deskripsi' => 'Badan-Badan Kerja DPP INKINDO DKI Jakarta — Masa Bakti 2026 - 2030', 'intro_text' => null, 'icon' => 'corporate_fare', 'urutan' => 5],
            ['slug' => 'komite', 'nama' => 'Komite', 'deskripsi' => 'Komite-Komite Kerja DPP INKINDO DKI Jakarta — Masa Bakti 2026 - 2030', 'intro_text' => null, 'icon' => 'groups_3', 'urutan' => 6],
        ];
    }

    private function defaultOrganizationGroups(): array
    {
        $intiGroups = [
            [
                'id' => 1, 'nama_kelompok' => 'I. Ketua', 'kode_badge' => 'I', 'tipe_tampilan' => 'officers', 'section_label' => null, 'is_full_width' => 0,
                'members' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Afsdyah Eky Vitalina, S.P., M.Si.', 'keterangan_badge' => 'PT. Duta Cipta Mandiri Engineering Consultant', 'is_highlight' => 0],
                ],
            ],
            [
                'id' => 2, 'nama_kelompok' => 'II. Kesekretariatan', 'kode_badge' => 'II', 'tipe_tampilan' => 'officers', 'section_label' => null, 'is_full_width' => 0,
                'members' => [
                    ['jabatan' => 'Sekretaris', 'nama' => 'Aditya Prakarsa Yasin, B.Sc, M.M.', 'keterangan_badge' => 'PT. Inacon Luhur Pertiwi', 'is_highlight' => 0],
                    ['jabatan' => 'Wakil Sekretaris', 'nama' => 'Jufriady Tanjung S.T., M.T.', 'keterangan_badge' => 'PT. Kreasi Cipta Konsultan', 'is_highlight' => 0],
                ],
            ],
            [
                'id' => 3, 'nama_kelompok' => 'III. Kebendaharaan', 'kode_badge' => 'III', 'tipe_tampilan' => 'officers', 'section_label' => null, 'is_full_width' => 0,
                'members' => [
                    ['jabatan' => 'Bendahara', 'nama' => 'Tri Murdiatmoko, S.E.', 'keterangan_badge' => 'PT. Indo Desain Nusantara', 'is_highlight' => 0],
                    ['jabatan' => 'Wakil Bendahara', 'nama' => 'Andina Larasati, S.Hum., M.M.', 'keterangan_badge' => 'PT. Wadantra Nilaitama', 'is_highlight' => 0],
                ],
            ],
        ];

        $bidangData = [
            [
                'kode' => '1', 'nama' => '1. Bidang Pranata Usaha',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. M. Saifullah, S.T., M.M., IPM.', 'keterangan_badge' => 'PT. Anagata Dhia Karya Mandiri', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Muhammad Aufa Ibadur Rahman, S.E., PMP.', 'keterangan_badge' => 'PT. Mitra Sinergi Optima', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Sosialisasi Regulasi', 'nama' => 'Atma Galih Dharmawan, S.T., M.Eng.', 'keterangan_badge' => 'PT. Dwikarsa Envacotama', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Identifikasi Permasalahan Regulasi', 'nama' => 'Drs. Manungkar Sihombing', 'keterangan_badge' => 'PT. Gihon Wahana Cipta', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '2', 'nama' => '2. Bidang Pelayanan dan Pemberdayaan Anggota',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Pensong S.E., M.Si.', 'keterangan_badge' => 'PT. Bennatin Surya Cipta', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Toni Haryanto, S.T.', 'keterangan_badge' => 'PT. Daffa Brother Consultants', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Pelayanan Administrasi', 'nama' => 'Suratmi Sukanta, S.E., M.M.', 'keterangan_badge' => 'PT. Rekadesindo Mandiri', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Peningkatan Kapasitas Anggota Kualifikasi K dan M', 'nama' => 'Ar. Rendra Monardi, IAI.', 'keterangan_badge' => 'PT. Remon Putra Mandiri', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Ruang Aspirasi dan Klinik Konsultansi', 'nama' => 'Abdul Wahid, S.Kom.', 'keterangan_badge' => 'PT. Permata Marga Kreasi', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '3', 'nama' => '3. Bidang Penguatan Organisasi',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Fakhrudin, M.Si, Psikolog', 'keterangan_badge' => 'PT. Mitraniaga Cipta Solusi', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Hendri Prasetio, S.IP.', 'keterangan_badge' => 'PT. Griya Reka Estetika', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Kapasitas SDM Organisasi', 'nama' => 'Tantias Wiliyanti', 'keterangan_badge' => 'PT. Adhikara Mitracipta', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang ISO SMM', 'nama' => 'Kondang Wijayanto, S.T.', 'keterangan_badge' => 'PT. Prospera Consulting Engineers', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Kelembagaan dan Tata Kelola', 'nama' => 'Mauludino, A.Md.', 'keterangan_badge' => 'PT. Dekama Sekata', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '4', 'nama' => '4. Bidang Pengembangan Jasa Konstruksi',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Mangiring Purba', 'keterangan_badge' => 'PT. Amsecon Berlian Sejahtera', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Yanwar Anang Prabowo', 'keterangan_badge' => 'PT. Esti Yasagama', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Sumber Daya Air (SDA)', 'nama' => 'Ir. Sugarjito', 'keterangan_badge' => 'PT. Inakko Internasional Konsulindo', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Arsitek dan Perencanaan', 'nama' => 'Ir. Zulfahmi Bachtiar, MM, M.ARS, GP', 'keterangan_badge' => 'PT. Cipta Mandiri Perencana', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Jalan, Jembatan dan Transportasi', 'nama' => 'Moses Tahanora, S.Pd.', 'keterangan_badge' => 'PT. Winsolusi Konsultan', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Bangunan dan Gedung', 'nama' => 'Darwin Prasetyono S.Sn.', 'keterangan_badge' => 'PT. Artefak Manajemen Konstruksi', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '5', 'nama' => '5. Bidang Pengembangan Non Jasa Konstruksi (Non JK)',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Chandra Rambey, M.Sc.', 'keterangan_badge' => 'PT. Provalindo Nusa', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Diana Harmaini Syafei, S.T.', 'keterangan_badge' => 'PT. Jagat Rona Semesta', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Penguatan Regulasi dan Pasar Jasa Konsultansi Non JK', 'nama' => 'Ir. Aprila Ivano', 'keterangan_badge' => 'PT. Multi Konsulindo Mandiri', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Penguatan Kapasitas dan Kompetensi Jasa Konsultansi Non JK', 'nama' => 'Wik Rahmat Teguh Wibowo, S.E., M.M.', 'keterangan_badge' => 'PT. Solusi Optima Perdana', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Penilai Publik', 'nama' => 'J Ferdinand H Pardede, M.M., Mc.E.Dev.', 'keterangan_badge' => 'PT. Bina Cendikia Academy', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '6', 'nama' => '6. Bidang Perencanaan Strategis dan Monitoring',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Rachmadi', 'keterangan_badge' => 'PT. Rekayasa Teknik Artindo', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Taufan Setia Nusantara, S.E., M.Ec.Dev. MAPPI (Cert.)', 'keterangan_badge' => 'PT. Idi Kajang Consultants', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Sinkronisasi Program', 'nama' => 'Ir. Sugiono, M.Si.', 'keterangan_badge' => 'PT. Saka Adhi Prada', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Monitoring dan Evaluasi', 'nama' => 'Sunjasmurwatono, S.T.', 'keterangan_badge' => 'PT. Mulia Karya Sejati Internasional', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Kajian Isu-Isu Strategis', 'nama' => 'Ir. Tulus Tambunan, M.T.', 'keterangan_badge' => 'PT. Jaya CM Manggala Pratama', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '7', 'nama' => '7. Bidang Kerjasama Antar Lembaga',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Agus Sudjatmiko, MKU', 'keterangan_badge' => 'PT. Artefak Arkindo', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Ir. Irza Ratnasari', 'keterangan_badge' => 'PT. Perentjana Djaja', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Kerjasama Lembaga Pemerintah, Swasta dan BUMN', 'nama' => 'Arganto Cahyo Wibowo', 'keterangan_badge' => 'PT. Inersia Ampak Engineers', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Kerjasama Asosiasi, Mitra Kerja dan Perguruan Tinggi', 'nama' => 'Teguh Handoko, SKM.', 'keterangan_badge' => 'PT. Multi Area Desentralisasi Pembangunan (MADEP)', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Kerjasama dengan DPN dan DPP Provinsi Lain', 'nama' => 'Danang Sektiawan, S.Kom.', 'keterangan_badge' => 'PT. Rancang Semesta Nusantara', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '8', 'nama' => '8. Bidang Advokasi dan Perlindungan Anggota',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Dewisari, ST., MT., MM(CSR), IPM', 'keterangan_badge' => 'PT. Banyoe Laras Semesta', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Dr. Ery Sunandar, S.Si., M.Si., SH., M.H.', 'keterangan_badge' => 'PT. Jakarta Konsultindo', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Edukasi dan Advokasi Hukum', 'nama' => 'Ridwan Ikhsan, S.T.', 'keterangan_badge' => 'PT. Insan Mandiri Konsultan', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Penanganan Kasus Hukum', 'nama' => 'Ridwan PP Hutapea', 'keterangan_badge' => 'PT. Reka Spasia Indonesia', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '9', 'nama' => '9. Bidang Peluang Pasar Internasional',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Mohamad Imam Machfudin, S.T.', 'keterangan_badge' => 'PT. Cakra Buana Consultants', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Herdiansa Putra, S.P.', 'keterangan_badge' => 'PT. Phibetha Kalamwijaya', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Peluang dan Pengembangan Pasar LN, PHLN dan/ Grant', 'nama' => 'Imam Siswohidayat, S.T.', 'keterangan_badge' => 'PT. Bumi Harmoni Indoguna', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Peningkatan Kapasitas Pasar Internasional', 'nama' => 'Dudu Abdullah', 'keterangan_badge' => 'PT. Kogas Driyap Konsultan', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '10', 'nama' => '10. Bidang Digitalisasi dan Humas',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Munif Sofian, S.Kom.', 'keterangan_badge' => 'PT. Abdi Nusa Kreasi', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Aditya Tubagus Maulana, S.T.', 'keterangan_badge' => 'PT. Cakra Buana Aghna', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Transformasi Digital dan Platform', 'nama' => 'Gunawan Jaya, S.T.', 'keterangan_badge' => 'PT. Waindo SpecTerra', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Inovasi Digital Konstruksi Konsultan', 'nama' => 'Aminudin Azis, S.T.', 'keterangan_badge' => 'PT. Buana Enjiniring', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Komunikasi Publik dan Media', 'nama' => 'Bayu Vigintan Yuswi, S.P.W.K.', 'keterangan_badge' => 'PT. Binadaya Inti Dinamika', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '11', 'nama' => '11. Bidang Environmental, Social and Governance (ESG) dan Keberlanjutan',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Dr. Zefri, M.Si.', 'keterangan_badge' => 'PT. Geo Mandiri Kreasi', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Achmad Chairul Wafa, S.I.Kom.', 'keterangan_badge' => 'PT. Prestasi Multi Kreasi', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Praktik ESG Jasa Konsultansi', 'nama' => 'Ir. Affino Samulano, M.T.', 'keterangan_badge' => 'PT. Studio Bumi Anam', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Penguatan Praktik Berkelanjutan', 'nama' => 'Fiqi Ibrahim Saqroth, S.T., M.P.', 'keterangan_badge' => 'PT. Mitra Skala Utama', 'is_highlight' => 0],
                ],
            ],
            [
                'kode' => '12', 'nama' => '12. Bidang Pasar Swasta dan BUMN',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Setyo Triyono, S.T., AUt, HAEI, ACPE. P.H.Eng.', 'keterangan_badge' => 'PT. Sigmatech Tatakarsa', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Ar. Ir. Doti Windajani M.T., IAI., AA.', 'keterangan_badge' => 'PT. Quadratura Indonesia', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Pasar Swasta', 'nama' => 'Ir. Joni Tri Samodra', 'keterangan_badge' => 'PT. Skemanusa Consultama Teknik', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Pasar BUMN', 'nama' => 'Dr. Ir. Harun Al Rosyid, M.M., M.T.', 'keterangan_badge' => 'PT. Indopower Internasional', 'is_highlight' => 0],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Pasar KPBU', 'nama' => 'Andriansyah Tiawarman K, S.H., M.H.', 'keterangan_badge' => 'PT. Intratif Cipta Solusi', 'is_highlight' => 0],
                ],
            ],
        ];

        $dpphGroups = $intiGroups;
        foreach ($bidangData as $idx => $b) {
            $dpphGroups[] = [
                'id' => 10 + $idx, 'nama_kelompok' => $b['nama'], 'kode_badge' => $b['kode'], 'tipe_tampilan' => 'officers', 'section_label' => '12 Bidang-Bidang', 'is_full_width' => 0,
                'members' => array_slice($b['members'], 0, 2),
            ];
        }

        $dpplGroups = array_map(static function ($g) {
            $g['id'] += 400;
            return $g;
        }, $intiGroups);
        foreach ($bidangData as $idx => $b) {
            $dpplGroups[] = [
                'id' => 410 + $idx, 'nama_kelompok' => $b['nama'], 'kode_badge' => $b['kode'], 'tipe_tampilan' => 'officers', 'section_label' => '12 Bidang-Bidang', 'is_full_width' => 0,
                'members' => $b['members'],
            ];
        }

        return [
            'dpph' => $dpphGroups,
            'dkp'  => [
                [
                    'id' => 201, 'nama_kelompok' => 'Dewan Kehormatan Provinsi (DKP)', 'kode_badge' => 'DKP', 'tipe_tampilan' => 'officers', 'section_label' => 'Dewan Kehormatan Provinsi (DKP)', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. Bambang Soendaroe, M.T.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Wakil Ketua Merangkap Anggota', 'nama' => 'Ir. Mukhsin Moechtar. IPU., ACPE', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris Merangkap Anggota', 'nama' => 'Ir. Novia Damayanti, M.B.A.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Istanto Oerip, IPU.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Jumadi S. Witopawiro, M.S', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Stefanus Hindarko', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. John P. Pantouw, M.S.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Jasman S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Yulianto', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Siti Rochamayanti, M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Yudi Setiabudi', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
            ],
            'dpop' => [
                [
                    'id' => 301, 'nama_kelompok' => 'Dewan Pertimbangan Organisasi Provinsi (DPOP)', 'kode_badge' => 'DPOP', 'tipe_tampilan' => 'officers', 'section_label' => 'Dewan Pertimbangan Organisasi Provinsi (DPOP)', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Imam Hartawan, S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Ir. Anton Gerbono', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Drs. Arry Budiyanto, M.Dev.Plg', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Suwendi, M.Sc.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Endang Nurzaman', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Jusarwanto, S.E., Ak.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. Lamidi, MTP, M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
            ],
            'dppl' => $dpplGroups,
            'badan' => [
                [
                    'id' => 101, 'nama_kelompok' => 'Badan Sertifikasi Anggota Provinsi (BSAP) — 1. Dewan Banding/Pengawas', 'kode_badge' => 'BSAP', 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Afsdyah Eky Vitalina, S.P.,M.Si.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Aditya Prakarsa Yasin, B.Sc, M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Tri Murdiatmoko, S.E.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 102, 'nama_kelompok' => 'Badan Sertifikasi Anggota Provinsi (BSAP) — 2. Pengurus', 'kode_badge' => null, 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. Mangiring Purba', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Munif Sofian, S.Kom.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Bendahara', 'nama' => 'Andina Larasati, S.Hum., M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Baharun Nazir, S.E.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Rizky Agung, S.E.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 103, 'nama_kelompok' => 'Badan Sertifikasi Anggota Provinsi (BSAP) — 3. Dewan Pemutus', 'kode_badge' => null, 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. Mangiring Purba', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Suwendi, M.Sc.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Endang Nurzaman', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Siti Rochamayanti, M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. Agoeng Djoko Pitono, M.Si.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 104, 'nama_kelompok' => 'Badan Advokasi dan Mediasi (BAM)', 'kode_badge' => 'BAM', 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Dr. Ery Sunandar, S.Si., M.Si., S.H., M.H.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Denok Wahyuni, S.H.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Ismail Yusuf, S.E., M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Warwo, S.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Abel Kautsar', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Achmad Fahrur Rozi, S.Sos.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Reinhart T.P.Simanjuntak, Dipl, HR, M.T., M.M.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 105, 'nama_kelompok' => 'Badan Riset dan Bakti Profesi (BRBP)', 'kode_badge' => 'BRBP', 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. Halomoan Tambun', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Achmad Henrawan, S.T.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Bayu Sulistianto, S.T', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Fahriza, S.P., M.P.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Budhianto', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ishari Thaib, S.E.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Mohammad Kamaruddin, M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Joko Sujatmiko', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'DR.Ing. Ir. Ar. I Gede Oka Sindhu Pribadi, M.Sc.M.M., IAP., GP., IAI, AA.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 106, 'nama_kelompok' => 'Badan Pengembangan Kapasitas Anggota (BPKA)', 'kode_badge' => 'BPKA', 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Derry P Sitorus, AT., S.E.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Siti Aisyah TW, S.E., M.M', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Zaenal Mustofa Djawahir', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Syaripin', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Harsyaf Nurman Djumiril S.T., M.Sc.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Steven Valerian Brouwer, S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Gerrits S.B.C. Udjung, S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 107, 'nama_kelompok' => 'Badan Pengembangan Usaha (BPU)', 'kode_badge' => 'BPU', 'tipe_tampilan' => 'officers', 'section_label' => 'Badan - Badan Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Islana Jati Waluya, S.E., M.I.Kom.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Ir. Ratna Ningrum, M.B.A', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Fahmi Anshari', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Rahyono, S.Kom', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Satrio Rama Widyowicaksono, S.IP., M.Sc.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Rimong Rukmiarta, ST., MT.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Lila Andari', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Tati Lanniari Pulungan', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Adung Kurnaen', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
            ],
            'komite' => [
                [
                    'id' => 501, 'nama_kelompok' => 'Komite Environmental, Social and Governance (ESG) & Sustainability', 'kode_badge' => 'K-1', 'tipe_tampilan' => 'officers', 'section_label' => 'Komite - Komite Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'S. Herry Putranto', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Wakil Ketua', 'nama' => 'Martinus Nata', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Lenny Hidayat, S.Sos., MPP.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Satrio Dwi Prakoso', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Herry Ginanjar', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Rolan Dahlan, S.T., MBA.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Sudjarwo Marsoem', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Zefri, M.Si.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Aan Prayoga, S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 502, 'nama_kelompok' => 'Komite Sertifikasi Laik Fungsi (SLF) Bangunan', 'kode_badge' => 'K-2', 'tipe_tampilan' => 'officers', 'section_label' => 'Komite - Komite Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. Agus Sudjatmiko, MKU', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Wakil Ketua', 'nama' => 'Ir. Widyanto, IAI', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Nana Artana, S.T., M.M.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. Usman Wijaya, M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => "Ir. Mas'ud Dohim, M.T., M.M., Aut HAEI, IPU, ACPE. P.H.Eng.", 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Prijasambada, M.M., M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Cahyono Heri, S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 503, 'nama_kelompok' => 'Komite Mekanikal & Elektrikal (M&E) Bangunan Gedung', 'kode_badge' => 'K-3', 'tipe_tampilan' => 'officers', 'section_label' => 'Komite - Komite Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. Setyo Triyono, S.T., AUt, HAEI, ACPE. P.H.Eng.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Ir. Joni Tri Samodra', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Rusdi Malin, M.Eng.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Piet Supardi Suryadi, IPU', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Ahmad Yuhani, S.T., M.T., IPU, ASEAN, Eng.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Bambang Tutuko, MM, GP, IPU, ACPE, Asean Eng', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Setiawan Djogan, IPU, ASEAN Eng.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
                [
                    'id' => 504, 'nama_kelompok' => 'Komite Kerjasama Pemerintah dan Badan Usaha (KPBU)', 'kode_badge' => 'K-4', 'tipe_tampilan' => 'officers', 'section_label' => 'Komite - Komite Kerja', 'is_full_width' => 0,
                    'members' => [
                        ['jabatan' => 'Ketua', 'nama' => 'Ir. M. Saifullah, S.T., M.M., IPM.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Wakil Ketua', 'nama' => 'Prof. Dr. Herawati Zetha Rahman, S.T., M.T.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Sekretaris', 'nama' => 'Randika Dwirahman, S.T., M.T., PMP., CRMP.', 'keterangan_badge' => null, 'is_highlight' => 1],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Noviana, S.T., IPM.', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Ir. Rachmadi', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Dr. Madayuti Pertiwi, S.H., M.H., CRA. CLI, CPL', 'keterangan_badge' => null, 'is_highlight' => 0],
                        ['jabatan' => 'Anggota', 'nama' => 'Bewadin Kartawan Bima.S.Si.', 'keterangan_badge' => null, 'is_highlight' => 0],
                    ],
                ],
            ],
        ];
    }

    private function getTentangData(): array
    {
        $profile = $this->defaultProfile();

        try {
            if (Schema::hasTable('cms_tentang_profile')) {
                $row = DB::table('cms_tentang_profile')->orderBy('id')->first();
                if ($row) {
                    $misi = json_decode((string) ($row->misi_items_json ?? '[]'), true);
                    $kodeEtik = json_decode((string) ($row->kode_etik_items_json ?? '[]'), true);
                    $profile = [
                        'hero_title'        => (string) ($row->hero_title ?: $profile['hero_title']),
                        'hero_subtitle'     => (string) ($row->hero_subtitle ?? ''),
                        'hero_image'        => (string) ($row->hero_image ?: $profile['hero_image']),
                        'sejarah_heading'   => (string) ($row->sejarah_heading ?: $profile['sejarah_heading']),
                        'sejarah_content'   => (string) ($row->sejarah_content ?? ''),
                        'sejarah_image'     => (string) ($row->sejarah_image ?: $profile['sejarah_image']),
                        'visimisi_heading'  => (string) ($row->visimisi_heading ?: $profile['visimisi_heading']),
                        'visimisi_bg_image' => (string) ($row->visimisi_bg_image ?: $profile['visimisi_bg_image']),
                        'visi_title'        => (string) ($row->visi_title ?: 'Visi'),
                        'visi_text'         => (string) ($row->visi_text ?? ''),
                        'misi_title'        => (string) ($row->misi_title ?: 'Misi'),
                        'misi_items'        => is_array($misi) ? array_values(array_filter(array_map('strval', $misi), fn ($v) => trim($v) !== '')) : $profile['misi_items'],
                        'kode_etik_heading' => (string) ($row->kode_etik_heading ?: $profile['kode_etik_heading']),
                        'kode_etik_subtitle'=> (string) ($row->kode_etik_subtitle ?? ''),
                        'kode_etik_items'   => is_array($kodeEtik) ? array_values(array_filter(array_map('strval', $kodeEtik), fn ($v) => trim($v) !== '')) : $profile['kode_etik_items'],
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Fallback cleanly to defaults
        }

        $sejarahParagraphs = preg_split('/\r?\n\s*\r?\n/', trim((string) $profile['sejarah_content'])) ?: [];
        $profile['sejarah_paragraphs'] = array_values(array_filter(array_map('trim', $sejarahParagraphs), fn ($p) => $p !== ''));

        $units = $this->defaultUnits();
        $groupsByUnit = $this->defaultOrganizationGroups();

        try {
            if (Schema::hasTable('cms_org_units') && Schema::hasTable('cms_org_groups') && Schema::hasTable('cms_org_members')) {
                $dbUnits = DB::table('cms_org_units')->orderBy('urutan')->orderBy('id')->get();
                if ($dbUnits->count() > 0) {
                    $units = [];
                    $groupsByUnit = [];
                    $dbGroups = DB::table('cms_org_groups')
                        ->where('is_active', 1)
                        ->orderBy('urutan')
                        ->orderBy('id')
                        ->get();
                    $dbMembers = DB::table('cms_org_members')
                        ->where('is_active', 1)
                        ->orderBy('urutan')
                        ->orderBy('id')
                        ->get();

                    $membersByGroup = [];
                    foreach ($dbMembers as $m) {
                        $gid = (int) ($m->group_id ?? 0);
                        $membersByGroup[$gid][] = [
                            'id'               => (int) $m->id,
                            'jabatan'          => (string) ($m->jabatan ?? ''),
                            'nama'             => (string) ($m->nama ?? ''),
                            'keterangan_badge' => $m->keterangan_badge ? (string) $m->keterangan_badge : null,
                            'is_highlight'     => (int) ($m->is_highlight ?? 0),
                        ];
                    }

                    foreach ($dbGroups as $g) {
                        $gid = (int) $g->id;
                        $grpMembers = $membersByGroup[$gid] ?? [];
                        if (empty($grpMembers)) {
                            continue;
                        }
                        $groupsByUnit[(string) $g->unit_slug][] = [
                            'id'            => $gid,
                            'nama_kelompok' => (string) $g->nama_kelompok,
                            'kode_badge'    => $g->kode_badge ? (string) $g->kode_badge : null,
                            'tipe_tampilan' => (string) ($g->tipe_tampilan ?: 'officers'),
                            'section_label' => $g->section_label ? (string) $g->section_label : null,
                            'is_full_width' => (int) ($g->is_full_width ?? 0),
                            'members'       => $grpMembers,
                        ];
                    }

                    foreach ($dbUnits as $u) {
                        $units[] = [
                            'slug'       => (string) $u->slug,
                            'nama'       => (string) $u->nama,
                            'deskripsi'  => (string) ($u->deskripsi ?? ''),
                            'intro_text' => $u->intro_text ? (string) $u->intro_text : null,
                            'icon'       => (string) ($u->icon ?: 'account_balance'),
                            'urutan'     => (int) ($u->urutan ?? 1),
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Keep default org units/groups cleanly on fallback
        }

        foreach ($units as &$unit) {
            $slug = $unit['slug'];
            $unit['groups'] = $groupsByUnit[$slug] ?? [];
        }
        unset($unit);

        return [
            'profile' => $profile,
            'units'   => $units,
        ];
    }

    public function page()
    {
        return view('tentang', $this->getTentangData());
    }

    public function index(): JsonResponse
    {
        return response()->json($this->getTentangData());
    }
}

