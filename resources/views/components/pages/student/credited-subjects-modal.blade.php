<!--begin::Modal Content-->
<div class="modal fade" id="creditedSubjectsModal" tabindex="-1" role="dialog" aria-labelledby="creditedSubjectsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="creditedSubjectsModalLabel">Credited Subjects - <span id="credited_student_name"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-5">
                    <button type="button" class="btn btn-primary font-weight-bold" id="addCreditedSubjectBtn">
                        <i class="fas fa-plus"></i> Add Credited Subject
                    </button>
                </div>

                <!-- Existing Credited Subjects Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="creditedSubjectsTable">
                        <thead>
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Description</th>
                                <th>Grade</th>
                                <th>Source</th>
                                <th>Semester</th>
                                <th>School Year</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="creditedSubjectsTableBody">
                            <!-- Data will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Credited Subject Modal -->
<div class="modal fade" id="addEditCreditedSubjectModal" tabindex="-1" role="dialog" aria-labelledby="addEditCreditedSubjectModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEditCreditedSubjectModalLabel">Add Credited Subject</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addEditCreditedSubjectForm">
                    <input type="hidden" id="credited_subject_id" />
                    <input type="hidden" id="credited_student_id" />

                    <div class="form-group">
                        <label>Subject <span class="text-danger">*</span></label>
                        <select class="form-control form-control-lg" id="credited_subject_select" required>
                            <option value="">Select Subject</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Grade <span class="text-danger">*</span></label>
                        <input class="form-control form-control-lg" type="number" id="credited_grade"
                            min="1" max="5" step="0.1" placeholder="1-5" value="3" required />
                        <span class="form-text text-muted">Enter grade (1-5)</span>
                    </div>

                    <div class="form-group">
                        <label>Source</label>
                        <input class="form-control form-control-lg" type="text" id="credited_source"
                            placeholder="e.g., Transfer, AP, Previous School" />
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Semester</label>
                                <input class="form-control form-control-lg" type="text" id="credited_semester"
                                    placeholder="e.g., 1st, 2nd" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>School Year</label>
                                <input class="form-control form-control-lg" type="text" id="credited_sy"
                                    placeholder="e.g., 2024-2025" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Remarks</label>
                        <textarea class="form-control form-control-lg" rows="3" id="credited_remarks"
                            placeholder="Additional notes"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="saveCreditedSubjectBtn">Save</button>
            </div>
        </div>
    </div>
</div>
