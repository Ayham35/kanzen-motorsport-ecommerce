<?php

use App\Livewire\HomePage;
use Illuminate\Support\Facades\Route;
use App\Livewire\ProductsPage;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Auth\ForgotPasswordPage;
use App\Livewire\Auth\ResetPasswordPage;
use App\Livewire\AboutPage;

Route::get('/', HomePage::class)->name('home');

Route::get('/index', function () {
    return view('pages.index');
})->name('index');

Route::get('/performanceproduct', function () {
    return view('pages.performanceproduct');
})->name('performanceproduct');

Route::get('/aeroproduct', function () {
    return view('pages.aeroproduct');
})->name('aeroproduct');

Route::get('/products', ProductsPage::class)->name('products');

Route::get('/about', AboutPage::class)->name('about');


Route::middleware('guest')->group(function () {
    Route::get('/loginpage', LoginPage::class);
    Route::get('/register', RegisterPage::class);    
    Route::get('/forgot', ForgotPasswordPage::class);    
    Route::get('/reset', ResetPasswordPage::class);
});

// Route::middleware('auth')->group(function () {
//      auth()->logout();
//      return redirect('/');
// });
Route::middleware('auth')->group(function () {
    Route::get('/logout', function () {
        auth()->logout();
        return redirect('/');
    })->name('logout');
});



