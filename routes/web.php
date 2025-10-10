<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\PageHeaderImageController;
use App\Http\Controllers\Admin\SchoolHistoryController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserArticleController;
use App\Http\Controllers\User\UserGalleryController;
use App\Http\Controllers\User\UserSchoolHistoryController;
use App\Http\Controllers\User\UserTeacherController;
use App\Http\Controllers\User\UserVisionMissionController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('dashboard', DashboardController::class);
    Route::resource('about-us', AboutController::class);
    Route::resource('school-history', SchoolHistoryController::class);
    Route::resource('vision-mission', VisionMissionController::class);
    Route::resource('teacher', TeacherController::class);
    Route::resource('slider', SliderController::class);
    Route::resource('users', UserController::class);
    Route::resource('article', ArticleController::class);
    Route::resource('social-media', SocialMediaController::class);
    Route::resource('gallery', GalleryController::class);
    // Route::resource('page-header-image', PageHeaderImageController::class);
    Route::resource('page-header-image', PageHeaderImageController::class);

    Route::get('/gallery/{id}/image-upload', [GalleryImageController::class, 'index'])->name('gallery-image-upload');
    Route::put('/gallery/{id}/process-image-upload', [GalleryImageController::class, 'store'])->name('gallery-image-upload-process');
    Route::get('/gallery/{id}/delete-gallery-image-upload', [GalleryImageController::class, 'destroy'])->name('gallery-image-delete');

    Route::post('ckeditor/upload', [App\Http\Controllers\CKEditorController::class, 'upload'])->name('ckeditor.upload');
});


// ===================================USER PAGE===================================
Route::get('/', [HomeController::class, 'index'])->name('user-home');
Route::get('/visi-misi', [UserVisionMissionController::class, 'index'])->name('user-visi-misi');
Route::get('/sejarah-sekolah', [UserSchoolHistoryController::class, 'index'])->name('user-school-history');
Route::get('/guru', [UserTeacherController::class, 'index'])->name('user-teacher');
Route::get('/artikel', [UserArticleController::class, 'index'])->name('user-article');
Route::get('/artikel/{slug}', [UserArticleController::class, 'show'])->name('user-article-detail');
Route::get('/gallery', [UserGalleryController::class, 'index'])->name('user-gallery');
Route::get('/gallery/{slug}', [UserGalleryController::class, 'show'])->name('user-gallery-detail');

require __DIR__ . '/auth.php';