<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\PrincipalDashboardController;




Route::get('/', function () {
    return view('welcome');
});




Route::get('/register', [
    AuthController::class,
    'showRegister'
]);

Route::post('/register', [
    AuthController::class,
    'register'
]);

Route::get('/login', [
    AuthController::class,
    'showLogin'
]);

Route::post('/login', [
    AuthController::class,
    'login'
]);

Route::post('/logout', [
    AuthController::class,
    'logout'
]);




Route::get('/student/admission', [
    AdmissionController::class,
    'create'
])->middleware('role:student');

Route::post('/student/admission/review', [
    AdmissionController::class,
    'review'
])->middleware('role:student');

Route::post('/student/admission/submit', [
    AdmissionController::class,
    'submit'
])->middleware('role:student');




Route::get('/student/dashboard', [
    StudentDashboardController::class,
    'index'
])->middleware('role:student')
->name('student.dashboard');




Route::get('/admin/dashboard', [
    AdminDashboardController::class,
    'index'
])->middleware('role:admin,principal');

Route::post('/admin/admission/{id}/approve', [
    AdminDashboardController::class,
    'approve'
])->middleware('role:admin,principal');

Route::post('/admin/admission/{id}/reject', [
    AdminDashboardController::class,
    'reject'
])->middleware('role:admin,principal');

Route::delete('/admin/admission/{id}', [
    AdminDashboardController::class,
    'destroy'
])->middleware('role:admin,principal');




Route::get('/teacher/dashboard', [
    TeacherDashboardController::class,
    'index'
])->middleware('auth','role:teacher,admin,principal');




Route::get('/principal/dashboard', [
    PrincipalDashboardController::class,
    'index'
])->middleware('role:principal');

Route::get('/student/thank-you/{id}', function ($id) {

    $admission = \App\Models\Admission::with('course')
        ->where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    return view('student.thankyou', compact('admission'));

})->middleware('auth')->name('student.thankyou');

Route::get('/password/reset', [AuthController::class, 'showPasswordReset']);
Route::post('/password/reset', [AuthController::class, 'resetPassword']);