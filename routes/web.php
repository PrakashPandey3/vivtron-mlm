<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KycController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\BankDetailController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $directReferrals = User::where('sponsor_id', auth()->id())->count();
    $totalTeam = User::whereNotNull('sponsor_id')->count();

    $referrals = User::where('sponsor_id', auth()->id())
                    ->latest()
                    ->get();

    return view('dashboard', compact(
        'directReferrals',
        'referrals',
        'totalTeam'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/kyc', [KycController::class, 'create'])->name('kyc.create');
    Route::post('/kyc', [KycController::class, 'store'])->name('kyc.store');
    Route::get('/bank', [BankDetailController::class, 'create'])->name('bank.create');
Route::post('/bank', [BankDetailController::class, 'store'])->name('bank.store');
Route::get('/income', [IncomeController::class, 'index'])->name('income.index');
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

});

require __DIR__.'/auth.php';

