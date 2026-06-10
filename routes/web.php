<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    // Menarik user pertama beserta seluruh data relasinya yang sudah di-seed
    $user = User::with(['profiles', 'skills', 'experiences', 'projects', 'contacts'])->first();
    
    return view('welcome', compact('user'));
});