<?php

use Illuminate\Support\Facades\Route;

Route::get('/student/{id}', function (string $id) {
    return view('student', ['id' => $id]);
})->whereNumber('id')->name('student.profile');

Route::fallback(function () {
    return response('ไม่พบหน้าเว็บ', 404);
});

