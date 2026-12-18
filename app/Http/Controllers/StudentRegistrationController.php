<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRegistrationRequest;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentRegistrationController extends Controller
{
    public function form(?int $id = null)
    {
        $student = $id ? User::with('profile')->where('roles_id', 4)->findOrFail($id) : null;
        $credits = $student ? DB::table('credited_subjects as c')
            ->leftJoin('subjects as s', 's.id', '=', 'c.subjectID')
            ->where('c.user_id', $id)->where('c.status', 1)
            ->get(['c.subjectID', 'c.grade', 'c.source', 'c.remarks', 'c.sy', 'c.semester', 's.subj_code', 's.subj_description']) : [];

        return response()->view('student.registration', [
            'student' => $student,
            'credits' => $credits,
            'lists' => [
                'classifications' => Classification::pluck('name', 'id'),
                'submitted_documents' => Document::pluck('name', 'id'),
            ],
        ])->header('Cache-Control', 'private, no-store');
    }

    public function validateStep(StudentRegistrationRequest $request)
    {
        return response()->noContent();
    }

    public function save(StudentRegistrationRequest $request)
    {
        $data = $request->validated();
        $editing = $request->routeIs('student.save');
        DB::transaction(function () use ($data, $editing, $request) {
            $account = Arr::only($data, ['fname', 'mname', 'lname', 'ext', 'email']);
            if ($editing) {
                $student = User::where('roles_id', 4)->lockForUpdate()->findOrFail($data['id']);
                $student->update($account);
            } else {
                $student = User::create($account + [
                    'roles_id' => 4, 'status' => 1, 'password' => Hash::make($account['lname']),
                ]);
            }

            $profile = $student->profile()->firstOrNew();
            $values = Arr::only($data, $profile->getFillable());
            foreach (['classifications', 'submitted_documents'] as $key) {
                $values[$key] = json_encode(array_values(array_map('strval', $data[$key])));
            }
            unset($values['photo']);
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $values['photo'] = 'data:'.$file->getMimeType().';base64,'.base64_encode($file->get());
            } elseif ($request->boolean('remove_photo')) {
                $values['photo'] = null;
            }
            $profile->fill($values);
            $student->profile()->save($profile);

            // Existing credits are managed separately. Only append explicitly selected subjects.
            $subjects = $data['credited_subjects'] ?? [];
            if ($subjects && DB::table('credited_subjects')->where('user_id', $student->id)
                ->where('status', 1)->whereIn('subjectID', $subjects)->exists()) {
                throw ValidationException::withMessages(['credited_subjects' => 'A selected subject is already credited.']);
            }
            foreach ($subjects as $subject) {
                DB::table('credited_subjects')->insert([
                    'user_id' => $student->id, 'subjectID' => $subject, 'grade' => $data['grades'][$subject],
                    'source' => $data['credit_source'] ?? 'Transfer', 'remarks' => $data['credit_remarks'] ?? null,
                    'processed_by' => $request->user()->id, 'status' => 1,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        });

        $request->session()->flash('student_saved', $editing ? 'Student details updated.' : 'Student registered.');
        return response()->json(['redirect' => route('student.list')]);
    }
}
