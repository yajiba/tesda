<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExternalStudentService
{
    public const STUDENT_ROLE_ID = 4;

    public function create(array $data): User
    {
        $payload = $this->validate($data);

        $this->assertNotDuplicate($payload);

        return DB::transaction(function () use ($payload) {
            $user = User::create([
                'fname' => $payload['fname'],
                'mname' => $payload['mname'] ?? null,
                'lname' => $payload['lname'],
                'ext' => $payload['ext'] ?? null,
                'email' => $payload['email'],
                'password' => Hash::make($payload['password'] ?? $payload['lname']),
                'roles_id' => self::STUDENT_ROLE_ID,
                'status' => $payload['status'] ?? 1,
            ]);

            Profile::create($this->buildProfileAttributes($payload, $user->id));

            return $user->load('profile');
        });
    }

    public function updateByUli(string $uli, array $data): User
    {
        $user = $this->findByUli($uli);

        if (!$user) {
            throw ValidationException::withMessages([
                'uli' => ['Student not found.'],
            ]);
        }

        $data['uli'] = $uli;
        $payload = $this->validate($data, $user->id, $uli);

        return DB::transaction(function () use ($user, $payload) {
            $user->update([
                'fname' => $payload['fname'],
                'mname' => $payload['mname'] ?? null,
                'lname' => $payload['lname'],
                'ext' => $payload['ext'] ?? null,
                'email' => $payload['email'],
            ]);

            if (!empty($payload['password'])) {
                $user->update(['password' => Hash::make($payload['password'])]);
            }

            $profile = $user->profile;
            $profileAttributes = $this->buildProfileAttributes($payload, $user->id, false);

            if ($profile) {
                $profile->update($profileAttributes);
            } else {
                Profile::create($profileAttributes);
            }

            return $user->fresh()->load('profile');
        });
    }

    public function findByUli(string $uli): ?User
    {
        return User::query()
            ->where('roles_id', self::STUDENT_ROLE_ID)
            ->whereHas('profile', fn ($q) => $q->where('uli', $uli))
            ->with('profile')
            ->first();
    }

    public function formatStudent(User $user): array
    {
        $profile = $user->profile;

        return [
            'id' => $user->id,
            'fname' => $user->fname,
            'mname' => $user->mname,
            'lname' => $user->lname,
            'ext' => $user->ext,
            'email' => $user->email,
            'roles_id' => $user->roles_id,
            'status' => $user->status,
            'profile' => $profile ? $this->formatProfile($profile) : null,
        ];
    }

    private function formatProfile(Profile $profile): array
    {
        return [
            'uli' => $profile->uli,
            'mobile' => $profile->mobile,
            'tel' => $profile->tel,
            'gender' => $profile->gender,
            'civil_status' => $profile->civil_status,
            'nationality' => $profile->nationality,
            'birthdate' => $profile->birthdate,
            'birth_region' => $profile->birth_region,
            'birth_province' => $profile->birth_province,
            'birth_city' => $profile->birth_city,
            'birth_postal' => $profile->birth_postal,
            'guardian_name' => $profile->guardian_name,
            'educational_att' => $profile->educational_att,
            'last_school_att' => $profile->last_school_att,
            'last_school_att_year' => $profile->last_school_att_year,
            'elementary' => $profile->elementary,
            'elem_year_graduated' => $profile->elem_year_graduated,
            'highschool' => $profile->highschool,
            'high_year_graduated' => $profile->high_year_graduated,
            'classifications' => $profile->classifications,
            'submitted_documents' => $profile->submitted_documents,
            'remarks' => $profile->remarks,
            'ip_ethnicity' => $profile->ip_ethnicity,
        ];
    }

    private function validate(array $data, ?int $userId = null, ?string $lookupUli = null): array
    {
        $profileId = $lookupUli
            ? Profile::where('uli', $lookupUli)->value('id')
            : null;

        $validator = Validator::make($data, [
            'fname' => 'required|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'required|string|max:255',
            'ext' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password' => 'nullable|string|min:6',
            'status' => 'nullable|integer|in:0,1',
            'uli' => ['required', 'string', 'max:255', Rule::unique('user_profile', 'uli')->ignore($profileId)],
            'mobile' => 'nullable|string|max:20',
            'tel' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:50',
            'civil_status' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:100',
            'birthdate' => 'nullable|string|max:50',
            'birth_region' => 'nullable|string|max:255',
            'birth_province' => 'nullable|string|max:255',
            'birth_city' => 'nullable|string|max:255',
            'birth_postal' => 'nullable|string|max:50',
            'guardian_name' => 'nullable|string|max:255',
            'educational_att' => 'nullable|string|max:255',
            'last_school_att' => 'nullable|string|max:255',
            'last_school_att_year' => 'nullable|string|max:50',
            'highschool' => 'nullable|string|max:255',
            'high_year_graduated' => 'nullable',
            'elementary' => 'nullable|string|max:255',
            'elem_year_graduated' => 'nullable',
            'classifications' => 'nullable',
            'submitted_documents' => 'nullable',
            'other_class_desc' => 'nullable|string',
            'other_doc_desc' => 'nullable|string',
            'doc_tor_desc' => 'nullable|string',
            'doc_note_desc' => 'nullable|string',
            'remarks' => 'nullable|string',
            'ip_ethnicity' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    private function assertNotDuplicate(array $payload): void
    {
        if (User::where('fname', $payload['fname'])
            ->where('lname', $payload['lname'])
            ->where('mname', $payload['mname'] ?? null)
            ->where('roles_id', self::STUDENT_ROLE_ID)
            ->exists()) {
            throw ValidationException::withMessages([
                'user' => ['A student with the same name already exists.'],
            ]);
        }
    }

    private function buildProfileAttributes(array $payload, int $userId, bool $includeAddressDefaults = true): array
    {
        $attributes = [
            'user_id' => $userId,
            'uli' => $payload['uli'],
            'mobile' => $payload['mobile'] ?? '0000000000',
            'tel' => $payload['tel'] ?? null,
            'gender' => $payload['gender'] ?? 'N/A',
            'civil_status' => $payload['civil_status'] ?? 'N/A',
            'nationality' => $payload['nationality'] ?? 'Filipino',
            'photo' => null,
            'birthdate' => $payload['birthdate'] ?? '1990-01-01',
            'birth_region' => $payload['birth_region'] ?? 'N/A',
            'birth_province' => $payload['birth_province'] ?? 'N/A',
            'birth_city' => $payload['birth_city'] ?? 'N/A',
            'birth_postal' => $payload['birth_postal'] ?? 'N/A',
            'guardian_name' => $payload['guardian_name'] ?? 'N/A',
            'educational_att' => $payload['educational_att'] ?? 'N/A',
            'last_school_att' => $payload['last_school_att'] ?? null,
            'last_school_att_year' => $payload['last_school_att_year'] ?? null,
            'highschool' => $payload['highschool'] ?? 'N/A',
            'high_year_graduated' => (int) ($payload['high_year_graduated'] ?? 1990),
            'elementary' => $payload['elementary'] ?? 'N/A',
            'elem_year_graduated' => (int) ($payload['elem_year_graduated'] ?? 1990),
            'classifications' => $this->normalizeJsonField($payload['classifications'] ?? '[]'),
            'submitted_documents' => $this->normalizeJsonField($payload['submitted_documents'] ?? '[]'),
            'other_class_desc' => $payload['other_class_desc'] ?? null,
            'other_doc_desc' => $payload['other_doc_desc'] ?? null,
            'doc_tor_desc' => $payload['doc_tor_desc'] ?? null,
            'doc_note_desc' => $payload['doc_note_desc'] ?? null,
            'remarks' => $payload['remarks'] ?? null,
            'ip_ethnicity' => $payload['ip_ethnicity'] ?? null,
        ];

        if ($includeAddressDefaults) {
            $attributes = array_merge($attributes, [
                'street' => 'N/A',
                'barangay' => 'N/A',
                'region' => 'N/A',
                'province' => 'N/A',
                'city' => 'N/A',
                'postal' => 'N/A',
                'add_region' => 'N/A',
                'add_province' => 'N/A',
                'add_city' => 'N/A',
                'add_barangay' => 'N/A',
                'full_address' => 'N/A',
                'guardian_address' => 'N/A',
            ]);
        }

        return $attributes;
    }

    private function normalizeJsonField($value): string
    {
        if (is_array($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }
}
