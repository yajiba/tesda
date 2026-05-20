<!--begin::Modal Content-->
<div class="modal fade" id="addStudentModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Student Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addStudentForm">
                        <input type="hidden" id="add_region"/>
                        <input type="hidden" id="add_province"/>
                        <input type="hidden" id="add_city"/>
                        <input type="hidden" id="add_barangay"/>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12 ">
                                <h3 class="font-size-h5 mb-5">Personal Information:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->

                        <div class="form-group row">
                            <!--begin::Profile Photo-->
                            <div class="col-xl-2 col-md-3">
                                <div class="text-center">
                                    <div class="image-input image-input-outline mx-auto" id="kt_image_add_student" style="background-image: url({{ asset('assets/media/users/blank.png') }})">
                                        <div class="image-input-wrapper" style="width: 120px; height: 120px; background-image: url({{ asset('assets/media/users/blank.png') }})"></div>
                                        <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="Change avatar">
                                            <i class="fa fa-pen icon-sm text-muted"></i>
                                            <input type="file" name="profile_avatar" id="add_student_photo" accept=".png, .jpg, .jpeg" />
                                            <input type="hidden" name="profile_avatar_remove" id="add_student_photo_remove" />
                                        </label>
                                        <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel avatar">
                                            <i class="ki ki-bold-close icon-xs text-muted"></i>
                                        </span>
                                        <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="Remove avatar">
                                            <i class="ki ki-bold-close icon-xs text-muted"></i>
                                        </span>
                                    </div>
                                    <label class="font-weight-bold mt-3 d-block">Profile Photo</label>
                                    <span class="form-text text-muted small">PNG, JPG, JPEG</span>
                                </div>
                            </div>
                            <!--end::Profile Photo-->

                            <!--begin::Form Fields-->
                            <div class="col-xl-10 col-md-9">
                                <div class="form-group row">
                                    <label class="col-xl-2 col-md-3 col-form-label text-right">ULI <span class="text-danger">*</span></label>
                                    <div class="col-xl-10 col-md-9">
                                        <input class="form-control form-control-lg" type="text" id="uli" placeholder="Enter ULI" required/>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-xl-2 col-md-3 col-form-label text-right">First Name <span class="text-danger">*</span></label>
                                    <div class="col-xl-4 col-md-9">
                                        <input class="form-control form-control-lg" type="text" id="fname" placeholder="John" required/>
                                    </div>
                                    <label class="col-xl-2 col-md-3 col-form-label text-right">Middle Name</label>
                                    <div class="col-xl-4 col-md-9">
                                        <input class="form-control form-control-lg" type="text" id="mname" placeholder="Mayer" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-xl-2 col-md-3 col-form-label text-right">Last Name <span class="text-danger">*</span></label>
                                    <div class="col-xl-4 col-md-9">
                                        <input class="form-control form-control-lg" type="text" id="lname" placeholder="Doe" required/>
                                    </div>
                                    <label class="col-xl-2 col-md-3 col-form-label text-right">Extension</label>
                                    <div class="col-xl-4 col-md-9">
                                        <input class="form-control form-control-lg" type="text" id="ext" placeholder="Jr., Sr." />
                                    </div>
                                </div>
                            </div>
                            <!--end::Form Fields-->
                        </div>

                        <div class="form-group row">
                            <label class="col-xl-1 col-md-2 col-form-label text-right">Gender <span class="text-danger">*</span></label>
                            <div class="col-xl-2 col-md-4">
                                <select class="form-control form-control-lg" id="gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <label class="col-xl-1 col-md-2 col-form-label text-right">Civil Status <span class="text-danger">*</span></label>
                            <div class="col-xl-2 col-md-4">
                                <select class="form-control form-control-lg" id="civil_status" required>
                                    <option value="Single" selected="selected">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Separated">Separated</option>
                                    <option value="Widowed">Widowed</option>
                                </select>
                            </div>
                            <label class="col-xl-1 col-md-2 col-form-label text-right">Birthdate <span class="text-danger">*</span></label>
                            <div class="col-xl-2 col-md-4">
                                <input class="form-control form-control-lg" type="text" value="2000-08-19" id="bdate" readonly required/>
                            </div>
                            <label class="col-xl-1 col-md-2 col-form-label text-right">Nationality <span class="text-danger">*</span></label>
                            <div class="col-xl-2 col-md-4">
                                <input class="form-control form-control-lg" type="text" value="Filipino" id="nationality" required/>
                            </div>
                        </div>

                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Birth Place:</h3>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Region</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  region"
                                        id="birth_region" required>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Province</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  province"
                                        id="birth_province" required="required"  >
                                        <option value="">--Select Province--</option>
                                    </select>
                                </div>
                            </div>
                             <label class="col-xl-2 col-md-3 text-right col-form-label">City/Municipality</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  city"
                                        id="birth_city" required="required"  >
                                        <option value="">--Select City/Municipality--</option>
                                    </select>
                                </div>
                            </div>
                              <label class="col-xl-1 col-md-2 text-right col-form-label">Postal Code</label>
                            <div class="col-xl-1 col-md-4">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="8000" id="birth_postal" required />
                            </div>
                        </div>


                        <!--end::Heading-->
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Contact Information:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->

                        <div class="form-group row">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Mobile <b>(+63)</b></label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-mobile"></i></span></div>
                                    <input type="tel" id="mobile"
                                        class="form-control form-control-lg "
                                        placeholder="9091434467" maxlength="10" minlength="10" required />
                                </div>

                            </div>
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Tel.</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-phone"></i></span></div>
                                    <input type="tel" id="tel"
                                        class="form-control form-control-lg "
                                        placeholder="212-456-7890" />
                                </div>

                            </div>
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Email Address</label>
                            <div class="col-xl-3 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                class="la la-at"></i></span></div>
                                    <input type="email" class="form-control form-control-lg "
                                        id="email" placeholder="jonh@gmail.com" required/>
                                </div>
                                <span class="form-text text-muted">We'll never share your email with anyone
                                    else.</span>
                            </div>
                        </div>
                        <div class="form-group row">

                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Complete Permanent Mailing Address:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Number, Street</label>
                            <div class="col-xl-3 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <input class="form-control form-control-lg " type="text"
                                        placeholder="Panuncialman St." id="street" required />
                                </div>
                            </div>
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Region</label>
                            <div class="col-xl-3 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  region"
                                        id="region" required>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Province</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  province"
                                        id="province" required="required"  >
                                        <option value="">--Select Province--</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Municipality</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  city"
                                        id="city" required="required"  >
                                        <option value="">--Select City--</option>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Barangay</label>
                            <div class="col-xl-2 col-md-4">
                                <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg  barangay"
                                        id="barangay" required="required"  >
                                        <option value="">--Select Barangay--</option>
                                    </select>
                                </div>
                            </div>
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Postal Code</label>
                            <div class="col-xl-1 col-md-4">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="8000" id="postal" required />
                            </div>
                        </div>


                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Parents/Guardian:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Full Name</label>
                            <div class="col-md-4 col-xl-3">
                                <input class="form-control form-control-lg " type="text"
                                    id="guardian_name" placeholder="Jonh Doe" required/>

                            </div>
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Address</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg " type="text"
                                    id="guardian_address" placeholder="Poblacion Lupon Davao Oriental" required/>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                          <!--begin::Heading-->
                          <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Educational Background:</h3>
                            </div>
                        </div>
                        <div class="form-group row">
                             <label class="col-xl-1 col-md-1 text-right col-form-label">High School</label>
                            <div class="col-md-5 col-xl-5">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="Lupon Vocational High School" id="highschool"  required/>
                            </div>
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Year Graduated</label>
                            <div class="col-md-2 col-xl-2">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="2023" id="high_year"  required/>
                            </div>
                        </div>
                        <div class="form-group row">
                             <label class="col-xl-1 col-md-1 text-right col-form-label">Elementary</label>
                            <div class="col-md-5 col-xl-5">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="Comara Elementary School 1" id="elementary"  required/>
                            </div>
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Year Graduated</label>
                            <div class="col-md-2 col-xl-2">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="2024" id="elem_year"   required/>
                            </div>
                        </div>
                        <div class="form-group row">
                             <label class="col-xl-1 col-md-1 text-right col-form-label">Last School Attended</label>
                            <div class="col-md-5 col-xl-5">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="Davao Oriental State University" id="last_school_att" />
                            </div>
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Year</label>
                            <div class="col-md-2 col-xl-2">
                                <input class="form-control form-control-lg " type="text"
                                    placeholder="2023" id="last_school_att_year"   required/>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Educational Attainment Before the Training(Trainee):</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <div class="col-md-4 col-xl-4">

                                <select name="educational_att" id="educational_att" class="form-control form-control-lg" required>
                                    <option value="">Select Educational Attainment</option>
                                    <option value="No Grade Completed">No Grade Completed</option>
                                    <option value="Elementary Undergraduate">Elementary Undergraduate</option>
                                    <option value="Elementary Graduate">Elementary Graduate</option>
                                    <option value="High School Undergraduate">High School Undergraduate</option>
                                    <option value="High School Graduate">High School Graduate</option>
                                    <option value="Junior High(K-12)">Junior High(K-12)</option>
                                    <option value="Senior High(K-12)">Senior High(K-12)</option>
                                    <option value="Post-Secondary Non-Teriary/Technical Vocational Course Undergraduate">Post-Secondary Non-Teriary/Technical Vocational Course Undergraduate</option>
                                    <option value="Post-Secondary Non-Teriary/Technical Vocational Course Graduate">Post-Secondary Non-Teriary/Technical Vocational Course Graduate</option>
                                    <option value="College Undergraduate">College Undergraduate</option>
                                    <option value="College Graduate">College Graduate</option>
                                    <option value="Master">Master</option>
                                    <option value="Doctorate">Doctorate</option>
                                </select>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 ">
                                <h3 class="font-size-h5 mb-5">Learner/Trainee/Student (Clients) Classification:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class=" row">
                            @foreach ($classifications->chunk(4) as $chunk)
                                <div class="col-md-6 col-xl-3">
                                    @foreach ($chunk as $item)
                                        <div class="form-check classification">
                                            <input class="form-check-input" type="checkbox" name="classification[]"
                                                id="classification-{{ $item->id }}" value="{{ $item->id }}" >
                                            <label class="form-check-label" for="classification-{{ $item->id }}">
                                                {{ $item->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <div class="form-group row class_specify mt-5 " style="display: none">

                            <label class="col-xl-3 col-md-5 text-right col-form-label">Please Specify</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg " type="text"
                                    id="other_class" />
                            </div>
                        </div>
                        <div class="form-group row ip_ethnicity mt-5 " style="display: none">

                            <label class="col-xl-3 col-md-5 text-right col-form-label">Ethnicity</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg " type="text"
                                    id="ip_ethnicity" placeholder="Enter ethnicity" />
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-9 col-xl-9 ">
                                <h3 class="font-size-h5 mb-5">Submitted Documents:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class=" row">
                            @foreach ($documents->chunk(4) as $doc_chunk)
                                <div class="col-md-6 col-xl-3">
                                    @foreach ($doc_chunk as $doc_item)
                                        <div class="form-check subdocuments">
                                            <input class="form-check-input" type="checkbox" name="subdocuments[]"
                                                id="subdocuments-{{ $doc_item->id }}" value="{{ $doc_item->id }}" >
                                            <label class="form-check-label" for="subdocuments-{{ $doc_item->id }}">
                                                {{ $doc_item->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <div class="form-group row doc_other " style="display: none">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Please Specify</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg " type="text"
                                    id="doc_class" />
                            </div>

                        </div>
                        <div class="form-group row doc_tor " style="display: none">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Please Specify what School</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg " type="text"
                                    id="tor_school" />
                            </div>
                        </div>
                        <div class="form-group row doc_note " style="display: none">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Note</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg " type="text"
                                    id="prom_note" />
                            </div>
                        </div>
                        <div class="form-group row doc_note ">
                            <label class="col-xl-1 col-md-2 text-right col-form-label">Remarks:<span style="font-style:italic">(Lacking)</span></label>
                            <div class="col-md-4 col-xl-4">
                               <textarea class="form-control form-control-lg" cols="5" id="remarks"></textarea>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                        <!--begin::Heading-->
                        <div class="row">
                            <div class="col-lg-12 col-xl-12">
                                <h3 class="font-size-h5 mb-5">Credited Subjects:</h3>
                            </div>
                        </div>
                        <!--end::Heading-->
                        <div class="form-group row">
                            <label class="col-xl-2 col-md-3 text-right col-form-label">Select Subjects</label>
                            <div class="col-md-8 col-xl-8">
                                <select class="form-control form-control-lg" id="credited_subjects" multiple="multiple">
                                    <option value="">Loading subjects...</option>
                                </select>
                                <span class="form-text text-muted">Select subjects that have been credited to this student</span>
                            </div>
                        </div>
                        <!-- Dynamic grade inputs for selected subjects -->
                        <div id="credited_subjects_grades" style="display: none;" class="mt-4">
                            <div class="form-group row mb-3">
                                <div class="col-xl-12">
                                    <h5 class="font-size-h6 mb-2">Enter Grades for Selected Subjects:</h5>
                                </div>
                            </div>
                            <div id="credited_subjects_grade_inputs" class="pl-3">
                                <!-- Grade inputs will be dynamically added here -->
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-md-3 text-right col-form-label">Source</label>
                            <div class="col-md-4 col-xl-4">
                                <input class="form-control form-control-lg" type="text" id="credit_source" placeholder="e.g., Transfer, AP, Previous School" />
                            </div>
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Remarks</label>
                            <div class="col-md-4 col-xl-4">
                                <textarea class="form-control form-control-lg" rows="2" id="credit_remarks" placeholder="Additional notes about credited subjects"></textarea>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary font-weight-bold" id="addNewStudent">Submit</button>
            </div>
        </div>
    </div>
</div>
