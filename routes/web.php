<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WebSecServiceController;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (simple for testing)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');
    if (auth()->attempt($credentials)) {
        return redirect()->route('products.index');
    }
    return back()->withErrors(['email' => 'Invalid credentials']);
})->name('login.post');

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'credit' => 1000.00,
    ]);
    auth()->login($user);
    return redirect()->route('products.index');
})->name('register.post');

// Product routes
Route::resource('products', ProductController::class);

// VULNERABLE Search endpoint (Exercise 1)
Route::get('/products-search', [ProductController::class, 'search'])->name('products.search');

// SECURE Search endpoint (for comparison)
Route::get('/products-search-secure', [ProductController::class, 'searchSecure'])->name('products.search.secure');

// DB::unprepared examples (Exercise 1)
Route::get('/unprepared-vulnerable', [ProductController::class, 'unpreparedExample'])->name('unprepared.vulnerable');
Route::get('/unprepared-secure', [ProductController::class, 'unpreparedSecureExample'])->name('unprepared.secure');

// WebSecService collection endpoint (Exercise 2, 3, 4)
Route::get('/collect', [WebSecServiceController::class, 'collect'])->name('websec.collect');
