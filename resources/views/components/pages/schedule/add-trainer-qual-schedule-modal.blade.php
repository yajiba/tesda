<!--begin::Modal Content-->
<script >
    

</script>
<div class="modal fade" id="addTrainerQualSchedModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Qualification Schedule</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addTrainersQualScheduleForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <input type="hidden" id="qualid_" />
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="qual_code_">

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input disabled="true" class="form-control form-control-lg form-control-solid" type="text" id="qual_description_" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">NC Level</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select disabled="true" class="form-control" id="nc_type_">
                                            <option value="NC I">NC I</option>
                                            <option value="NC II">NC II</option>
                                            <option value="NC III">NC III</option>
                                            <option value="NC IV">NC IV</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Learning Delivery</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="learning_delivery_">
                                            <option value="Face to Face">Face to Face</option>
                                            <option value="Online">Online</option>
                                            <option value="Blended">Blended</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Category</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="category_">
                                            <option value="Mobile Training Program">Mobile Training Program</option>
                                            <option value="Institution-based Training">Institution-based Training</option>
                                            <option value="Community-based Training">Community-based Training</option>
                                            <option value="Enterprise-based Training">Enterprise-based Training</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Qualification Type</label>
                                    <div class="col-lg-9 col-xl-6 pt-2">
                                        <div class="radio-inline">
                                            <label class="radio">
                                                <input type="radio" name="qualification_type" value="complete" checked>
                                                <span></span> Complete Qualification
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="qualification_type" value="coc">
                                                <span></span> COC Only
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Hidden textarea, only appears when COC is selected -->
                                <div class="form-group row" id="cocTextAreaDiv" style="display:none;">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Specify COC</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <textarea class="form-control" id="coc_details_" rows="5"
                                            placeholder="Competency | Topic"></textarea>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Started</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="<?php echo date('Y-m-d'); ?>" id="date_started_" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Finished</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="<?php echo date('Y-m-d'); ?>" id="date_finished_" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Assessment</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="<?php echo date('Y-m-d'); ?>" id="date_assessment_" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Area to be Conducted</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg form-control-solid" type="text" id="area_conducted_" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">School Year</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select disabled="true" class="form-control" id="sy_">

                                        </select>
                                    </div>
                                </div>
                              {{--   <div class="separator separator-dashed my-10"></div> --}}
                                <div class="form-group  alert-area-display"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="addNewTrainersQualSchedule">Add</button>
            </div>
        </div>
    </div>
</div>
