<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="$page_title" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Student Information Card -->
                <div class="row mb-8">
                    <div class="col-lg-12">
                        <div class="card card-custom">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-user-graduate text-primary"></i>
                                    </span>
                                    <h3 class="card-label">Student Information</h3>
                                </div>
                                <div class="card-toolbar">
                                    <a href="{{ url()->previous() }}" class="btn btn-light-primary font-weight-bolder btn-sm">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group row">
                                            <label class="col-4 col-form-label font-weight-bold">Student Name:</label>
                                            <div class="col-8">
                                                <span class="form-control-plaintext font-weight-bolder">{{ $studentName }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-4 col-form-label font-weight-bold">Email:</label>
                                            <div class="col-8">
                                                <span class="form-control-plaintext">{{ $enrolleeInfo->email }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group row">
                                            <label class="col-4 col-form-label font-weight-bold">Qualification:</label>
                                            <div class="col-8">
                                                <span class="form-control-plaintext">
                                                    <span class="font-weight-bold text-primary">{{ $enrolleeInfo->qual_code }}</span><br>
                                                    <small>{{ $enrolleeInfo->qual_description }}</small>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-4 col-form-label font-weight-bold">Assessment Date:</label>
                                            <div class="col-8">
                                                <span class="form-control-plaintext">{{ date('M d, Y', strtotime($enrolleeInfo->date_assessment)) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grades Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-custom">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-chart-line text-primary"></i>
                                    </span>
                                    <h3 class="card-label">Competency Grades</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <!--begin: Datatable-->
                                <table class="table table-bordered table-hover table-checkable" id="kt_datatable_student_grades">
                                    <thead>
                                        <tr>
                                            <th>Competency Code</th>
                                            <th>Competency Description</th>
                                            <th>Grade</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                </table>
                                <!--end: Datatable-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    <!-- Edit Grade Modal -->
    <div class="modal fade" id="editGradeModal" tabindex="-1" role="dialog" aria-labelledby="editGradeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editGradeModalLabel">Edit Grade</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editGradeForm">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="gradeId" name="id">
                        <div class="form-group">
                            <label for="gradeValue">Grade (1.0 = Excellent, 4.0 = Not Yet Competent):</label>
                            <input type="number" class="form-control" id="gradeValue" name="grades" min="1" max="5" step="0.01" required>
                            <small class="form-text text-muted">
                                Grade Scale: 1.0-3.99 = Competent, 4.0+ = Not Yet Competent
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Grade</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

        <script>
        // Set global variable for enrollee ID
        window.enrolleeId = {{ $enrolleeId }};
    </script>
    <script src="{{ asset('assets/js/datatables/trainer.js') }}"></script>
</x-app-layout>
