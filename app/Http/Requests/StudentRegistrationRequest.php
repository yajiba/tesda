<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRegistrationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->route('step') && $this->route('step') != 2) {
            return;
        }
        $parts = $this->only(['street', 'add_barangay', 'add_city', 'add_province']);
        $postal = $this->input('postal');
        $parts[] = 'Philippines '.(is_string($postal) ? $postal : '');
        $this->merge(['full_address' => implode(', ', array_filter($parts, 'is_string'))]);
    }

    public function rules(): array
    {
        $step = $this->route('step');
        $id = $this->routeIs('student.store') ? null : $this->input('id');
        $rules = ['id' => [$this->routeIs('student.save') ? 'required' : 'nullable', 'integer',
            Rule::exists('users', 'id')->where('roles_id', 4)]];
        $studentId = is_numeric($id) ? (int) $id : 0;

        foreach (config('registration.steps') as $number => $sections) {
            if ($step && $number != $step) {
                continue;
            }
            foreach ($sections as $fields) {
                foreach ($fields as $key => $field) {
                    $rules[$key] = [($field[2] ?? false) ? 'nullable' : 'required', 'string', 'max:255'];
                    if ($field[1] === 'year') {
                        $rules[$key] = [($field[2] ?? false) ? 'nullable' : 'required', 'digits:4', 'integer', 'between:1900,'.date('Y')];
                    }
                    if ($field[1] === 'select') {
                        $rules[$key][] = Rule::in(config("registration.options.$key"));
                    }
                    if ($field[1] === 'location') {
                        $parent = str_starts_with($key, 'birth_') ? 'birth_' : '';
                        $ncr = $this->input($parent.'region') === '130000000';
                        $province = str_ends_with($key, 'province');
                        $rules[$key] = [$province && $ncr ? 'prohibited' : 'required', 'nullable', 'digits:9'];
                        if (!str_ends_with($key, 'region')) {
                            [$name, $length] = $key === 'barangay' ? ['city', 6] :
                                ($province || $ncr ? ['region', 2] : ['province', 4]);
                            $code = $this->input($parent.$name);
                            $rules[$key][] = 'starts_with:'.substr(is_string($code) ? $code : '', 0, $length);
                        }
                    }
                }
            }
        }

        if (!$step || $step == 1) {
            foreach (['fname', 'mname', 'lname'] as $key) {
                $rules[$key][] = "regex:/^[\p{L}\s.'-]+$/u";
            }
            $rules['uli'][] = Rule::unique('user_profile', 'uli')->ignore($studentId, 'user_id');
            $rules['birthdate'] = ['required', 'date_format:Y-m-d', 'before_or_equal:today'];
            $rules['photo'] = ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'];
            $rules['remove_photo'] = ['nullable', 'boolean'];
        }
        if (!$step || $step == 2) {
            $rules['mobile'] = ['required', 'regex:/^9[0-9]{9}$/'];
            $rules['email'][] = 'email';
            $rules['email'][] = 'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/u';
            $rules['email'][] = Rule::unique('users', 'email')->ignore($studentId);
            $rules['add_province'] = ['required_unless:region,130000000', 'nullable', 'string', 'max:255'];
            foreach (['add_region', 'add_city', 'add_barangay', 'full_address'] as $key) {
                $rules[$key] = ['required', 'string', 'max:255'];
            }
        }
        if (!$step || $step == 4) {
            foreach (['classifications' => 'classifications', 'submitted_documents' => 'documents'] as $field => $table) {
                $rules[$field] = ['required', 'array', 'min:1', Rule::exists($table, 'id')];
                $rules[$field.'.*'] = ['integer', 'distinct'];
            }
            foreach (['remarks', 'other_class_desc', 'other_doc_desc', 'doc_tor_desc', 'doc_note_desc'] as $key) {
                $rules[$key] = ['nullable', 'string', 'max:16000'];
            }
        }
        if (!$step) {
            $rules['credited_subjects'] = ['nullable', 'array', Rule::exists('subjects', 'id')->where('subj_status', 1)];
            $rules['credited_subjects.*'] = ['integer', 'distinct'];
            $rules['grades'] = ['nullable', 'array'];
            $rules['grades.*'] = ['required', 'integer', 'between:1,5'];
            $rules['credit_source'] = ['nullable', 'string', 'max:255'];
            $rules['credit_remarks'] = ['nullable', 'string', 'max:16000'];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $data = $validator->getData();
            if (!$this->route('step') || $this->route('step') == 1) {
                $existing = User::where('fname', $data['fname'])->where('lname', $data['lname'])
                    ->where('mname', $data['mname'] ?? null);
                if (!$this->routeIs('student.store') && $this->filled('id')) {
                    $existing->where('id', '!=', $data['id']);
                }
                if ($existing->exists()) {
                    $validator->errors()->add('fname', 'A user with this name already exists.');
                }
            }
            if ($this->route('step')) {
                return;
            }
            foreach ($data['credited_subjects'] ?? [] as $subject) {
                if (!isset($data['grades'][$subject])) {
                    $validator->errors()->add('credited_subjects', 'Enter a grade for every new subject.');
                    break;
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'mobile.regex' => 'Enter 10 digits beginning with 9 after +63.',
            'uli.unique' => 'This ULI is already registered.',
            'classifications.required' => 'Select at least one classification.',
            'submitted_documents.required' => 'Select at least one received document.',
            'grades.*.integer' => 'Enter a whole number from 1 to 5.',
            'grades.*.between' => 'Enter a grade from 1 to 5.',
            'grades.*.required' => 'Enter a grade for this subject.',
            '*.starts_with' => 'Select a location within the chosen area.',
        ];
    }
}
