<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <base href="/">
    <title id="page-title">Profil Perusahaan Anggota – DPP INKINDO DKI Jakarta</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icon/inkindo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icon/inkindo.png') }}">
    <meta name="description" content="Profil, sertifikasi SBU, dan pengalaman perusahaan anggota resmi DPP INKINDO DKI Jakarta.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="css/style.css?v=cerah20">
    <style>
        .company-profile-hero {
            position: relative;
            padding: 130px 0 64px;
            background: linear-gradient(135deg, #081229 0%, #0B62A2 65%, #0ea5e9 100%);
            color: #ffffff;
            overflow: hidden;
        }

        .company-profile-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('{{ \App\Support\PageBackgroundHelper::get('anggota_hero', 'assets/jakarta8.webp') }}') center/cover no-repeat;
            opacity: 0.16;
            pointer-events: none;
        }

        .company-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .company-breadcrumb a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 600;
        }

        .company-breadcrumb a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .company-hero-card {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 24px;
            padding: 36px;
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 32px;
            align-items: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22);
        }

        /* Pastikan scroll di dalam modal ringan dan responsif tanpa lag GPU blur */
        .daftar-mitra-modal-overlay {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            background: rgba(15, 23, 42, 0.64) !important;
        }

        .daftar-mitra-modal-body {
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            transform: translateZ(0);
            contain: content;
        }

        @media (max-width: 820px) {
            .company-hero-card {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 28px 20px;
            }
        }

        .company-logo-box {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            height: 165px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .company-logo-box img {
            max-height: 120px;
            max-width: 100%;
            width: auto;
            object-fit: contain;
        }

        .company-verified-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .company-title {
            font-size: clamp(24px, 3.5vw, 38px);
            font-weight: 800;
            margin: 0 0 10px;
            line-height: 1.2;
            color: #ffffff;
        }

        .company-meta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 0;
        }

        @media (max-width: 820px) {
            .company-meta-row {
                justify-content: center;
            }
        }

        .company-meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 13px;
            border-radius: 99px;
            background: rgba(15, 23, 42, 0.32);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: rgba(255, 255, 255, 0.95);
            font-size: 13px;
            font-weight: 600;
        }

        .btn-detail-anggota-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eff6ff;
            color: #0B62A2;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .btn-detail-anggota-sm:hover {
            background: #0B62A2;
            color: #ffffff;
            border-color: #0B62A2;
        }

        .company-body-section {
            padding: 56px 0 80px;
            background: #f8fafc;
        }

        .company-info-grid {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 28px;
            margin-bottom: 48px;
            align-items: stretch;
        }

        @media (max-width: 960px) {
            .company-info-grid {
                grid-template-columns: 1fr;
            }
        }

        .company-panel-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .company-panel-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .company-panel-title--with-action {
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .company-panel-title__left {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .company-description-text {
            font-size: 15px;
            line-height: 1.8;
            color: #334155;
            white-space: pre-line;
            margin: 0;
        }

        .sbu-mini-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .sbu-mini-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 12.5px;
            font-weight: 600;
        }

        .company-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .company-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .company-contact-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(11, 98, 162, 0.08);
            color: #0B62A2;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .company-contact-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }

        .company-contact-val {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }

        /* Kotak Khusus Nama PIC & No. yang Bisa Dihubungi */
        .pic-highlight-box {
            margin-top: 18px;
            background: #f0f7ff;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 16px 18px;
        }

        .pic-highlight-box__head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 800;
            color: #0B62A2;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .pic-highlight-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 520px) {
            .pic-highlight-grid {
                grid-template-columns: 1fr;
            }
        }

        .pic-field-label {
            display: block;
            font-size: 11.5px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .pic-field-val {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .btn-company-contact {
            margin-top: 18px;
            width: 100%;
            background: #0B62A2;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-company-contact:hover {
            background: #084d80;
            transform: translateY(-1px);
        }

        .btn-company-pdf {
            margin-top: 10px;
            width: 100%;
            background: #dc2626;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-company-pdf:hover {
            background: #b91c1c;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Pengalaman Perusahaan Section */
        .exp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .exp-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            align-items: stretch;
        }

        @media (max-width: 768px) {
            .exp-grid {
                grid-template-columns: 1fr;
            }
        }

        .exp-grid.is-carousel {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 20px;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding: 6px 2px 12px;
            align-items: stretch;
        }

        .exp-grid.is-carousel::-webkit-scrollbar {
            display: none;
        }

        .exp-grid.is-carousel .exp-card {
            flex: 0 0 calc((100% - 20px) / 2);
            scroll-snap-align: start;
        }

        @media (max-width: 768px) {
            .exp-grid.is-carousel .exp-card {
                flex: 0 0 100%;
            }
        }

        .exp-carousel-outer {
            position: relative;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .exp-carousel-outer .exp-grid {
            flex: 1;
            min-width: 0;
        }

        .exp-carousel-btn {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0B62A2;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.1);
            transition: all 0.18s ease;
        }

        @media (max-width: 768px) {
            .exp-carousel-outer {
                display: block;
            }
            .exp-carousel-outer > .exp-carousel-btn {
                display: none !important;
            }
            .exp-grid.is-carousel {
                gap: 14px;
                padding: 4px 0 10px;
            }
            .exp-grid.is-carousel .exp-card {
                flex: 0 0 100%;
                width: 100%;
            }
            .exp-card__thumb {
                height: 155px;
            }
            .exp-card__body {
                padding: 16px 18px;
                gap: 10px;
            }
            .exp-card__top {
                flex-direction: column-reverse;
                align-items: flex-start;
                gap: 6px;
            }
            .exp-card__title {
                font-size: 15px;
                line-height: 1.4;
                -webkit-line-clamp: 3;
            }
            .exp-card__desc-preview {
                font-size: 13px;
                -webkit-line-clamp: 2;
            }
            .exp-card__meta-row span:last-child {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        }

        .exp-carousel-bottom {
            display: none;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin-top: 14px;
        }

        .exp-carousel-btn--mobile {
            display: none;
            width: 34px;
            height: 34px;
        }

        @media (max-width: 768px) {
            .exp-carousel-btn--mobile {
                display: inline-flex;
            }
        }

        .exp-carousel-btn:hover:not(:disabled) {
            background: #0B62A2;
            border-color: #0B62A2;
            color: #ffffff;
        }

        .exp-carousel-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .exp-carousel-dots {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .exp-carousel-dot {
            width: 8px;
            height: 8px;
            border-radius: 99px;
            border: none;
            padding: 0;
            background: #cbd5e1;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .exp-carousel-dot.is-active {
            width: 22px;
            background: #0B62A2;
        }

        .exp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        }

        .exp-card:hover {
            transform: translateY(-4px);
            border-color: #0B62A2;
            box-shadow: 0 12px 28px rgba(11, 98, 162, 0.12);
        }

        .exp-card__thumb {
            width: 100%;
            height: 200px;
            background: #f1f5f9;
            overflow: hidden;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .exp-card__thumb--placeholder {
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 60%, #e0f2fe 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #64748b;
        }

        .exp-card__thumb-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            color: #0B62A2;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(11, 98, 162, 0.1);
        }

        .exp-card__thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .exp-card:hover .exp-card__thumb img {
            transform: scale(1.04);
        }

        .exp-card__body {
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex: 1;
        }

        .exp-card__desc-preview {
            margin: 0;
            font-size: 13.5px;
            color: #475569;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .exp-card__footer {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B62A2;
        }

        .exp-modal-image-wrap {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 18px;
            text-align: center;
        }

        .exp-modal-image-wrap img {
            width: 100%;
            max-height: 420px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .exp-modal-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        @media (max-width: 560px) {
            .exp-modal-meta-grid {
                grid-template-columns: 1fr;
            }
        }

        .exp-modal-meta-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .exp-modal-meta-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .exp-modal-meta-val {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .exp-card__top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .exp-card__year {
            background: #eff6ff;
            color: #0B62A2;
            border: 1px solid #bfdbfe;
            border-radius: 99px;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .exp-card__title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .exp-card__meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            color: #475569;
            padding-top: 8px;
            border-top: 1px solid #f1f5f9;
        }

        .exp-card__meta-row {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.45;
        }

        .exp-card__meta-row span:last-child {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .exp-card__meta-row .material-symbols-outlined {
            font-size: 16px;
            color: #0B62A2;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* Detail Keanggotaan Modal Table */
        .kta-detail-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .kta-detail-table td {
            padding: 8px 6px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }

        .kta-detail-table td:first-child {
            width: 175px;
            font-weight: 600;
            color: #64748b;
        }

        .kta-detail-table td:last-child {
            font-weight: 600;
            color: #0f172a;
        }
    </style>
</head>

<body>
    <!-- ================= HEADER UTAMA ================= -->
    <header class="main-header is-scrolled" id="main-header">
        <div class="container main-header__inner">
            <a href="index.html" class="main-header__logo" id="logo-link" aria-label="Beranda">
                <img src="assets/logo-inkindo.webp" alt="Logo DPP INKINDO DKI Jakarta">
            </a>

            <nav class="main-nav" id="main-nav">
                <ul class="main-nav__menu">
                    <li><a href="index.html" class="main-nav__link" id="nav-home">Home</a></li>
                    <li><a href="tentang.html" class="main-nav__link" id="nav-tentang">Tentang Kami</a></li>
                    <li><a href="regulasi.html" class="main-nav__link" id="nav-regulasi">Regulasi</a></li>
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

        <div class="header-search" id="header-search">
            <form class="container header-search__form" id="header-search-form">
                <input type="text" id="header-search-input" class="header-search__input" placeholder="Cari di sini..." autocomplete="off">
                <button type="submit" class="header-search__btn" aria-label="Cari">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
        </div>
    </header>

    <!-- ================= SIDE NAV ================= -->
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

    <!-- Panel geser -->
    <div class="side-panel" id="side-panel" aria-hidden="true">
        <div class="side-panel__top">
            <button type="button" class="side-panel__close" id="side-panel-close" aria-label="Tutup panel">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="side-panel__content" data-content="login">
            <h3 class="side-panel__title">Login</h3>
            <ul class="panel-links">
                <li><a href="https://kta.inkindo.org/" target="_blank" rel="noopener noreferrer" data-external="1" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">badge</span>
                        <span><strong>Login KTA Online</strong><small>Akses portal resmi KTA Online INKINDO</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/auth/login" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">groups</span>
                        <span><strong>Login Anggota INKINDO DKI</strong><small>Akses portal untuk anggota terdaftar</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/auth/register" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">person_add</span>
                        <span><strong>Pendaftaran Anggota INKINDO DKI</strong><small>Registrasi baru keanggotaan INKINDO DKI</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
        </div>

        <div class="side-panel__content" data-content="lelang">
            <h3 class="side-panel__title">Info Lelang</h3>
            <p class="side-panel__desc">Pantau paket pengadaan jasa konsultansi pemerintah melalui kanal resmi berikut.</p>
            <ul class="panel-links">
                <li><a href="https://spse.inaproc.id/lkpp" target="_blank" rel="noopener noreferrer" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">shopping_cart_checkout</span>
                        <span><strong>LKPP</strong><small>Lembaga Kebijakan Pengadaan Barang/Jasa Pemerintah</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="lelang-lainnya.html" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">campaign</span>
                        <span><strong>Info Lelang Lainnya</strong><small>Informasi paket pengadaan alternatif</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
        </div>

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

        <div class="side-panel__content" data-content="mitra">
            <h3 class="side-panel__title">Mitra Kerja</h3>
            <ul class="panel-links">
                <li><a href="ketentuan-mitra-kerja.html" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">rule</span>
                        <span><strong>Ketentuan Mitra Kerja</strong><small>Syarat dan panduan kemitraan</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/mitra/login" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">handshake</span>
                        <span><strong>Login Mitra Kerja</strong><small>Portal kolaborasi dan kemitraan</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
                <li><a href="{{ rtrim(config('app.sim_url', 'http://localhost:8080'), '/') }}/mitra/register" class="panel-link">
                        <span class="material-symbols-outlined panel-link__icon">how_to_reg</span>
                        <span><strong>Pendaftaran Mitra Kerja</strong><small>Formulir registrasi kemitraan baru</small></span>
                        <span class="material-symbols-outlined panel-link__arrow">chevron_right</span>
                    </a></li>
            </ul>
            <h4 style="margin-top: 24px; font-size: 14px; font-weight: 700; color: var(--slate-900); display: flex; align-items: center; gap: 8px;">
                <span class="material-symbols-outlined" style="color: var(--royal); font-size: 20px;">verified</span>
                Database Mitra Kerja
            </h4>
            <div class="partner-grid" style="margin-top: 12px; grid-template-columns: repeat(3, 1fr);"></div>
        </div>

        <div class="side-panel__content" data-content="klinik">
            <h3 class="side-panel__title">Klinik Konsultasi</h3>
            <p class="side-panel__desc">Pendampingan gratis bagi anggota terkait regulasi, sertifikasi, dan pengadaan jasa konsultansi.</p>
            <div class="topic-list">
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Advokasi & Mediasi')">Advokasi &amp; Mediasi</span>
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Regulasi')">Regulasi</span>
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Perpajakan')">Perpajakan</span>
                <span class="topic-chip" onclick="openKlinikKonsultasiModal(event, 'Pelayanan')">Pelayanan (KTA, SBU, OSS, dll)</span>
            </div>
            <button type="button" class="btn btn--primary btn--block" id="klinik-cta" onclick="openKlinikKonsultasiModal(event)">Ajukan Konsultasi</button>
        </div>

        @include('partials.side_contact')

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
                <input type="text" id="chat-input" class="chat-form__input" placeholder="Ketik pesan..." autocomplete="off">
                <button type="submit" class="chat-form__btn" aria-label="Kirim">
                    <span class="material-symbols-outlined">send</span>
                </button>
            </form>
        </div>
    </div>
    <div class="overlay" id="overlay"></div>

    <!-- ================= HERO PROFIL PERUSAHAAN ================= -->
    <main>
        <section class="company-profile-hero">
            <div class="container" style="position: relative; z-index: 2; max-width: 1200px; margin: 0 auto;">
                <nav class="company-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.html">Beranda</a>
                    <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                    <a href="anggota-terdaftar.html">Anggota Terdaftar</a>
                    <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                    <span id="breadcrumb-company-name">Profil Perusahaan</span>
                </nav>

                <div class="company-hero-card">
                    <div class="company-logo-box">
                        <img id="company-logo-img" src="assets/logo-inkindo.webp" alt="Logo Perusahaan">
                    </div>
                    <div>
                        <div class="company-verified-pill">
                            <span class="material-symbols-outlined" style="font-size: 16px;">verified</span>
                            Anggota Aktif DPP INKINDO DKI Jakarta
                        </div>
                        <h1 class="company-title" id="company-name">Memuat Profil Perusahaan...</h1>
                        <div class="company-meta-row" id="company-meta-chips">
                            <span class="company-meta-chip" id="chip-kualifikasi">Kualifikasi: -</span>
                            <span class="company-meta-chip" id="chip-sbu">SBU: -</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= BODY PROFIL & PENGALAMAN PERUSAHAAN ================= -->
        <section class="company-body-section" id="company-active-body">
            <div class="container" style="max-width: 1200px; margin: 0 auto;">
                <div class="company-info-grid">
                    <!-- Kiri: Tentang Perusahaan -->
                    <div class="company-panel-card">
                        <h2 class="company-panel-title company-panel-title--with-action">
                            <span class="company-panel-title__left">
                                <span class="material-symbols-outlined" style="color: #0B62A2; font-size: 26px;">domain</span>
                                Tentang Perusahaan
                            </span>
                            <button type="button" class="btn-detail-anggota-sm" onclick="openDetailKeanggotaanModal()">
                                <span class="material-symbols-outlined" style="font-size: 16px;">badge</span>
                                Detail No. Anggota &amp; SBU
                            </button>
                        </h2>
                        <p class="company-description-text" id="company-description-text">Memuat informasi perusahaan...</p>
                    </div>

                    <!-- Kanan: Informasi & Kontak Perusahaan -->
                    <div class="company-panel-card">
                        <h2 class="company-panel-title">
                            <span class="material-symbols-outlined" style="color: #0B62A2; font-size: 26px;">contact_phone</span>
                            Informasi &amp; Kontak
                        </h2>
                        <ul class="company-contact-list">
                            <li class="company-contact-item">
                                <div class="company-contact-icon">
                                    <span class="material-symbols-outlined">location_on</span>
                                </div>
                                <div>
                                    <span class="company-contact-label">Alamat Kantor</span>
                                    <div class="company-contact-val" id="company-contact-alamat">-</div>
                                </div>
                            </li>
                            <li class="company-contact-item">
                                <div class="company-contact-icon">
                                    <span class="material-symbols-outlined">call</span>
                                </div>
                                <div>
                                    <span class="company-contact-label">Telepon</span>
                                    <div class="company-contact-val" id="company-contact-telepon">-</div>
                                </div>
                            </li>
                            <li class="company-contact-item">
                                <div class="company-contact-icon">
                                    <span class="material-symbols-outlined">mail</span>
                                </div>
                                <div>
                                    <span class="company-contact-label">Email Resmi</span>
                                    <div class="company-contact-val" id="company-contact-email">-</div>
                                </div>
                            </li>
                            <li class="company-contact-item">
                                <div class="company-contact-icon">
                                    <span class="material-symbols-outlined">language</span>
                                </div>
                                <div>
                                    <span class="company-contact-label">Website</span>
                                    <div class="company-contact-val" id="company-contact-website">-</div>
                                </div>
                            </li>
                        </ul>

                        <!-- Kotak PIC Perusahaan: Nama PIC & No WA -->
                        <div class="pic-highlight-box">
                            <div class="pic-highlight-box__head">
                                <span class="material-symbols-outlined" style="font-size: 18px;">support_agent</span>
                                PIC Perusahaan
                            </div>
                            <div class="pic-highlight-grid">
                                <div>
                                    <span class="pic-field-label">Nama PIC</span>
                                    <div class="pic-field-val" id="company-pic-name">-</div>
                                </div>
                                <div>
                                    <span class="pic-field-label">No WA</span>
                                    <div class="pic-field-val" id="company-pic-phone">-</div>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Kontak Kami -->
                        <button type="button" onclick="openKontakCompanyModal()" class="btn-company-contact">
                            <span class="material-symbols-outlined" style="font-size: 20px;">send</span>
                            Kontak Kami
                        </button>

                        <!-- Tombol Lihat Company Profile (PDF) tepat di bawah tombol Kontak Kami (tampil jika diunggah) -->
                        <a id="btn-company-profile-pdf" href="#" target="_blank" rel="noopener noreferrer" class="btn-company-pdf" style="display: none;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">picture_as_pdf</span>
                            Lihat Company Profile (PDF)
                        </a>
                    </div>
                </div>

                <!-- Pengalaman Perusahaan (menggantikan Detail Produk pada Mitra Kerja) -->
                <div>
                    <div class="exp-header">
                        <div>
                            <span style="color: #0B62A2; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1.4px; display: block; margin-bottom: 4px;">
                                Portofolio &amp; Rekam Jejak
                            </span>
                            <h2 style="font-size: clamp(24px, 3vw, 32px); font-weight: 800; color: #0f172a; margin: 0;">
                                Pengalaman Perusahaan
                            </h2>
                        </div>
                        <span id="exp-count-badge" style="background: #eff6ff; color: #0B62A2; border: 1px solid #bfdbfe; padding: 8px 16px; border-radius: 99px; font-size: 13.5px; font-weight: 700;">
                            0 Pengalaman Terdaftar
                        </span>
                    </div>

                    <div class="exp-carousel-outer">
                        <button type="button" class="exp-carousel-btn exp-carousel-btn--prev" id="exp-prev-btn" onclick="scrollExperienceCarousel(-1)" aria-label="Pengalaman sebelumnya" title="Sebelumnya">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <div class="exp-grid" id="company-exp-grid">
                            <!-- Diisi otomatis via JS -->
                        </div>
                        <button type="button" class="exp-carousel-btn exp-carousel-btn--next" id="exp-next-btn" onclick="scrollExperienceCarousel(1)" aria-label="Pengalaman berikutnya" title="Berikutnya">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                    <div class="exp-carousel-bottom" id="exp-carousel-bottom">
                        <button type="button" class="exp-carousel-btn exp-carousel-btn--mobile" id="exp-prev-btn-mob" onclick="scrollExperienceCarousel(-1)" aria-label="Pengalaman sebelumnya">
                            <span class="material-symbols-outlined" style="font-size: 20px;">chevron_left</span>
                        </button>
                        <div class="exp-carousel-dots" id="exp-carousel-dots"></div>
                        <button type="button" class="exp-carousel-btn exp-carousel-btn--mobile" id="exp-next-btn-mob" onclick="scrollExperienceCarousel(1)" aria-label="Pengalaman berikutnya">
                            <span class="material-symbols-outlined" style="font-size: 20px;">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Not Found State -->
        <section class="company-body-section" id="company-notfound-body" style="display: none;">
            <div class="container" style="max-width: 680px; margin: 0 auto; text-align: center;">
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 48px 32px;">
                    <span class="material-symbols-outlined" style="font-size: 56px; color: #94a3b8;">business_center</span>
                    <h2 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 12px 0;">Profil Perusahaan Tidak Ditemukan</h2>
                    <p style="color: #64748b; margin-bottom: 24px;">Data perusahaan yang Anda cari tidak tersedia atau telah dihapus.</p>
                    <a href="anggota-terdaftar.html" style="display: inline-flex; align-items: center; gap: 8px; background: #0B62A2; color: #ffffff; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 700;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
                        Kembali ke Anggota Terdaftar
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= MODAL DETAIL NO. ANGGOTA & SBU ================= -->
    <div class="daftar-mitra-modal-overlay" id="detail-keanggotaan-modal" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="daftar-mitra-modal-card" style="max-width: 680px;">
            <div class="daftar-mitra-modal-header">
                <div class="daftar-mitra-header-left">
                    <div class="daftar-mitra-header-icon" style="background: rgba(11, 98, 162, 0.1); color: #0B62A2;">
                        <span class="material-symbols-outlined">badge</span>
                    </div>
                    <div>
                        <h3 class="daftar-mitra-modal-title">Detail Keanggotaan &amp; SBU</h3>
                        <p class="daftar-mitra-modal-subtitle" id="kta-modal-company-name">-</p>
                    </div>
                </div>
                <button type="button" class="daftar-mitra-modal-close" onclick="closeDetailKeanggotaanModal()" aria-label="Tutup modal">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="daftar-mitra-modal-body" style="max-height: 70vh; overflow-y: auto;">
                <table class="kta-detail-table" style="margin-bottom: 20px;">
                    <tbody>
                        <tr><td>No. Anggota (NPA)</td><td id="kta-npa">-</td></tr>
                        <tr><td>Status Keanggotaan</td><td id="kta-status">-</td></tr>
                        <tr><td>Nama PJBU</td><td id="kta-pjbu">-</td></tr>
                        <tr><td>Kualifikasi</td><td id="kta-kualifikasi">-</td></tr>
                        <tr><td>Klasifikasi SBU</td><td id="kta-sbu-cat">-</td></tr>
                        <tr><td>Wilayah</td><td id="kta-wilayah">-</td></tr>
                        <tr><td>Alamat Domisili</td><td id="kta-alamat-dom">-</td></tr>
                        <tr><td>Alamat Surat</td><td id="kta-alamat-surat">-</td></tr>
                        <tr><td>No. Fax</td><td id="kta-fax">-</td></tr>
                    </tbody>
                </table>

                <h4 style="font-size: 14.5px; font-weight: 800; color: #0B62A2; margin: 0 0 10px;">
                    Daftar Sertifikat Badan Usaha (SBU)
                </h4>
                <div id="kta-sbu-list" style="display: flex; flex-direction: column; gap: 8px;"></div>
            </div>
            <div class="daftar-mitra-modal-footer">
                <button type="button" class="btn-mitra-cancel" onclick="closeDetailKeanggotaanModal()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL KONTAK KAMI (PERUSAHAAN ANGGOTA) ================= -->
    <div class="daftar-mitra-modal-overlay" id="kontak-company-modal" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="daftar-mitra-modal-card" style="max-width: 580px;">
            <div class="daftar-mitra-modal-header">
                <div class="daftar-mitra-header-left">
                    <div class="daftar-mitra-header-icon" style="background: rgba(11, 98, 162, 0.1); color: #0B62A2;">
                        <span class="material-symbols-outlined">mail</span>
                    </div>
                    <div>
                        <h3 class="daftar-mitra-modal-title">Kontak Kami</h3>
                        <p class="daftar-mitra-modal-subtitle" id="kontak-company-subtitle">Kirim pesan langsung kepada perusahaan</p>
                    </div>
                </div>
                <button type="button" class="daftar-mitra-modal-close" onclick="closeKontakCompanyModal()" aria-label="Tutup modal">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="form-kontak-company" onsubmit="handleKontakCompanySubmit(event)">
                <div class="daftar-mitra-modal-body" id="kontak-company-form-body">
                    <div class="mitra-form-group">
                        <label class="mitra-form-label" for="kc-nama-perusahaan">Nama Perusahaan / Instansi <span class="req">*</span></label>
                        <div class="mitra-input-wrapper">
                            <span class="material-symbols-outlined mitra-input-icon">apartment</span>
                            <input type="text" id="kc-nama-perusahaan" class="mitra-form-input" placeholder="Nama perusahaan atau instansi Anda" required>
                        </div>
                    </div>

                    <div class="mitra-form-row">
                        <div class="mitra-form-group">
                            <label class="mitra-form-label" for="kc-email-perusahaan">Email <span class="req">*</span></label>
                            <div class="mitra-input-wrapper">
                                <span class="material-symbols-outlined mitra-input-icon">mail</span>
                                <input type="email" id="kc-email-perusahaan" class="mitra-form-input" placeholder="email@perusahaan.co.id" required>
                            </div>
                        </div>
                        <div class="mitra-form-group">
                            <label class="mitra-form-label" for="kc-no-telepon">No. Telepon / HP <span class="req">*</span></label>
                            <div class="mitra-input-wrapper">
                                <span class="material-symbols-outlined mitra-input-icon">call</span>
                                <input type="tel" id="kc-no-telepon" class="mitra-form-input" placeholder="(021) ... / 0812..." required>
                            </div>
                        </div>
                    </div>

                    <div class="mitra-form-group">
                        <label class="mitra-form-label" for="kc-nama-pic">Nama PIC / Pengirim <span class="req">*</span></label>
                        <div class="mitra-input-wrapper">
                            <span class="material-symbols-outlined mitra-input-icon">person</span>
                            <input type="text" id="kc-nama-pic" class="mitra-form-input" placeholder="Nama lengkap Anda" required>
                        </div>
                    </div>

                    <div class="mitra-form-group">
                        <label class="mitra-form-label" for="kc-pesan">Pesan <span class="req">*</span></label>
                        <div class="mitra-input-wrapper mitra-input-wrapper--textarea">
                            <span class="material-symbols-outlined mitra-input-icon">edit_note</span>
                            <textarea id="kc-pesan" class="mitra-form-textarea" rows="4" placeholder="Tuliskan kebutuhan proyek, permintaan kerjasama, atau pertanyaan Anda..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="daftar-mitra-modal-footer" id="kontak-company-footer">
                    <button type="button" class="btn-mitra-cancel" onclick="closeKontakCompanyModal()">Batal</button>
                    <button type="submit" class="btn-mitra-submit" id="btn-submit-kontak-company">Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL DETAIL PENGALAMAN PROYEK ================= -->
    <div class="daftar-mitra-modal-overlay" id="experience-detail-modal" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="daftar-mitra-modal-card" style="max-width: 760px;">
            <div class="daftar-mitra-modal-header">
                <div class="daftar-mitra-header-left">
                    <div class="daftar-mitra-header-icon" style="background: rgba(11, 98, 162, 0.1); color: #0B62A2;">
                        <span class="material-symbols-outlined">work_history</span>
                    </div>
                    <div>
                        <h3 class="daftar-mitra-modal-title" id="exp-modal-title">Detail Pengalaman Proyek</h3>
                        <p class="daftar-mitra-modal-subtitle" id="exp-modal-subtitle">-</p>
                    </div>
                </div>
                <button type="button" class="daftar-mitra-modal-close" onclick="closeExperienceDetailModal()" aria-label="Tutup modal">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="daftar-mitra-modal-body" style="max-height: 74vh; overflow-y: auto;">
                <div class="exp-modal-image-wrap" id="exp-modal-image-wrap" style="display: none;">
                    <img id="exp-modal-image" src="" alt="Gambar Pengalaman Proyek">
                </div>

                <div class="exp-modal-meta-grid">
                    <div class="exp-modal-meta-box">
                        <span class="exp-modal-meta-label">Pemberi Tugas / Klien</span>
                        <div class="exp-modal-meta-val" id="exp-modal-client">-</div>
                    </div>
                    <div class="exp-modal-meta-box">
                        <span class="exp-modal-meta-label">Lokasi Pekerjaan</span>
                        <div class="exp-modal-meta-val" id="exp-modal-location">-</div>
                    </div>
                    <div class="exp-modal-meta-box">
                        <span class="exp-modal-meta-label">Nilai Proyek</span>
                        <div class="exp-modal-meta-val" id="exp-modal-value">-</div>
                    </div>
                    <div class="exp-modal-meta-box">
                        <span class="exp-modal-meta-label">Periode Pelaksanaan</span>
                        <div class="exp-modal-meta-val" id="exp-modal-duration">-</div>
                    </div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 18px;">
                    <span class="exp-modal-meta-label" style="margin-bottom: 8px;">Uraian / Keterangan Pekerjaan</span>
                    <div id="exp-modal-description" style="font-size: 14px; line-height: 1.75; color: #334155; white-space: pre-line; word-break: break-word;">-</div>
                </div>
            </div>
            <div class="daftar-mitra-modal-footer">
                <button type="button" class="btn-mitra-cancel" onclick="closeExperienceDetailModal()">Tutup</button>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="js/script.js?v=cerah19" defer></script>
    <script>
        (function () {
            let currentSlug = '';
            let currentCompany = null;

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function resolveSlug() {
                const pathMatch = window.location.pathname.match(/\/perusahaan\/([^\/?#]+)/i);
                if (pathMatch && pathMatch[1]) {
                    return decodeURIComponent(pathMatch[1]);
                }
                const params = new URLSearchParams(window.location.search);
                return params.get('slug') || params.get('id') || '';
            }

            window.openDetailKeanggotaanModal = function () {
                const m = document.getElementById('detail-keanggotaan-modal');
                if (m) {
                    m.classList.add('is-active');
                    m.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
            };

            window.closeDetailKeanggotaanModal = function () {
                const m = document.getElementById('detail-keanggotaan-modal');
                if (m) {
                    m.classList.remove('is-active');
                    m.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }
            };

            window.openKontakCompanyModal = function () {
                const m = document.getElementById('kontak-company-modal');
                if (m) {
                    m.classList.add('is-active');
                    m.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
            };

            window.closeKontakCompanyModal = function () {
                const m = document.getElementById('kontak-company-modal');
                if (m) {
                    m.classList.remove('is-active');
                    m.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }
            };

            window.openExperienceDetailModal = function (index) {
                const exps = (currentCompany && Array.isArray(currentCompany.experiences)) ? currentCompany.experiences : [];
                const exp = exps[index];
                if (!exp) return;

                document.getElementById('exp-modal-title').textContent = exp.nama_pekerjaan || 'Detail Pengalaman Proyek';
                document.getElementById('exp-modal-subtitle').textContent = currentCompany.name || '';
                document.getElementById('exp-modal-client').textContent = (exp.pemberi_tugas && exp.pemberi_tugas !== '') ? exp.pemberi_tugas : '-';
                document.getElementById('exp-modal-location').textContent = (exp.lokasi && exp.lokasi !== '') ? exp.lokasi : '-';
                document.getElementById('exp-modal-value').textContent = (exp.nilai_proyek && exp.nilai_proyek !== '') ? exp.nilai_proyek : '-';
                const periodeText = (exp.lama_proyek && exp.lama_proyek !== '-')
                    ? exp.lama_proyek
                    : (exp.tahun_proyek || '-');
                document.getElementById('exp-modal-duration').textContent = periodeText;
                document.getElementById('exp-modal-description').textContent = (exp.deskripsi && exp.deskripsi.trim() !== '')
                    ? exp.deskripsi
                    : 'Tidak ada uraian tambahan yang dicantumkan.';

                const imgWrap = document.getElementById('exp-modal-image-wrap');
                const imgEl = document.getElementById('exp-modal-image');
                if (exp.gambar) {
                    imgEl.src = '/' + String(exp.gambar).replace(/^\/+/, '');
                    imgEl.alt = exp.nama_pekerjaan || 'Gambar Proyek';
                    imgWrap.style.display = 'block';
                } else {
                    imgEl.src = '';
                    imgWrap.style.display = 'none';
                }

                const m = document.getElementById('experience-detail-modal');
                if (m) {
                    m.classList.add('is-active');
                    m.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
            };

            window.closeExperienceDetailModal = function () {
                const m = document.getElementById('experience-detail-modal');
                if (m) {
                    m.classList.remove('is-active');
                    m.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }
            };

            ['detail-keanggotaan-modal', 'kontak-company-modal', 'experience-detail-modal'].forEach((id) => {
                const modalEl = document.getElementById(id);
                if (modalEl) {
                    modalEl.addEventListener('click', (e) => {
                        if (e.target === modalEl) {
                            if (id === 'detail-keanggotaan-modal') closeDetailKeanggotaanModal();
                            else if (id === 'kontak-company-modal') closeKontakCompanyModal();
                            else closeExperienceDetailModal();
                        }
                    });
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeDetailKeanggotaanModal();
                    closeKontakCompanyModal();
                    closeExperienceDetailModal();
                }
            });

            window.handleKontakCompanySubmit = async function (e) {
                e.preventDefault();
                if (!currentSlug) return;
                const btn = document.getElementById('btn-submit-kontak-company');
                const origText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Mengirim...';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch('/api/perusahaan/' + encodeURIComponent(currentSlug) + '/messages', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            nama_perusahaan: document.getElementById('kc-nama-perusahaan').value.trim(),
                            email_perusahaan: document.getElementById('kc-email-perusahaan').value.trim(),
                            no_telepon: document.getElementById('kc-no-telepon').value.trim(),
                            nama_pic: document.getElementById('kc-nama-pic').value.trim(),
                            pesan: document.getElementById('kc-pesan').value.trim()
                        })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.message || 'Gagal mengirim pesan. Pastikan semua kolom terisi benar.');
                    } else {
                        alert(data.message || 'Pesan berhasil dikirim!');
                        document.getElementById('form-kontak-company').reset();
                        closeKontakCompanyModal();
                    }
                } catch (err) {
                    alert('Terjadi kesalahan jaringan saat mengirim pesan.');
                } finally {
                    btn.disabled = false;
                    btn.textContent = origText;
                }
            };

            async function loadCompanyProfile() {
                currentSlug = resolveSlug();
                if (!currentSlug) {
                    document.getElementById('company-active-body').style.display = 'none';
                    document.getElementById('company-notfound-body').style.display = 'block';
                    return;
                }

                try {
                    const res = await fetch('/api/perusahaan/' + encodeURIComponent(currentSlug), {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) {
                        document.getElementById('company-active-body').style.display = 'none';
                        document.getElementById('company-notfound-body').style.display = 'block';
                        return;
                    }
                    const payload = await res.json();
                    const c = payload.company;
                    currentCompany = c;

                    document.title = c.name + ' – DPP INKINDO DKI Jakarta';
                    document.getElementById('breadcrumb-company-name').textContent = c.name;
                    document.getElementById('company-name').textContent = c.name;
                    document.getElementById('chip-kualifikasi').textContent = 'Kualifikasi: ' + (c.kualifikasi || '-');
                    document.getElementById('chip-sbu').textContent = 'SBU: ' + (c.sbu || '-');

                    if (c.logo) {
                        document.getElementById('company-logo-img').src = c.logo;
                    }

                    document.getElementById('company-description-text').textContent = c.deskripsi
                        ? c.deskripsi
                        : (c.name + ' merupakan badan usaha jasa konsultansi anggota aktif DPP INKINDO DKI Jakarta dengan kualifikasi ' + (c.kualifikasi || '-') + '.');

                    // Kontak
                    document.getElementById('company-contact-alamat').textContent = c.alamat_domisili || '-';
                    document.getElementById('company-contact-telepon').textContent = c.telepon || '-';
                    const emailEl = document.getElementById('company-contact-email');
                    if (c.email && c.email !== '-') {
                        emailEl.innerHTML = `<a href="mailto:${escapeHtml(c.email)}" style="color:#0B62A2; text-decoration:none;">${escapeHtml(c.email)}</a>`;
                    } else {
                        emailEl.textContent = '-';
                    }
                    const webEl = document.getElementById('company-contact-website');
                    if (c.website && c.website !== '-') {
                        const url = /^https?:\/\//i.test(c.website) ? c.website : ('https://' + c.website);
                        webEl.innerHTML = `<a href="${escapeHtml(url)}" target="_blank" rel="noopener noreferrer" style="color:#0B62A2; text-decoration:none;">${escapeHtml(c.website)}</a>`;
                    } else {
                        webEl.textContent = '-';
                    }

                    // Kotak PIC
                    document.getElementById('company-pic-name').textContent = c.nama_pic || c.nama_pjbu || '-';
                    document.getElementById('company-pic-phone').textContent = c.no_pic || c.telepon || '-';

                    // Tombol Company Profile PDF (di bawah Kontak Kami, sembunyikan jika belum ada PDF)
                    const pdfBtn = document.getElementById('btn-company-profile-pdf');
                    if (c.company_profile_pdf) {
                        pdfBtn.href = '/' + c.company_profile_pdf.replace(/^\/+/, '');
                        pdfBtn.style.display = 'inline-flex';
                    } else {
                        pdfBtn.href = '#';
                        pdfBtn.style.display = 'none';
                    }

                    document.getElementById('kontak-company-subtitle').textContent = 'Kirim pesan langsung kepada ' + c.name;

                    // SBU Summary & Modal Detail Keanggotaan
                    document.getElementById('kta-modal-company-name').textContent = c.name;
                    document.getElementById('kta-npa').textContent = c.npa || '-';
                    document.getElementById('kta-status').textContent = c.status || 'Penuh';
                    document.getElementById('kta-pjbu').textContent = c.nama_pjbu || '-';
                    document.getElementById('kta-kualifikasi').textContent = c.kualifikasi || '-';
                    document.getElementById('kta-sbu-cat').textContent = c.sbu || '-';
                    document.getElementById('kta-wilayah').textContent = c.wilayah || '-';
                    document.getElementById('kta-alamat-dom').textContent = c.alamat_domisili || '-';
                    document.getElementById('kta-alamat-surat').textContent = c.alamat_surat || '-';
                    document.getElementById('kta-fax').textContent = c.fax || '-';

                    const sbuItems = Array.isArray(c.sbuItems) ? c.sbuItems : [];
                    const ktaSbuList = document.getElementById('kta-sbu-list');
                    if (sbuItems.length === 0) {
                        ktaSbuList.innerHTML = '<div style="color:#64748b; font-size:13.5px;">Belum ada data SBU.</div>';
                    } else {
                        const jkList = sbuItems.filter(s => s.jenis !== 'Jasa Non Konstruksi');
                        const njkList = sbuItems.filter(s => s.jenis === 'Jasa Non Konstruksi');
                        const renderGroup = (title, color, list) => {
                            if (list.length === 0) return '';
                            return `
                                <div style="margin-bottom: 12px;">
                                    <div style="font-size: 12.5px; font-weight: 800; color: ${color}; text-transform: uppercase; letter-spacing: 0.4px; margin: 4px 0 8px;">${escapeHtml(title)}</div>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        ${list.map(s => `
                                            <div style="border:1px solid #e2e8f0; border-radius:10px; padding:10px 14px; background:#f8fafc;">
                                                <strong style="display:block; color:#0f172a; font-size:13.5px; line-height:1.45;">${escapeHtml(s.code)}</strong>
                                                <div style="font-size:12px; color:#64748b; margin-top:4px;">Kualifikasi: ${escapeHtml(s.kelas)} &bull; Berlaku s/d: ${escapeHtml(s.masaBerlaku)}</div>
                                            </div>
                                        `).join('')}
                                    </div>
                                </div>
                            `;
                        };
                        ktaSbuList.innerHTML = renderGroup('Jasa Konstruksi', '#0B62A2', jkList)
                            + renderGroup('Jasa Non Konstruksi', '#15803d', njkList);
                    }

                    // Pengalaman Perusahaan
                    const exps = Array.isArray(c.experiences) ? c.experiences : [];
                    document.getElementById('exp-count-badge').textContent = exps.length + ' Pengalaman Terdaftar';
                    const expGrid = document.getElementById('company-exp-grid');
                    const expPrevBtn = document.getElementById('exp-prev-btn');
                    const expNextBtn = document.getElementById('exp-next-btn');
                    const expPrevMob = document.getElementById('exp-prev-btn-mob');
                    const expNextMob = document.getElementById('exp-next-btn-mob');
                    const expBottom = document.getElementById('exp-carousel-bottom');
                    const expDots = document.getElementById('exp-carousel-dots');
                    const isCarousel = exps.length > 2;
                    expGrid.classList.toggle('is-carousel', isCarousel);
                    if (expPrevBtn) expPrevBtn.style.display = isCarousel ? 'inline-flex' : 'none';
                    if (expNextBtn) expNextBtn.style.display = isCarousel ? 'inline-flex' : 'none';

                    if (exps.length === 0) {
                        if (expBottom) expBottom.style.display = 'none';
                        expGrid.innerHTML = `
                            <div style="grid-column: 1 / -1; background:#ffffff; border:1px dashed #cbd5e1; border-radius:16px; padding:40px 24px; text-align:center; color:#64748b;">
                                <span class="material-symbols-outlined" style="font-size:40px; color:#94a3b8; display:block; margin-bottom:8px;">work_history</span>
                                Belum ada data pengalaman perusahaan yang ditambahkan.
                            </div>
                        `;
                    } else {
                        expGrid.innerHTML = exps.map((exp, idx) => `
                            <div class="exp-card" role="button" tabindex="0" onclick="openExperienceDetailModal(${idx})" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openExperienceDetailModal(${idx});}">
                                ${exp.gambar ? `
                                    <div class="exp-card__thumb">
                                        <img src="/${escapeHtml(String(exp.gambar).replace(/^\/+/, ''))}" alt="${escapeHtml(exp.nama_pekerjaan)}" loading="lazy">
                                    </div>
                                ` : `
                                    <div class="exp-card__thumb exp-card__thumb--placeholder">
                                        <div class="exp-card__thumb-icon">
                                            <span class="material-symbols-outlined" style="font-size: 28px;">work_history</span>
                                        </div>
                                        <span style="font-size: 12px; font-weight: 600; color: #64748b;">Portofolio Proyek</span>
                                    </div>
                                `}
                                <div class="exp-card__body">
                                    <div class="exp-card__top">
                                        <h3 class="exp-card__title">${escapeHtml(exp.nama_pekerjaan)}</h3>
                                        <span class="exp-card__year">${escapeHtml(exp.tahun_proyek || '-')}</span>
                                    </div>
                                    ${exp.deskripsi ? `<p class="exp-card__desc-preview">${escapeHtml(exp.deskripsi)}</p>` : ''}
                                    <div class="exp-card__meta">
                                        ${exp.pemberi_tugas && exp.pemberi_tugas !== '-' ? `<div class="exp-card__meta-row"><span class="material-symbols-outlined">account_balance</span><span>Pemberi Tugas: <strong>${escapeHtml(exp.pemberi_tugas)}</strong></span></div>` : ''}
                                        ${exp.lokasi && exp.lokasi !== '-' ? `<div class="exp-card__meta-row"><span class="material-symbols-outlined">location_on</span><span>Lokasi: ${escapeHtml(exp.lokasi)}</span></div>` : ''}
                                        ${exp.nilai_proyek && exp.nilai_proyek !== '-' ? `<div class="exp-card__meta-row"><span class="material-symbols-outlined">payments</span><span>Nilai Proyek: <strong>${escapeHtml(exp.nilai_proyek)}</strong></span></div>` : ''}
                                        ${exp.lama_proyek && exp.lama_proyek !== '-' ? `<div class="exp-card__meta-row"><span class="material-symbols-outlined">date_range</span><span>Periode: ${escapeHtml(exp.lama_proyek)}</span></div>` : ''}
                                    </div>
                                    <div class="exp-card__footer">
                                        <span>Klik untuk lihat detail</span>
                                        <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                                    </div>
                                </div>
                            </div>
                        `).join('');

                        if (isCarousel) {
                            initExperienceCarousel(exps.length);
                        } else if (expBottom) {
                            expBottom.style.display = 'none';
                        }
                    }
                } catch (err) {
                    console.error('Gagal memuat profil perusahaan:', err);
                }
            }

            function initExperienceCarousel(totalItems) {
                const track = document.getElementById('company-exp-grid');
                const prevBtn = document.getElementById('exp-prev-btn');
                const nextBtn = document.getElementById('exp-next-btn');
                const prevMob = document.getElementById('exp-prev-btn-mob');
                const nextMob = document.getElementById('exp-next-btn-mob');
                const bottomWrap = document.getElementById('exp-carousel-bottom');
                const dotsWrap = document.getElementById('exp-carousel-dots');
                if (!track) return;

                if (bottomWrap) {
                    bottomWrap.style.display = 'flex';
                }

                if (dotsWrap) {
                    dotsWrap.innerHTML = Array.from({ length: totalItems }, (_, i) =>
                        `<button type="button" class="exp-carousel-dot ${i === 0 ? 'is-active' : ''}" data-idx="${i}" aria-label="Geser ke pengalaman ${i + 1}"></button>`
                    ).join('');
                    dotsWrap.querySelectorAll('.exp-carousel-dot').forEach(dot => {
                        dot.addEventListener('click', () => {
                            const idx = Number(dot.getAttribute('data-idx') || 0);
                            const cards = track.querySelectorAll('.exp-card');
                            if (cards[idx]) {
                                track.scrollTo({ left: cards[idx].offsetLeft - track.offsetLeft, behavior: 'smooth' });
                            }
                        });
                    });
                }

                const syncCarouselState = () => {
                    const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
                    const atStart = track.scrollLeft <= 4;
                    const atEnd = track.scrollLeft >= maxScroll - 4;
                    if (prevBtn) prevBtn.disabled = atStart;
                    if (nextBtn) nextBtn.disabled = atEnd;
                    if (prevMob) prevMob.disabled = atStart;
                    if (nextMob) nextMob.disabled = atEnd;

                    if (dotsWrap) {
                        const firstCard = track.querySelector('.exp-card');
                        const gapPx = window.innerWidth <= 768 ? 14 : 20;
                        const step = firstCard ? (firstCard.offsetWidth + gapPx) : 360;
                        const activeIdx = Math.min(totalItems - 1, Math.max(0, Math.round(track.scrollLeft / step)));
                        dotsWrap.querySelectorAll('.exp-carousel-dot').forEach((d, i) => {
                            d.classList.toggle('is-active', i === activeIdx);
                        });
                    }
                };

                track.addEventListener('scroll', syncCarouselState, { passive: true });
                window.addEventListener('resize', syncCarouselState);
                syncCarouselState();
            }

            window.scrollExperienceCarousel = function (dir) {
                const track = document.getElementById('company-exp-grid');
                if (!track) return;
                const firstCard = track.querySelector('.exp-card');
                const gapPx = window.innerWidth <= 768 ? 14 : 20;
                const step = firstCard ? (firstCard.offsetWidth + gapPx) : 360;
                track.scrollBy({ left: dir * step, behavior: 'smooth' });
            };

            document.addEventListener('DOMContentLoaded', loadCompanyProfile);
        })();
    </script>
</body>

</html>
