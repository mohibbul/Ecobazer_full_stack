<?php

use App\Http\Controllers\Backend\Category\CategoryController;
use App\Http\Controllers\Backend\MyProfile\MyProfileController;
use App\Http\Controllers\Backend\Product\ProductController;
use App\Http\Controllers\Backend\RolePermission\RolePermissionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// BACKEND ROUTES
Route::prefix('dashboard/')->name('dashboard.')->middleware(['auth', 'verified'])->group(function (){

    // my profile routes
    Route::get('my-profile',[MyProfileController::class,'view'])->name('my-profile.view');
    Route::post('my-profile-info',[MyProfileController::class,'profileInfo'])->name('my-profile.info');
    Route::post('my-profile-password',[MyProfileController::class,'profilePassword'])->name('my-profile.password');
    Route::post('my-profile-image',[MyProfileController::class,'profileImage'])->name('my-profile.image');

    });
    // role and permission
Route::prefix('role-permission/')->middleware('can:create')->name('rolePermission.')->group(function (){
    Route::get('create-user',[RolePermissionController::class,'createUser'])->name('create.user');
    Route::post('create-user',[RolePermissionController::class,'storeUser'])->name('store.user');
    Route::get('list-users',[RolePermissionController::class,'listUsers'])->name('list.users');
    Route::get('edit-users/{id}',[RolePermissionController::class,'editUsers'])->name('edit.user');
    Route::get('delete-users/{id}',[RolePermissionController::class,'deleteUsers'])->name('delete.user');
    Route::put('update-users/{id}',[RolePermissionController::class,'updateUsers'])->name('update.user');
    Route::get('create-role',[RolePermissionController::class,'createRole'])->name('create.role');
    Route::post('create-role',[RolePermissionController::class,'storeRole'])->name('store.role');
    Route::get('role-list/{id}',[RolePermissionController::class,'roleList'])->name('role.list');
    Route::post('role-list',[RolePermissionController::class,'roleListStore'])->name('role.list.store');
    Route::get('all-roles',[RolePermissionController::class,'allRoles'])->name('role.all');
    Route::get('all-permissions/{id}',[RolePermissionController::class,'allPermissions'])->name('permission.all');
    Route::post('all-permissions',[RolePermissionController::class,'PermissionStore'])->name('permission.store');

});

    // Category routes
Route::prefix('category/')->name('category.')->group(function (){
    Route::get('/',[CategoryController::class,'index'])->name('index');
    Route::post('/',[CategoryController::class,'categoryStore'])->name('store');
    Route::get('/view',[CategoryController::class,'categoryView'])->name('view');
    Route::get('/edit/{slug}',[CategoryController::class,'categoryEdit'])->name('edit');
    Route::put('/update/{slug}',[CategoryController::class,'categoryUpdate'])->name('update');
});
    // products routes
Route::prefix('product/')->name('product.')->group(function (){
    Route::get('/',[ProductController::class,'index'])->name('index');
    Route::post('/store',[ProductController::class,'productStore'])->name('store');
});
// FRONTEND ROUTES


require __DIR__.'/auth.php';
