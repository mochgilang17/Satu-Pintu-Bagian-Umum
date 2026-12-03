<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubcategoryController as AdminSubcategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Portal\AnnouncementController;
use App\Http\Controllers\Portal\CategoryController;
use App\Http\Controllers\Portal\ContentController;
use App\Http\Controllers\Portal\FileController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\SearchController;
use App\Http\Controllers\Portal\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pencarian', [SearchController::class, 'index'])->name('search');
Route::get('/pencarian/saran', [SearchController::class, 'suggest'])->name('search.suggest');
Route::get('/tentang', fn () => view('portal.about'))->name('about');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', fn () => response(
    implode("\n", [
        'User-agent: *',
        'Disallow: /admin',
        'Disallow: /login',
        'Disallow: /logout',
        'Disallow: /pencarian',
        '',
        'Allow: /',
        '',
        'Sitemap: '.route('sitemap'),
        '',
    ]),
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8']
))->name('robots');

Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/kategori/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/konten/{content}', [ContentController::class, 'show'])->name('contents.show');
Route::get('/konten/{content}/berkas', [FileController::class, 'show'])->name('files.show');
Route::get('/konten/{content}/lihat', [FileController::class, 'view'])->name('files.view');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Kategori
        Route::prefix('kategori')->name('categories.')->group(function () {
            Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
            Route::get('/tambah', [AdminCategoryController::class, 'create'])->name('create');
            Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/ubah', [AdminCategoryController::class, 'edit'])->name('edit');
            Route::get('/{category}/subkategori', [AdminCategoryController::class, 'subcategoriesJson'])->name('subcategories');
            Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        });

        // Subkategori
        Route::prefix('subkategori')->name('subcategories.')->group(function () {
            Route::get('/', [AdminSubcategoryController::class, 'index'])->name('index');
            Route::get('/tambah', [AdminSubcategoryController::class, 'create'])->name('create');
            Route::post('/', [AdminSubcategoryController::class, 'store'])->name('store');
            Route::get('/{subcategory}/ubah', [AdminSubcategoryController::class, 'edit'])->name('edit');
            Route::put('/{subcategory}', [AdminSubcategoryController::class, 'update'])->name('update');
            Route::delete('/{subcategory}', [AdminSubcategoryController::class, 'destroy'])->name('destroy');
        });

        // Konten
        Route::prefix('konten')->name('contents.')->group(function () {
            Route::get('/', [AdminContentController::class, 'index'])->name('index');
            Route::get('/tambah', [AdminContentController::class, 'create'])->name('create');
            Route::post('/', [AdminContentController::class, 'store'])->name('store');
            Route::get('/{content}/ubah', [AdminContentController::class, 'edit'])->name('edit');
            Route::put('/{content}', [AdminContentController::class, 'update'])->name('update');
            Route::delete('/{content}', [AdminContentController::class, 'destroy'])->name('destroy');
        });

        // Pengumuman
        Route::prefix('pengumuman')->name('announcements.')->group(function () {
            Route::get('/', [AdminAnnouncementController::class, 'index'])->name('index');
            Route::get('/tambah', [AdminAnnouncementController::class, 'create'])->name('create');
            Route::post('/', [AdminAnnouncementController::class, 'store'])->name('store');
            Route::get('/{announcement}/ubah', [AdminAnnouncementController::class, 'edit'])->name('edit');
            Route::put('/{announcement}', [AdminAnnouncementController::class, 'update'])->name('update');
            Route::delete('/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('destroy');
        });

        // Pengguna
        Route::prefix('pengguna')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/tambah', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/ubah', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

        // Pengaturan
        Route::prefix('pengaturan')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::put('/', [SettingController::class, 'update'])->name('update');
        });

        // Log aktivitas
        Route::get('/log', [ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/log/ekspor', [ActivityLogController::class, 'export'])->name('logs.export');
    });

/*
|--------------------------------------------------------------------------
| Akun (semua pengguna terautentikasi)
|--------------------------------------------------------------------------
| Dipisahkan dari grup admin agar pengguna biasa tetap dapat mengelola
| profil dan kata sandinya sendiri tanpa memicu pengalihan middleware.
*/
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/ringkasan', [ProfileController::class, 'overview'])->name('overview');

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/kata-sandi', [ProfileController::class, 'password'])->name('profile.password');
    });
