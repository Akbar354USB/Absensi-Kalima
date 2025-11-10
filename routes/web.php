<?php

use App\Http\Controllers\ClassController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StudentController;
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
    return view('backend.master');
});

Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa/post', [SiswaController::class, 'store'])->name('siswas.store');
Route::get('/siswa/index', [SiswaController::class, 'index'])->name('siswa.index');

Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
Route::get('/student/download/{id}', [StudentController::class, 'download'])->name('student-download');



// Route::get('/siswa/barcode/{id}/download', [SiswaController::class, 'downloadBarcode'])->name('siswa.downloadBarcode');


    // route jurusan

    Route::get('/major/index', [MajorController::class, 'index'])->name('major-index');
    Route::post('/majors', [MajorController::class, 'store'])->name('major-store');
    Route::delete('/major/delete/{id}', [MajorController::class, 'destroy'])->name('major-delete');

    // route student
    Route::get('/student/index', [StudentController::class, 'index'])->name('student-index');
    Route::post('/student', [StudentController::class, 'store'])->name('student-store');
    Route::delete('/student/delete/{id}', [StudentController::class, 'destroy'])->name('student-delete');

    // route kelas
    Route::get('/class/index', [ClassController::class, 'index'])->name('class-index');
    Route::post('/class', [ClassController::class, 'store'])->name('class-store');
    Route::delete('/class/delete/{id}', [ClassController::class, 'destroy'])->name('class-delete');