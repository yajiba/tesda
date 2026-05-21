<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\AssessorController;
use App\Http\Controllers\AssessmentOfficeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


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
    if (Auth::check()) {
        // User is logged in, redirect to dashboard
        return redirect()->route('dashboard');
    }
    // User is not logged in, redirect to login
    return redirect()->route('login');
});

// Generate PWA icons from dopi-logo.png
Route::get('/generate-pwa-icons', function () {
    $sourceImage = public_path('assets/media/dopi-logo.png');
    $outputDir = public_path('assets/media/icons/');

    // Create icons directory if it doesn't exist
    if (!file_exists($outputDir)) {
        mkdir($outputDir, 0755, true);
    }

    // Check if source image exists
    if (!file_exists($sourceImage)) {
        return response()->json(['error' => 'Source image not found: dopi-logo.png'], 404);
    }

    // Check if GD extension is available
    if (!extension_loaded('gd')) {
        return response()->json(['error' => 'GD extension is not loaded. Please enable it in php.ini'], 500);
    }

    // Required icon sizes for PWA
    $sizes = [
        192 => 'icon-192x192.png',
        512 => 'icon-512x512.png',
    ];

    // Load the source image
    $source = @imagecreatefrompng($sourceImage);
    if (!$source) {
        return response()->json(['error' => 'Failed to load source image. Make sure it\'s a valid PNG file.'], 500);
    }

    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);

    $results = [];

    foreach ($sizes as $size => $filename) {
        // Create a new image with the required size
        $icon = imagecreatetruecolor($size, $size);

        // Enable alpha blending and save alpha channel
        imagealphablending($icon, false);
        imagesavealpha($icon, true);

        // Fill with transparent background
        $transparent = imagecolorallocatealpha($icon, 0, 0, 0, 127);
        imagefill($icon, 0, 0, $transparent);

        // Calculate scaling to fit the image while maintaining aspect ratio
        $scale = min($size / $sourceWidth, $size / $sourceHeight);
        $newWidth = (int)($sourceWidth * $scale);
        $newHeight = (int)($sourceHeight * $scale);

        // Center the image
        $x = (int)(($size - $newWidth) / 2);
        $y = (int)(($size - $newHeight) / 2);

        // Resize and copy the source image
        imagecopyresampled(
            $icon,
            $source,
            $x, $y, 0, 0,
            $newWidth, $newHeight,
            $sourceWidth, $sourceHeight
        );

        // Save the icon
        $outputPath = $outputDir . $filename;
        if (imagepng($icon, $outputPath, 9)) {
            $results[] = "Created: $filename ({$size}x{$size})";
        } else {
            $results[] = "Failed to create: $filename";
        }

        imagedestroy($icon);
    }

    imagedestroy($source);

    return response()->json([
        'success' => true,
        'message' => 'PWA icons generated successfully!',
        'results' => $results,
        'icons_path' => '/assets/media/icons/'
    ]);
});


Route::get('dashboard', function () {
    $user = Auth::user();
    return redirect()->route(''.$user->roles->name.'.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/students/{status}', [App\Http\Controllers\StudentController::class, 'datatable_list']);
    Route::get('/students', [App\Http\Controllers\StudentController::class, 'datatable_list']);
Route::middleware(['auth', 'role:admin'])->group(function () {
    //Route::get('/download-word', [AdminController::class, 'exportWord_2']);
     //get qualification info to TOR
     Route::post('/qualification-info-tor',[App\Http\Controllers\AdminController::class, 'qualificationInfoTor']);

     //TOR Student Info
     Route::post('/student-info-tor',[App\Http\Controllers\AdminController::class, 'studentInfoTor']);

     //get sem and sy of userlogged
     Route::post('/get-sem-sy-userlogged',[App\Http\Controllers\AdminController::class, 'getSemSyUserlogged']);
    //select semester school year
     Route::post('/admin/set-sem-sy',[App\Http\Controllers\AdminController::class, 'setSemesterSy']);

     Route::get('/admin/trainer/schedules/qualification/viewgrades2/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list2']);
     //get qualification info to TOR display-subjects-enrolled
     Route::get('/display-subjects-enrolled',[App\Http\Controllers\AdminController::class, 'getYearLevelsDiplomaInTORJSON']);

     //get qualification info to TOR display-subjects-enrolled
     Route::get('/display-subjects-enrolled-perSem',[App\Http\Controllers\AdminController::class, 'getYearLevelsDiplomaInTORJSONPerSem']);
     Route::get('/admin/trainer/schedules/qualification/viewgrades_assessor/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list_assessor']);
     ////input grade assessor
     Route::post('/admin/trainer/schedules/qualification/input-grade-assessor',[App\Http\Controllers\AdminController::class, 'inputGradeAssessor']);

    Route::get('/admin/dashboard_assessment', [App\Http\Controllers\DashboardController::class, 'get_assestment']);
    Route::get('/admin/dashboard_diploma_courses', [App\Http\Controllers\DashboardController::class, 'get_active_diploma_courses']);
    Route::get('/admin/export-word/{id}/{assessor}', [App\Http\Controllers\AdminController::class, 'exportWord']);
    Route::get('/admin/export-word_2/{id}', [App\Http\Controllers\AdminController::class, 'exportWord_2']);
    Route::get('/admin/export-word_HD/{id}', [App\Http\Controllers\AdminController::class, 'exportWord_HD']);
    Route::get('/admin/export-qualification-grades/{id}', [App\Http\Controllers\AdminController::class, 'exportQualificationGrades']);

    Route::get('/admin/dashboard',[App\Http\Controllers\DashboardController::class, 'dashboard'])->name('admin.dashboard');

    // Reports Routes
    Route::get('/admin/reports', [App\Http\Controllers\DashboardController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/reports/students/{format}', [App\Http\Controllers\DashboardController::class, 'reportStudents'])->name('admin.reports.students');
    Route::get('/admin/reports/enrollments/{format}', [App\Http\Controllers\DashboardController::class, 'reportEnrollments'])->name('admin.reports.enrollments');
    Route::get('/admin/reports/trainers/{format}', [App\Http\Controllers\DashboardController::class, 'reportTrainers'])->name('admin.reports.trainers');
    Route::get('/admin/reports/trainer-schedules/{format}', [App\Http\Controllers\DashboardController::class, 'reportTrainerSchedules'])->name('admin.reports.trainer-schedules');
    Route::get('/admin/reports/statistics/{format}', [App\Http\Controllers\DashboardController::class, 'reportStatistics'])->name('admin.reports.statistics');
    Route::get('/admin/reports/completion/{format}', [App\Http\Controllers\DashboardController::class, 'reportCompletion'])->name('admin.reports.completion');

    // New Reports Routes with Date Range
    Route::get('/admin/reports/requested-documents', [App\Http\Controllers\DashboardController::class, 'viewRequestedDocuments'])->name('admin.reports.requested-documents.view');
    Route::get('/admin/reports/requested-documents/{format}', [App\Http\Controllers\DashboardController::class, 'reportRequestedDocuments'])->name('admin.reports.requested-documents');
    Route::get('/admin/reports/classification', [App\Http\Controllers\DashboardController::class, 'viewClassification'])->name('admin.reports.classification.view');
    Route::get('/admin/reports/classification/{format}', [App\Http\Controllers\DashboardController::class, 'reportClassification'])->name('admin.reports.classification');
    Route::get('/admin/reports/assessed-students', [App\Http\Controllers\DashboardController::class, 'viewAssessedStudents'])->name('admin.reports.assessed-students.view');
    Route::get('/admin/reports/assessed-students/{format}', [App\Http\Controllers\DashboardController::class, 'reportAssessedStudents'])->name('admin.reports.assessed-students');
    Route::get('/admin/reports/enrollee-qualification-type', [App\Http\Controllers\DashboardController::class, 'viewEnrolleeByQualificationType'])->name('admin.reports.enrollee-qualification-type.view');
    Route::get('/admin/reports/enrollee-qualification-type/{format}', [App\Http\Controllers\DashboardController::class, 'reportEnrolleeByQualificationType'])->name('admin.reports.enrollee-qualification-type');
    Route::get('/admin/reports/scholarship', [App\Http\Controllers\DashboardController::class, 'viewScholarship'])->name('admin.reports.scholarship.view');
    Route::get('/admin/reports/scholarship/{format}', [App\Http\Controllers\DashboardController::class, 'reportScholarship'])->name('admin.reports.scholarship');
    Route::get('/admin/reports/assessment-status', [App\Http\Controllers\DashboardController::class, 'viewAssessmentStatus'])->name('admin.reports.assessment-status.view');
    Route::get('/admin/reports/assessment-status/{format}', [App\Http\Controllers\DashboardController::class, 'reportAssessmentStatus'])->name('admin.reports.assessment-status');


    Route::get('/admin/students', [App\Http\Controllers\AdminController::class, 'view'])->name('student.list');
    Route::get('/admin/student/{id}', [App\Http\Controllers\AdminController::class, 'show_student_update'])->name('student.update');

    //Datatables


    Route::get('admin/diploma', [App\Http\Controllers\AdminController::class, 'view_diploma']);
    Route::get('/diploma', [App\Http\Controllers\AdminController::class, 'datatable_diploma_list']);

    Route::get('admin/diploma/curriculum/{id}', [App\Http\Controllers\AdminController::class, 'view_diploma_curriculum']);
    Route::get('/diploma/curriculum/{id}', [App\Http\Controllers\AdminController::class, 'datatable_diploma_curriculum_list']);

    Route::get('admin/diploma/curriculum/subjects/{level}/{id}', [App\Http\Controllers\AdminController::class, 'view_diploma_curriculum_subjects']);
    Route::get('/diploma/curriculum/subjects/{id}', [App\Http\Controllers\AdminController::class, 'datatable_diploma_curriculum_subjects_list']);

    Route::get('admin/subject', [App\Http\Controllers\AdminController::class, 'view_subjects']);
    Route::get('/subject', [App\Http\Controllers\AdminController::class, 'datatable_subject_list']);
    Route::get('/admin/get-subject-details/{id}', [App\Http\Controllers\AdminController::class, 'getSubjectDetails']);

    Route::get('admin/diploma/curriculum/subjects_offering/{level}/{id}', [App\Http\Controllers\AdminController::class, 'view_subject_offering']);
    Route::get('/diploma/curriculum/subjects_offering/{id}', [App\Http\Controllers\AdminController::class, 'datatable_subject_offering_list']);

    Route::post('admin/dropdownsubject', [App\Http\Controllers\AdminController::class, 'dropdownsubject']);

    Route::post('admin/get_assessors_name', [App\Http\Controllers\AdminController::class, 'getAssessorsName']);

    Route::get('/admin/trainer', [App\Http\Controllers\AdminController::class, 'view_trainer']);
    Route::get('/admin/trainer_list', [App\Http\Controllers\AdminController::class, 'datatable_trainer_list']);

    Route::get('admin/assessor', [App\Http\Controllers\AdminController::class, 'view_assessor']);
    Route::get('/admin/assessor_list', [App\Http\Controllers\AdminController::class, 'datatable_assessor_list']);

    Route::get('admin/users', [App\Http\Controllers\AdminController::class, 'view_users']);
    Route::get('/admin/users_list', [App\Http\Controllers\AdminController::class, 'datatable_users_list']);

    Route::get('admin/qualification', [App\Http\Controllers\AdminController::class, 'view_qualification']);
    Route::get('/admin/qualification_list', [App\Http\Controllers\AdminController::class, 'datatable_qualification_list']);

    Route::get('/active-qualification', [App\Http\Controllers\AdminController::class, 'datatable_active_qualification_list']);

    Route::get('admin/registration', [App\Http\Controllers\AdminController::class, 'view_registration']);

    Route::get('admin/user-request', [App\Http\Controllers\AdminController::class, 'view_user_request']);
    Route::get('/user-request', [App\Http\Controllers\AdminController::class, 'datatable_view_user_list']);

    Route::get('admin/student-requested-documents', [App\Http\Controllers\AdminController::class, 'view_student_requested_docs']);
    Route::get('/student-requested-docs-datatables', [App\Http\Controllers\AdminController::class, 'datatable_student_requested_docs_list']);

    Route::get('admin/user-request/{id}', [App\Http\Controllers\AdminController::class, 'view_user_query_request']);
    Route::get('/user-request/{id}', [App\Http\Controllers\AdminController::class, 'datatable_view_user_query_list']);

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
    Route::get('/admin/trainer/schedules/qualification/{id}/datatable',[App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationscheduleenrollee_list']);
    Route::get('/admin/assessor/schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_assessorSchedules']);
    Route::get('/admin/student/schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_studentSchedules']);
    Route::get('/admin/student/enrolled-subjects/{id}',[App\Http\Controllers\AdminController::class, 'view_studentEnrolledSubjects']);
   Route::get('/admin/student/enrolled-subjects/TOR/{id}',[App\Http\Controllers\AdminController::class, 'view_studentDiplomaTOR']);

    Route::get('/trainerqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationschedule_list']);
    Route::get('/assessorassessment/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_assessorassessmentschedule_list']);
    Route::get('/admin/studentqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_studentqualificationschedule_list']);
    Route::get('/admin/student/enrolled-subjects-sch/{id}', [App\Http\Controllers\AdminController::class, 'datatable_studentenrolledsubjects_list']);

    Route::get('/admin/trainer/subject-schedules/offering-enrolled-students/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSubjectSchedulesEnrollee']);
    Route::get('/admin/trainer/subject-schedules/offering-enrolled-students/data/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerSubjectscheduleEnrollee_list']);
    Route::get('/admin/trainer/subject-schedules/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSubjectSchedules']);
    Route::get('/trainerqualification/subject-schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationSubjectschedule_list']);

    Route::get('/admin/student/schedules/enrolled/{id}',[App\Http\Controllers\AdminController::class, 'view_student_gradesfor_qualification']);

    Route::get('/admin/student/schedules/hd/{id}/{enroll}',[App\Http\Controllers\AdminController::class, 'student_hd']);

    Route::get('/admin/student/schedules/hd/{id}',[App\Http\Controllers\AdminController::class, 'student_H_dismissal']);

    Route::get('/admin/student/schedules/goodmoral/{id}/{enroll}',[App\Http\Controllers\AdminController::class, 'student_goodmoral']);
    Route::get('/admin/student/schedules/enrolled/{id}',[App\Http\Controllers\AdminController::class, 'view_student_gradesfor_qualification']);

    Route::get('/admin/student/schedules/hd/{id}/{enroll}',[App\Http\Controllers\AdminController::class, 'student_hd']);

    Route::post('/count-pending-requests',[App\Http\Controllers\AdminController::class, 'count_pending_request']);
    Route::post('/count-pending-requested-documents',[App\Http\Controllers\AdminController::class, 'count_pending_requested_documents']);
    //Route::post('/get-sem-sy-userlogged',[App\Http\Controllers\AdminController::class, 'getSemSyUserlogged']);

    Route::get('/admin/downloadgradestoword/{id}',[App\Http\Controllers\AdminController::class, 'exportTrainerSubjectScheduleToWord']);

    Route::get('/admin/student/schedules/hd/{id}',[App\Http\Controllers\AdminController::class, 'student_H_dismissal']);

    Route::get('/admin/student/schedules/goodmoral/{id}/{enroll}',[App\Http\Controllers\AdminController::class, 'student_goodmoral']);

    Route::get('/admin/trainer/schedules/qualification/viewgrades/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list']);

    Route::get('/admin/trainer/schedules/qualification/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerSchedules_enrollee']);

    Route::get('/admin/trainer/trainer-qualification-enrollee/{id}',[App\Http\Controllers\AdminController::class, 'view_trainerQualification_enrollee']);

    Route::get('/admin/assessor/schedules/assessment/{id}/{assessor}',[App\Http\Controllers\AdminController::class, 'view_assessorSchedules_enrollee']);

    Route::get('/trainerqualification/schedules/qualification/{id}', [App\Http\Controllers\AdminController::class, 'datatable_trainerqualificationscheduleenrollee_list']);

    Route::get('/assessorqualification/schedules/enrollees/{id}/{enroll}', [App\Http\Controllers\AdminController::class, 'datatable_assessorqualificationscheduleenrollee_list']);

    Route::get('/studentqualification/schedules/{id}', [App\Http\Controllers\AdminController::class, 'datatable_studentqualificationschedule_list']);

    Route::get('/studentenrolledsubjets/registration/{id}', [App\Http\Controllers\AdminController::class, 'datatable_studentenrolledsubjects_registration_list']);

    Route::get('/list-students', [App\Http\Controllers\AdminController::class, 'dropdown_student_list']);
    Route::get('/list-students-advised', [App\Http\Controllers\AdminController::class, 'dropdown_student_advised_list']);
    Route::get('/list-diploma', [App\Http\Controllers\AdminController::class, 'dropdown_diploma_list']);
    Route::get('/list-assessor', [App\Http\Controllers\AdminController::class, 'dropdown_assessor_list']);
    Route::get('/list-trainer', [App\Http\Controllers\AdminController::class, 'dropdown_trainer_list']);
    Route::get('/list-subjects', [App\Http\Controllers\AdminController::class, 'dropdown_subject_list']);
    Route::get('/student/enrolled', [App\Http\Controllers\StudentController::class, 'enrolled']);
    Route::get('/list-subjects-in-curriculum/{id}', [App\Http\Controllers\AdminController::class, 'dropdown_subject_in_curr_list']);
    Route::get('/retrieve-student-name-and-diploma/{id}', [App\Http\Controllers\AdminController::class, 'retrieve_student_name_and_diploma']);
    //list-subjects-advised',
    Route::get('/list-subjects-offered', [App\Http\Controllers\AdminController::class, 'dropdown_subject_offered_list']);
    Route::get('/list-sections-by-diploma/{diplomaID}', [App\Http\Controllers\AdminController::class, 'get_distinct_sections_by_diploma']);


    //get qualification info to TOR display-subjects-enrolled
    Route::get('/admin/display-subjects-enrolled',[App\Http\Controllers\AdminController::class, 'getYearLevelsDiplomaInTORJSON']);

    //get qualification info to TOR display-subjects-enrolled
    Route::get('/admin/display-subjects-enrolled-perSem',[App\Http\Controllers\AdminController::class, 'getYearLevelsDiplomaInTORJSONPerSem']);

    //TOR Student Info
    Route::post('/student-info-tor',[App\Http\Controllers\AdminController::class, 'studentInfoTor']);

    //get sem and sy of userlogged
    //Route::post('/get-sem-sy-userlogged',[App\Http\Controllers\AdminController::class, 'getSemSyUserlogged']);

    //add new competency
    Route::post('/admin/add-new-competency-details',[App\Http\Controllers\AdminController::class, 'addNewCompetencyDetails']);
    //input grade
    Route::post('/admin/trainer/schedules/qualification/input-grade',[App\Http\Controllers\AdminController::class, 'inputGrade']);

    //add new student
    Route::post('/admin/add-new-student-details',[App\Http\Controllers\AdminController::class, 'addNewStudentDetails']);

    //credited subjects
    Route::get('/admin/student/credited-subjects/{id}',[App\Http\Controllers\AdminController::class, 'getCreditedSubjects']);
    Route::post('/admin/student/credited-subjects',[App\Http\Controllers\AdminController::class, 'storeCreditedSubject']);
    Route::put('/admin/student/credited-subjects/{id}',[App\Http\Controllers\AdminController::class, 'updateCreditedSubject']);
    Route::delete('/admin/student/credited-subjects/{id}',[App\Http\Controllers\AdminController::class, 'deleteCreditedSubject']);
    //add new diploma
    Route::post('/admin/add-new-diploma-details',[App\Http\Controllers\AdminController::class, 'addNewDiplomaDetails']);
    //advising
    Route::post('/admin/advising',[App\Http\Controllers\AdminController::class, 'advising']);
    //add new diploma curriculum
    Route::post('/admin/add-new-diploma-curriculum',[App\Http\Controllers\AdminController::class, 'addNewDiplomaCurriculum']);
    //add new diploma curriculum subject
    Route::post('/admin/add-new-diploma-curriculum-subject',[App\Http\Controllers\AdminController::class, 'addNewDiplomaCurriculumSubject']);
    //add new diploma curriculum subject
    Route::post('/admin/add-new-diploma-curriculum-subject-offering',[App\Http\Controllers\AdminController::class, 'addNewDiplomaCurriculumSubjectOffering']);

    //add new subject
    Route::post('/admin/add-new-subject-details',[App\Http\Controllers\AdminController::class, 'addNewSubjectDetails']);
    //enroll new offered subject in registration
    Route::post('/admin/enroll-new-offered-subject-details',[App\Http\Controllers\AdminController::class, 'enrollNewOfferedSubjects']);
    //enroll to block
    Route::post('/admin/enroll-to-block',[App\Http\Controllers\AdminController::class, 'enrollToBlock']);
    //remove from block
    Route::post('/admin/remove-from-block',[App\Http\Controllers\AdminController::class, 'removeFromBlock']);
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
    //add new user
    Route::post('/admin/add-new-user-details',[App\Http\Controllers\AdminController::class, 'addNewUserDetails']);
    //verify the password when edit
    Route::post('/admin/verify_the_password',[App\Http\Controllers\AdminController::class, 'verifyThePassword']);
    //verify password for comply modal
    Route::post('/admin/verify-password-comply',[App\Http\Controllers\AdminController::class, 'verifyPasswordComply']);
    Route::post('/admin/verify-password-end-qual',[App\Http\Controllers\AdminController::class, 'verifyPasswordEndQual']);
    //save comply grades
    Route::post('/admin/save-comply-grades',[App\Http\Controllers\AdminController::class, 'saveComplyGrades']);
    //view subject completion list
    Route::get('/admin/subject-completions-list',[App\Http\Controllers\AdminController::class, 'view_subject_completion_list']);
    //datatable subject completion list
    Route::get('/admin/subject-completions',[App\Http\Controllers\AdminController::class, 'datatable_subject_completion_list']);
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
    //save changes diploma curriculum
    Route::post('/admin/save-changes-diploma-curriculum',[App\Http\Controllers\AdminController::class, 'saveChangesDiplomaCurriculumDetails']);
    //save changes diploma curriculum subject
    Route::post('/admin/save-changes-diploma-curriculum-subject',[App\Http\Controllers\AdminController::class, 'saveChangesDiplomaCurriculumSubjectDetails']);
    //save changes diploma curriculum subject offering
    Route::post('/admin/save-changes-diploma-curriculum-subject-offering',[App\Http\Controllers\AdminController::class, 'saveChangesDiplomaCurriculumSubjectOfferingDetails']);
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
    Route::post('/admin/reset-student-password',[App\Http\Controllers\AdminController::class, 'resetStudentPassword']);
    Route::post('/admin/reset-user-password',[App\Http\Controllers\AdminController::class, 'resetUserPassword']);

    //activate deactivate
    Route::post('/admin/activate_deactivate_trainer',[App\Http\Controllers\AdminController::class, 'activateDeactivateTrainer']);

    //activate deactivate TMC
    Route::post('/admin/activate_deactivate_tmc',[App\Http\Controllers\AdminController::class, 'activateDeactivateTMC']);

    //activate deactivate NTTC
    Route::post('/admin/activate_deactivate_nttc',[App\Http\Controllers\AdminController::class, 'activateDeactivateNTTC']);

    //activate deactivate trainer
    Route::post('/admin/activate_deactivate_assessor',[App\Http\Controllers\AdminController::class, 'activateDeactivateAssessor']);

    //activate deactivate user
    Route::post('/admin/activate_deactivate_user',[App\Http\Controllers\AdminController::class, 'activateDeactivateUser']);

    //activate deactivate diploma
    Route::post('/admin/activate_deactivate_diploma',[App\Http\Controllers\AdminController::class, 'activateDeactivateDiploma']);

    //remove curriculum subjects
    Route::post('/admin/remove_curriculum_subjects',[App\Http\Controllers\AdminController::class, 'removeCurriculumSubjects']);

    //remove curriculum subjects offering
    Route::post('/admin/remove_curriculum_subjects_offering',[App\Http\Controllers\AdminController::class, 'removeCurriculumSubjectsOffering']);

    //activate deactivate diploma
    Route::post('/admin/activate_deactivate_diploma_curriculum',[App\Http\Controllers\AdminController::class, 'activateDeactivateDiplomaCurriculum']);

    //remove enrolled subjects in registration
    Route::post('/admin/remove_Enrolled_Subject',[App\Http\Controllers\AdminController::class, 'removeEnrolledSubject']);

    //activate deactivate subject
    Route::post('/admin/activate_deactivate_subject',[App\Http\Controllers\AdminController::class, 'activateDeactivateSubject']);

    //approve student requested documents
    Route::post('/admin/approve_student_requested_docs',[App\Http\Controllers\AdminController::class, 'approveStudRequestedDocs']);

    //disapprove student requested documents
    Route::post('/admin/disapprove_student_requested_docs',[App\Http\Controllers\AdminController::class, 'disapproveStudRequestedDocs']);

    //mark as claimed
    Route::post('/admin/markas_claimed',[App\Http\Controllers\AdminController::class, 'markas_claimed']);


    //activate deactivate subject
    Route::post('/admin/activate_deactivate_qualification',[App\Http\Controllers\AdminController::class, 'activateDeactivateQualification']);

    //update offered subject grade
    Route::post('/admin/update_enrolled_subOffering_grade',[App\Http\Controllers\AdminController::class, 'updateEnrolledSubOffering_grade']);

    //activate deactivate trainer qualification
    Route::post('/admin/activate_deactivate_trainerqual',[App\Http\Controllers\AdminController::class, 'activateDeactivateTrainerQual']);

    //activate deactivate assessor qualification
    Route::post('/admin/activate_deactivate_assessorqual',[App\Http\Controllers\AdminController::class, 'activateDeactivateAssessorQual']);

    //activate deactivate qualification competency
    Route::post('/admin/activate_deactivate_qual_competency',[App\Http\Controllers\AdminController::class, 'activateDeactivateQualCompetency']);

    //activate deactivate qualification competency
    Route::post('/admin/approve_disapprove_request_edit_q',[App\Http\Controllers\AdminController::class, 'approveDisapproveRequestEdit']);

    //activate deactivate enrollee
    Route::post('/admin/activate_deactivate_qual_sched_enrollee',[App\Http\Controllers\AdminController::class, 'activateDeactivateQualSchedEnrollee']);

    //save changes individual grade
    Route::post('/admin/save_changes_grade',[App\Http\Controllers\AdminController::class, 'saveChangesIndividualGrade']);

    //save changes individual grade assessor
    Route::post('/admin/save_changes_grade_assessor',[App\Http\Controllers\AdminController::class, 'saveChangesIndividualGradeAssessor']);
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [App\Http\Controllers\StudentController::class, 'index'])->name('student.dashboard');
    Route::get('/student/profile', [App\Http\Controllers\StudentController::class, 'profile'])->name('student.profile');
    Route::post('/student/profile/update', [App\Http\Controllers\StudentController::class, 'updateProfile'])->name('student.profile.update');
    Route::post('/student/password/update', [App\Http\Controllers\StudentController::class, 'updatePassword'])->name('student.password.update');
    Route::get('/student/requested-docs', [App\Http\Controllers\StudentController::class, 'requested_docs'])->name('student.requested-docs');
    Route::get('/student/transcript', [App\Http\Controllers\StudentController::class, 'transcript'])->name('student.transcript');
    Route::get('/student/enrolled', [App\Http\Controllers\StudentController::class, 'enrolled'])->name('student.enrolled');
    Route::get('/student/viewgrades/{id}', [App\Http\Controllers\StudentController::class, 'viewgrades_list']);
    Route::post('/student/request_document',[App\Http\Controllers\StudentController::class, 'request_document']);
    Route::get('/requested-docs-datatables/{id}', [App\Http\Controllers\StudentController::class, 'datatable_requested_docs_list']);

    // Student-specific AJAX routes
    Route::post('/student/get-sem-sy-userlogged', [App\Http\Controllers\StudentController::class, 'getSemSyUserlogged']);
    Route::post('/student/set-sem-sy', [App\Http\Controllers\StudentController::class, 'setSemesterSy']);

    //save changes qualification competency
    Route::post('/student/save-changes-requested-documents',[App\Http\Controllers\StudentController::class, 'saveChangesRequestedDocumentsDetails']);

    Route::get('/student/enrolled-subjects-schs/{id}', [App\Http\Controllers\StudentController::class, 'datatable_studentenrolledsubjects_list']);
    Route::get('/student/enrolled-subjects', [App\Http\Controllers\StudentController::class, 'datatable_enrolled_subjects']);
});
Route::middleware(['auth', 'role:trainer'])->group(function () {
    Route::get('/trainer/dashboard', [App\Http\Controllers\TrainerController::class, 'index'])->name('trainer.dashboard');
    Route::get('/trainer/qualification', [App\Http\Controllers\TrainerController::class, 'qualification'])->name('trainer.qualification');
    Route::get('/trainer/qualification_schedules', [App\Http\Controllers\TrainerController::class, 'qualification_schedules'])->name('trainer.qualification_schedules');
    Route::get('/trainer/schedules', [App\Http\Controllers\TrainerController::class, 'schedules'])->name('trainer.schedules');
    Route::get('/trainer/schedules/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_schedules_list']);
    Route::get('/trainer/schedules/qualification/viewgrades/{id}/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_viewgrades_list']);
    Route::post('/trainer/schedules/qualification/input-grade', [App\Http\Controllers\TrainerController::class, 'saveEnrolleeGrades']);
    Route::get('/trainer/schedules/qualification/viewgrades/{id}/modal', [App\Http\Controllers\TrainerController::class, 'getEnrolleeGrades']);
    Route::get('/trainer/qualification/schedules', [App\Http\Controllers\TrainerController::class, 'datatable_qualificationschedule_list']);

    // Trainer-specific datatable routes
    Route::get('/trainer/tmc', [App\Http\Controllers\TrainerController::class, 'datatable_trainer_tmc_list']);
    Route::get('/trainer/qualifications', [App\Http\Controllers\TrainerController::class, 'datatable_trainer_qualifications_list']);
    Route::get('/trainer/nttc', [App\Http\Controllers\TrainerController::class, 'datatable_trainer_nttc_list']);

    // New trainer qualification schedule enrollee routes
    Route::get('/trainer/schedules/qualification/{id}', [App\Http\Controllers\TrainerController::class, 'view_trainerSchedules_enrollee']);
    Route::get('/trainer/schedules/qualification/{id}/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_trainerqualificationscheduleenrollee_list']);
    Route::get('/trainer/schedules/qualification/viewgrades/{id}', [App\Http\Controllers\TrainerController::class, 'view_student_grades']);
    Route::get('/trainer/schedules/qualification/viewgrades/{id}/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_viewgrades_list']);
    Route::get('/trainer/schedules/qualification/viewgrades/{id}/modal', [App\Http\Controllers\TrainerController::class, 'datatable_viewgrades_modal']);
    Route::post('/trainer/schedules/qualification/input-grade', [App\Http\Controllers\TrainerController::class, 'inputGrade']);
    Route::post('/trainer/save_changes_grade', [App\Http\Controllers\TrainerController::class, 'saveChangesIndividualGrade']);
    Route::post('/trainer/activate_deactivate_trainerqual', [App\Http\Controllers\TrainerController::class, 'activateDeactivateTrainerQual']);
    Route::post('/trainer/verify-password-end-qual', [App\Http\Controllers\TrainerController::class, 'verifyPasswordEndQual']);


    // Trainer-specific AJAX routes to avoid 403 errors
    //Route::post('/trainer/get-sem-sy-userlogged', [App\Http\Controllers\TrainerController::class, 'getSemSyUserlogged']);
    Route::post('/trainer/set-sem-sy', [App\Http\Controllers\TrainerController::class, 'setSemesterSy']);
    Route::post('/trainer/count-pending-requests', [App\Http\Controllers\TrainerController::class, 'countPendingRequests']);
    Route::get('/trainer/datatable/current-schedules', [App\Http\Controllers\TrainerController::class, 'datatable_current_schedules']);

    // New trainer navigation pages
    Route::get('/trainer/students', [App\Http\Controllers\TrainerController::class, 'students']);
    Route::get('/trainer/students/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_students_list']);
    Route::get('/trainer/student/credited-subjects/{id}', [App\Http\Controllers\TrainerController::class, 'getCreditedSubjects']);
    Route::get('/trainer/assessments', [App\Http\Controllers\TrainerController::class, 'assessments']);
    Route::get('/trainer/assessments/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_assessments_list']);
    Route::get('/trainer/grades', [App\Http\Controllers\TrainerController::class, 'grades']);
    Route::get('/trainer/grades/datatable', [App\Http\Controllers\TrainerController::class, 'datatable_grades_list']);
    Route::get('/trainer/my-qualifications', [App\Http\Controllers\TrainerController::class, 'my_qualifications']);
    Route::get('/trainer/profile', [App\Http\Controllers\TrainerController::class, 'trainer_profile']);
    Route::post('/trainer/profile/update', [App\Http\Controllers\TrainerController::class, 'update_trainer_profile']);
    Route::put('/trainer/password/update', [App\Http\Controllers\TrainerController::class, 'update_password'])->name('trainer.password.update');
    Route::get('/trainer/schedules/qualification/{id}',[App\Http\Controllers\TrainerController::class, 'view_trainerSchedules_enrollee']);
    Route::get('/trainer/trainerqualification/schedules/qualification/{id}', [App\Http\Controllers\TrainerController::class, 'datatable_trainerqualificationscheduleenrollee_list']);
    //Route::post('/count-pending-requests',[App\Http\Controllers\TrainerController::class, 'count_pending_request']);
    //get sem and sy of userlogged
    Route::post('/trainer/get-sem-sy-userlogged',[App\Http\Controllers\TrainerController::class, 'getSemSyUserlogged']);
    //Route::get('/trainer/schedules/qualification/viewgrades/{id}', [App\Http\Controllers\TrainerController::class, 'datatable_viewgrades_list']);
    /* // Route::get('/trainer/schedules/qualification/viewgrades/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list']);
    //input grade

   //save changes individual grade*/
   //assign assessor

   //Route::post('/admin/assign-assessor',[App\Http\Controllers\TrainerController::class, 'assignAssessor']);
   //Route::post('/trainer/save_changes_grade',[App\Http\Controllers\TrainerController::class, 'saveChangesIndividualGrade']);
   Route::post('/trainer/trainer/schedules/qualification/input-grade',[App\Http\Controllers\TrainerController::class, 'inputGrade']);
});
Route::middleware(['auth', 'role:assessor'])->group(function () {
    Route::get('/assessor/dashboard', [App\Http\Controllers\AssessorController::class, 'index'])->name('assessor.dashboard');
    Route::get('/assessor/recent-assessments', [App\Http\Controllers\AssessorController::class, 'getRecentAssessments'])->name('assessor.recent-assessments');
    Route::get('/assessor/students', [App\Http\Controllers\AssessorController::class, 'students'])->name('assessor.students');
    Route::get('/assessor/students/datatable', [App\Http\Controllers\AssessorController::class, 'datatable_students_list'])->name('assessor.students.datatable');
    Route::get('/assessor/students/{id}/grades', [App\Http\Controllers\AssessorController::class, 'view_student_grades'])->name('assessor.students.grades');
    Route::get('/assessor/schedules',[App\Http\Controllers\AssessorController::class, 'schedules']);
    Route::get('/assessor/assessorassessment/schedules', [App\Http\Controllers\AssessorController::class, 'datatable_schedule_list']);
    Route::get('/assessor/schedules/assessment/{id}', [App\Http\Controllers\AssessorController::class, 'assessment']);
    Route::get('/assessor/datatable-qualificationscheduleenrollee-list/{id}', [App\Http\Controllers\AssessorController::class, 'datatable_qualificationscheduleenrollee_list']);

    Route::get('/assessor/qualification', [App\Http\Controllers\AssessorController::class, 'qualification'])->name('assessor.qualification');
    Route::get('/assessor/assessornttc/{id}', [App\Http\Controllers\AssessorController::class, 'datatable_assessornttc_list']);
    Route::get('/assessor/assessorqualification/{id}', [App\Http\Controllers\AssessorController::class, 'datatable_assessorqualification_list']);
    Route::get('/assessor/assessortmc/{id}', [App\Http\Controllers\AssessorController::class, 'datatable_assessortmc_list']);

    // Assessor-specific dashboard routes
    Route::post('/assessor/count-pending-assessments', [App\Http\Controllers\AssessorController::class, 'count_pending_assessments']);
    Route::post('/assessor/get-sem-sy-userlogged', [App\Http\Controllers\AssessorController::class, 'getSemSyUserlogged']);
    Route::get('/assessor/display-qualifications', [App\Http\Controllers\AssessorController::class, 'displayAssessorQualifications']);
    Route::post('/assessor/assessor-info', [App\Http\Controllers\AssessorController::class, 'assessorInfo']);
    Route::post('/assessor/assessment-schedules', [App\Http\Controllers\AssessorController::class, 'assessorAssessmentSchedules']);
    Route::post('/assessor/set-sem-sy', [App\Http\Controllers\AssessorController::class, 'setSemesterSy']);
    Route::get('/assessor/analytics', [App\Http\Controllers\AssessorController::class, 'analyticsPage'])->name('assessor.analytics');
    Route::get('/assessor/analytics/data', [App\Http\Controllers\AssessorController::class, 'analyticsData'])->name('assessor.analytics.data');

    // New assessor routes
    Route::get('/assessor/profile', [App\Http\Controllers\AssessorController::class, 'profile'])->name('assessor.profile');
    Route::post('/assessor/profile/update', [App\Http\Controllers\AssessorController::class, 'update_assessor_profile'])->name('assessor.profile.update');
    Route::put('/assessor/password/update', [App\Http\Controllers\AssessorController::class, 'update_password'])->name('assessor.password.update');
    Route::get('/assessor/profile/photo', [App\Http\Controllers\AssessorController::class, 'get_profile_photo'])->name('assessor.profile.photo');

    // Grade management routes
    Route::get('/assessor/view-grades', [App\Http\Controllers\AssessorController::class, 'getGrades']);
    Route::post('/assessor/save-individual-grade', [App\Http\Controllers\AssessorController::class, 'saveIndividualGrade']);
});

Route::middleware(['auth', 'role:assessment_office'])->group(function () {
    // Dashboard
    Route::get('/assessment-office/dashboard', [App\Http\Controllers\AssessmentOfficeController::class, 'index'])->name('assessment_office.dashboard');

    // Assessments - Trainer List
    Route::get('/assessment-office/assessments', [App\Http\Controllers\AssessmentOfficeController::class, 'assessments'])->name('assessment_office.assessments');
    Route::get('/assessment-office/trainer-list', [App\Http\Controllers\AssessmentOfficeController::class, 'getTrainerList'])->name('assessment_office.trainer_list');

    // Trainer Schedules
    Route::get('/assessment-office/trainer/schedules/{id}', [App\Http\Controllers\AssessmentOfficeController::class, 'viewTrainerSchedules'])->name('assessment_office.trainer.schedules');
    Route::get('/assessment-office/trainerqualification/schedules/{id}', [App\Http\Controllers\AssessmentOfficeController::class, 'getTrainerQualificationSchedules'])->name('assessment_office.trainer.qualification_schedules');

    // Trainer Schedule Enrollees
    Route::get('/assessment-office/trainer/schedules/qualification/{id}', [App\Http\Controllers\AssessmentOfficeController::class, 'viewTrainerSchedulesEnrollee'])->name('assessment_office.trainer.schedules.enrollee');
    Route::get('/assessment-office/trainer/schedules/qualification/{id}/datatable', [App\Http\Controllers\AssessmentOfficeController::class, 'getTrainerQualificationScheduleEnrollees'])->name('assessment_office.trainer.schedules.enrollee.datatable');

    // Assessor Management
    Route::get('/assessment-office/list-assessor', [App\Http\Controllers\AssessmentOfficeController::class, 'dropdown_assessor_list'])->name('assessment_office.list_assessor');
    Route::post('/assessment-office/assign-assessor', [App\Http\Controllers\AssessmentOfficeController::class, 'assignAssessor'])->name('assessment_office.assign_assessor');

    // Assessor Grades Management
    Route::get('/assessment-office/trainer/schedules/qualification/viewgrades_assessor/{id}', [App\Http\Controllers\AdminController::class, 'datatable_viewgrades_list_assessor'])->name('assessment_office.viewgrades_assessor');
    Route::post('/assessment-office/trainer/schedules/qualification/input-grade-assessor', [App\Http\Controllers\AdminController::class, 'inputGradeAssessor'])->name('assessment_office.input_grade_assessor');

    // Qualification Schedule Management
    Route::post('/assessment-office/dropdownsubject', [App\Http\Controllers\AssessmentOfficeController::class, 'dropdownsubject'])->name('assessment_office.dropdownsubject');
    Route::post('/assessment-office/add-new-trainers-qualification-schedule-details', [App\Http\Controllers\AssessmentOfficeController::class, 'addNewTrainerQualScheduleDetails'])->name('assessment_office.add_trainer_qual_schedule');

    // Profile
    Route::get('/assessment-office/profile', [App\Http\Controllers\AssessmentOfficeController::class, 'profile'])->name('assessment_office.profile');
    Route::post('/assessment-office/profile/update', [App\Http\Controllers\AssessmentOfficeController::class, 'updateProfile'])->name('assessment_office.profile.update');
    Route::post('/assessment-office/password/update', [App\Http\Controllers\AssessmentOfficeController::class, 'updatePassword'])->name('assessment_office.password.update');

    // Semester and School Year
    Route::post('/assessment-office/get-sem-sy-userlogged', [App\Http\Controllers\AssessmentOfficeController::class, 'getSemSyUserlogged'])->name('assessment-office.get-sem-sy');
    Route::post('/assessment-office/set-sem-sy', [App\Http\Controllers\AssessmentOfficeController::class, 'setSemesterSy'])->name('assessment-office.set-sem-sy');
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/profile', [App\Http\Controllers\ProfileController::class, 'profile'])->name('profile');
    Route::post('/admin/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/profile/password/update', [App\Http\Controllers\ProfileController::class, 'updateProfilePassword'])->name('admin.profile.password.update');
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/destroy', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/update-profile-password', [App\Http\Controllers\ProfileController::class, 'updateProfilePassword']);

    // App Settings Routes
    Route::get('/admin/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('admin.settings');
    Route::post('/admin/settings/update', [App\Http\Controllers\SettingsController::class, 'update'])->name('admin.settings.update');
    Route::get('/admin/settings/all', [App\Http\Controllers\SettingsController::class, 'getAllSettings'])->name('admin.settings.all');
    Route::get('/admin/settings/{key}', [App\Http\Controllers\SettingsController::class, 'getSetting'])->name('admin.settings.get');
});
Route::get('/reset-password/{id}', [App\Http\Controllers\ProfileController::class, 'resetPassword']);
Route::post('/profile/update-password', [App\Http\Controllers\ProfileController::class, 'updatePassword']);
Route::post('/profile/request-password', [App\Http\Controllers\ProfileController::class, 'requestPassword']);


require __DIR__.'/auth.php';
