<?php

use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');
    Route::livewire('activities', 'pages::activities')->name('activities');
    Route::livewire('activities/{activity}/{date}', 'pages::activity-detail')->name('activities.detail');
    Route::livewire('handover', 'pages::handover')->name('handover');
    Route::livewire('reports', 'pages::activity-history')->name('reports');
    Route::redirect('activity-history', '/reports')->name('activity-history');
    Route::livewire('personnel', 'pages::personnel')->name('personnel');
    Route::livewire('admin/activities', 'pages::admin.activities')->name('admin.activities');
    Route::livewire('admin/users', 'pages::admin.users')->name('admin.users');
    Route::post('admin/users', [UserManagementController::class, 'store'])->name('admin.users.store');
});

require __DIR__.'/settings.php';
