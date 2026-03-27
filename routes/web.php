<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactusController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Frontend Member List
Route::get('/memberss', [MemberController::class, 'member'])->name('members.list');
Route::get('/home', [MemberController::class, 'home'])->name('welcome.home');
Route::get('/package', [MemberController::class, 'package'])->name('package');
Route::get('/Trainers', [MemberController::class, 'trainer'])->name('trainers');
Route::get('/', [MemberController::class, 'membership'])->name('membership');

Route::post('/contactus/store', [ContactusController::class, 'storecontact'])->name('contactus.store');

// PURCHASE MEMBERSHIPS
Route::get('/purchase/{id}/membership', [MemberController::class, 'purchaseMembership'])->name('purchase.membership');

// Route::get('/purchase/{id}/membership', [MemberController::class, 'purchaseMembership'])->name('purchase.membership');


// Frontend Routes
Route::middleware('auth')->group(function () {
    
    // Dashboard (FRONTEND dashboard if needed)
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});






Route::get('/dashboard', function () {
    //  if(Auth::user()->hasRole('user')){
    //      return redirect('/');
    //  }else{
 return view('dashboard');
    //  }
   
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Backend Authenticated User
    // Route::get('/home', [MemberController::class, 'home'])->name('welcome.home');

    // Permission Routes
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::patch('/permissions/{id}/update', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permissions', [PermissionController::class, 'destroy'])->name('permissions.destroy');

    // Roles Routes
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::patch('/roles/{id}/update', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Articles Routes
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles/store', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::patch('/articles/{id}/update', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // Users Routes
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users', [UserController::class, 'destroy'])->name('users.destroy');

    // Members Routes
    Route::get('/members/index', [UserController::class, 'membersIndex'])->name('members.index');
    Route::get('/members/create', [UserController::class, 'membersCreate'])->name('members.create');
    Route::post('/members/store', [UserController::class, 'membersStore'])->name('members.store');
    Route::get('/member/{id}/edit', [UserController::class, 'membersEdit'])->name('members.edit');
    Route::patch('/member/{id}/update', [UserController::class, 'membersUpdate'])->name('members.update');
    Route::delete('/members/destroy', [UserController::class, 'membersDestroy'])->name('members.destroy');

    // Products Routes
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::patch('/products/{id}/update', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/destroy', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::post('/products/{id}/status', [ProductController::class, 'updateStatus'])->name('products.updateStatus');

    // Trainers Routes
    Route::get('/trainers/index', [TrainerController::class, 'index'])->name('trainers.index');
    Route::get('/trainers/create', [TrainerController::class, 'create'])->name('trainers.create');
    Route::post('/trainers/store', [TrainerController::class, 'store'])->name('trainers.store');
    Route::get('/trainers/{id}/edit', [TrainerController::class, 'edit'])->name('trainers.edit');
    Route::patch('/trainers/{id}/update', [TrainerController::class, 'update'])->name('trainers.update');
    Route::delete('/trainers/destroy', [TrainerController::class, 'destroy'])->name('trainers.destroy');

    // Contact-Us Routes
    Route::get('/contactus', [ContactusController::class, 'index'])->name('contact-us.index');
    Route::get('/contact-us/create', [ContactusController::class, 'create'])->name('contact-us.create');
    Route::post('/contact-us/store', [ContactusController::class, 'store'])->name('contact-us.store');
    Route::get('/contact-us/{id}/edit', [ContactusController::class, 'edit'])->name('contact-us.edit');
    Route::patch('/contact-us/{id}/update', [ContactusController::class, 'update'])->name('contact-us.update');
    Route::delete('/contact-us/destroy', [ContactusController::class, 'destroy'])->name('contact-us.destroy');
});

require __DIR__.'/auth.php';
