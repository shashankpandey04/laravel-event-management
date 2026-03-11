<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->middleware('auth')->name('events.create');
Route::post('/events', [EventController::class, 'store'])->middleware('auth')->name('events.store');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{event}/edit', [EventController::class, 'edit'])->middleware('auth')->name('events.edit');
Route::put('/events/{event}', [EventController::class, 'update'])->middleware('auth')->name('events.update');
Route::delete('/events/{event}', [EventController::class, 'destroy'])->middleware('auth')->name('events.destroy');

Route::post('/register/{event}', [RegistrationController::class, 'store'])->middleware('auth')->name('events.register');

Route::get('/events/{event}/volunteers', [VolunteerController::class, 'index'])->middleware('auth')->name('events.volunteers');
Route::delete('/events/{event}/volunteers/{user}', [VolunteerController::class, 'remove'])->middleware('auth')->name('events.volunteers.remove');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/attendance/scan/{token}', [AttendanceController::class, 'scan'])->middleware('auth')->name('attendance.scan');
Route::get('/events/{event}/attendance', [AttendanceController::class, 'index'])->middleware('auth')->name('events.attendance');

Route::post('/events/{event}/volunteer', [VolunteerController::class, 'assign'])->middleware('auth')->name('events.assignVolunteer');

Route::get('/login',[LoginController::class,'show'])->name('login');
Route::post('/login',[LoginController::class,'login']);

Route::get('/register',[RegisterController::class,'show'])->name('register');
Route::post('/register',[RegisterController::class,'register']);

Route::post('/logout',[LoginController::class,'logout'])->name('logout');