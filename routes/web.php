<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Models\Faq;
use App\Models\Work;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PortfolioController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/works', function () {
    return view('works');
})->name('works');
Route::get('/works2', function () {
    return view('works2');
});
Route::get('/works3', function () {
    return view('works3');
});
Route::get('/works4', function () {
    return view('works4');
});

Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/', function () {
    $faqs = Faq::latest()->get();
    return view('welcome', compact('faqs'));
});
Route::get('/', function () {
    $works = Work::where('is_active', true)
        ->latest()
        ->get();
    return view('welcome', compact('works'));
});
Route::get('/', function () {
    return view('welcome', [
        'faqs'  => Faq::latest()->get(),
        'works' => Work::latest()->get(),
    ]);
});
Route::get('/', [HomeController::class, 'index']);
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/portfolio', [PortfolioController::class, 'index']);
    Route::post('/portfolio', [PortfolioController::class, 'store']);
});
Route::get('/works', [HomeController::class, 'works']);
Route::get('/works2', [HomeController::class, 'works2']);
Route::get('/works3', [HomeController::class, 'works3']);
Route::get('/works4', [HomeController::class, 'works4']);
