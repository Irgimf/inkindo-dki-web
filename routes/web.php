<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CmsBeritaController;
use App\Http\Controllers\CmsKetentuanMitraController;
use App\Http\Controllers\CmsLelangController;
use App\Http\Controllers\CmsRegulasiController;
use App\Http\Controllers\CmsTentangController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MitraController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

// Authentication & SSO API endpoints
Route::get('/api/auth/status', [AuthController::class, 'status']);
Route::post('/api/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/api/auth/logout', [AuthController::class, 'logout']);
Route::get('/sso/callback', [AuthController::class, 'ssoCallback']);
Route::get('/sso/switch-to-sim', [AuthController::class, 'switchToSim']);
Route::get('/sso/logout', [AuthController::class, 'ssoLogout']);

// Member CRUD & Company Profile API endpoints
Route::get('/api/members', [MemberController::class, 'index'])->middleware('throttle:60,1');
Route::get('/api/perusahaan/{slug}', [MemberController::class, 'showCompany'])->middleware('throttle:60,1');
Route::post('/api/perusahaan/{slug}/messages', [MemberController::class, 'storeCompanyMessage'])->middleware('throttle:10,1');
Route::post('/api/members', [MemberController::class, 'store'])->middleware('throttle:30,1');
Route::put('/api/members/{id}', [MemberController::class, 'update'])->whereNumber('id')->middleware('throttle:30,1');
Route::delete('/api/members/{id}', [MemberController::class, 'destroy'])->whereNumber('id')->middleware('throttle:30,1');

// Mitra Kerja API endpoints
Route::get('/api/mitra', [MitraController::class, 'index'])->middleware('throttle:60,1');
Route::get('/api/mitra/{slug}', [MitraController::class, 'show'])->middleware('throttle:60,1');
Route::post('/api/mitra/{slug}/messages', [MitraController::class, 'storeMessage'])->middleware('throttle:5,1');

// Klinik Konsultasi API endpoint
Route::post('/api/konsultasi/messages', [KonsultasiController::class, 'storeMessage'])->middleware('throttle:5,1');

// AI Chat Assistant API endpoint
Route::post('/api/chat', [ChatController::class, 'reply'])->middleware('throttle:20,1');

// CMS Berita & Informasi API endpoints
Route::get('/api/cms/berita', [CmsBeritaController::class, 'index'])->middleware('throttle:60,1');
Route::get('/api/cms/berita/{slug}', [CmsBeritaController::class, 'show'])->middleware('throttle:60,1');

// CMS Tentang Kami API endpoint
Route::get('/api/cms/tentang', [CmsTentangController::class, 'index'])->middleware('throttle:60,1');
// CMS Regulasi API endpoint
Route::get('/api/cms/regulasi', [CmsRegulasiController::class, 'index'])->middleware('throttle:60,1');
// CMS Lelang Lainnya API endpoint
Route::get('/api/cms/lelang', [CmsLelangController::class, 'index'])->middleware('throttle:60,1');
// CMS Ketentuan Mitra Kerja API endpoint
Route::get('/api/cms/ketentuan-mitra', [CmsKetentuanMitraController::class, 'index'])->middleware('throttle:60,1');

// Fallback static asset handler (serves from public/ or falls back to sim-inkindo-dki/public)
Route::get('/{folder}/{path}', function (string $folder, string $path) {
    $allowedRoot = realpath(public_path($folder));
    $fullPath = $allowedRoot ? realpath(public_path("{$folder}/{$path}")) : false;

    if (!$fullPath || !$allowedRoot || !str_starts_with($fullPath, $allowedRoot . DIRECTORY_SEPARATOR) || !File::isFile($fullPath)) {
        if (in_array($folder, ['mitra_logos', 'cms_uploads'], true)) {
            $simPublicBase = rtrim((string) env('SIM_PUBLIC_PATH', base_path('../sim-inkindo-dki/public')), '/\\');
            $altRoot = realpath($simPublicBase . DIRECTORY_SEPARATOR . $folder);
            $altFull = $altRoot ? realpath($altRoot . DIRECTORY_SEPARATOR . $path) : false;
            if ($altFull && $altRoot && str_starts_with($altFull, $altRoot . DIRECTORY_SEPARATOR) && File::isFile($altFull)) {
                $fullPath = $altFull;
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimeMap = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'pdf' => 'application/pdf',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
    ];

    $isMediaOrFont = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'ico', 'woff', 'woff2', 'ttf'], true);
    $isStaticAsset = in_array($ext, ['css', 'js'], true);
    $headers = [
        'Cache-Control' => $isMediaOrFont
            ? 'public, max-age=2592000'
            : ($isStaticAsset ? 'public, max-age=604800' : 'no-cache, must-revalidate'),
    ];
    if (isset($mimeMap[$ext])) {
        $headers['Content-Type'] = $mimeMap[$ext];
    }

    return response()->file($fullPath, $headers);
})->where('folder', 'assets|css|js|mitra_logos|cms_uploads')->where('path', '.*');

// Home page
Route::get('/', fn () => view('index'));
Route::get('/index.html', fn () => view('index'));

// Anggota Terdaftar page
Route::get('/anggota-terdaftar', fn () => view('anggota-terdaftar'));
Route::get('/anggota-terdaftar.html', fn () => view('anggota-terdaftar'));

// Halaman Detail Profil Masing-Masing Perusahaan Anggota (contoh: /perusahaan/pt-mega-trustlink)
Route::get('/perusahaan/{slug}', fn () => view('perusahaan-detail'));
Route::get('/perusahaan-detail.html', fn () => view('perusahaan-detail'));

// Halaman Detail Profil Masing-Masing Mitra Kerja (contoh: /mitra-kerja/pt-granitoguna-building-ceramics)
Route::get('/mitra-kerja/{slug}', fn () => view('mitra-detail'));
Route::get('/mitra-detail.html', fn () => view('mitra-detail'));

// Dynamic Tentang Kami page (driven by Admin CMS)
Route::get('/tentang', [CmsTentangController::class, 'page']);
Route::get('/tentang.html', [CmsTentangController::class, 'page']);

// Dynamic Regulasi page (driven by Admin CMS)
Route::get('/regulasi', [CmsRegulasiController::class, 'page']);
Route::get('/regulasi.html', [CmsRegulasiController::class, 'page']);

// Dynamic Lelang Lainnya page (driven by Admin CMS)
Route::get('/lelang-lainnya', [CmsLelangController::class, 'page']);
Route::get('/lelang-lainnya.html', [CmsLelangController::class, 'page']);

// Dynamic Ketentuan Mitra Kerja page (driven by Admin CMS)
Route::get('/ketentuan-mitra-kerja', [CmsKetentuanMitraController::class, 'page']);
Route::get('/ketentuan-mitra-kerja.html', [CmsKetentuanMitraController::class, 'page']);

// Other static pages
$staticPages = [
    'berita',
    'berita-detail',
    'read-magazine',
    'pencarian',
];

foreach ($staticPages as $page) {
    Route::get("/{$page}", fn () => view($page));
    Route::get("/{$page}.html", fn () => view($page));
}