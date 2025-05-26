<!--begin::Modal Content-->
<div class="modal fade" id="addTrainerQualificationModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Qualification</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addTrainersQualificationForm">
                        <input type="hidden" id="qualid_" />
                        <div class="form-group mb-8 alert-area-display"></div>

                        <div class="form-group row">
<<<<<<< HEAD
                            <label for="qual_code_" class="col-xl-3 col-lg-3 text-right col-form-label">Code</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="qual_code_">
                                    <!-- Options to be populated dynamically -->
                                </select>
=======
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
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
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
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Area Conducted</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg form-control-solid" type="text" id="area_conducted_" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">School Year</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control" id="sy_">

                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-6 col-xl-6  col-md-6">
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Started</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="date_started_" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Finished</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="date_finished_" readonly required/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 text-right col-form-label">Date Assessment</label>
                                    <div class="col-lg-9 col-xl-6">
                                        <input class="form-control form-control-lg " type="text" value="2015-08-19" id="date_assessment_" readonly required/>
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
                                <div class="separator separator-dashed my-10"></div>
                                <div class="form-group  alert-area-display"></div>
>>>>>>> 7459c4c935c13bc3a12842b1396f0ad7a2f8adcb
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="qual_description_" class="col-xl-3 col-lg-3 text-right col-form-label">Description</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="qual_description_" disabled />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nc_type_" class="col-xl-3 col-lg-3 text-right col-form-label">NC Type</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="nc_type_" disabled>
                                    <option value="NC I">NC I</option>
                                    <option value="NC II">NC II</option>
                                    <option value="NC III">NC III</option>
                                    <option value="NC IV">NC IV</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="area_conducted_" class="col-xl-3 col-lg-3 text-right col-form-label">Area Conducted</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="area_conducted_" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="sy_" class="col-xl-3 col-lg-3 text-right col-form-label">School Year</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="sy_">
                                    <!-- Options to be populated dynamically -->
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="date_started_" class="col-xl-3 col-lg-3 text-right col-form-label">Date Started</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="date_started_" value="2015-08-19" readonly required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="date_finished_" class="col-xl-3 col-lg-3 text-right col-form-label">Date Finished</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="date_finished_" value="2015-08-19" readonly required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="date_assessment_" class="col-xl-3 col-lg-3 text-right col-form-label">Date Assessment</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="date_assessment_" value="2015-08-19" readonly required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="learning_delivery_" class="col-xl-3 col-lg-3 text-right col-form-label">Learning Delivery</label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="learning_delivery_">
                                    <option value="Face to Face">Face to Face</option>
                                    <option value="Online">Online</option>
                                    <option value="Blended">Blended</option>
                                </select>
                            </div>
                        </div>

                        <div class="separator separator-dashed my-10"></div>
                        <div class="form-group alert-area-display"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="submit" form="addTrainersQualificationForm" class="btn btn-primary font-weight-bold" id="addNewTrainersQualification">Add Qualification</button>
            </div>
        </div>
    </div>
</div>
