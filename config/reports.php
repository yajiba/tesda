<?php

// Each entry defines the visible title, scope, columns, filters and available breakdowns.
$dates = 'year from_date to_date';
$training = "$dates sy qualification batch delivery trainer";
$roster = "$training gender scholarship training_status";
$academic = "$dates sy semester diploma gender";
$people = 'learner gender';
$trainingColumns = 'qualification batch sy delivery trainer';
$trainingGroups = 'qualification batch sy delivery trainer gender scholarship training_status';
$student = ['Student registrations', 'Active student accounts by registration date.',
    'learner gender registered municipality province region education civil_status age', "$dates gender", 'gender age civil_status education municipality province region'];
$trainingRows = ['Training enrollment', 'Qualification enrollment records by enrollment date.',
    "$people $trainingColumns scholarship training_status enrolled", $roster, $trainingGroups];
$assessment = ['Assessment attempts', 'Assessor assignments by assignment date. Only complete, valid results enter the rate.',
    "$people qualification batch assessor assigned result scholarship sy", "$roster assessor result", "$trainingGroups assessor result"];
$subjects = ['Diploma enrollment and grades', 'Subject enrollment transactions by enrollment date. Grades use the diploma scale.',
    "$people diploma subject semester sy grade outcome enrolled", "$academic outcome trainer enrollment_status", 'diploma semester sy subject gender outcome trainer enrollment_status'];

return [
    'categories' => [
        'Student and Enrollment' => [
            'students' => $student,
            'active' => ['Active enrollees', 'Unique active diploma and training learners. Each branch applies only the filters it supports.',
                "$people", "$academic qualification batch delivery scholarship", 'gender'],
            'unenrolled' => ['Registered without enrollment', 'Active student accounts with no active diploma subject or training enrollment in scope.',
                "$people registered", "$academic qualification batch delivery scholarship", 'gender'],
            'classification' => ['Learner classifications', 'One selection per learner and category. Multiple categories can apply.',
                'classification gender learner registered', "$dates gender", 'classification gender'],
            'enrollments' => $subjects,
            'returning' => ['Returning diploma learners', 'Learners with an earlier active subject enrollment in another term.',
                "$people diploma semester sy enrolled", $academic, 'diploma semester sy gender'],
        ],
        'Training and Qualifications' => [
            'qualifications' => ['Qualification directory', 'Current qualification status.', 'qualification code level status', 'status', 'status level'],
            'programs' => ['Diploma programs', 'Current diploma offerings.', 'diploma level status', 'status', 'status level'],
            'batches' => ['Training batches', 'Scheduled batches by start date. Ongoing requires an active schedule spanning today.',
                "$trainingColumns starts finishes assessment_date phase", "$training phase", 'qualification phase delivery sy trainer'],
            'training' => $trainingRows,
            'graduates' => ['Training graduates', 'Completed enrollment status, scoped by scheduled batch finish date.',
                "$people $trainingColumns scholarship finishes", "$training gender scholarship", 'qualification batch sy delivery gender scholarship'],
        ],
        'Assessment and Certification' => [
            'assessments' => $assessment,
            'finalized' => ['Finalized assessments', 'Completed results by assignment date. One learner can have several attempts.',
                $assessment[2], $assessment[3], $assessment[4]],
            'awaiting' => ['Completed training without assignment', 'Completed enrollments without an active assessor assignment, by batch finish date.',
                "$people $trainingColumns finishes", "$training gender scholarship", 'qualification batch sy'],
            'schedule' => ['Assessment schedule', 'Training batches with a recorded assessment date.',
                "$trainingColumns assessment_date", $training, 'qualification trainer sy'],
        ],
        'Scholarship' => [
            'scholars' => ['Scholarship beneficiaries', 'Training enrollments with a recorded scholarship. Beneficiary counts use distinct learners.',
                $trainingRows[2], $roster, $trainingGroups],
            'unfunded' => ['No scholarship recorded', 'Enrollment records with a blank scholarship field. Funding is unconfirmed.',
                $trainingRows[2], "$training gender training_status", 'qualification batch gender sy'],
            'scholar-results' => ['Scholar assessment performance', 'Assessment attempts for enrollments with a recorded scholarship.',
                $assessment[2], $assessment[3], $assessment[4]],
        ],
        'Trainer and Assessor' => [
            'trainers' => ['Trainer directory', 'Current account status and training batch counts in the selected scope.',
                'trainer status assignments', "$training status", 'status'],
            'assessors' => ['Assessor directory', 'Current account status and active assessment assignments in scope.',
                'assessor status assignments', "$training assessor status", 'status'],
            'teaching' => ['Diploma teaching assignments', 'Active subject offerings by trainer and term.',
                'trainer diploma subject section semester sy', 'sy semester trainer diploma', 'trainer diploma semester sy subject'],
            'accreditation' => ['Assessor accreditation', 'Active qualification credentials by expiry date.',
                'assessor qualification expires', "$dates assessor qualification", 'assessor qualification'],
            'credentials' => ['Personnel certificates', 'NTTC and TMC records by expiration date.',
                'person owner credential expires', $dates, 'owner credential'],
        ],
        'Academic Records' => [
            'grades' => ['Academic performance', 'Diploma subject grades including incomplete and pending results.', $subjects[2], $subjects[3], $subjects[4]],
            'completion' => ['Subject completions', 'Recorded compliance actions and grade changes by completion date.',
                'learner diploma subject semester sy action previous complied completed', $academic, 'diploma semester sy subject action'],
            'credits' => ['Credited subjects', 'Active credits by entry date. Credits without term data appear under all terms.',
                'learner subject grade source semester sy recorded', "$dates sy semester gender", 'source semester sy subject'],
        ],
        'Documents and Compliance' => [
            'requests' => ['Document requests', 'Requests by submission date. Approved documents are awaiting collection.',
                'learner gender document request_status requested claim_date', "$dates gender document request_status", 'document request_status gender'],
            'documents' => ['Submitted documents', 'Document selections on active profiles by student registration date.',
                'learner gender document registered', "$dates gender", 'document gender'],
            'remarks' => ['Requirement notes for review', 'Nonblank profile remarks. A note alone does not establish a missing requirement.',
                'learner gender remarks registered', "$dates gender", 'gender'],
        ],
        'TESDA Reports' => [],
        'System and Audit' => [
            'activity' => ['Record activity', 'Source timestamps for registrations, enrollment, assignments, completions and requests. Actors are shown only where recorded.',
                'recorded event reference actor', $dates, 'event'],
            'user-requests' => ['User requests', 'Administrative requests by submission date.',
                'reference account_type status requested', "$dates user_request_status", 'status account_type'],
        ],
    ],
    'templates' => [
        'requested-documents' => 'Requested Documents Report',
        'classification' => 'Classification of Learners Report',
        'assessed-students' => 'Total Assessed Students Report',
        'enrollee-qualification-type' => 'Enrollee by Qualification Type Report',
        'scholarship' => 'Scholarship Report',
        'assessment-status' => 'Assessment Status Report',
    ],
    'downloads' => [
        'students' => 'Advised students', 'enrollments' => 'Subject enrollments', 'trainers' => 'Trainers',
        'trainer-schedules' => 'Trainer schedules', 'statistics' => 'Institutional statistics', 'completion' => 'Subject completion',
    ],
];
