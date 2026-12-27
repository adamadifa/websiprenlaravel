<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\UnitLandingController;
use App\Http\Controllers\AgtLandingController;
use App\Http\Controllers\AisahChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Subdomain AGT (agt.persis80alamin.com) & Direct Route Access
|--------------------------------------------------------------------------
*/
Route::domain('agt.' . env('APP_DOMAIN', 'localhost'))->group(function () {
    Route::get('/', [AgtLandingController::class, 'index'])->name('agt.root');
    Route::get('/daftar', [AgtLandingController::class, 'register'])->name('agt.register');
    Route::post('/daftar', [AgtLandingController::class, 'storeRegister'])->name('agt.register.store');
    Route::get('/login', [AgtLandingController::class, 'login'])->name('agt.login');
    Route::post('/login', [AgtLandingController::class, 'authLogin'])->name('agt.login.post');
    Route::post('/logout', [AgtLandingController::class, 'logout'])->name('agt.logout');
    Route::get('/pendaftaran/sukses/{nomor}', [AgtLandingController::class, 'successRegistration'])->name('agt.success');
});
Route::get('/agt', [AgtLandingController::class, 'index'])->name('agt.direct');
Route::get('/alamingottalent', [AgtLandingController::class, 'index'])->name('agt.full');
Route::get('/agt/daftar', [AgtLandingController::class, 'register'])->name('agt.register.direct');
Route::post('/agt/daftar', [AgtLandingController::class, 'storeRegister'])->name('agt.register.direct.store');
Route::get('/agt/login', [AgtLandingController::class, 'login'])->name('agt.login.direct');
Route::post('/agt/login', [AgtLandingController::class, 'authLogin'])->name('agt.login.direct.post');
Route::post('/agt/logout', [AgtLandingController::class, 'logout'])->name('agt.logout.direct');
Route::get('/agt/pendaftaran/sukses/{nomor}', [AgtLandingController::class, 'successRegistration'])->name('agt.success.direct');
Route::get('/pendaftaran/sukses/{nomor}', [AgtLandingController::class, 'successRegistration'])->name('agt.success.global');


/*
|--------------------------------------------------------------------------
| Subdomain SPMB (spmb.persis80alamin.com)
|--------------------------------------------------------------------------
*/
Route::domain('spmb.' . env('APP_DOMAIN', 'localhost'))->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('spmb.root');
    Route::get('/login', [LoginController::class, 'index'])->name('spmb.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'index'])->name('spmb.register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('spmb.logout');
});

/*
|--------------------------------------------------------------------------
| Subdomain & Unit Landing Page Routes
|--------------------------------------------------------------------------
*/
// Custom Domain MA (mapersissindangkasih.sch.id & www)
foreach (['mapersissindangkasih.sch.id', 'www.mapersissindangkasih.sch.id'] as $maDomain) {
    Route::domain($maDomain)->group(function () {
        Route::get('/', [UnitLandingController::class, 'ma']);
    });
}

// Support for Subdomains (e.g. tk.domain.com, sdit.domain.com)
Route::domain('{unit_slug}.' . env('APP_DOMAIN', 'localhost'))->group(function () {
    Route::get('/', [UnitLandingController::class, 'show'])->name('unit.subdomain');
});

// Direct Accessible Path Routes for Unit Landing Pages
Route::get('/unit/tk', [UnitLandingController::class, 'tk'])->name('unit.tk');
Route::get('/tk', [UnitLandingController::class, 'tk'])->name('unit.tk.short');
Route::get('/sdit', function () {
    return app(\App\Http\Controllers\UnitLandingController::class)->show(request(), 'sdit');
})->name('unit.sdit.short');
Route::get('/mts', function () {
    return app(\App\Http\Controllers\UnitLandingController::class)->show(request(), 'mts');
})->name('unit.mts.short');
Route::get('/ma', function () {
    return app(\App\Http\Controllers\UnitLandingController::class)->show(request(), 'ma');
})->name('unit.ma.short');
Route::get('/diniyah', function () {
    return app(\App\Http\Controllers\UnitLandingController::class)->show(request(), 'diniyah');
})->name('unit.diniyah.short');
Route::get('/unit/{slug}', [UnitLandingController::class, 'show'])->name('unit.show');

/*
|--------------------------------------------------------------------------
| Main Website (Pesantren Al Amin) Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-pesantren', [HomeController::class, 'about'])->name('about');
Route::get('/spmb', [HomeController::class, 'spmb'])->name('spmb');
Route::get('/gallery-kegiatan', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery-kegiatan/{id}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/guru-tendik', [StaffController::class, 'index'])->name('staff.index');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::redirect('/news', '/berita');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/siportu', [HomeController::class, 'siportu'])->name('siportu');
Route::get('/siportu-app', [HomeController::class, 'siportu'])->name('siportu.app');
Route::redirect('/fintren', '/siportu');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/biodata', [BiodataController::class, 'index'])->name('biodata');
    Route::post('/biodata', [BiodataController::class, 'update']);
    Route::post('/regency/getregencybyprovince', [BiodataController::class, 'getRegency']);
    Route::post('/district/getdistrictbyregency', [BiodataController::class, 'getDistrict']);
    Route::post('/village/getvillagebydistrict', [BiodataController::class, 'getVillage']);
    Route::get('/asalsekolah/{kode_unit}/{kode_asal_sekolah}/getasalsekolahbyunit', [BiodataController::class, 'getAsalsekolah']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/biodata/cetak', [BiodataController::class, 'cetak'])->name('biodata.cetak');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran', [PembayaranController::class, 'store']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/password', [PasswordController::class, 'index'])->name('password');
    Route::put('/password', [PasswordController::class, 'update']);
});

// Route Dynamic XML Sitemap untuk SEO Google
Route::get('/sitemap.xml', function() {
    $posts = \App\Models\Post::latest()->get();
    
    $content = '<?xml version="1.0" encoding="UTF-8"?>' . view('pages.sitemap', compact('posts'))->render();
    
    return response($content)
        ->header('Content-Type', 'text/xml');
});

/*
|--------------------------------------------------------------------------
| Aisah Live Chat (Full-Screen Page & API Proxy)
|--------------------------------------------------------------------------
*/
Route::get('/aisah', [AisahChatController::class, 'page'])->name('aisah.page');
Route::get('/chat', [AisahChatController::class, 'page'])->name('aisah.chat.page');

Route::prefix('aisah')->name('aisah.')->group(function () {
    Route::post('/chat', [AisahChatController::class, 'chat'])->name('chat');
    Route::get('/status', [AisahChatController::class, 'status'])->name('status');
    Route::get('/history', [AisahChatController::class, 'history'])->name('history');
});

