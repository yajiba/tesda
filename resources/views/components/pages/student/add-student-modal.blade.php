<!--begin::Modal Content-->
<div class="modal fade" id="addStudentModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">New Student Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 offset-xl-1">
                                <h3 class="font-size-h6 mb-5">Personal Info:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">First Name</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="fname" placeholder="Jonh" />
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Middle Name</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="mname" placeholder="Mayer" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Last Name</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="lname" placeholder="Doe" />

                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Extension</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="ext" placeholder="Jr., Sr." />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Gender</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid" id="gender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>

                                </div>
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Civil Status</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid" id="civil_status"
                                        required>
                                        <option value="Single" selected="selected">Single</option>
                                        <option value="Married">Married </option>
                                        <option value="Separated">Separated </option>
                                        <option value="Widowed">Widowed </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Birtdate</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    value="2000-08-19" id="bdate" readonly />
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Nationality</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    placeholder="Filipino" id="nationality" />
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 offset-xl-1">
                                <h3 class="font-size-h6 mb-5">Birth Place:</h3>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Region</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid region"
                                        id="birth_region" required>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Province</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid province"
                                        id="birth_province" required disabled>
                                        <option value="">--Select Province--</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">City</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid city"
                                        id="birth_city" required disabled>
                                        <option value="">--Select City--</option>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Postal Code</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    placeholder="8000" id="postal_code" required />
                            </div>

                        </div>
                        <!--end::Heading-->
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 offset-xl-1">
                                <h3 class="font-size-h6 mb-5">Contact Info:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->

                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Mobile <b>(+63)</b></label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-mobile"></i></span></div>
                                    <input type="tel" id="mobile"
                                        class="form-control form-control-lg form-control-solid"
                                        placeholder="9091434467" maxlength="10" minlength="10" />
                                </div>

                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Tel.</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-phone"></i></span></div>
                                    <input type="tel" id="tel"
                                        class="form-control form-control-lg form-control-solid"
                                        placeholder="212-456-7890" />
                                </div>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Email Address</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="input-group input-group-lg input-group-solid">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-at"></i></span></div>
                                    <input type="text" class="form-control form-control-lg form-control-solid"
                                        id="email" placeholder="jonh@gmail.com" />
                                </div>
                                <span class="form-text text-muted">We'll never share your email with anyone
                                    else.</span>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 offset-xl-1">
                                <h3 class="font-size-h6 mb-5">Complete Permanent Mailing Address:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Number, Street</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <input class="form-control form-control-lg form-control-solid" type="text"
                                        placeholder="Panuncialman St." id="street" required />
                                </div>
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Region</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid region"
                                        id="region" required>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Province</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid province"
                                        id="province" required disabled>
                                        <option value="">--Select Province--</option>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">City</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid city"
                                        id="city" required disabled>
                                        <option value="">--Select City--</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Barangay</label>
                            <div class="col-lg-4 col-xl-4">
                                <div class="input-group input-group-lg input-group-solid">
                                    <select class="form-control form-control-lg form-control-solid barangay"
                                        id="barangay" required disabled>
                                        <option value="">--Select Barangay--</option>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Postal Code</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    placeholder="8000" id="postal_code" required />
                            </div>

                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 offset-xl-1">
                                <h3 class="font-size-h6 mb-5">Parents Guardian:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Full Name</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="parent_name" placeholder="Jonh Doe" />

                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Address</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="parent_address" placeholder="Poblacion Lupon Davao Oriental" />
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 offset-xl-1">
                                <h3 class="font-size-h6 mb-5">Educational Attainment Before the Training:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label"></label>
                            <div class="col-lg-7 col-xl-7">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    placeholder="College Undergraduate" id="educational_att" required />
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 ">
                                <h3 class="font-size-h6 mb-5">Learner/Trainee/Student (Clients) Classification:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class=" row">
                            @foreach ($classifications->chunk(2) as $chunk)
                                <div class="col-md-6">
                                    @foreach ($chunk as $item)
                                        <div class="form-check classification">
                                            <input class="form-check-input" type="checkbox" name="classification[]"
                                                id="classification-{{ $item->id }}" value="{{ $item->id }}">
                                            <label class="form-check-label" for="classification-{{ $item->id }}">
                                                {{ $item->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <div class="form-group row class_specify " style="display: none">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label"></label>
                            <div class="col-lg-4 col-xl-4">


                            </div>
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Please Specify</label>
                            <div class="col-lg-4 col-xl-4">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="other_class" />
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 ">
                                <h3 class="font-size-h6 mb-5">Submitted Documents:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class=" row">
                            @foreach ($documents->chunk(2) as $doc_chunk)
                                <div class="col-md-6">
                                    @foreach ($doc_chunk as $doc_item)
                                        <div class="form-check subdocuments">
                                            <input class="form-check-input" type="checkbox" name="subdocuments[]"
                                                id="subdocuments-{{ $doc_item->id }}" value="{{ $doc_item->id }}">
                                            <label class="form-check-label" for="subdocuments-{{ $doc_item->id }}">
                                                {{ $doc_item->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <div class="form-group row doc_other " style="display: none">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Please Specify</label>
                            <div class="col-lg-6 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="doc_class" />
                            </div>
                            
                        </div>
                        <div class="form-group row doc_tor " style="display: none">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Please Specify what School</label>
                            <div class="col-lg-6 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="tor_school" />
                            </div>
                        </div>
                        <div class="form-group row doc_note " style="display: none">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Note</label>
                            <div class="col-lg-6 col-xl-6">
                                <input class="form-control form-control-lg form-control-solid" type="text"
                                    id="prom_note" />
                            </div>
                        </div>
                        <div class="form-group row doc_note ">
                            <label class="col-xl-2 col-lg-2 text-right col-form-label">Remarks:<span><i>(Lacking)</i></span></label>
                            <div class="col-lg-4 col-xl-4">
                               <textarea class="form-control form-control-lg" id="remarks"></textarea>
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
                <button type="button" class="btn btn-primary font-weight-bold" id="addNewStudent">Submit</button>
            </div>
        </div>
    </div>
</div>
