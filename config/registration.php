<?php

return [
    'options' => [
        'gender' => ['Male', 'Female'],
        'civil_status' => ['Single', 'Married', 'Separated', 'Widowed'],
        'educational_att' => [
            'No Grade Completed',
            'Elementary Undergraduate',
            'Elementary Graduate',
            'High School Undergraduate',
            'High School Graduate',
            'Junior High(K-12)',
            'Senior High(K-12)',
            'Post-Secondary Non-Teriary/Technical Vocational Course Undergraduate',
            'Post-Secondary Non-Teriary/Technical Vocational Course Graduate',
            'College Undergraduate',
            'College Graduate',
            'Master',
            'Doctorate',
        ],
    ],
    // Field keys match users and user_profile. An optional third entry marks optional inputs.
    'steps' => [
        1 => [
            'Personal information' => [
                'uli' => ['Unique Learner Identifier (ULI)', 'text'],
                'fname' => ['First name', 'text'],
                'mname' => ['Middle name', 'text', true],
                'lname' => ['Last name', 'text'],
                'ext' => ['Extension', 'text', true],
                'gender' => ['Gender', 'select'],
                'civil_status' => ['Civil status', 'select'],
                'birthdate' => ['Birthdate', 'date'],
                'nationality' => ['Nationality', 'text'],
            ],
            'Place of birth' => [
                'birth_region' => ['Region', 'location'],
                'birth_province' => ['Province', 'location'],
                'birth_city' => ['City / Municipality', 'location'],
                'birth_postal' => ['Postal code', 'text'],
            ],
        ],
        2 => [
            'Contact information' => [
                'mobile' => ['Mobile number', 'tel'],
                'tel' => ['Telephone', 'tel', true],
                'email' => ['Email address', 'email'],
            ],
            'Permanent mailing address' => [
                'street' => ['House number and street', 'text'],
                'region' => ['Region', 'location'],
                'province' => ['Province', 'location'],
                'city' => ['City / Municipality', 'location'],
                'barangay' => ['Barangay', 'location'],
                'postal' => ['Postal code', 'text'],
            ],
            'Parent / Guardian' => [
                'guardian_name' => ['Full name', 'text'],
                'guardian_address' => ['Address', 'text'],
            ],
        ],
        3 => [
            'Educational background' => [
                'elementary' => ['Elementary school', 'text'],
                'elem_year_graduated' => ['Year graduated', 'year'],
                'highschool' => ['High school', 'text'],
                'high_year_graduated' => ['Year graduated', 'year'],
                'last_school_att' => ['Last school attended', 'text', true],
                'last_school_att_year' => ['Year last attended', 'year', true],
            ],
            'Educational attainment' => [
                'educational_att' => ['Educational attainment before training', 'select'],
            ],
        ],
        4 => [
            'Learner classifications' => [
                'classifications' => ['Classifications', 'checklist'],
                'ip_ethnicity' => ['Ethnicity', 'text', true, 9],
                'other_class_desc' => ['Other classification', 'text', true, 24],
            ],
            'Submitted documents' => [
                'submitted_documents' => ['Documents received', 'checklist'],
                'doc_tor_desc' => ['TOR school', 'text', true, 11],
                'doc_note_desc' => ['Promissory note details', 'text', true, 16],
                'other_doc_desc' => ['Other document', 'text', true, 17],
            ],
            'Lacking requirements' => [
                'remarks' => ['Remarks / Lacking requirements', 'textarea', true],
            ],
        ],
    ],
];
