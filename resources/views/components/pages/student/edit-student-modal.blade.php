<!--begin::Modal Content-->
<div class="modal fade" id="editStudentModalForm" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Student Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9">
                        <input type="hidden" id="eid" />
                        <div class="form-group mb-8 alert-area-display">
                                             
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">First Name</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text" id="efname" placeholder="Jonh" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Middle Name</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text" id="emname" placeholder="Mayer"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Last Name</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text" id="elname" placeholder="Doe"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Gender</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid" id="egender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label
                                class="col-xl-3 col-lg-3 text-right col-form-label">Civil Status</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid"
                                        id="ecivil_status" required>
                                        <option value="Single">Single </option>
                                        <option value="Married">Married </option>
                                        <option value="Separated" >Separated </option>
                                        <option value="Widowed">Widowed </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Birtdate</label>
                            <div class="col-lg-9 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text" id="ebdate" readonly />
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-6 offset-xl-3">
                                <h3 class="font-size-h6 mb-5">Contact Info:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Address</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="input-group input-group-lg input-group-solid">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-location-arrow"></i></span></div>
                                    <textarea id="eaddress" class="form-control form-control-solid" rows="3" placeholder="Prk. Kapwa Poblacion Lupon Davao Oriental"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Mobile <b>(+63)</b></label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="input-group input-group-lg input-group-solid">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="la la-mobile"></i></span></div>
                                    <input type="tel" id="emobile" class="form-control form-control-lg form-control-solid"
                                         placeholder="9091434467" minlength="10" maxlength="10" />
                                </div>
                                <span class="form-text text-muted">We'll never share your email with anyone else.</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 text-right col-form-label">Email Address</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="input-group input-group-lg input-group-solid">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-at"></i></span></div>
                                    <input type="text" class="form-control form-control-lg form-control-solid"
                                        id="eemail" placeholder="jonh@gmail.com" disabled="true" />
                                </div>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                    </form>
                  
                </div>
                <div class="form-group  alert-area-display"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="editStudent">Save Changes</button>
            </div>
        </div>
    </div>
</div>
