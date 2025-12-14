<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Set Assessment Dates'" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Assessment Dates List -->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-alt text-primary mr-2"></i>
                            Assessment Dates Management
                        </h3>
                        <div class="card-toolbar">
                            <button class="btn btn-primary btn-sm" id="btnAddAssessmentDate">
                                <i class="fas fa-plus"></i> Add New Assessment Date
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="assessmentDatesTable">
                                <thead>
                                    <tr>
                                        <th>Qualification</th>
                                        <th>Assessment Date</th>
                                        <th>Time</th>
                                        <th>Location</th>
                                        <th>Semester / SY</th>
                                        <th>Created By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->

    <!-- Add/Edit Assessment Date Modal -->
    <div class="modal fade" id="assessmentDateModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="assessmentDateModalTitle">Add Assessment Date</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="assessmentDateForm">
                    @csrf
                    <input type="hidden" name="assessment_date_id" id="assessment_date_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="qualification_id">Qualification <span class="text-danger">*</span></label>
                            <select class="form-control" name="qualification_id" id="qualification_id" required>
                                <option value="">Select Qualification</option>
                                @foreach($qualifications as $qualification)
                                <option value="{{ $qualification->id }}">{{ $qualification->qual_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="assessment_date">Assessment Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="assessment_date" id="assessment_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="assessment_time">Assessment Time</label>
                                    <input type="time" class="form-control" name="assessment_time" id="assessment_time">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" class="form-control" name="location" id="location" placeholder="Enter assessment location">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semester">Semester</label>
                                    <select class="form-control" name="semester" id="semester">
                                        <option value="">Select Semester</option>
                                        <option value="1st Semester">1st Semester</option>
                                        <option value="2nd Semester">2nd Semester</option>
                                        <option value="Summer">Summer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="school_year">School Year</label>
                                    <input type="text" class="form-control" name="school_year" id="school_year" placeholder="e.g., 2024-2025">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="Additional notes or instructions"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSaveAssessmentDate">
                            <i class="fas fa-save"></i> Save Assessment Date
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('assets/js/pages/assessment-office-dates.js') }}"></script>
    @endpush
</x-app-layout>
