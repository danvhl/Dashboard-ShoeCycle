<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PembelianDetailController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('home');
})->name('dashboard');


Route::group(['middleware'=> 'auth'],function(){
    Route::get('/kategori/data', [KategoriController::class,'data'])->name('kategori.data');
    Route::resource('/kategori', KategoriController::class);

    // Route produk dihapus

    // CRUD Member
    Route::resource('/member', \App\Http\Controllers\MemberController::class)->except(['show']);

    // Route supplier tetap
    Route::get('/supplier', [\App\Http\Controllers\SupplierController::class, 'index'])->name('supplier.index');

    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/dashboard-settings', function() {
        return view('dashboard-settings');
    })->name('dashboard.settings');

    Route::post('/dashboard-settings', function(\Illuminate\Http\Request $request) {
        session([
            'chart_title' => $request->chart_title,
            'sales_period' => $request->sales_period,
            'goals' => $request->goals,
        ]);
        return redirect()->route('dashboard.settings')->with('success', 'Pengaturan berhasil disimpan!');
    })->name('dashboard.settings.save');

    Route::get('/sales-label-settings', function() {
        return view('sales-label-settings');
    })->name('sales.label.settings');

    Route::resource('/pembelian-detail', PembelianDetailController::class)->except(['show']);
});

Route::get('/bounce-rate', function () {
    return view('bounce-rate');
})->name('bounce-rate');

Route::get('/user-registrations', function () {
    return view('user-registrations');
})->name('user-registrations');

Route::get('/unique-visitors', function () {
    return view('unique-visitors');
})->name('unique-visitors');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
