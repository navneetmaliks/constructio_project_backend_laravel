<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/authenticate', [App\Http\Controllers\AuthenticationController::class, 'authenticate']);
Route::post('/register', [App\Http\Controllers\AuthenticationController::class, 'register']);

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

//create public route
Route::get('/get-services', [App\Http\Controllers\Front\ServiceController::class, 'index'])->name('front.services');
Route::get('/get-latest-services', [App\Http\Controllers\Front\ServiceController::class, 'latestServices'])->name('front.services.latest');

Route::get('/get-projects', [App\Http\Controllers\Front\ProjectController::class, 'index'])->name('front.projects');
Route::get('/get-latest-projects', [App\Http\Controllers\Front\ProjectController::class, 'getLatestProjects'])->name('front.projects.latest');

Route::get('/get-articles', [App\Http\Controllers\Front\ArticleController::class, 'index'])->name('front.articles');    
Route::get('/latest-articles', [App\Http\Controllers\Front\ArticleController::class, 'latestArticles'])->name('front.articles.latest');

Route::post('/contact-now', [App\Http\Controllers\Front\ContactController::class, 'sendContactForm'])->name('front.contact.send');
//create protected route
Route::group(['middleware' => ['auth:sanctum'],'prefix'=>'admin'], function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/logout', [App\Http\Controllers\AuthenticationController::class, 'logout'])->name('admin.logout');
    Route::get('/services', [App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('admin.services');
    Route::post('/services', [App\Http\Controllers\Admin\ServiceController::class, 'storeService'])->name('admin.services.store');
    Route::get('/services/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'showService'])->name('admin.services.show');
    Route::put('/services/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'updateService'])->name('admin.services.update');
    Route::delete('/services/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'deleteService'])->name('admin.services.delete');

//project routes
    Route::get('/projects', [App\Http\Controllers\Admin\ProjectController::class, 'index'])->name('admin.projects.index');
    Route::post('/projects', [App\Http\Controllers\Admin\ProjectController::class, 'store'])->name('admin.projects.store');
    Route::get('/projects/{id}', [App\Http\Controllers\Admin\ProjectController::class, 'show'])->name('admin.projects.show');
    Route::delete('/projects/{id}', [App\Http\Controllers\Admin\ProjectController::class, 'deleteProject'])->name('admin.projects.delete');
    Route::put('/projects/{id}', [App\Http\Controllers\Admin\ProjectController::class, 'updateProject'])->name('admin.projects.update');
    
    //routes for articles
    Route::get('/articles', [App\Http\Controllers\Admin\ArticalController::class, 'index'])->name('admin.articles.index');
    Route::post('/articles', [App\Http\Controllers\Admin\ArticalController::class, 'store'])->name('admin.articles.store');
    Route::get('/articles/{id}', [App\Http\Controllers\Admin\ArticalController::class, 'show'])->name('admin.articles.show');
    Route::put('/articles/{id}', [App\Http\Controllers\Admin\ArticalController::class, 'update'])->name('admin.articles.update');
    Route::delete('/articles/{id}', [App\Http\Controllers\Admin\ArticalController::class, 'destroy'])->name('admin.articles.destroy');
    
    
    
    
    //temp image upload
    Route::post('/temp-image', [App\Http\Controllers\Admin\TempImageController::class, 'storeImage'])->name('admin.temp-image.store');
});