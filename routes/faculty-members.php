<?php

use App\Http\Controllers\FacultyMemberController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::resource('faculty-members', FacultyMemberController::class)->only(['index', 'update']);
});