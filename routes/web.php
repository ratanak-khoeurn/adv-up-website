<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\catController;
use App\Http\Controllers\pageController;
use App\Http\Controllers\userController;
use App\Http\Middleware\checkUser;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });

Route::get('/home', [pageController::class, 'home']);
Route::get('/contact', [pageController::class, 'contact']);
Route::get('/add-user', [userController::class, 'addUserForm']);
Route::post('/list-user', [userController::class, 'listUser']);

Route::get('/about', function () {
    return view('about');
});
Route::get('/course', function () {
    return view('course');
});
// Route::get('/contact', function () {
//     return view('contact');
// });
Route::get('/team', function () {
    return view('team');
});
Route::get('/feature', function () {
    return view('feature');
});
Route::get('/detail', function () {
    return view('detail');
});
Route::get('/testimonial', function () {
    return view('testimonial');
});

// Route::controller(catController::class)->group(function () {
//     Route::get('/categories', 'getCategory');
//     Route::view('/add_category', 'category.add-category');
//     Route::post('/addCategory', 'addCategory')->name('addCat');
//     Route::get('/category/edit/{id}', 'editCategory');
//     Route::post('/category/update/{id}', 'updateCategory');
//     Route::delete('/category/delete/{id}', 'deleteCategory');
// });

// Category route
Route::get('/categories', [catController::class, 'getCategory']);
Route::view('/add_category', 'category.add-category');
Route::post('/addCategory', [catController::class, 'addCategory'])->name('addCat');
Route::get('/category/edit/{id}', [catController::class, 'editCategory']);
Route::post('/category/update/{id}', [catController::class, 'updateCategory']);
Route::delete('/category/delete/{id}', [catController::class, 'deleteCategory']);


// group
// Route::controller(AuthController::class)->group(function () {

//     Route::get('/register',  'showRegister')->name('register');
//     Route::post('/register',  'register')->name('register.post');

//     Route::get('/', 'showLogin')->name('login');
//     Route::post('/', 'login')->name('login.post');
//     Route::get('/dashboard', 'dashboard')->middleware('auth');
//     Route::post('/logout', 'logout')->name('logout');

//     Route::get('/forgot-password', 'showForgotForm')->name('password.request');
//     Route::post('/forgot-password', 'sendResetLink')->name('password.email');
//     Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
//     Route::post('/reset-password', 'resetPassword')->name('password.update');
// });

//register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

//login & logout
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//forget password
Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

//admin


// middleware => use for controll user to can't do anything before login
Route::middleware([checkUser::class])->group(function () {
    Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/user', [userController::class, 'userList'])->name('userList');

});
