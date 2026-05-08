<?php

use App\Modules\Automations\Http\Controllers\AutomationController;
use Illuminate\Support\Facades\Route;

Route::get('/automations', [AutomationController::class, 'index'])->name('automations.index');
