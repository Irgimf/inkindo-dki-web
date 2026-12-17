@php
    $ssrHomepageCms = (function () {
        $heroBackgrounds = [];
        $heroBanners = [];
        $heroPhrases = [];
        $bentoSlots = [1 => null, 2 => null, 3 => null];

        try {
            $phraseRows = \Illuminate\Support\Facades\DB::table('cms_hero_phrases')
                ->where('is_active', 1)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(['teks']);
            foreach ($phraseRows as $p) {
                $t = trim((string) ($p->teks ?? ''));
                if ($t !== '') {
                    $heroPhrases[] = $t;
                }
            }
        } catch (\Throwable $e) {
        }

        try {
            $bgRows = \Illuminate\Support\Facades\DB::table('cms_hero_backgrounds')
                ->where('is_active', 1)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(['gambar']);
            foreach ($bgRows as $bg) {
                $g = ltrim(trim((string) ($bg->gambar ?? '')), '/');
                if ($g !== '') {
                    $heroBackgrounds[] = $g;
                }
            }
        } catch (\Throwable $e) {
        }

        try {
            $bannerRows = \Illuminate\Support\Facades\DB::table('cms_hero_banners')
                ->where('is_active', 1)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(['subjudul', 'judul', 'gambar', 'target_url']);
            foreach ($bannerRows as $b) {
                $heroBanners[] = [
                    'subjudul'   => (string) ($b->subjudul ?? ''),
                    'judul'      => (string) ($b->judul ?? ''),
                    'gambar'     => ltrim(trim((string) ($b->gambar ?: 'assets/hero-bg.webp')), '/'),
                    'target_url' => (string) ($b->target_url ?: '#berita'),
                ];
            }
        } catch (\Throwable $e) {
        }

        try {
            $slotRows = \Illuminate\Support\Facades\DB::table('cms_berita')
                ->whereIn('homepage_slot', [1, 2, 3])
                ->get(['homepage_slot', 'tipe', 'slug', 'judul', 'gambar', 'tanggal_label', 'kategori_label', 'badge']);
            foreach ($slotRows as $r) {
                $sNum = (int) ($r->homepage_slot ?? 0);
                if (!isset($bentoSlots[$sNum])) {
                    continue;
                }
                $tipe = (string) ($r->tipe ?? 'rilis');
                $slug = (string) ($r->slug ?? '');
                if ($tipe === 'emagazine') {
                    $tUrl = 'read-magazine.html?id=' . rawurlencode($slug);
                } elseif ($tipe === 'galeri' || $tipe === 'karya') {
                    $tUrl = 'berita.html?tab=' . rawurlencode($tipe) . '&open=' . rawurlencode($slug);
                } else {
                    $tUrl = 'berita-detail.html?type=' . rawurlencode($tipe) . '&id=' . rawurlencode($slug);
                }
                $metaParts = array_filter([
                    (string) ($r->tanggal_label ?? ''),
                    (string) (($r->kategori_label ?? '') ?: ($r->badge ?? '')),
                ]);
                $bentoSlots[$sNum] = [
                    'judul'      => (string) ($r->judul ?? ''),
                    'gambar'     => ltrim(trim((string) ($r->gambar ?: 'assets/gambar.webp')), '/'),
                    'meta'       => implode(' | ', $metaParts),
                    'target_url' => $tUrl,
                ];
            }
        } catch (\Throwable $e) {
        }

        return [
            'backgrounds' => $heroBackgrounds,
            'banners'     => $heroBanners,
            'phrases'     => $heroPhrases,
            'bento'       => $bentoSlots,
        ];
    })();

    $ssrHeroBgs = !empty($ssrHomepageCms['backgrounds'])
        ? $ssrHomepageCms['backgrounds']
        : ['assets/jakartahome1.webp', 'assets/jakartahome3.webp'];

    $ssrHeroBanners = !empty($ssrHomepageCms['banners'])
        ? $ssrHomepageCms['banners']
        : [
            ['subjudul' => 'DPP Masa Bakti 2026–2030', 'judul' => 'Dewan Pengurus Provinsi INKINDO DKI Jakarta', 'gambar' => 'assets/hero-bg.webp', 'target_url' => '#tentang'],
            ['subjudul' => 'Kemitraan Kampus', 'judul' => 'INKINDO DKI Goes to Campus', 'gambar' => 'assets/gambar.webp', 'target_url' => '#berita'],
            ['subjudul' => 'Agenda Mendatang', 'judul' => 'Pelatihan Audit Internal ISO 37001', 'gambar' => 'assets/gambar2.webp', 'target_url' => '#berita'],
            ['subjudul' => 'e-Magazine Edisi 79', 'judul' => 'Majalah INKINDO DKI Jakarta', 'gambar' => 'assets/gambar1.webp', 'target_url' => '#berita'],
        ];

    $ssrHeroPhrases = $ssrHomepageCms['phrases'];
    $ssrBento = $ssrHomepageCms['bento'];
    $ssrBannerSig = array_map(
        static fn ($b) => [$b['gambar'], $b['judul'], $b['subjudul'], $b['target_url']],
        $ssrHeroBanners
    );
    $preloadHeroBanner = $ssrHeroBanners[0]['gambar'] ?? 'assets/hero-bg.webp';
    $preloadHeroBg = $ssrHeroBgs[0] ?? 'assets/jakartahome1.webp';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INKINDO DKI Jakarta</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icon/inkindo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icon/inkindo.png') }}">
    <meta name="description"
        content="DPP INKINDO DKI Jakarta menaungi 900+ badan usaha konsultan profesional dengan standar integritas, kepatuhan SMAP, dan layanan anggota digital terintegrasi.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    </noscript>
    <link rel="stylesheet" href="css/style.css?v=cerah19">
    <link rel="preload" as="image" href="{{ $preloadHeroBg }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ $preloadHeroBanner }}" fetchpriority="high">
</head>

<body>

    <!-- ================= HEADER ================= -->
    <header class="main-header" id="main-header">
        <div class="container main-header__inner">
            <a href="index.html" class="main-header__logo" id="logo-link" aria-label="Beranda DPP INKINDO DKI Jakarta">
                <img src="assets/logo-inkindo.webp" alt="Logo DPP INKINDO DKI Jakarta">
            </a>

            <nav class="main-nav" id="main-nav" aria-label="Navigasi utama">
                <ul class="main-nav__menu">
                    <li><a href="index.html" class="main-nav__link is-active" id="nav-home">Home</a></li>
                    <li>
                        <a href="tentang.html" class="main-nav__link" id="nav-tentang">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="regulasi.html" class="main-nav__link" id="nav-regulasi">Regulasi</a>
                    </li>
                    <li><a href="berita.html" class="main-nav__link" id="nav-berita">Berita &amp; Informasi</a></li>
                    <li class="main-nav__icon-item">
                        <button type="button" class="main-nav__icon" id="header-search-toggle" aria-label="Cari">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                    </li>
                    <li>
                        <div class="lang-switch" id="lang-switch">
                            <button type="button" class="lang-switch__btn is-active" data-lang="id">ID</button>
                            <button type="button" class="lang-switch__btn" data-lang="en">EN</button>
                        </div>
                    </li>
                </ul>
            </nav>

            <button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="Buka menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>

        <!-- Header search bar -->
        <div class="header-search" id="header-search">
            <form class="container header-search__form" id="header-search-form">
                <input type="text" id="header-search-input" class="header-search__input" placeholder="Cari di sini?"
                    autocomplete="off">
                <button type="submit" class="header-search__btn" aria-label="Cari">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
        </div>
    </header>

    <!-- ================= SIDE NAV KIRI ================= -->
    <aside class="side-nav" id="side-nav" aria-label="Menu layanan">
        <div class="side-nav__list">
            <button type="button" class="side-nav__link" data-panel="login" id="side-login">
                <span class="material-symbols-outlined side-nav__icon">login</span>
                <span class="side-nav__label">Login</span>
            </button>
            <button type="button" class="side-nav__link" data-panel="lelang" id="side-lelang">
                <span class="material-symbols-outlined side-nav__icon">gavel</span>
                <span class="side-nav__label">Info Lelang</span>
            </button>
            <button type="button" class="side-nav__link" data-panel="anggota" id="side-anggota">
                <span class="material-symbols-outlined side-nav__icon">groups</span>
                <span class="side-nav__label">Anggota</span>
            </button>
            <button type="button" class="side-nav__link" data-panel="mitra" id="side-mitra">
                <span class="material-symbols-outlined side-nav__icon">handshake</span>
                <span class="side-nav__label">Mitra Kerja</span>
            </button>
            <button type="button" class="side-nav__link" data-panel="klinik" id="side-klinik">
                <span class="material-symbols-outlined side-nav__icon">medical_information</span>
                <span class="side-nav__label">Klinik Konsultasi</span>
            </button>
            <button type="button" class="side-nav__link" data-panel="kontak" id="side-kontak">
                <span class="material-symbols-outlined side-nav__icon">call</span>
                <span class="side-nav__label">Hubungi Kami</span>
            </button>
            <button type="button" class="side-nav__link" data-panel="chat" id="side-chat">
                <span class="material-symbols-outlined side-nav__icon">forum</span>
                <span class="side-nav__label">Chat</span>
            </button>
        </div>
    </aside>

    <!-- Panel geser dari kanan -->
    <div class="side-panel" id="side-panel" aria-hidden="true">
        <div class="side-panel__top">
            <button type="button" class="side-panel__close" id="side-panel-close" aria-label="Tutup panel">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Login -->
        <div class="side-panel__content" data-content="login">
            <h3 class="side-panel__title">Login</h3>
            <ul class="panel-links">
                <li><a href="https://kta.inkindo.org/" target="_blank" rel="noopener noreferrer" data-external="1"
                        class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">badge</span>
                        <span><strong>Login KTA Online</strong><small>Akses portal resmi KTA Online INKINDO</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/auth/login"
                        class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">groups</span>
                        <span><strong>Login Anggota INKINDO DKI</strong><small>Akses portal untuk anggota terdaftar</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/auth/register"
                        class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">person_add</span>
                        <span><strong>Pendaftaran Anggota INKINDO DKI</strong><small>Registrasi baru keanggotaan INKINDO DKI</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
        </div>

        <!-- Info Lelang -->
        <div class="side-panel__content" data-content="lelang">
            <h3 class="side-panel__title">Info Lelang</h3>
            <p class="side-panel__desc">Pantau paket pengadaan jasa konsultansi pemerintah melalui kanal resmi
                berikut.</p>
            <ul class="panel-links">
                <li><a href="https://spse.inaproc.id/lkpp" target="_blank" rel="noopener noreferrer"
                        class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">shopping_cart_checkout</span>
                        <span><strong>LKPP</strong><small>Lembaga Kebijakan Pengadaan Barang/Jasa
                                Pemerintah</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="lelang-lainnya.html" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">campaign</span>
                        <span><strong>Info Lelang Lainnya</strong><small>Informasi paket pengadaan
                                alternatif</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
        </div>

        <!-- Anggota -->
        <div class="side-panel__content" data-content="anggota">
            <h3 class="side-panel__title">Anggota</h3>
            <ul class="panel-links">
                <li><a href="anggota-terdaftar.html" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">fact_check</span>
                        <span><strong>Anggota Terdaftar</strong><small>Direktori badan usaha terverifikasi</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
            <div class="side-anggota-search" style="margin-top: 18px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: var(--slate-900); margin-bottom: 8px;">Cari Perusahaan Anggota</label>
                <form class="side-anggota-search-form" style="display: flex; gap: 6px;">
                    <input type="text" class="side-anggota-search-input" placeholder="Ketik nama PT..." autocomplete="off" style="flex: 1; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13px; font-family: inherit;">
                    <button type="submit" style="background: #0B62A2; color: #fff; border: none; border-radius: 10px; padding: 0 12px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">search</span>
                    </button>
                </form>
                <div class="side-anggota-search-results" style="margin-top: 10px; display: flex; flex-direction: column; gap: 6px; max-height: 240px; overflow-y: auto;"></div>
            </div>
        </div>

        <!-- Mitra Kerja -->
        <div class="side-panel__content" data-content="mitra">
            <h3 class="side-panel__title">Mitra Kerja</h3>
            <ul class="panel-links">
                <li><a href="ketentuan-mitra-kerja.html" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">rule</span>
                        <span><strong>Ketentuan Mitra Kerja</strong><small>Syarat dan panduan kemitraan</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/mitra/login"
                        class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">handshake</span>
                        <span><strong>Login Mitra Kerja</strong><small>Portal kolaborasi dan kemitraan</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/mitra/register"
                        class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">how_to_reg</span>
                        <span><strong>Pendaftaran Mitra Kerja</strong><small>Formulir registrasi kemitraan baru</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
            <h4
                style="margin-top: 24px; font-size: 14px; font-weight: 700; color: var(--slate-900); display: flex; align-items: center; gap: 8px;">
                <span class="material-symbols-outlined" style="color: var(--royal); font-size: 20px;">verified</span>
                Database Mitra Kerja
            </h4>
            <div class="partner-grid" style="margin-top: 12px; grid-template-columns: repeat(3, 1fr);"></div>
        </div>

        <!-- Klinik Konsultasi -->
        <div class="side-panel__content" data-content="klinik">
            <h3 class="side-panel__title">Klinik Konsultasi</h3>
            <p class="side-panel__desc">Pendampingan gratis bagi anggota terkait regulasi, sertifikasi, dan
                pengadaan jasa konsultansi.</p>
            <div class="topic-list">
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Advokasi & Mediasi')">Advokasi &amp;
                    Mediasi</span>
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Regulasi')">Regulasi</span>
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Perpajakan')">Perpajakan</span>
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Pelayanan')">Pelayanan (KTA, SBU,
                    OSS, dll)</span>
            </div>
            <div class="panel-info">
                <span class="material-symbols-outlined">schedule</span>
                <span>Sesi tatap muka &amp; daring<br><small>Senin - Jumat: 08.00 - 16.30 WIB</small></span>
            </div>
            <button type="button" class="btn btn--primary btn--block" id="klinik-cta"
                onclick="openKlinikKonsultasiModal(event)">Ajukan Konsultasi</button>
        </div>

@include('partials.side_contact')

        <!-- Chat -->
        <div class="side-panel__content side-panel__content--chat" data-content="chat">
            <div class="chat-head">
                <div class="chat-head__avatar"><span class="material-symbols-outlined">smart_toy</span></div>
                <div>
                    <h3 class="side-panel__title side-panel__title--chat">Asisten INKINDO</h3>
                    <span class="chat-head__status">Online</span>
                </div>
            </div>
            <div class="chat-body" id="chat-body"></div>
            <div class="chat-quick" id="chat-quick">
                <button type="button" class="chat-quick__btn">Cara daftar anggota</button>
                <button type="button" class="chat-quick__btn">Jam operasional</button>
            </div>
            <form class="chat-form" id="chat-form">
                <input type="text" id="chat-input" class="chat-form__input" placeholder="Ketik pesan..."
                    autocomplete="off">
                <button type="submit" class="chat-form__btn" aria-label="Kirim">
                    <span class="material-symbols-outlined">send</span>
                </button>
            </form>
        </div>
    </div>
    <div class="overlay" id="overlay"></div>

    <main>
        <!-- ================= HERO ================= -->
        <section class="hero" id="hero">
            <div class="hero__bg hero__bg--a" id="hero-bg-a" style="background-image: url('{{ $ssrHeroBgs[0] }}');"></div>
            <div class="hero__bg hero__bg--b" id="hero-bg-b"></div>
            <script>
                (function () {
                    var jakartaImages = @json($ssrHeroBgs);
                    window.__JAKARTA_HERO_IMAGES = jakartaImages;
                    window.__SSR_HERO_BG_JSON = JSON.stringify(jakartaImages);
                    var initIdx = jakartaImages.length > 1 ? Math.floor(Math.random() * jakartaImages.length) : 0;
                    window.__currentJakartaBgIndex = initIdx;
                    var elA = document.getElementById('hero-bg-a');
                    if (elA && jakartaImages[initIdx]) {
                        elA.style.backgroundImage = "url('" + jakartaImages[initIdx] + "')";
                    }
                })();
            </script>
            <div class="hero__shade"></div>

            <div class="container hero__container">
                <div class="hero__content">
                    <h1 class="sr-only">DPP INKINDO DKI Jakarta – Ekosistem Konsultansi Digital Jakarta</h1>

                    <!-- Teks animasi selamat datang dengan garis dan tombol sesuai referensi gambar -->
                    <div class="hero-search hero-search--display" id="hero-search" role="region"
                        aria-label="Sambutan Interaktif">
                        <div class="hero-search__display">
                            <span class="hero-search__text" id="hero-type-text">{{ $ssrHeroPhrases[0] ?? '' }}</span>
                            <span class="hero-type__cursor" aria-hidden="true">|</span>
                        </div>
                    </div>
                    <script>
                        window.__SSR_HERO_PHRASES = @json($ssrHeroPhrases);
                    </script>

                    <!-- Carousel banner + #GERCEP -->
                    <div class="hero-banner-row">
                        <div class="carousel" id="hero-carousel">
                            <div class="carousel__track">
                                @foreach ($ssrHeroBanners as $bIdx => $banner)
                                    <a href="{{ $banner['target_url'] }}" class="carousel__slide {{ $bIdx === 0 ? 'is-active' : '' }}">
                                        <img src="{{ $banner['gambar'] }}"
                                            alt="{{ $banner['judul'] }}"
                                            @if ($bIdx === 0) fetchpriority="high" decoding="sync" @else loading="lazy" decoding="async" @endif>
                                        <div class="carousel__caption">
                                            @if (!empty($banner['subjudul']))
                                                <span class="carousel__intro">{{ $banner['subjudul'] }}</span>
                                            @endif
                                            <span class="carousel__title">{{ $banner['judul'] }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            <button type="button" class="carousel__nav carousel__nav--prev" id="carousel-prev"
                                aria-label="Sebelumnya">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </button>
                            <button type="button" class="carousel__nav carousel__nav--next" id="carousel-next"
                                aria-label="Berikutnya">
                                <span class="material-symbols-outlined">chevron_right</span>
                            </button>
                            <div class="carousel__dots" id="carousel-dots"></div>
                        </div>

                        <div class="hero-gercep" aria-label="#GERCEP">
                            <span class="hero-gercep__text"><span class="hero-gercep__hash">#</span>GERCEP</span>
                        </div>
                    </div>
                    <script>
                        window.__SSR_HERO_BANNERS_JSON = JSON.stringify(@json($ssrBannerSig));
                    </script>

                    <!-- Akses cepat  -->
                    <div class="hero-bottom-bar">
                        <div class="mitra-kerja">
                            <div class="mitra-kerja__head">
                                <h2 class="mitra-kerja__title">Didukung Oleh:</h2>
                                <a href="ketentuan-mitra-kerja.html"
                                    style="font-size: 14px; font-weight: 600; color: rgba(255, 255, 255, 0.9); text-shadow: 0 1px 3px rgba(0,0,0,0.5); display: inline-flex; align-items: center; gap: 4px;">Info
                                    Lengkap <span class="material-symbols-outlined"
                                        style="font-size: 18px;">chevron_right</span></a>
                            </div>
                            <div class="mitra-kerja__marquee-wrapper">
                                <div class="mitra-kerja__marquee">
                                    <!-- Track 1 -->
                                    <div class="mitra-kerja__track">
                                        <div class="mitra-card"><img src="mitra_logos/avian.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/lesso.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/seven.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/dekkson.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/alila.webp" alt=""></div>
                                    </div>
                                    <!-- Track 2 (Duplicate for infinite loop) -->
                                    <div class="mitra-kerja__track">
                                        <div class="mitra-card"><img src="mitra_logos/kulitbatu.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/lesso.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/kjpp.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/amtyas.webp" alt=""></div>
                                        <div class="mitra-card"><img src="mitra_logos/dc.webp" alt=""></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="scroll-hint">
                            <span class="material-symbols-outlined scroll-hint__icon">keyboard_double_arrow_down</span>
                            <p>Scroll untuk melihat lebih</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget strip -->
            <div class="widget-strip">
                <div class="container widget-strip__inner">
                    <a href="tentang.html" class="widget-strip__label">Tentang INKINDO DKI</a>
                    <div class="ticker" id="stats-ticker">
                        <button type="button" class="ticker__nav" id="ticker-prev" aria-label="Sebelumnya">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <div class="ticker__viewport">
                            <div class="ticker__item is-active"><strong>900+</strong> Konsultan Aktif <em>Badan usaha
                                    terdaftar</em></div>
                            <div class="ticker__item"><strong>#1</strong> Provinsi Terbesar <em>Dari 33 DPP</em></div>
                            <div class="ticker__item"><strong>Hybrid</strong> Layanan Terpadu <em>Online &amp; tatap
                                    muka</em></div>
                            <div class="ticker__item"><strong>ISO 37001</strong> Standar SMAP <em>Anti
                                    penyuapan</em></div>
                        </div>
                        <button type="button" class="ticker__nav" id="ticker-next" aria-label="Berikutnya">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                    <p class="widget-strip__note">Data keanggotaan diperbarui berkala.</p>
                </div>
            </div>
        </section>

        <!-- ================= BERITA & INFORMASI  ================= -->
        <section class="news" id="berita">
            <div class="news__container">
                <div class="news__head">
                    <div class="news__tabs">
                        <button type="button" class="news__tab is-active">Berita &amp; Informasi</button>
                    </div>
                    <a href="berita.html" class="news__all" id="news-all">
                        Lihat Selengkapnya <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>

                <div class="bento" id="homepage-bento-grid">
                    <!-- Card 1: Highlight (Slot 1) -->
                    <a href="{{ $ssrBento[1]['target_url'] ?? 'berita.html' }}" class="bento__feature reveal" id="bento-slot-1" style="text-decoration: none; color: inherit; cursor: pointer; display: flex; flex-direction: column;">
                        <div class="bento__media">
                            <img id="bento-slot-1-img" src="{{ $ssrBento[1]['gambar'] ?? 'assets/gambar.webp' }}"
                                alt="{{ $ssrBento[1]['judul'] ?? 'Berita Utama INKINDO DKI Jakarta' }}" fetchpriority="high" decoding="async">
                        </div>
                        <div class="bento__body">
                            <div class="bento__meta" id="bento-slot-1-meta">
                                {{ $ssrBento[1]['meta'] ?? 'Memuat...' }}
                            </div>
                            <h3 class="bento__heading" id="bento-slot-1-title">{{ $ssrBento[1]['judul'] ?? 'Memuat Berita Utama...' }}</h3>
                        </div>
                    </a>

                    <div class="bento__side">
                        <!-- Card 2: Kanan Atas (Slot 2) -->
                        <a href="{{ $ssrBento[2]['target_url'] ?? 'berita.html' }}" class="bento__card bento__card--horizontal reveal" id="bento-slot-2" style="text-decoration: none; color: inherit; cursor: pointer;">
                            <div class="bento__media-side">
                                <img id="bento-slot-2-img" src="{{ $ssrBento[2]['gambar'] ?? 'assets/gambar2.webp' }}" alt="{{ $ssrBento[2]['judul'] ?? 'Informasi' }}" loading="lazy" decoding="async">
                            </div>
                            <div class="bento__body-side">
                                <div class="bento__meta" id="bento-slot-2-meta">
                                    {{ $ssrBento[2]['meta'] ?? 'Memuat...' }}
                                </div>
                                <h3 class="bento__heading-side" id="bento-slot-2-title">{{ $ssrBento[2]['judul'] ?? 'Memuat Informasi...' }}</h3>
                            </div>
                        </a>

                        <!-- Card 3: Kanan Bawah (Slot 3) -->
                        <a href="{{ $ssrBento[3]['target_url'] ?? 'berita.html' }}" class="bento__card bento__card--horizontal reveal" id="bento-slot-3" style="text-decoration: none; color: inherit; cursor: pointer;">
                            <div class="bento__media-side">
                                <img id="bento-slot-3-img" src="{{ $ssrBento[3]['gambar'] ?? 'assets/gambar1.webp' }}" alt="{{ $ssrBento[3]['judul'] ?? 'Informasi' }}" loading="lazy" decoding="async">
                            </div>
                            <div class="bento__body-side">
                                <div class="bento__meta" id="bento-slot-3-meta">
                                    {{ $ssrBento[3]['meta'] ?? 'Memuat...' }}
                                </div>
                                <h3 class="bento__heading-side" id="bento-slot-3-title">{{ $ssrBento[3]['judul'] ?? 'Memuat Informasi...' }}</h3>
                            </div>
                        </a>
                    </div>
                </div>
                <script>
                    (function () {
                        function applySlot(slotNum, item) {
                            var card = document.getElementById('bento-slot-' + slotNum);
                            var img = document.getElementById('bento-slot-' + slotNum + '-img');
                            var meta = document.getElementById('bento-slot-' + slotNum + '-meta');
                            var title = document.getElementById('bento-slot-' + slotNum + '-title');
                            if (!card) return;
                            if (!item) {
                                card.style.display = 'none';
                                return;
                            }
                            card.style.display = slotNum === 1 ? 'flex' : '';
                            card.setAttribute('href', item.target_url || 'berita.html');
                            if (img) {
                                if (slotNum === 1) {
                                    img.removeAttribute('loading');
                                    img.setAttribute('fetchpriority', 'high');
                                }
                                img.src = item.gambar || 'assets/gambar.webp';
                                img.alt = item.judul || '';
                            }
                            if (meta) {
                                var parts = [item.tanggal_label, item.kategori_label || item.badge].filter(Boolean);
                                meta.textContent = parts.join(' | ');
                            }
                            if (title) {
                                title.textContent = item.judul || '';
                            }
                        }

                        function applyHeroBanners(banners) {
                            if (!Array.isArray(banners) || banners.length === 0) return;
                            var incomingSig = JSON.stringify(banners.map(function (b) {
                                return [
                                    String(b.gambar || 'assets/hero-bg.webp').replace(/^\/+/, ''),
                                    String(b.judul || ''),
                                    String(b.subjudul || ''),
                                    String(b.target_url || '#berita')
                                ];
                            }));
                            if (window.__SSR_HERO_BANNERS_JSON && incomingSig === window.__SSR_HERO_BANNERS_JSON) {
                                return;
                            }
                            var oldCarousel = document.getElementById('hero-carousel');
                            if (!oldCarousel || !oldCarousel.parentNode) return;

                            if (window.__heroCarouselTimer) {
                                clearInterval(window.__heroCarouselTimer);
                                window.__heroCarouselTimer = null;
                            }

                            var carousel = oldCarousel.cloneNode(true);
                            carousel.dataset.cmsCarouselInit = '1';
                            oldCarousel.parentNode.replaceChild(carousel, oldCarousel);

                            var track = carousel.querySelector('.carousel__track');
                            var dotsWrap = carousel.querySelector('#carousel-dots');
                            var prevBtn = carousel.querySelector('#carousel-prev');
                            var nextBtn = carousel.querySelector('#carousel-next');
                            if (!track || !dotsWrap) return;

                            track.innerHTML = '';
                            dotsWrap.innerHTML = '';

                            banners.forEach(function (b, idx) {
                                var slide = document.createElement('a');
                                slide.href = b.target_url || '#berita';
                                slide.className = 'carousel__slide' + (idx === 0 ? ' is-active' : '');

                                var img = document.createElement('img');
                                img.src = b.gambar || 'assets/hero-bg.webp';
                                img.alt = b.judul || 'Banner INKINDO DKI Jakarta';
                                if (idx === 0) {
                                    img.setAttribute('fetchpriority', 'high');
                                    img.decoding = 'sync';
                                } else {
                                    img.loading = 'lazy';
                                    img.decoding = 'async';
                                }
                                slide.appendChild(img);

                                var caption = document.createElement('div');
                                caption.className = 'carousel__caption';

                                if (b.subjudul) {
                                    var intro = document.createElement('span');
                                    intro.className = 'carousel__intro';
                                    intro.textContent = b.subjudul;
                                    caption.appendChild(intro);
                                }

                                var titleSpan = document.createElement('span');
                                titleSpan.className = 'carousel__title';
                                titleSpan.textContent = b.judul || '';
                                caption.appendChild(titleSpan);

                                slide.appendChild(caption);
                                track.appendChild(slide);

                                var dot = document.createElement('button');
                                dot.type = 'button';
                                dot.className = 'carousel__dot' + (idx === 0 ? ' is-active' : '');
                                dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
                                dot.addEventListener('click', function () {
                                    goToSlide(idx, true);
                                });
                                dotsWrap.appendChild(dot);
                            });

                            var slidesCount = banners.length;
                            var dots = Array.from(dotsWrap.querySelectorAll('.carousel__dot'));
                            var slideIndex = 0;
                            var autoTimer = null;

                            function goToSlide(i, user) {
                                slideIndex = (i + slidesCount) % slidesCount;
                                track.style.transform = 'translateX(-' + (slideIndex * 100) + '%)';
                                dots.forEach(function (d, n) {
                                    d.classList.toggle('is-active', n === slideIndex);
                                });
                                if (user) restartTimer();
                            }

                            function restartTimer() {
                                if (autoTimer) clearInterval(autoTimer);
                                if (window.__heroCarouselTimer) clearInterval(window.__heroCarouselTimer);
                                if (slidesCount > 1) {
                                    autoTimer = setInterval(function () {
                                        goToSlide(slideIndex + 1, false);
                                    }, 5000);
                                    window.__heroCarouselTimer = autoTimer;
                                }
                            }

                            if (prevBtn) {
                                prevBtn.addEventListener('click', function () {
                                    goToSlide(slideIndex - 1, true);
                                });
                            }
                            if (nextBtn) {
                                nextBtn.addEventListener('click', function () {
                                    goToSlide(slideIndex + 1, true);
                                });
                            }

                            carousel.addEventListener('mouseenter', function () {
                                if (autoTimer) clearInterval(autoTimer);
                                if (window.__heroCarouselTimer) clearInterval(window.__heroCarouselTimer);
                            });
                            carousel.addEventListener('mouseleave', restartTimer);

                            var touchX = null;
                            carousel.addEventListener('touchstart', function (e) {
                                touchX = e.touches[0].clientX;
                            }, { passive: true });
                            carousel.addEventListener('touchend', function (e) {
                                if (touchX === null) return;
                                var dx = e.changedTouches[0].clientX - touchX;
                                if (Math.abs(dx) > 40) {
                                    goToSlide(slideIndex + (dx < 0 ? 1 : -1), true);
                                }
                                touchX = null;
                            });

                            restartTimer();
                        }

                        function applyHeroPhrases(phrases) {
                            if (!Array.isArray(phrases)) return;
                            window.__PENDING_HERO_PHRASES = phrases.slice();
                            if (typeof window.__setHeroPhrases === 'function') {
                                if (Array.isArray(window.__SSR_HERO_PHRASES) && JSON.stringify(phrases) === JSON.stringify(window.__SSR_HERO_PHRASES)) {
                                    return;
                                }
                                window.__setHeroPhrases(phrases);
                            }
                        }

                        function applyHeroBackgrounds(backgrounds) {
                            if (!Array.isArray(backgrounds) || backgrounds.length === 0) return;
                            var normalized = backgrounds.map(function (g) { return String(g || '').replace(/^\/+/, ''); });
                            if (window.__SSR_HERO_BG_JSON && JSON.stringify(normalized) === window.__SSR_HERO_BG_JSON) {
                                return;
                            }
                            var oldBgA = document.getElementById('hero-bg-a');
                            var oldBgB = document.getElementById('hero-bg-b');
                            if (!oldBgA || !oldBgB || !oldBgA.parentNode) return;

                            var heroBgA = oldBgA.cloneNode(true);
                            var heroBgB = oldBgB.cloneNode(true);
                            oldBgA.parentNode.replaceChild(heroBgA, oldBgA);
                            oldBgB.parentNode.replaceChild(heroBgB, oldBgB);

                            window.__JAKARTA_HERO_IMAGES = backgrounds;
                            var currentIndex = 0;
                            if (backgrounds.length > 1 && typeof window.__currentJakartaBgIndex === 'number' && window.__currentJakartaBgIndex < backgrounds.length) {
                                currentIndex = window.__currentJakartaBgIndex;
                            }

                            heroBgA.style.backgroundImage = "url('" + backgrounds[currentIndex] + "')";
                            heroBgA.style.opacity = '1';
                            heroBgB.style.opacity = '0';

                            var activeLayer = 'a';
                            function rotateBg() {
                                if (backgrounds.length <= 1) return;
                                var nextIndex = Math.floor(Math.random() * (backgrounds.length - 1));
                                if (nextIndex >= currentIndex) nextIndex++;
                                currentIndex = nextIndex;
                                var nextSrc = backgrounds[currentIndex];

                                var imgLoader = new Image();
                                imgLoader.onload = function () {
                                    if (activeLayer === 'a') {
                                        heroBgB.style.backgroundImage = "url('" + nextSrc + "')";
                                        heroBgB.style.opacity = '1';
                                        heroBgA.style.opacity = '0';
                                        activeLayer = 'b';
                                    } else {
                                        heroBgA.style.backgroundImage = "url('" + nextSrc + "')";
                                        heroBgA.style.opacity = '1';
                                        heroBgB.style.opacity = '0';
                                        activeLayer = 'a';
                                    }
                                };
                                imgLoader.src = nextSrc;
                            }

            if ( backgrounds.length > 1) {
                                setInterval(rotateBg, 5 * 60 * 1000);
                            }
                            window.changeJakartaHeroBg = rotateBg;
                        }

                        function applyPublikasiGrid(pubList) {
                            var grid = document.getElementById('homepage-publikasi-grid');
                            if (!grid) return;
                            if (!Array.isArray(pubList) || pubList.length === 0) {
                                grid.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: #6b7280; padding: 24px 0;">Belum ada data publikasi.</p>';
                                return;
                            }

                            grid.innerHTML = '';
                            pubList.slice(0, 8).forEach(function (item) {
                                var card = document.createElement('a');
                                card.className = 'pub-home-card reveal';
                                card.href = item.target_url || ('berita-detail.html?type=publikasi&id=' + encodeURIComponent(item.slug || ''));

                                var media = document.createElement('div');
                                media.className = 'pub-home-card__media';

                                var img = document.createElement('img');
                                img.src = item.gambar || 'assets/gambar.webp';
                                img.alt = item.judul || 'Publikasi INKINDO DKI Jakarta';
                                img.loading = 'lazy';
                                media.appendChild(img);

                                var badgeText = item.badge || item.kategori_label || 'Publikasi';
                                if (badgeText) {
                                    var badge = document.createElement('span');
                                    badge.className = 'pub-home-card__badge';
                                    badge.textContent = badgeText;
                                    media.appendChild(badge);
                                }

                                var body = document.createElement('div');
                                body.className = 'pub-home-card__body';

                                var meta = document.createElement('div');
                                meta.className = 'pub-home-card__meta';
                                var metaParts = [item.tanggal_label, item.kategori_label || 'Publikasi'].filter(Boolean);
                                meta.textContent = metaParts.join(' | ');
                                body.appendChild(meta);

                                var title = document.createElement('h3');
                                title.className = 'pub-home-card__title';
                                title.textContent = item.judul || '';
                                title.title = item.judul || '';
                                body.appendChild(title);

                                card.appendChild(media);
                                card.appendChild(body);
                                grid.appendChild(card);
                            });
                        }

                        fetch('/api/cms/berita')
                            .then(function (r) { return r.json(); })
                            .then(function (data) {
                                var hp = (data && data.homepage) ? data.homepage : {};
                                var items = (data && data.items) ? data.items : [];
                                var s1 = hp.slot_1 || items[0] || null;
                                var s2 = hp.slot_2 || items[1] || null;
                                var s3 = hp.slot_3 || items[2] || null;
                                applySlot(1, s1);
                                applySlot(2, s2);
                                applySlot(3, s3);

                                var pubItems = (data && Array.isArray(data.homepage_publikasi) && data.homepage_publikasi.length > 0)
                                    ? data.homepage_publikasi
                                    : ((data && data.grouped && Array.isArray(data.grouped.publikasi)) ? data.grouped.publikasi.slice(0, 8) : []);
                                applyPublikasiGrid(pubItems);

                                if (data && Array.isArray(data.hero_banners) && data.hero_banners.length > 0) {
                                    applyHeroBanners(data.hero_banners);
                                }
                                if (data && Array.isArray(data.hero_phrases)) {
                                    applyHeroPhrases(data.hero_phrases);
                                }
                                if (data && Array.isArray(data.hero_backgrounds) && data.hero_backgrounds.length > 0) {
                                    applyHeroBackgrounds(data.hero_backgrounds);
                                }
                            })
                            .catch(function () {});
                    })();
                </script>
            </div>
        </section>

        <!-- ================= PUBLIKASI (GRID 4x2) ================= -->
        <section class="news news--publikasi" id="publikasi-beranda">
            <div class="news__container">
                <div class="news__head">
                    <div class="news__tabs">
                        <button type="button" class="news__tab is-active">Publikasi</button>
                    </div>
                    <a href="berita.html?tab=publikasi" class="news__all" id="publikasi-all">
                        Lihat Selengkapnya <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>

                <div class="pub-grid-4x2" id="homepage-publikasi-grid">
                    <!-- 8 Kartu Publikasi (4 ke samping x 2 ke bawah) dimuat otomatis dari CMS -->
                </div>
            </div>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
@include('partials.footer')

    <script src="js/script.js?v=cerah19" defer></script>
</body>

</html>