<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Frontend\GaleriController as FrontendGaleriController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PpdbController as AdminPpdbController;
use App\Http\Controllers\Frontend\ProjectController as FrontendProjectController;
use App\Http\Controllers\Frontend\PpdbController as FrontendPpdbController;
use App\Models\Project;

Route::group(['middleware' => 'auth'], function () {
Route::get('data-siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('data-siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('data-siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('data-siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::patch('data-siswa/{id}/update', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('data-siswa/{id}/delete', [SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::get('data-guru', [GuruController::class, 'index'])->name('guru.index');
Route::get('data-guru/create', [GuruController::class, 'create'])->name('guru.create');
Route::post('data-guru/store', [GuruController::class, 'store'])->name('guru.store');
Route::get('data-guru/{id}/edit', [GuruController::class, 'edit'])->name('guru.edit');
Route::patch('data-guru/{id}/update', [GuruController::class, 'update'])->name('guru.update');
Route::delete('data-guru/{id}/delete', [GuruController::class, 'destroy'])->name('guru.destroy');

Route::get('buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('buku/create', [BukuController::class, 'create'])->name('buku.create');
Route::post('buku/store', [BukuController::class, 'store'])->name('buku.store');
Route::get('buku/{id}/show', [BukuController::class, 'show'])->name('buku.show');
Route::get('buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
Route::patch('buku/{id}/update', [BukuController::class, 'update'])->name('buku.update');
Route::delete('buku/{id}/delete', [BukuController::class, 'destroy'])->name('buku.destroy');

Route::get('berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('berita/create', [BeritaController::class, 'create'])->name('berita.create');
Route::post('berita/store', [BeritaController::class, 'store'])->name('berita.store');
Route::get('berita/{slug}/show', [BeritaController::class, 'show'])->name('berita.show');
Route::get('berita/{slug}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
Route::patch('berita/{slug}/update', [BeritaController::class, 'update'])->name('berita.update');
Route::delete('berita/{slug}/delete', [BeritaController::class, 'destroy'])->name('berita.destroy');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/admin/profile', [App\Http\Controllers\HomeController::class, 'profile'])
    ->middleware('auth')
    ->name('admin.profile');
Route::patch('/admin/profile', [App\Http\Controllers\HomeController::class, 'updateProfile'])
    ->middleware('auth')
    ->name('admin.profile.update');

Route::get('/', [App\Http\Controllers\FrontendController::class, 'index'])->name('index');

// FRONTEND
Route::get('/galeri', [FrontendGaleriController::class, 'index'])
    ->name('frontend.galeri.index');

Route::get('/galeri/{slug}', [FrontendGaleriController::class, 'show'])
    ->name('frontend.galeri.show');

Route::get('/project', [FrontendProjectController::class, 'index'])
    ->name('frontend.project.index');
Route::get('/project/{slug}', [FrontendProjectController::class, 'show'])
    ->name('frontend.project.show');

Route::get('/ppdb', [FrontendPpdbController::class, 'show'])
    ->name('frontend.ppdb.show');

// ADMIN
Route::group(['middleware' => 'auth'], function () {
Route::get('/admin/ppdb', [AdminPpdbController::class, 'index'])
    ->name('admin.ppdb.index');
Route::get('/admin/ppdb/create', [AdminPpdbController::class, 'create'])
    ->name('admin.ppdb.create');
Route::post('/admin/ppdb', [AdminPpdbController::class, 'store'])
    ->name('admin.ppdb.store');
Route::get('/admin/ppdb/{ppdb}/edit', [AdminPpdbController::class, 'edit'])
    ->name('admin.ppdb.edit');
Route::patch('/admin/ppdb/{ppdb}', [AdminPpdbController::class, 'update'])
    ->name('admin.ppdb.update');
Route::delete('/admin/ppdb/{ppdb}', [AdminPpdbController::class, 'destroy'])
    ->name('admin.ppdb.destroy');

Route::get('/admin/galeri', [AdminGaleriController::class, 'index'])
    ->name('admin.galeri.index');
Route::get('/admin/galeri/create', [AdminGaleriController::class, 'create'])
    ->name('admin.galeri.create');
Route::post('/admin/galeri/store', [AdminGaleriController::class, 'store'])
    ->name('admin.galeri.store');
Route::get('/admin/galeri/{galeri}/show', [AdminGaleriController::class, 'show'])
    ->name('admin.galeri.show');
Route::get('/admin/galeri/{galeri}/edit', [AdminGaleriController::class, 'edit'])
    ->name('admin.galeri.edit');
Route::patch('/admin/galeri/{galeri}/update', [AdminGaleriController::class, 'update'])
    ->name('admin.galeri.update');
Route::delete('/admin/galeri/{galeri}/delete', [AdminGaleriController::class, 'destroy'])
    ->name('admin.galeri.destroy');


Route::get('/admin/project', [ProjectController::class, 'index'])
    ->name('admin.project.index');
Route::get('/admin/project/create', [ProjectController::class, 'create'])
    ->name('admin.project.create');
Route::post('/admin/project/store', [ProjectController::class, 'store'])
    ->name('admin.project.store');
Route::get('/admin/project/{project}/show', [ProjectController::class, 'show'])
    ->name('admin.project.show');
Route::get('/admin/project/{project}/edit', [ProjectController::class, 'edit'])
    ->name('admin.project.edit');
Route::patch('/admin/project/{project}/update', [ProjectController::class, 'update'])
    ->name('admin.project.update');
Route::delete('/admin/project/{project}/delete', [ProjectController::class, 'destroy'])
    ->name('admin.project.destroy');
});
