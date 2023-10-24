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
  
    Route::get('admin/diploma', [App\Http\Controllers\AdminController::class, 'view_diploma']);
    Route::get('admin/diploma/prospectus/{id}', [App\Http\Controllers\AdminController::class, 'view_diploma_prospectus']);
    Route::get('/diploma', [App\Http\Controllers\AdminController::class, 'datatable_diploma_list']);

    Route::get('admin/subject', [App\Http\Controllers\AdminController::class, 'view_subjects']);
    Route::get('/subject', [App\Http\Controllers\AdminController::class, 'datatable_subject_list']);

    Route::post('admin/dropdownsubject', [App\Http\Controllers\AdminController::class, 'dropdownsubject']);

    Route::get('admin/trainer', [App\Http\Controllers\AdminController::class, 'view_trainer']);
    Route::get('/trainer', [App\Http\Controllers\AdminController::class, 'datatable_trainer_list']);

    Route::get('admin/qualification', [App\Http\Controllers\AdminController::class, 'view_qualification']);
    Route::get('/qualification', [App\Http\Controllers\AdminController::class, 'datatable_qualification_list']);
   
    Route::get('admin/qualification/competencies/{id}', [App\Http\Controllers\AdminController::class, 'view_qualification_competencies']);
    Route::get('/qualification/competencies/{id}', [App\Http\Controllers\AdminController::class, 'datatable_qualification_competencies_list']);
    
    Route::get('/admin/trainer/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerProfile']); 
    Route::get('/trainerqualification/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualification_list']);
    Route::get('/admin/trainer/schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSchedules']); 
    Route::get('/trainerqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationschedule_list']);
    Route::get('/admin/trainer/schedules/qualification/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSchedules_enrollee']); 
    Route::get('/trainerqualification/schedules/qualification/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationscheduleenrollee_list']);

    //add new student
    Route::post('/admin/add-new-student-details',[App\Http\Controllers\AdminController::class, 'addNewStudentDetails']); 
    //add new diploma
    Route::post('/admin/add-new-diploma-details',[App\Http\Controllers\AdminController::class, 'addNewDiplomaDetails']); 
    //add new subject
    Route::post('/admin/add-new-subject-details',[App\Http\Controllers\AdminController::class, 'addNewSubjectDetails']); 
    //add new qualification
    Route::post('/admin/add-new-qualification-details',[App\Http\Controllers\AdminController::class, 'addNewQualificationDetails']);
    //add new trainer
    Route::post('/admin/add-new-trainer-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerDetails']);
    //add new trainer qualification
    Route::post('/admin/add-new-trainers-qualification-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerQualificationDetails']);  
    //add new trainer qualification schedule
    Route::post('/admin/add-new-trainers-qualification-schedule-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerQualScheduleDetails']);  
    //edit student details
    Route::post('/admin/edit-student-details',[App\Http\Controllers\AdminController::class, 'editStudentDetails']); 
    //save changes diploma
    Route::post('/admin/save-changes-diploma',[App\Http\Controllers\AdminController::class, 'saveChangesDiplomaDetails']);
    //save changes subject
    Route::post('/admin/save-changes-subject',[App\Http\Controllers\AdminController::class, 'saveChangesSubjectDetails']);
    //save changes qualification
    Route::post('/admin/save-changes-qualification',[App\Http\Controllers\AdminController::class, 'saveChangesQualificationDetails']); 
    //save changes trainer
    Route::post('/admin/save-changes-trainer',[App\Http\Controllers\AdminController::class, 'saveChangesTrainerDetails']); 
    //save changes trainer qualification
    Route::post('/admin/save-changes-trainer-qualification',[App\Http\Controllers\AdminController::class, 'saveChangesTrainerQualificationDetails']);    

    Route::get('/admin/update-status/{id}/{status}',[App\Http\Controllers\AdminController::class, 'updateStatus']); 

    //activate deactivate trainer qualification
    Route::post('/admin/activate_deactivate_trainerqual',[App\Http\Controllers\AdminController::class, 'activateDeactivateTrainerQual']); 
    
   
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
