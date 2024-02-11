<!--begin::Modal Content-->
<div class="modal fade" id="editDiplomaCurriculumSubjectOfferingModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Subject Offering Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="editDiplomaCurriculumSubjectOfferingForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
            
                        <div class="row">
                            <!-- First Column -->
                            <div class="col-lg-6">
                                <div class="form-group row">
                                    <label class="col-xl-4 col-lg-3 text-right col-form-label">Subject</label>
                                    <div class="col-lg-8 col-xl-8">
                                        <input type="hidden" id="e_subjectOfferingID" />
                                        <select id="e_listOfSubjectsOf" class="form-control selectpicker" data-size="5" data-live-search="true">
                                            <option value="">Select</option>
                                            <!-- Add your options here -->
                                        </select>
                                        <span class="form-text text-muted">You can search subject by  <code>subject code or description</code> attribute</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-4 col-lg-3 text-right col-form-label">Semester</label>
                                    <div class="col-lg-8 col-xl-8">
                                        <select disabled="true" class="form-control" id="e_semesterOf">
                                            <option value="1st">1st</option>
                                            <option value="2nd">2nd</option>
                                            <option value="summer">Summer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-4 col-lg-3 text-right col-form-label">Year Level</label>
                                    <div class="col-lg-8 col-xl-8">
                                        <select disabled="true" class="form-control" id="e_syOf">

                                        </select>
                                    </div>
                                </div>
                            </div>
            
                            <!-- Second Column -->
                            <div class="col-lg-6">
                                <div class="form-group row">
                                    <label class="col-xl-4 col-lg-3 text-right col-form-label">Trainer</label>
                                    <div class="col-lg-8 col-xl-8">
                                        <select id="e_listOfTrainerOf" class="form-control selectpickerT" data-size="5" data-live-search="true">
                                            <option value="">Select</option>
                                            <!-- Add your options here -->
                                        </select>
                                        <span class="form-text text-muted">You can search trainer name by  <code>lastname, firstname, and middlename</code> attribute</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-4 col-lg-3 text-right col-form-label">Section</label>
                                    <div class="col-lg-8 col-xl-8">
                                        <input type="text" id="e_sectionOf" class="form-control " />
                                    </div>
                                </div>
                            </div>
                        </div>
            
                        <div class="separator separator-dashed my-10"></div>
                        <div class="form-group  alert-area-display"></div>
                    </form>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary font-weight-bold" id="saveChangesSubjectOffering">Save</button>
            </div>
        </div>
    </div>
</div>
