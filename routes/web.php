<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('dashboard', function () {
    $user = Auth::user();
    return redirect()->route(''.$user->roles->name.'.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/students', [App\Http\Controllers\AdminController::class, 'view'])->name('student.list');
    Route::get('a/dmin/student/{id}', [App\Http\Controllers\AdminController::class, 'show_student_update'])->name('student.update');
    
    //Datatables
     Route::get('/students/{status}', [App\Http\Controllers\StudentController::class, 'datatable_list']);
     Route::get('/students', [App\Http\Controllers\StudentController::class, 'datatable_list']);
  
    //add new student
    Route::post('/admin/add-new-student-details',[App\Http\Controllers\AdminController::class, 'addNewStudentDetails']); 
    //edit student details
    Route::post('/admin/edit-student-details',[App\Http\Controllers\AdminController::class, 'editStudentDetails']); 

    Route::get('/admin/update-status/{id}/{status}',[App\Http\Controllers\AdminController::class, 'updateStatus']); 

   
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [App\Http\Controllers\StudentController::class, 'index'])->name('student.dashboard');
   
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/profile', [App\Http\Controllers\ProfileController::class, 'profile'])->name('profile');
    Route::get('/student/profile', [App\Http\Controllers\ProfileController::class, 'profile'])->name('profile');
   
    
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/destroy', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/profile/update-profile-password', [App\Http\Controllers\ProfileController::class, 'updateProfilePassword']);
  
});
Route::get('/reset-password/{id}', [App\Http\Controllers\ProfileController::class, 'resetPassword']);
Route::post('/profile/update-password', [App\Http\Controllers\ProfileController::class, 'updatePassword']);
Route::post('/profile/request-password', [App\Http\Controllers\ProfileController::class, 'requestPassword']);


require __DIR__.'/auth.php';
