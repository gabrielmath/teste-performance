<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;

Route::get('/dashboards', Dashboard::class)->name('dashboard');
