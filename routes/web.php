<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\CheckAuthMiddleware;
use App\Http\Middleware\CheckIsAdminRoleMiddleware;

Route::get('/register', [RegisterController::class, 'index'])->name('register.form');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'index'])->name('login');

Route::get('/home', [HomeController::class, 'showHome'])->name('user.home');
// Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard.form');


use App\Http\Controllers\Admin\AuthorController as AdminAuthorController;

Route::get('/admin/author', [AdminAuthorController::class, 'index'])->name('admin.author');
Route::post('/admin/author/store', [AdminAuthorController::class, 'store'])->name('admin.author.store');
Route::patch('/admin/author/update/{author_id}', [AdminAuthorController::class, 'update'])->name('admin.author.update');
Route::delete('/admin/author/delete/{author_id}', [AdminAuthorController::class, 'destroy'])->name('admin.author.delete');

use App\Http\Controllers\Admin\PublisherController as AdminPublisherController;

Route::get('/admin/publisher', [AdminPublisherController::class, 'index'])->name('admin.publisher');
Route::post('/admin/publisher/store', [AdminPublisherController::class, 'store'])->name('admin.publisher.store');
Route::patch('/admin/publisher/update/{publisher_id}', [AdminPublisherController::class, 'update'])->name('admin.publisher.update');
Route::delete('/admin/publisher/delete/{publisher_id}', [AdminPublisherController::class, 'destroy'])->name('admin.publisher.delete');

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

Route::get('/admin/category', [AdminCategoryController::class, 'index'])->name('admin.category');
Route::post('/admin/category/store', [AdminCategoryController::class, 'store'])->name('admin.category.store');
Route::patch('/admin/category/update/{category_id}', [AdminCategoryController::class, 'update'])->name('admin.category.update');
Route::delete('/admin/category/delete/{category_id}', [AdminCategoryController::class, 'destroy'])->name('admin.category.delete');

use App\Http\Controllers\Admin\ShelfController as AdminShelfController;

Route::get('/admin/shelf', [AdminShelfController::class, 'index'])->name('admin.shelf');
Route::post('/admin/shelf/store', [AdminShelfController::class, 'store'])->name('admin.shelf.store');
Route::patch('/admin/shelf/update/{shelf_id}', [AdminShelfController::class, 'update'])->name('admin.shelf.update');
Route::delete('/admin/shelf/delete/{shelf_id}', [AdminShelfController::class, 'destroy'])->name('admin.shelf.delete');

use App\Http\Controllers\Admin\BookController;
Route::resource('/admin/book', BookController::class);

use App\Http\Controllers\UserBorrowingController;


use App\Http\Controllers\BorrowingController;

use App\Http\Controllers\Student\StudentBookController;
// use App\Http\Controllers\BorrowingController;

Route::middleware(CheckAuthMiddleware::class)->group(function () {

     Route::middleware(CheckIsAdminRoleMiddleware::class)->group(function () {


        Route::prefix('/admin')->group(function() {
Route::controller(DashboardController::class)->group
(function () {
Route::get('/', 'showDashboard')->name('admin.dashboard');
});
});

    Route::get('/student/book', [StudentBookController::class, 'index'])->name('books');

    Route::controller(\App\Http\Controllers\Admin\BorrowingController::class)->group(function () {
    Route::get('admin/borrowing', 'index')->name('admin.borrowings.index');
    Route::post('/borrowing/{id}/update', 'update')->name('admin.borrowings.update');
});

    Route::get('/profile/{id}/student', [UserProfileController::class, 'edit'])->name('profile.student');
Route::patch('/profile/{id}/studentupdate', [UserProfileController::class, 'update'])->name('student.profile.update');
Route::patch('/profile/student-profile-image', [UserProfileController::class, 'updateProfileImage'])->name('student.setting.updateProfileImage');


    
});
});




Route::prefix('/auth')->group(function () {
   Route::prefix('/auth')->group(function () {
    // Form register
    Route::prefix('/auth')->group(function () {
    Route::get('/register', [RegisterController::class, 'index'])->name('auth.register');
});
});


    // Login


Route::prefix('/auth')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('auth.login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('auth.loginAction');
});
    // nanti tambahin route POST login di sini
    Route::prefix('/auth')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('auth.login');
    Route::post('/login', [LoginController::class, 'action'])->name('auth.loginAction');
});

});



use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\User\UserController;

Route::middleware('auth')->group(function () {
    // Halaman Settings hanya bisa diakses kalau login
    Route::get('/settings', [UserController::class, 'settings'])->name('user.settings');

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('auth.login');
    })->name('auth.logout');
});



    Route::post('/register', [RegisterController::class, 'action'])->name('auth.registerAction');


use App\Http\Controllers\UserProfileController;
       Route::get('/profile/{id}/student', [UserProfileController::class, 'edit'])->name('profile.student');
Route::patch('/profile/{id}/studentupdate', [UserProfileController::class, 'update'])->name('student.profile.update');
Route::patch('/profile/student-profile-image', [UserProfileController::class, 'updateProfileImage'])->name('student.setting.updateProfileImage');

use App\Http\Controllers\Admin\ProfileController;
       Route::get('admin/profile/{id}/student', [ProfileController::class, 'edit'])->name('profile.admin');
Route::patch('/profile/{id}/studentupdate', [ProfileController::class, 'update'])->name('student.profile.update');
Route::patch('/profile/student-profile-image', [ProfileController::class, 'updateProfileImage'])->name('student.setting.updateProfileImage');



// use App\Http\Controllers\BorrowingController;

    Route::post('/student/book/{book}', [BorrowingController::class, 'borrowBook'])->name('borrow.book');

    Route::middleware(['auth'])->group(function () {
    Route::get('/student/borrowing', [UserBorrowingController::class, 'index'])->name('user.borrowings');
    Route::post('/student/{borrowing}/return', [UserBorrowingController::class, 'markReturned'])->name('user.borrowings.return');
});