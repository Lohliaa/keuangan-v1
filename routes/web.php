<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinanceController;
Route::get('/',fn()=>redirect()->route('finance.dashboard'));
Route::prefix('finance')->name('finance.')->controller(FinanceController::class)->group(function(){
 Route::get('/dashboard','dashboard')->name('dashboard');
 Route::get('/anggaran','budgets')->name('budgets'); Route::post('/anggaran','storeBudget')->name('budgets.store');
 Route::get('/rkas','rkas')->name('rkas'); Route::post('/rkas','storeRkas')->name('rkas.store'); Route::post('/rkas/{rkas}/submit','submitRkas')->name('rkas.submit');
 Route::get('/pertanggungjawaban','accountability')->name('accountability'); Route::post('/pertanggungjawaban','storeAccountability')->name('accountability.store');
 Route::get('/pendapatan','income')->name('income'); Route::post('/pendapatan','storeIncome')->name('income.store');
 Route::get('/aset','assets')->name('assets'); Route::get('/laporan','reports')->name('reports');
});
