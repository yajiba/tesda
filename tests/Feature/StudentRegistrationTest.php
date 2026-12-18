<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'registration_test', 'database.connections.registration_test' =>
            ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::statement('CREATE TABLE roles (id INTEGER PRIMARY KEY, name TEXT)');
        DB::statement("INSERT INTO roles VALUES (1,'admin'),(4,'student')");
        DB::statement('CREATE TABLE users (id INTEGER PRIMARY KEY, roles_id INTEGER, email TEXT, fname TEXT, mname TEXT, lname TEXT, ext TEXT, password TEXT, status INTEGER, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE user_profile (id INTEGER PRIMARY KEY, '.implode(' TEXT, ', (new Profile)->getFillable()).' TEXT, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE credited_subjects (id INTEGER PRIMARY KEY, user_id INTEGER, subjectID INTEGER, grade INTEGER, source TEXT, remarks TEXT, semester TEXT, sy TEXT, processed_by INTEGER, status INTEGER, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE subjects (id INTEGER PRIMARY KEY, subj_status INTEGER, subj_code TEXT, subj_description TEXT)');
        DB::statement("INSERT INTO subjects VALUES (1,1,'ENG','English')");
        foreach (['classifications', 'documents'] as $table) {
            DB::statement("CREATE TABLE $table (id INTEGER PRIMARY KEY, name TEXT)");
            DB::table($table)->insert(['id' => 1, 'name' => 'Example']);
        }
        $this->actingAs(User::create(['roles_id' => 1, 'fname' => 'Admin']));
    }

    private function details(): array
    {
        return [
            'fname' => 'Sample', 'lname' => 'Learner', 'email' => 'sample@example.test',
            'uli' => 'TEST-1', 'gender' => 'Female', 'civil_status' => 'Single', 'birthdate' => '2000-01-01',
            'nationality' => 'Filipino', 'birth_region' => '130000000', 'birth_city' => '133900000',
            'birth_postal' => '1000', 'mobile' => '9123456789', 'street' => 'Sample Street',
            'region' => '110000000', 'province' => '112500000', 'city' => '112501000',
            'barangay' => '112501001', 'postal' => '8200', 'add_region' => 'Region XI',
            'add_province' => 'Davao Oriental', 'add_city' => 'City', 'add_barangay' => 'Barangay',
            'full_address' => 'Sample Street, Barangay, City', 'guardian_name' => 'Guardian',
            'guardian_address' => 'Sample Street', 'elementary' => 'Elementary', 'elem_year_graduated' => '2012',
            'highschool' => 'High School', 'high_year_graduated' => '2018', 'educational_att' => 'High School Graduate',
            'classifications' => ['1'], 'submitted_documents' => ['1'],
        ];
    }

    public function test_validation_and_permissions(): void
    {
        $this->postJson('/admin/students/validate/1', $this->details())->assertNoContent();
        $this->assertDatabaseCount('user_profile', 0);
        $this->postJson('/admin/add-new-student-details', [
            'birthdate' => '2099-12-31', 'email' => 'bad', 'mobile' => '12', 'city' => '130000000',
            'elem_year_graduated' => '2100', 'submitted_documents' => [], 'classifications' => ['999'],
            'credited_subjects' => ['1','1'], 'photo' => UploadedFile::fake()->create('bad.txt', 10),
        ] + $this->details())->assertJsonValidationErrors(['birthdate','email','mobile','city',
            'elem_year_graduated','submitted_documents','classifications','credited_subjects.0','photo']);
        $this->assertDatabaseCount('users', 1);
        $this->actingAs(User::create(['roles_id' => 4]));
        foreach (['/students', '/admin/students/create', '/admin/student/1'] as $url) {
            $this->getJson($url)->assertForbidden();
        }
        $this->postJson('/admin/add-new-student-details', $this->details())->assertForbidden();
    }

    public function test_each_step_is_read_only_and_the_final_request_is_validated_again(): void
    {
        foreach (range(1, 4) as $step) {
            $this->postJson('/admin/students/validate/'.$step, $this->details())->assertNoContent();
        }
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('user_profile', 0);
        $this->postJson('/admin/add-new-student-details', [
            'photo' => UploadedFile::fake()->image('large.jpg')->size(2049),
            'gender' => '', 'civil_status' => '', 'uli' => '', 'educational_att' => 'Unknown',
            'credited_subjects' => ['1'], 'grades' => [1 => 6],
        ] + $this->details())->assertJsonValidationErrors([
            'photo', 'gender', 'civil_status', 'uli', 'educational_att', 'grades.1',
        ]);
        $this->postJson('/admin/edit-student-details', ['id' => 1] + $this->details())
            ->assertJsonValidationErrors('id');
        $this->assertDatabaseCount('user_profile', 0);
    }

    public function test_edit_rejects_another_students_uli_and_keeps_the_original_record(): void
    {
        $this->postJson('/admin/add-new-student-details', $this->details())->assertOk();
        $second = ['fname' => 'Another', 'email' => 'second@example.test', 'uli' => 'TEST-2'] + $this->details();
        $this->postJson('/admin/add-new-student-details', $second)->assertOk();
        $id = Profile::where('uli', 'TEST-2')->value('user_id');
        $this->postJson('/admin/edit-student-details', ['id' => $id, 'uli' => 'TEST-1'] + $second)
            ->assertJsonValidationErrors('uli');
        $this->assertDatabaseHas('user_profile', ['user_id' => $id, 'uli' => 'TEST-2']);
    }

    public function test_registration_and_edit_preserve_existing_credits_and_photo(): void
    {
        $details = $this->details();
        $credit = ['credited_subjects' => ['1'], 'grades' => [1 => 2]];
        $this->postJson('/admin/add-new-student-details', $details + $credit +
            ['photo' => UploadedFile::fake()->image('test.png')])->assertOk();
        $profile = Profile::firstOrFail();
        $this->assertStringStartsWith('data:image/png;base64,', $profile->photo);
        $this->assertSame('["1"]', $profile->classifications);
        $this->assertSame('["1"]', $profile->submitted_documents);
        $this->assertDatabaseHas('credited_subjects', ['grade' => 2, 'user_id' => $profile->user_id, 'processed_by' => 1]);
        $this->postJson('/admin/students/validate/1', ['fname' => 'Another'] + $details)->assertJsonValidationErrors('uli');
        $details['id'] = $profile->user_id;
        $this->postJson('/admin/edit-student-details', ['fname' => 'Changed'] + $details + $credit)
            ->assertJsonValidationErrors('credited_subjects');
        $this->assertDatabaseMissing('users', ['fname' => 'Changed']);
        $this->postJson('/admin/edit-student-details', $details)->assertOk();
        $this->assertSame($profile->photo, $profile->fresh()->photo);
        $this->postJson('/admin/edit-student-details', $details + ['photo' => UploadedFile::fake()->image('new.jpg')])->assertOk();
        $this->assertStringStartsWith('data:image/jpeg;base64,', $profile->fresh()->photo);
        $this->postJson('/admin/edit-student-details', $details + ['remove_photo' => '1'])->assertOk();
        $this->assertNull($profile->fresh()->photo);
        $this->assertDatabaseCount('credited_subjects', 1);
    }
}
