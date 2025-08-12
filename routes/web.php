<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CheckController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// ************************* Start user view routes *************************
Route::get('/', function () {
    return view('front.user.index');
})->name('index');

Route::get('/doctors', function () {
    return view('front.user.doctors');
})->name('doctors');

Route::get('/appintment' , [AppointmentController::class, 'create'])->name('make_appointment');
Route::post('/appintment' , [AppointmentController::class, 'store'])->name('store_appointment');




// ************************* End user view routes *************************


// ************************* Start Admin view routes *************************

Route::prefix('admin/')->group(function(){
       
    Route::get('dashboard' , function(){
        return view('back.dashboard');
    })->name('dashboard');

    Route::get('Appointments' , [AppointmentController::class, 'index'])->name('all_appointments');
    Route::get('Appointments/{id}' , [AppointmentController::class, 'check'])->name('check_appointment');

    Route::get('/patients' , [PatientController::class, 'index'])->name('all_patients');
    Route::get('/patient' , [PatientController::class, 'create'])->name('create_patient');
    Route::post('/patient' , [PatientController::class, 'store'])->name('store_patient');
    Route::get('/patient/{id}' , [PatientController::class, 'edit'])->name('edit_patient');
    Route::put('/patient/{id}' , [PatientController::class, 'update'])->name('update_patient');
    Route::get('/delete-patient/{id}' , [PatientController::class, 'destroy']);


    Route::get('users' , [UserController::class , 'index'])->name('all_users');
    Route::get('new-user' , [UserController::class , 'create'])->name('create_user');
    Route::post('new-user' , [UserController::class , 'store'])->name('store_user');
    Route::get('user/{id}' , [UserController::class , 'edit'])->name('edit_user');
    Route::put('user/{id}' , [UserController::class , 'update'])->name('update_user');
    Route::get('del-user/{id}' , [UserController::class, 'destroy']);

    Route::get('checks' , [CheckController::class, 'index'])->name('all_checks');
    Route::get('check' , [CheckController::class, 'create'])->name('check');
    Route::post('sendcheck' , [CheckController::class, 'store'])->name('send_check');

});

// ************************* End Admin view routes *************************



Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('z' , function(){
return view('back.layouts.master');
});
