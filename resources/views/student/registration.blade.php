<x-app-layout>
    @php
        $title = $student ? 'Edit Student' : 'Add New Student';
        $profile = $student?->profile;
        $steps = [
            1 => ['Personal information', 'Enter the learner’s identity and place of birth.'],
            2 => ['Contact & address', 'Provide contact details, mailing address and guardian information.'],
            3 => ['Education', 'Record schools attended and attainment before training.'],
            4 => ['Classification & documents', 'Select applicable classifications and record documents received.'],
            5 => ['Credits & review', 'Add any transferred credits and check the information before saving.'],
        ];
    @endphp
    <x-slot name="pageTitle">{{ $title }}</x-slot>
    <link rel="stylesheet" href="{{ asset('assets/css/registration.css') }}">
    <main class="registration" id="registration">
        <nav aria-label="Breadcrumb"><a href="{{ route('student.list') }}">Students</a> / {{ $student ? $title : 'Add Student' }}</nav>
        <h1>{{ $title }}</h1>
        <p>{{ $student ? 'Update the student record. You can save changes from any section.' : 'Complete the student registration information.' }}</p>
        <form method="post" enctype="multipart/form-data" novalidate action="{{ route($student ? 'student.save' : 'student.store') }}"
            data-validate="{{ url('/admin/students/validate') }}" data-subjects="{{ url('/list-subjects') }}">
            @csrf
            @if($student)<input type="hidden" name="id" value="{{ $student->id }}">@endif
            <div class="reg-layout">
                <aside>
                    <div class="reg-progress">
                        <strong>Registration steps</strong>
                        <span id="reg-position" aria-live="polite">Step 1 of 5</span>
                        <progress aria-label="Registration progress" max="5" value="1"></progress>
                        <nav aria-label="Registration steps">
                            @foreach($steps as $number => [$name])
                                <button type="button" data-go="{{ $number }}"><span>{{ $number }}</span>{{ $name }}</button>
                            @endforeach
                        </nav>
                    </div>
                </aside>
                <div class="reg-body">
                    <div id="reg-message" role="alert" tabindex="-1"></div>
                    @foreach($steps as $number => [$name, $description])
                        <section data-step="{{ $number }}" @if($number !== 1) hidden @endif>
                            <h2 tabindex="-1">{{ $name }}</h2>
                            <p>{{ $description }} @if($number < 4) * Required @endif</p>
                            @if($number === 1)
                                <div class="reg-photo" data-field="photo" data-label="Profile photo">
                                    <img width="84" height="84" alt="Profile preview" data-default="{{ asset('assets/media/users/blank.png') }}"
                                        src="{{ $profile?->photo ?: asset('assets/media/users/blank.png') }}">
                                    <div>
                                        <label for="reg-photo">Profile photo</label>
                                        <input id="reg-photo" type="file" name="photo" accept="image/jpeg,image/png" aria-describedby="photo-help reg-photo-error">
                                        <input type="hidden" name="remove_photo" value="0">
                                        <button type="button" data-upload>{{ $profile?->photo ? 'Replace photo' : 'Upload photo' }}</button>
                                        <button type="button" data-remove @if(!$profile?->photo) hidden @endif>Remove photo</button>
                                        <p id="photo-help">JPG or PNG, up to 2 MB</p>
                                        <div class="reg-error" id="reg-photo-error"></div>
                                    </div>
                                </div>
                            @endif
                            @foreach(config("registration.steps.$number", []) as $heading => $fields)
                                <div class="reg-section" data-summary="{{ $heading }}">
                                    @if($heading !== ucfirst($name) && $number !== 4)<h3>{{ $heading }}</h3>@endif
                                    <div class="reg-grid {{ $heading === 'Educational background' ? 'reg-schools' : '' }}">
                                        @foreach($fields as $key => $field)
                                            <x-registration.field :name="$key" :field="$field"
                                                :value="$student?->getAttribute($key) ?? $profile?->getAttribute($key)"
                                                :saved="$profile?->getAttribute('add_'.$key)"
                                                :options="$lists[$key] ?? config('registration.options.'.$key, [])" />
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                            @if($number === 5)
                                <div class="reg-section" data-summary="Credited subjects">
                                    <h3>Credited subjects</h3>
                                    @foreach($credits as $credit)
                                        <p data-existing="{{ $credit->subjectID }}">
                                            <strong>{{ $credit->subj_code }} {{ $credit->subj_description }}</strong>
                                            · Grade {{ $credit->grade }} · {{ $credit->source }} {{ $credit->semester }} {{ $credit->sy }} {{ $credit->remarks }}
                                        </p>
                                    @endforeach
                                    @if(count($credits))<p>Manage existing credits from the student list. Saving here keeps them intact.</p>@endif
                                    <x-registration.field name="credited_subjects" :field="['Search subjects by code or title', 'subjects', true]" />
                                    <div id="reg-grades" class="reg-grid"></div>
                                    <div id="reg-credit-details" class="reg-grid" hidden>
                                        <x-registration.field name="credit_source" :field="['Source', 'text', true]" value="Transfer" />
                                        <x-registration.field name="credit_remarks" :field="['Credit remarks', 'textarea', true]" />
                                    </div>
                                </div>
                                <h3>Registration review</h3>
                                <div id="reg-review"></div>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
            <footer>
                <a href="{{ route('student.list') }}">Cancel</a>
                <button type="button" data-back hidden>Back</button>
                <button type="button" data-next class="{{ $student ? '' : 'reg-primary' }}">Next</button>
                <button type="submit" class="reg-primary" @if(!$student) hidden @endif>{{ $student ? 'Save Changes' : 'Save Student' }}</button>
            </footer>
        </form>
    </main>
    @push('scripts')
        <script src="{{ asset('assets/js/pages/registration.js') }}"></script>
    @endpush
</x-app-layout>
