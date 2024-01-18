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

    Route::get('/admin/export-word/{id}/{assessor}', [App\Http\Controllers\AdminController::class, 'exportWord']);

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/students', [App\Http\Controllers\AdminController::class, 'view'])->name('student.list');
    Route::get('/admin/student/{id}', [App\Http\Controllers\AdminController::class, 'show_student_update'])->name('student.update');
    
    //Datatables
     Route::get('/students/{status}', [App\Http\Controllers\StudentController::class, 'datatable_list']);
     Route::get('/students', [App\Http\Controllers\StudentController::class, 'datatable_list']);
  
    Route::get('admin/diploma', [App\Http\Controllers\AdminController::class, 'view_diploma']);
    Route::get('admin/diploma/prospectus/{id}', [App\Http\Controllers\AdminController::class, 'view_diploma_prospectus']);
    Route::get('/diploma', [App\Http\Controllers\AdminController::class, 'datatable_diploma_list']);

    Route::get('admin/subject', [App\Http\Controllers\AdminController::class, 'view_subjects']);
    Route::get('/subject', [App\Http\Controllers\AdminController::class, 'datatable_subject_list']);

    Route::post('admin/dropdownsubject', [App\Http\Controllers\AdminController::class, 'dropdownsubject']);

    Route::post('admin/get_assessors_name', [App\Http\Controllers\AdminController::class, 'getAssessorsName']);

    Route::get('admin/trainer', [App\Http\Controllers\AdminController::class, 'view_trainer']);
    Route::get('/trainer', [App\Http\Controllers\AdminController::class, 'datatable_trainer_list']);

    Route::get('admin/assessor', [App\Http\Controllers\AdminController::class, 'view_assessor']);
    Route::get('/assessor', [App\Http\Controllers\AdminController::class, 'datatable_assessor_list']);

    Route::get('admin/qualification', [App\Http\Controllers\AdminController::class, 'view_qualification']);
    Route::get('/qualification', [App\Http\Controllers\AdminController::class, 'datatable_qualification_list']);
   
    Route::get('admin/qualification/competencies/{id}', [App\Http\Controllers\AdminController::class, 'view_qualification_competencies']);
    Route::get('/qualification/competencies/{id}', [App\Http\Controllers\AdminController::class, 'datatable_qualification_competencies_list']);
    
    Route::get('/admin/assessor/{id}',[App\Http\Controllers\AdminController::class, 'view_assessorProfile']);
    Route::get('/assessorqualification/{id}', [App\Http\Controllers\AdminController::class, 'datatable_assessorqualification_list']);

    Route::get('/admin/trainer/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerProfile']); 
    Route::get('/trainerqualification/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualification_list']);
    
    Route::get('/trainernttc/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainernttc_list']);
    Route::get('/assessornttc/{id}', [App\Http\Controllers\AdminController::class, 'datatable_assessornttc_list']);

    Route::get('/trainertmc/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainertmc_list']);
    Route::get('/assessortmc/{id}', [App\Http\Controllers\AdminController::class, 'datatable_assessortmc_list']);

    Route::get('/admin/trainer/schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSchedules']); 
    Route::get('/admin/assessor/schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_assessorSchedules']); 
    Route::get('/admin/student/schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_studentSchedules']); 
    Route::get('/trainerqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationschedule_list']);
    Route::get('/assessorassessment/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_assessorassessmentschedule_list']);
    Route::get('/studentqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_studentqualificationschedule_list']);
    
    Route::get('/admin/student/schedules/enrolled/{id}',[App\Http\Controllers\AdminController::class, 'view_student_gradesfor_qualification']); 
    
    Route::get('/admin/student/schedules/hd/{id}/{enroll}',[App\Http\Controllers\AdminController::class, 'student_hd']); 
    
    Route::get('/admin/student/schedules/goodmoral/{id}/{enroll}',[App\Http\Controllers\AdminController::class, 'student_goodmoral']); 

    Route::get('/trainer/schedules/qualification/viewgrades/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list']);

    Route::get('/trainer/schedules/qualification/viewgrades_assessor/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list_assessor']);

    Route::get('/trainer/schedules/qualification/viewgrades2/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list2']);

    Route::get('/admin/trainer/schedules/qualification/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSchedules_enrollee']); 
    
    Route::get('/admin/assessor/schedules/assessment/{id}/{assessor}',[App\Http\Controllers\AdminController::class, 'view_assessorSchedules_enrollee']);

    Route::get('/trainerqualification/schedules/qualification/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationscheduleenrollee_list']);

    Route::get('/assessorqualification/schedules/enrollees/{id}/{enroll}', [App\Http\Controllers\AdminController::class, 'datatable_assessorqualificationscheduleenrollee_list']);

    Route::get('/studentqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_studentqualificationschedule_list']);

    Route::get('/list-students', [App\Http\Controllers\AdminController::class, 'dropdown_student_list']);
    Route::get('/list-assessor', [App\Http\Controllers\AdminController::class, 'dropdown_assessor_list']);
    Route::get('/student/enrolled', [App\Http\Controllers\StudentController::class, 'enrolled']);

    //get qualification info to TOR
    Route::post('/qualification-info-tor',[App\Http\Controllers\AdminController::class, 'qualificationInfoTor']); 

    //TOR Student Info
    Route::post('/student-info-tor',[App\Http\Controllers\AdminController::class, 'studentInfoTor']); 

    //add new competency
    Route::post('/admin/add-new-competency-details',[App\Http\Controllers\AdminController::class, 'addNewCompetencyDetails']); 
    //input grade
    Route::post('/admin/trainer/schedules/qualification/input-grade',[App\Http\Controllers\AdminController::class, 'inputGrade']); 
    ////input grade assessor
    Route::post('/admin/trainer/schedules/qualification/input-grade-assessor',[App\Http\Controllers\AdminController::class, 'inputGradeAssessor']); 
    //add new student
    Route::post('/admin/add-new-student-details',[App\Http\Controllers\AdminController::class, 'addNewStudentDetails']); 
    //add new diploma
    Route::post('/admin/add-new-diploma-details',[App\Http\Controllers\AdminController::class, 'addNewDiplomaDetails']); 
    //add new subject
    Route::post('/admin/add-new-subject-details',[App\Http\Controllers\AdminController::class, 'addNewSubjectDetails']); 
    //add new qualification
    Route::post('/admin/add-new-qualification-details',[App\Http\Controllers\AdminController::class, 'addNewQualificationDetails']);
    //add new enrollee
    Route::post('/admin/add-new-enrollee',[App\Http\Controllers\AdminController::class, 'addNewEnrollee']);
    //assign assessor
    Route::post('/admin/assign-assessor',[App\Http\Controllers\AdminController::class, 'assignAssessor']);
    //save assign assessor
    Route::post('/admin/save-assign-assessor',[App\Http\Controllers\AdminController::class, 'saveAssignAssessor']);
    //add new assessor
    Route::post('/admin/add-new-assessor-details',[App\Http\Controllers\AdminController::class, 'addNewAssessorDetails']);
    //add new trainer
    Route::post('/admin/add-new-trainer-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerDetails']);
    
    //add new trainer nttc
    Route::post('/admin/add-new-trainers-nttc-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerNTTCDetails']);  
    
     //add new trainer qualification
    Route::post('/admin/add-new-trainers-qualification-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerQualificationDetails']);  
    //add new assessor qualification 
    Route::post('/admin/add-new-trainers-TMC-qualification-details',[App\Http\Controllers\AdminController::class, 'addNewTrainerTMCQualificationDetails']);  
    //add new assessor qualification 
    Route::post('/admin/add-new-assessor-qualification-details',[App\Http\Controllers\AdminController::class, 'addNewAssessorQualificationDetails']);  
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
    //save changes qualification competency
    Route::post('/admin/save-changes-qualification-competency',[App\Http\Controllers\AdminController::class, 'saveChangesQualificationCompetencyDetails']); 
   
    //save changes enrollee
    Route::post('/admin/save-changes-enrollee',[App\Http\Controllers\AdminController::class, 'saveChangesEnrollee']); 
    
    //save changes trainer
    Route::post('/admin/save-changes-trainer',[App\Http\Controllers\AdminController::class, 'saveChangesTrainerDetails']); 
    
    //save changes TMC trainer
    Route::post('/admin/save-changes-tmc-trainer',[App\Http\Controllers\AdminController::class, 'saveChangesTMCTrainerDetails']);
    
    //save changes TMC assessor
    Route::post('/admin/save-changes-tmc-assessor',[App\Http\Controllers\AdminController::class, 'saveChangesTMCAssessorDetails']); 

    //save changes nttc trainer
    Route::post('/admin/save-changes-nttc-trainer',[App\Http\Controllers\AdminController::class, 'saveChangesNTTCTrainerDetails']); 

    //save changes assessor
    Route::post('/admin/save-changes-assessor',[App\Http\Controllers\AdminController::class, 'saveChangesAssessorDetails']); 
   
    //save changes trainer qualification
    Route::post('/admin/save-changes-trainer-qualification',[App\Http\Controllers\AdminController::class, 'saveChangesTrainerQualificationDetails']);
    
    //save changes assessor qualification
    Route::post('/admin/save-changes-assessor-qualification',[App\Http\Controllers\AdminController::class, 'saveChangesAssessorQualificationDetails']);    

    Route::get('/admin/update-status/{id}/{status}',[App\Http\Controllers\AdminController::class, 'updateStatus']); 
     
    //activate deactivate 
    Route::post('/admin/activate_deactivate_trainer',[App\Http\Controllers\AdminController::class, 'activateDeactivateTrainer']); 
    
    //activate deactivate TMC
    Route::post('/admin/activate_deactivate_tmc',[App\Http\Controllers\AdminController::class, 'activateDeactivateTMC']);
    
    //activate deactivate NTTC
    Route::post('/admin/activate_deactivate_nttc',[App\Http\Controllers\AdminController::class, 'activateDeactivateNTTC']); 

    //activate deactivate trainer
    Route::post('/admin/activate_deactivate_assessor',[App\Http\Controllers\AdminController::class, 'activateDeactivateAssessor']); 

    //activate deactivate diploma
    Route::post('/admin/activate_deactivate_diploma',[App\Http\Controllers\AdminController::class, 'activateDeactivateDiploma']); 

    //activate deactivate subject
    Route::post('/admin/activate_deactivate_subject',[App\Http\Controllers\AdminController::class, 'activateDeactivateSubject']); 

    //activate deactivate trainer qualification
    Route::post('/admin/activate_deactivate_trainerqual',[App\Http\Controllers\AdminController::class, 'activateDeactivateTrainerQual']); 
    
    //activate deactivate assessor qualification
    Route::post('/admin/activate_deactivate_assessorqual',[App\Http\Controllers\AdminController::class, 'activateDeactivateAssessorQual']); 
    
    //activate deactivate qualification competency
    Route::post('/admin/activate_deactivate_qual_competency',[App\Http\Controllers\AdminController::class, 'activateDeactivateQualCompetency']); 
    
    //activate deactivate enrollee
    Route::post('/admin/activate_deactivate_qual_sched_enrollee',[App\Http\Controllers\AdminController::class, 'activateDeactivateQualSchedEnrollee']); 

    //save changes individual grade
    Route::post('/admin/save_changes_grade',[App\Http\Controllers\AdminController::class, 'saveChangesIndividualGrade']); 
 
    //save changes individual grade assessor
    Route::post('/admin/save_changes_grade_assessor',[App\Http\Controllers\AdminController::class, 'saveChangesIndividualGradeAssessor']); 
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [App\Http\Controllers\StudentController::class, 'index'])->name('student.dashboard');
    Route::get('/student/enrolled', [App\Http\Controllers\StudentController::class, 'enrolled'])->name('student.enrolled');
    Route::get('/student/viewgrades/{id}', [App\Http\Controllers\StudentController::class, 'viewgrades_list']);
    Route::post('/student/request_document',[App\Http\Controllers\StudentController::class, 'request_document']); 
    
    
  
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
