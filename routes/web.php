<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentcontroller;

Route::get('/', function () {
    return view('pages.home.home');
});

Route::get('/student', [studentcontroller::class, 'showData'])
    ->name('student.show');


Route::get('/student/save', [studentcontroller::class , 'showData'])->name('student.save');
Route::post('/student/save', [studentcontroller::class , 'saveData'])->name('student.save');


Route::get('/student/{stu_id}/delete', [studentcontroller::class , 'deleteData'])->name('student.delete');
Route::get('/student/{stu_id}/edit', [studentcontroller::class , 'editData'])->name('student.edit');

Route::put('/student/{stu_id}/update', [studentcontroller::class , 'updateData'])->name('student.update');
