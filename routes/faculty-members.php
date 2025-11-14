<?php

use App\Http\Controllers\FacultyMemberController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::get('faculty-members', [FacultyMemberController::class, 'index'])->name('faculty-members.index');
});