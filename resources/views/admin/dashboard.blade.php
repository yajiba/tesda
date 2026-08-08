<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">



                <!-- Enhanced Statistics Cards Row -->
                <div class="row">
                    <!-- Total Students Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/students" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-primary mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-users text-primary icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Total Students</span>
                                            <span class="text-muted font-weight-bold">Active registrations</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($total_users)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">registrations</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-success font-weight-bold font-size-sm">
                                                <i class="fas fa-arrow-up"></i>
                                                {{$recent_registrations}} this month
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Active Trainers Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/trainer" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-success mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-chalkboard-teacher text-success icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Active Trainers</span>
                                            <span class="text-muted font-weight-bold">Teaching staff</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($active_trainers)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">active</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-info font-weight-bold font-size-sm">
                                                <i class="fas fa-certificate"></i>
                                                {{$active_qualifications}} qualifications
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Assessment Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/assessor" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-warning mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-clipboard-check text-warning icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Assessment</span>
                                            <span class="text-muted font-weight-bold">Assessment activities</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($active_assessments)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">active</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-warning font-weight-bold font-size-sm">
                                                <i class="fas fa-calendar-alt"></i>
                                                {{$incoming_assessments}} incoming
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Courses Offered Card -->
                    <div class="col-xl-3 col-lg-6">
                        <a href="/admin/diploma" class="text-decoration-none">
                            <div class="card card-custom gutter-b card-hover-scale" style="height: 170px; cursor: pointer; transition: all 0.3s ease;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-60 symbol-light-info mr-5">
                                            <span class="symbol-label">
                                                <i class="fas fa-graduation-cap text-info icon-2x"></i>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <span class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Courses Offered</span>
                                            <span class="text-muted font-weight-bold">Active programs</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-5">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 font-weight-bolder font-size-2x">{{number_format($course_offered)}}</span>
                                            <span class="text-muted font-weight-bold ml-2">programs</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-info font-weight-bold font-size-sm">
                                                <i class="fas fa-user-graduate"></i>
                                                {{$current_enrollments}} enrolled
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Reports Section -->
                <div class="row mt-10">
                    <!-- Requested Documents Report -->
                    <div class="col-12 mb-10">
                        <div class="card card-custom">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Requested Documents Report</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Diploma, TOR, Dismissal - Separated by Gender</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('admin.reports.requested-documents.view') }}" class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                        <i class="fas fa-eye mr-2"></i>View Full Report
                                    </a>
                                    <a href="{{ route('admin.reports.requested-documents', 'pdf') }}?from_date={{ $requestedDocumentsData['from_date'] }}&to_date={{ $requestedDocumentsData['to_date'] }}" class="btn btn-sm btn-danger font-weight-bolder mr-2">
                                        <i class="fas fa-file-pdf mr-2"></i>PDF
                                    </a>
                                    <a href="{{ route('admin.reports.requested-documents', 'excel') }}?from_date={{ $requestedDocumentsData['from_date'] }}&to_date={{ $requestedDocumentsData['to_date'] }}" class="btn btn-sm btn-success font-weight-bolder">
                                        <i class="fas fa-file-excel mr-2"></i>Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Summary Statistics -->
                                <div class="row mb-5">
                                    <div class="col-md-6">
                                        <div class="card card-custom bg-light-primary">
                                            <div class="card-body">
                                                <h5 class="font-weight-bolder text-primary mb-3">Male</h5>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Claimed:</span>
                                                    <strong>{{ $requestedDocumentsData['male']['released'] }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Approved:</span>
                                                    <strong>{{ $requestedDocumentsData['male']['unreleased'] }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Pending:</span>
                                                    <strong>{{ $requestedDocumentsData['male']['pending'] }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span>Total:</span>
                                                    <strong>{{ $requestedDocumentsData['male']['total'] }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card card-custom bg-light-warning">
                                            <div class="card-body">
                                                <h5 class="font-weight-bolder text-warning mb-3">Female</h5>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Claimed:</span>
                                                    <strong>{{ $requestedDocumentsData['female']['released'] }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Approved:</span>
                                                    <strong>{{ $requestedDocumentsData['female']['unreleased'] }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Pending:</span>
                                                    <strong>{{ $requestedDocumentsData['female']['pending'] }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span>Total:</span>
                                                    <strong>{{ $requestedDocumentsData['female']['total'] }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Male Table -->
                                <h4 class="font-weight-bolder text-dark mb-3">Male</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>Document Type</th>
                                                <th>Purpose</th>
                                                <th>Status</th>
                                                <th>Date Requested</th>
                                                <th>Date Claimed</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($requestedDocumentsData['male']['details']->take(10) as $index => $doc)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $doc->student_name }}</td>
                                                <td>{{ $doc->doc_type }}</td>
                                                <td>{{ $doc->purpose }}</td>
                                                <td>
                                                    @if($doc->status == 3)
                                                        <span class="label label-lg label-inline label-light-success font-weight-bold">Claimed</span>
                                                    @elseif($doc->status == 2)
                                                        <span class="label label-lg label-inline label-light-info font-weight-bold">Approved</span>
                                                    @elseif($doc->status == 1)
                                                        <span class="label label-lg label-inline label-light-warning font-weight-bold">Pending</span>
                                                    @else
                                                        <span class="label label-lg label-inline label-light-danger font-weight-bold">Disapproved</span>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                                                <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No records found</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    @if($requestedDocumentsData['male']['details']->count() > 10)
                                    <div class="text-center mt-2">
                                        <a href="{{ route('admin.reports.requested-documents.view') }}" class="btn btn-sm btn-primary">View All {{ $requestedDocumentsData['male']['details']->count() }} Records</a>
                                    </div>
                                    @endif
                                </div>

                                <!-- Female Table -->
                                <h4 class="font-weight-bolder text-dark mb-3 mt-10">Female</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>Document Type</th>
                                                <th>Purpose</th>
                                                <th>Status</th>
                                                <th>Date Requested</th>
                                                <th>Date Claimed</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($requestedDocumentsData['female']['details']->take(10) as $index => $doc)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $doc->student_name }}</td>
                                                <td>{{ $doc->doc_type }}</td>
                                                <td>{{ $doc->purpose }}</td>
                                                <td>
                                                    @if($doc->status == 3)
                                                        <span class="label label-lg label-inline label-light-success font-weight-bold">Claimed</span>
                                                    @elseif($doc->status == 2)
                                                        <span class="label label-lg label-inline label-light-info font-weight-bold">Approved</span>
                                                    @elseif($doc->status == 1)
                                                        <span class="label label-lg label-inline label-light-warning font-weight-bold">Pending</span>
                                                    @else
                                                        <span class="label label-lg label-inline label-light-danger font-weight-bold">Disapproved</span>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                                                <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No records found</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    @if($requestedDocumentsData['female']['details']->count() > 10)
                                    <div class="text-center mt-2">
                                        <a href="{{ route('admin.reports.requested-documents.view') }}" class="btn btn-sm btn-primary">View All {{ $requestedDocumentsData['female']['details']->count() }} Records</a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Classification Report -->
                    <div class="col-12 mb-10">
                        <div class="card card-custom">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Classification of Learners Report</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Separated by Gender</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('admin.reports.classification.view') }}" class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                        <i class="fas fa-eye mr-2"></i>View Full Report
                                    </a>
                                    <a href="{{ route('admin.reports.classification', 'pdf') }}?from_date={{ $classificationData['from_date'] }}&to_date={{ $classificationData['to_date'] }}" class="btn btn-sm btn-danger font-weight-bolder mr-2">
                                        <i class="fas fa-file-pdf mr-2"></i>PDF
                                    </a>
                                    <a href="{{ route('admin.reports.classification', 'excel') }}?from_date={{ $classificationData['from_date'] }}&to_date={{ $classificationData['to_date'] }}" class="btn btn-sm btn-success font-weight-bolder">
                                        <i class="fas fa-file-excel mr-2"></i>Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Classification</th>
                                                <th class="text-center">Male</th>
                                                <th class="text-center">Female</th>
                                                <th class="text-center">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($classificationData['classifications'] as $classification)
                                            @php
                                                $maleCount = $classificationData['male'][$classification] ?? 0;
                                                $femaleCount = $classificationData['female'][$classification] ?? 0;
                                                $total = $maleCount + $femaleCount;
                                            @endphp
                                            <tr>
                                                <td>{{ $classification }}</td>
                                                <td class="text-center">{{ $maleCount }}</td>
                                                <td class="text-center">{{ $femaleCount }}</td>
                                                <td class="text-center"><strong>{{ $total }}</strong></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="font-weight-bolder">
                                                <td>Total</td>
                                                <td class="text-center">{{ array_sum($classificationData['male']) }}</td>
                                                <td class="text-center">{{ array_sum($classificationData['female']) }}</td>
                                                <td class="text-center">{{ array_sum($classificationData['male']) + array_sum($classificationData['female']) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assessed Students Report -->
                    <div class="col-12 mb-10">
                        <div class="card card-custom">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Total Assessed Students Report</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Separated by Gender</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('admin.reports.assessed-students.view') }}" class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                        <i class="fas fa-eye mr-2"></i>View Full Report
                                    </a>
                                    <a href="{{ route('admin.reports.assessed-students', 'pdf') }}?from_date={{ $assessedStudentsData['from_date'] }}&to_date={{ $assessedStudentsData['to_date'] }}" class="btn btn-sm btn-danger font-weight-bolder mr-2">
                                        <i class="fas fa-file-pdf mr-2"></i>PDF
                                    </a>
                                    <a href="{{ route('admin.reports.assessed-students', 'excel') }}?from_date={{ $assessedStudentsData['from_date'] }}&to_date={{ $assessedStudentsData['to_date'] }}" class="btn btn-sm btn-success font-weight-bolder">
                                        <i class="fas fa-file-excel mr-2"></i>Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Summary Statistics -->
                                <div class="row mb-5">
                                    <div class="col-md-4">
                                        <div class="card card-custom bg-light-primary">
                                            <div class="card-body text-center">
                                                <h5 class="font-weight-bolder text-primary mb-2">Male</h5>
                                                <h2 class="font-weight-bolder text-primary">{{ $assessedStudentsData['male'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-custom bg-light-warning">
                                            <div class="card-body text-center">
                                                <h5 class="font-weight-bolder text-warning mb-2">Female</h5>
                                                <h2 class="font-weight-bolder text-warning">{{ $assessedStudentsData['female'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-custom bg-light-success">
                                            <div class="card-body text-center">
                                                <h5 class="font-weight-bolder text-success mb-2">Total</h5>
                                                <h2 class="font-weight-bolder text-success">{{ $assessedStudentsData['total'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Assessed Students Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>Gender</th>
                                                <th>Qualification</th>
                                                <th>Assessment Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($assessedStudentsData['details']->take(10) as $index => $student)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $student->student_name }}</td>
                                                <td>{{ $student->gender ?? 'N/A' }}</td>
                                                <td>{{ $student->qual_description }}</td>
                                                <td>{{ \Carbon\Carbon::parse($student->assessment_date)->format('M d, Y') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No records found</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    @if($assessedStudentsData['details']->count() > 10)
                                    <div class="text-center mt-2">
                                        <a href="{{ route('admin.reports.assessed-students.view') }}" class="btn btn-sm btn-primary">View All {{ $assessedStudentsData['details']->count() }} Records</a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enrollee by Qualification Type Report -->
                    <div class="col-12 mb-10">
                        <div class="card card-custom">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Enrollee by Qualification Type Report</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Mobile, Institutional, etc. - Separated by Gender</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('admin.reports.enrollee-qualification-type.view') }}" class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                        <i class="fas fa-eye mr-2"></i>View Full Report
                                    </a>
                                    <a href="{{ route('admin.reports.enrollee-qualification-type', 'pdf') }}?from_date={{ $enrolleeQualTypeData['from_date'] }}&to_date={{ $enrolleeQualTypeData['to_date'] }}" class="btn btn-sm btn-danger font-weight-bolder mr-2">
                                        <i class="fas fa-file-pdf mr-2"></i>PDF
                                    </a>
                                    <a href="{{ route('admin.reports.enrollee-qualification-type', 'excel') }}?from_date={{ $enrolleeQualTypeData['from_date'] }}&to_date={{ $enrolleeQualTypeData['to_date'] }}" class="btn btn-sm btn-success font-weight-bolder">
                                        <i class="fas fa-file-excel mr-2"></i>Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Summary Table by Category -->
                                <div class="table-responsive mb-10">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Qualification Type</th>
                                                <th class="text-center">Male</th>
                                                <th class="text-center">Female</th>
                                                <th class="text-center">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($enrolleeQualTypeData['categories'] as $category => $categoryData)
                                            <tr>
                                                <td><strong>{{ $category ?: 'Not Specified' }}</strong></td>
                                                <td class="text-center">{{ $categoryData['male'] }}</td>
                                                <td class="text-center">{{ $categoryData['female'] }}</td>
                                                <td class="text-center"><strong>{{ $categoryData['total'] }}</strong></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Scholarship Report -->
                    <div class="col-12 mb-10">
                        <div class="card card-custom">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Scholarship Report</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">TWSP, STEP, etc. - Separated by Gender</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('admin.reports.scholarship.view') }}" class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                        <i class="fas fa-eye mr-2"></i>View Full Report
                                    </a>
                                    <a href="{{ route('admin.reports.scholarship', 'pdf') }}?from_date={{ $scholarshipData['from_date'] }}&to_date={{ $scholarshipData['to_date'] }}" class="btn btn-sm btn-danger font-weight-bolder mr-2">
                                        <i class="fas fa-file-pdf mr-2"></i>PDF
                                    </a>
                                    <a href="{{ route('admin.reports.scholarship', 'excel') }}?from_date={{ $scholarshipData['from_date'] }}&to_date={{ $scholarshipData['to_date'] }}" class="btn btn-sm btn-success font-weight-bolder">
                                        <i class="fas fa-file-excel mr-2"></i>Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Summary Table by Scholarship -->
                                <div class="table-responsive mb-10">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Scholarship Type</th>
                                                <th class="text-center">Male</th>
                                                <th class="text-center">Female</th>
                                                <th class="text-center">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $totalMale = 0;
                                                $totalFemale = 0;
                                                $grandTotal = 0;
                                            @endphp
                                            @foreach($scholarshipData['scholarships'] as $scholarship => $scholarshipDataItem)
                                            @php
                                                $totalMale += $scholarshipDataItem['male'];
                                                $totalFemale += $scholarshipDataItem['female'];
                                                $grandTotal += $scholarshipDataItem['total'];
                                            @endphp
                                            <tr>
                                                <td><strong>{{ $scholarship ?: 'Not Specified' }}</strong></td>
                                                <td class="text-center">{{ $scholarshipDataItem['male'] }}</td>
                                                <td class="text-center">{{ $scholarshipDataItem['female'] }}</td>
                                                <td class="text-center"><strong>{{ $scholarshipDataItem['total'] }}</strong></td>
                                            </tr>
                                            @endforeach
                                            @if(count($scholarshipData['scholarships']) > 0)
                                            <tr class="bg-light">
                                                <td><strong>TOTAL</strong></td>
                                                <td class="text-center"><strong>{{ $totalMale }}</strong></td>
                                                <td class="text-center"><strong>{{ $totalFemale }}</strong></td>
                                                <td class="text-center"><strong>{{ $grandTotal }}</strong></td>
                                            </tr>
                                            @else
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No scholarship records found</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assessment Status Report -->
                    <div class="col-12 mb-10">
                        <div class="card card-custom">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Assessment Status Report</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Assessed, Ongoing, Completed - Separated by Gender</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('admin.reports.assessment-status.view') }}" class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                        <i class="fas fa-eye mr-2"></i>View Full Report
                                    </a>
                                    <a href="{{ route('admin.reports.assessment-status', 'pdf') }}?from_date={{ $assessmentStatusData['from_date'] }}&to_date={{ $assessmentStatusData['to_date'] }}" class="btn btn-sm btn-danger font-weight-bolder mr-2">
                                        <i class="fas fa-file-pdf mr-2"></i>PDF
                                    </a>
                                    <a href="{{ route('admin.reports.assessment-status', 'excel') }}?from_date={{ $assessmentStatusData['from_date'] }}&to_date={{ $assessmentStatusData['to_date'] }}" class="btn btn-sm btn-success font-weight-bolder">
                                        <i class="fas fa-file-excel mr-2"></i>Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Summary Statistics -->
                                <div class="row mb-5">
                                    <div class="col-md-4">
                                        <div class="card card-custom bg-light-info">
                                            <div class="card-body text-center">
                                                <h5 class="font-weight-bolder text-info mb-2">Assessed</h5>
                                                <div class="d-flex justify-content-around mt-2">
                                                    <div>
                                                        <span class="text-muted font-size-sm">Male: </span>
                                                        <strong class="text-dark">{{ $assessmentStatusData['assessed']['male'] }}</strong>
                                                    </div>
                                                    <div>
                                                        <span class="text-muted font-size-sm">Female: </span>
                                                        <strong class="text-dark">{{ $assessmentStatusData['assessed']['female'] }}</strong>
                                                    </div>
                                                </div>
                                                <h2 class="font-weight-bolder text-info mt-2">{{ $assessmentStatusData['assessed']['total'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-custom bg-light-warning">
                                            <div class="card-body text-center">
                                                <h5 class="font-weight-bolder text-warning mb-2">Ongoing</h5>
                                                <div class="d-flex justify-content-around mt-2">
                                                    <div>
                                                        <span class="text-muted font-size-sm">Male: </span>
                                                        <strong class="text-dark">{{ $assessmentStatusData['ongoing']['male'] }}</strong>
                                                    </div>
                                                    <div>
                                                        <span class="text-muted font-size-sm">Female: </span>
                                                        <strong class="text-dark">{{ $assessmentStatusData['ongoing']['female'] }}</strong>
                                                    </div>
                                                </div>
                                                <h2 class="font-weight-bolder text-warning mt-2">{{ $assessmentStatusData['ongoing']['total'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-custom bg-light-success">
                                            <div class="card-body text-center">
                                                <h5 class="font-weight-bolder text-success mb-2">Completed</h5>
                                                <div class="d-flex justify-content-around mt-2">
                                                    <div>
                                                        <span class="text-muted font-size-sm">Male: </span>
                                                        <strong class="text-dark">{{ $assessmentStatusData['completed']['male'] }}</strong>
                                                    </div>
                                                    <div>
                                                        <span class="text-muted font-size-sm">Female: </span>
                                                        <strong class="text-dark">{{ $assessmentStatusData['completed']['female'] }}</strong>
                                                    </div>
                                                </div>
                                                <h2 class="font-weight-bolder text-success mt-2">{{ $assessmentStatusData['completed']['total'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary Table -->
                                <div class="table-responsive mb-10">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Assessment Status</th>
                                                <th class="text-center">Male</th>
                                                <th class="text-center">Female</th>
                                                <th class="text-center">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Assessed</strong></td>
                                                <td class="text-center">{{ $assessmentStatusData['assessed']['male'] }}</td>
                                                <td class="text-center">{{ $assessmentStatusData['assessed']['female'] }}</td>
                                                <td class="text-center"><strong>{{ $assessmentStatusData['assessed']['total'] }}</strong></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Ongoing</strong></td>
                                                <td class="text-center">{{ $assessmentStatusData['ongoing']['male'] }}</td>
                                                <td class="text-center">{{ $assessmentStatusData['ongoing']['female'] }}</td>
                                                <td class="text-center"><strong>{{ $assessmentStatusData['ongoing']['total'] }}</strong></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Completed</strong></td>
                                                <td class="text-center">{{ $assessmentStatusData['completed']['male'] }}</td>
                                                <td class="text-center">{{ $assessmentStatusData['completed']['female'] }}</td>
                                                <td class="text-center"><strong>{{ $assessmentStatusData['completed']['total'] }}</strong></td>
                                            </tr>
                                            <tr class="bg-light">
                                                <td><strong>TOTAL</strong></td>
                                                <td class="text-center"><strong>{{ $assessmentStatusData['assessed']['male'] + $assessmentStatusData['ongoing']['male'] + $assessmentStatusData['completed']['male'] }}</strong></td>
                                                <td class="text-center"><strong>{{ $assessmentStatusData['assessed']['female'] + $assessmentStatusData['ongoing']['female'] + $assessmentStatusData['completed']['female'] }}</strong></td>
                                                <td class="text-center"><strong>{{ $assessmentStatusData['assessed']['total'] + $assessmentStatusData['ongoing']['total'] + $assessmentStatusData['completed']['total'] }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Row -->
                <div class="row">
                    <!-- Recent Activities Section -->
                    <div class="col-xl-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Recent Activities</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Latest system activities</span>
                                </h3>
                                <div class="card-toolbar">
                                    <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <div class="timeline timeline-3">
                                    <div class="timeline-items">
                                        @foreach($recent_activities as $activity)
                                        <div class="timeline-item">
                                            <div class="timeline-media">
                                                <div class="symbol symbol-40 symbol-light-{{$activity['color']}}">
                                                    <span class="symbol-label">
                                                        <i class="fas {{$activity['icon']}} text-{{$activity['color']}} icon-lg"></i>
                                                    </span>
                                                </div>
                                            </div>
                                                                        <div class="timeline-content">
                                @if($activity['type'] == 'grade_update')
                                <!-- Grade Update Display -->
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center">
                                        <span class="label label-{{$activity['system_type'] == 'TESDA' ? 'primary' : 'info'}} label-inline font-weight-bold mr-2">
                                            {{$activity['system_type']}}
                                        </span>
                                        <span class="text-dark-75 font-size-sm font-weight-bold">{{$activity['student_name']}}</span>
                                    </div>
                                    <span class="text-muted font-size-xs">{{$activity['time']}}</span>
                                </div>
                                <div class="mb-2">
                                    <div class="text-muted font-size-sm">{{$activity['subject']}}</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted font-size-xs">
                                        <span class="label label-dot label-{{$activity['color']}}"></span>
                                        <strong>Grade {{$activity['grade']}}</strong>
                                    </div>
                                    <span class="label label-{{$activity['color']}} label-inline font-weight-bolder">
                                        {{$activity['status']}}
                                    </span>
                                </div>
                                @else
                                <!-- Other Activity Types -->
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="text-dark-75 font-size-sm font-weight-bolder">
                                        @if(isset($activity['description']))
                                            {{$activity['description']}}
                                        @else
                                            {{ucfirst(str_replace('_', ' ', $activity['type']))}}
                                        @endif
                                    </div>
                                    <span class="text-muted font-size-xs">{{$activity['time']}}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted font-size-xs">
                                        @if($activity['type'] == 'registration')
                                            <span class="label label-dot label-info"></span>
                                            <strong>New Registration</strong>
                                        @elseif($activity['type'] == 'qualification')
                                            <span class="label label-dot label-warning"></span>
                                            <strong>Trainer Qualification</strong>
                                        @elseif($activity['type'] == 'enrollment')
                                            <span class="label label-dot label-primary"></span>
                                            <strong>Course Enrollment</strong>
                                        @else
                                            <span class="label label-dot label-secondary"></span>
                                            <strong>{{ucfirst(str_replace('_', ' ', $activity['type']))}}</strong>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                                        </div>
                                        @endforeach
                                        @if(empty($recent_activities))
                                        <div class="d-flex align-items-center justify-content-center py-10">
                                            <div class="text-center">
                                                <i class="fas fa-calendar-alt text-muted icon-3x mb-5"></i>
                                                <div class="text-muted font-weight-bold">No recent activities</div>
                                                <div class="text-muted font-size-xs mt-2">Grade updates and system activities will appear here</div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="col-xl-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Registration Trend</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Last 6 months performance</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <!-- Registration Summary -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-info-circle text-info mr-3"></i>
                                                <div>
                                                    <strong>Registration Summary:</strong>
                                                    Total of {{array_sum(array_column($monthly_registrations, 'count'))}} registrations in the last 6 months.
                                                    @php
                                                        $maxMonth = collect($monthly_registrations)->max('count');
                                                        $maxMonthData = collect($monthly_registrations)->where('count', $maxMonth)->first();
                                                    @endphp
                                                    @if($maxMonthData)
                                                        <br><small class="text-muted">Peak month: {{$maxMonthData['month']}} with {{$maxMonthData['count']}} registrations</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Registration Chart -->
                                <div id="registration_chart" style="height: 250px;"></div>

                                {{-- Remove the Monthly Breakdown table below the registration trend chart --}}

                                <!-- Gender Distribution Section -->
                                <div class="mt-6">
                                    <h5 class="text-dark font-weight-bolder mb-4 text-center">Gender Distribution</h5>
                                    <div class="d-flex justify-content-center mb-4">
                                        <div id="gender_chart" style="height: 280px; width: 280px;"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center p-3 bg-light-primary rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="bullet bullet-dot bg-primary mr-3"></span>
                                                    <span class="text-dark font-weight-bold">Male Students</span>
                                                </div>
                                                <span class="text-primary font-weight-bolder font-size-h4">{{$gender_data['Male']}}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center p-3 bg-light-warning rounded">
                                                <div class="d-flex align-items-center">
                                                    <span class="bullet bullet-dot bg-warning mr-3"></span>
                                                    <span class="text-dark font-weight-bold">Female Students</span>
                                                </div>
                                                <span class="text-warning font-weight-bolder font-size-h4">{{$gender_data['Female']}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Analytics Section -->
                <div class="row">
                    <!-- Age Distribution -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Age Distribution</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Student age groups</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <div id="age_chart" style="height: 200px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Educational Attainment -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Educational Background</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Student education levels</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                @foreach($education_data as $education => $count)
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="d-flex align-items-center">
                                        <span class="symbol symbol-35 symbol-light-primary mr-3">
                                            <span class="symbol-label font-weight-bold">
                                                @if($education == 'College')
                                                    <i class="fas fa-graduation-cap text-primary"></i>
                                                @elseif($education == 'High School' || $education == 'Highschool')
                                                    <i class="fas fa-school text-warning"></i>
                                                @elseif($education == 'Elementary')
                                                    <i class="fas fa-book text-info"></i>
                                                @else
                                                    <i class="fas fa-user-graduate text-success"></i>
                                                @endif
                                            </span>
                                        </span>
                                        <span class="text-dark font-weight-bold">{{$education}}</span>
                                    </div>
                                    <span class="text-dark font-weight-bolder font-size-lg">{{$count}}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Popular Qualifications -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Popular Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Top 5 by enrollment</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                @foreach($popular_qualifications as $index => $qual)
                                <div class="d-flex align-items-center mb-4">
                                    <div class="symbol symbol-40 symbol-light-{{ $index == 0 ? 'success' : ($index == 1 ? 'primary' : 'warning') }} mr-3">
                                        <span class="symbol-label font-weight-bolder">{{ $index + 1 }}</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="text-dark font-weight-bold font-size-sm">{{$qual->qual_description}}</div>
                                    </div>
                                    <span class="label label-{{ $index == 0 ? 'success' : ($index == 1 ? 'primary' : 'warning') }} label-inline font-weight-bold">
                                        {{$qual->enrollment_count}}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Civil Status Distribution -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Civil Status Distribution</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Student marital status</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    @foreach($civil_status_data as $status => $count)
                                    <div class="col-6 mb-4">
                                        <div class="text-center">
                                            <div class="symbol symbol-60 symbol-light-{{ $status == 'Single' ? 'info' : ($status == 'Married' ? 'success' : 'warning') }} mx-auto mb-3">
                                                <span class="symbol-label">
                                                    @if($status == 'Single')
                                                        <i class="fas fa-user text-info icon-2x"></i>
                                                    @elseif($status == 'Married')
                                                        <i class="fas fa-heart text-success icon-2x"></i>
                                                    @elseif($status == 'Divorced')
                                                        <i class="fas fa-user-slash text-warning icon-2x"></i>
                                                    @else
                                                        <i class="fas fa-user-times text-danger icon-2x"></i>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="text-dark font-weight-bold font-size-lg">{{$count}}</div>
                                            <div class="text-muted font-size-sm">{{$status}}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats Summary -->
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Quick Insights</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Key demographic insights</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                <div class="mb-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="bullet bullet-dot bg-primary mr-3"></span>
                                        <span class="text-muted">Most common age group:</span>
                                        <span class="text-dark font-weight-bold ml-auto">
                                            {{ collect($age_data)->where('>', 0)->keys()->first() ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="bullet bullet-dot bg-success mr-3"></span>
                                        <span class="text-muted">Gender ratio (M:F):</span>
                                        <span class="text-dark font-weight-bold ml-auto">
                                            {{ $gender_data['Male'] }}:{{ $gender_data['Female'] }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="bullet bullet-dot bg-warning mr-3"></span>
                                        <span class="text-muted">Most popular qualification:</span>
                                        <span class="text-dark font-weight-bold ml-auto">
                                            {{ $popular_qualifications->isNotEmpty() ? $popular_qualifications->first()->qual_description : 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="bullet bullet-dot bg-info mr-3"></span>
                                        <span class="text-muted">Completion rate:</span>
                                        <span class="text-dark font-weight-bold ml-auto">{{ $completion_rate }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <!-- DataTables Section -->
                <div class="row">
                    <!-- Current & Upcoming Assessments -->
                    <div class="col-md-12">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Current & Upcoming Assessments</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Assessment schedules and trainer assignments</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/admin/trainer" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i>
                                        Manage Trainers
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="assessment-table">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Active Qualifications -->
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Active Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Currently offered certification programs</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/admin/qualification" class="btn btn-light-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                        View All
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="active-qualification-table">
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Active Diploma Courses -->
                    <div class="col-md-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Active Diploma Courses</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Available diploma programs and enrollment</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/admin/diploma" class="btn btn-light-success btn-sm">
                                        <i class="fas fa-plus"></i>
                                        Add Course
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <table class="table datatable datatable-bordered table-hover datatable-head-custom" id="diploma-courses-table">
                                </table>
                            </div>
                        </div>
                    </div>
                </div> --}}

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    <!-- Custom CSS for Card Hover Effects -->
    <style>
        .card-hover-scale:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }

        .card-hover-scale {
            transition: all 0.3s ease !important;
        }

        .text-decoration-none:hover .text-hover-primary {
            color: #3699FF !important;
        }
    </style>

    <!-- Chart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Registration trend chart
            const registrationData = @json($monthly_registrations);
            const genderData = @json($gender_data);
            const ageData = @json($age_data);

            if (typeof ApexCharts !== 'undefined') {
                // Registration trend chart
                const registrationOptions = {
                    series: [{
                        name: 'Registrations',
                        data: registrationData.map(item => item.count)
                    }],
                    chart: {
                        type: 'bar',
                        height: 250,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            columnWidth: '70%',
                            endingShape: 'rounded'
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '12px',
                            fontWeight: 'bold'
                        },
                        formatter: function(val) {
                            return val > 0 ? val : '';
                        }
                    },
                    stroke: {
                        width: 0
                    },
                    xaxis: {
                        categories: registrationData.map(item => item.month),
                        labels: {
                            style: {
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                fontSize: '12px'
                            }
                        },
                        min: 0,
                        tickAmount: 5
                    },
                    colors: ['#3699FF'],
                    fill: {
                        type: 'solid',
                        opacity: 0.8
                    },
                    grid: {
                        borderColor: '#e7eaed',
                        strokeDashArray: 5
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' registrations';
                            }
                        }
                    }
                };

                // Gender distribution donut chart
                const genderOptions = {
                    series: [genderData.Male, genderData.Female],
                    chart: {
                        type: 'donut',
                        height: 280
                    },
                    labels: ['Male', 'Female'],
                    colors: ['#3699FF', '#FFA800'],
                    legend: {
                        show: false
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '14px',
                            fontWeight: 'bold'
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '60%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        showAlways: true,
                                        label: 'Total',
                                        fontSize: '16px',
                                        fontWeight: 600,
                                        color: '#373d3f',
                                        formatter: function (w) {
                                            return genderData.Male + genderData.Female;
                                        }
                                    }
                                }
                            }
                        }
                    }
                };

                                // Age distribution bar chart
                const ageOptions = {
                    series: [{
                        name: 'Students',
                        data: Object.values(ageData)
                    }],
                    chart: {
                        type: 'bar',
                        height: 200,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            columnWidth: '70%',
                            endingShape: 'rounded'
                        }
                    },
                    dataLabels: {
                        enabled: true
                    },
                    xaxis: {
                        categories: Object.keys(ageData)
                    },
                    colors: ['#1BC5BD'],
                    grid: {
                        borderColor: '#e7eaed'
                    }
                };

                const registrationChart = new ApexCharts(document.querySelector("#registration_chart"), registrationOptions);
                const genderChart = new ApexCharts(document.querySelector("#gender_chart"), genderOptions);
                const ageChart = new ApexCharts(document.querySelector("#age_chart"), ageOptions);

                registrationChart.render();
                genderChart.render();
                ageChart.render();
            } else {
                // Fallback for basic chart display
                document.getElementById('registration_chart').innerHTML =
                    '<div class="d-flex align-items-center justify-content-center h-100">' +
                    '<div class="text-center">' +
                    '<i class="fas fa-chart-area text-muted icon-3x mb-3"></i>' +
                    '<div class="text-muted">Chart library not loaded</div>' +
                    '</div></div>';

                document.getElementById('gender_chart').innerHTML =
                    '<div class="d-flex align-items-center justify-content-center h-100">' +
                    '<div class="text-center">' +
                    '<i class="fas fa-chart-pie text-muted icon-2x mb-2"></i>' +
                    '<div class="text-muted">Chart library not loaded</div>' +
                    '</div></div>';
            }
        });
    </script>
</x-app-layout>
