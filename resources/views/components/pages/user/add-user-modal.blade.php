<!--begin::Modal Content-->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus mr-2"></i> Add User Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <form class="form pt-9" id="addUserForm">
                        <div class="form-group mb-8 alert-area-display"></div>

                        <div class="form-group row mb-5">
                            <label for="user_fname" class="col-xl-3 col-lg-3 text-right col-form-label">First Name <span class="text-danger">*</span></label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="user_fname" placeholder="Enter first name" required />
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <label for="user_mname" class="col-xl-3 col-lg-3 text-right col-form-label">Middle Name</label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="user_mname" placeholder="Enter middle name" />
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <label for="user_lname" class="col-xl-3 col-lg-3 text-right col-form-label">Last Name <span class="text-danger">*</span></label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="text" class="form-control form-control-lg form-control-solid" id="user_lname" placeholder="Enter last name" required />
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <label for="user_email" class="col-xl-3 col-lg-3 text-right col-form-label">Email Address <span class="text-danger">*</span></label>
                            <div class="col-lg-9 col-xl-6">
                                <input type="email" class="form-control form-control-lg form-control-solid" id="user_email" placeholder="Enter email" required />
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <label for="user_role" class="col-xl-3 col-lg-3 text-right col-form-label">Role <span class="text-danger">*</span></label>
                            <div class="col-lg-9 col-xl-6">
                                <select class="form-control form-control-lg form-control-solid" id="user_role" required>
                                    <option value="">Select Role</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Assessment Office</option>
                                    <option value="3">Instructor</option>
                                    <option value="5">Trainer</option>
                                    <option value="6">Assessor</option>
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
                <button type="button" class="btn btn-primary font-weight-bold" id="addNewUser">
                    Add
                </button>
            </div>

        </div>
    </div>
</div>

