<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerProgressController;


Route::get('/learner-progress', [LearnerProgressController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
