<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website\IndexController;
use App\Http\Controllers\Website\WebsiteCategoryController;
use App\Http\Controllers\Website\WebsitePostController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\CategoryController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


//Website Routes
Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/categories/{category}', [WebsiteCategoryController::class, 'show'])->name('category');
Route::get('/post/{post}', [WebsitePostController::class, 'show'])->name('post');



//Dashboard Routes
Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.', 'middleware' => ['auth', 'checkLogin']], function () {

    Route::get('/', function () {
        return view('dashboard.layouts.layout');
    });

    Route::get(
        '/settings',
        [SettingController::class, 'index']
    )->name('settings');

    Route::post('/settings/update/{setting}', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/users/all', [UserController::class, 'getUserDatatable'])->name('users.all');

    Route::post('/users/delete', [UserController::class, 'delete'])->name('users.delete');

    Route::get('/category/all', [CategoryController::class, 'getCategoryDatatable'])->name('category.all');

    Route::post('/category/delete', [CategoryController::class, 'delete'])->name('category.delete');

    Route::get('/posts/all', [PostController::class, 'getPostsDatatable'])->name('posts.all');

    Route::post('/posts/delete', [PostController::class, 'delete'])->name('posts.delete');

    Route::resources([
        'users' => UserController::class,
        'category' => CategoryController::class,
        'posts' => PostController::class,
    ]);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
