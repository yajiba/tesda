 <!--begin::Add New User Modal-->
 <div class="modal fade" id="exampleModalSizeLg" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeLg"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">New Student Details</h5>
                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <i aria-hidden="true" class="ki ki-close"></i>
                 </button>
             </div>
             <div class="modal-body">
                 <div class="card card-custom">
                     <!--begin::Form-->
                     <form>
                         <div class="card-body">
                             <div class="form-group mb-8 alert-area-display">

                             </div>
                             <div class="form-group row">
                                 <label class="col-2 col-form-label">First Name</label>
                                 <div class="col-10">
                                     <input class="form-control" type="text" id="fname" />
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label class="col-2 col-form-label">Middle Name</label>
                                 <div class="col-10">
                                     <input class="form-control" type="text" id="mname" />
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label class="col-2 col-form-label">Last Name</label>
                                 <div class="col-10">
                                     <input class="form-control" type="text" id="lname" />
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label for="example-email-input" class="col-2 col-form-label">Email</label>
                                 <div class="col-10">
                                     <input class="form-control" type="email" id="email" />
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label class="col-2 col-form-label">Mobile <b>(+63)</b></label>
                                 <div class="col-10">
                                     <input class="form-control" type="tel" id="mobile" />
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label class="col-2 col-form-label">Gender</label>
                                 <div class="col-10">
                                     <select class="form-control" id="gender">
                                         <option value="Male">Male</option>
                                         <option value="Female">Female</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label for="example-date-input" class="col-2 col-form-label">Date</label>
                                 <div class="col-10">
                                     <input class="form-control" type="date" value="2000-08-19" id="bdate" />
                                 </div>
                             </div>
                             <div class="form-group row">
                                 <label for="example-month-input" class="col-2 col-form-label">Address</label>
                                 <div class="col-10">
                                     <textarea id="address" class="form-control form-control-solid" rows="3"></textarea>
                                 </div>
                             </div>
                         </div>
                     </form>
                 </div>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-light-primary font-weight-bold"
                     data-dismiss="modal">Close</button>
                 <button type="button" class="btn btn-primary font-weight-bold" id="addNewStudent">Submit</button>
             </div>
         </div>
     </div>
 </div>
 <!--end::Add New User Modal-->
