<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.student.sub-header :pagetitle="$page_title" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container ">
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> {{ $page_title }} Management</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($students)) }} students</span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" data-original-title="Add New Student">
                                <!--begin::Trigger Modal-->
                                <a href="#" class="btn btn-success font-weight-bolder font-size-sm"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal"
                                    data-target="#updateStudentModal">
                                    New Student
                                </a>
                                <x-pages.add-student-modal />
                                <!--views compoment-->
                            </div>
                            <div class="dropdown dropdown-inline">
                                <button type="button" class="btn btn-light-primary font-weight-bolder dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="svg-icon svg-icon-md">
                                        <!--begin::Svg Icon | path:../assets/media/svg/icons/Design/PenAndRuller.svg--><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24">
                                                </rect>
                                                <path
                                                    d="M3,16 L5,16 C5.55228475,16 6,15.5522847 6,15 C6,14.4477153 5.55228475,14 5,14 L3,14 L3,12 L5,12 C5.55228475,12 6,11.5522847 6,11 C6,10.4477153 5.55228475,10 5,10 L3,10 L3,8 L5,8 C5.55228475,8 6,7.55228475 6,7 C6,6.44771525 5.55228475,6 5,6 L3,6 L3,4 C3,3.44771525 3.44771525,3 4,3 L10,3 C10.5522847,3 11,3.44771525 11,4 L11,19 C11,19.5522847 10.5522847,20 10,20 L4,20 C3.44771525,20 3,19.5522847 3,19 L3,16 Z"
                                                    fill="#000000" opacity="0.3"></path>
                                                <path
                                                    d="M16,3 L19,3 C20.1045695,3 21,3.8954305 21,5 L21,15.2485298 C21,15.7329761 20.8241635,16.200956 20.5051534,16.565539 L17.8762883,19.5699562 C17.6944473,19.7777745 17.378566,19.7988332 17.1707477,19.6169922 C17.1540423,19.602375 17.1383289,19.5866616 17.1237117,19.5699562 L14.4948466,16.565539 C14.1758365,16.200956 14,15.7329761 14,15.2485298 L14,5 C14,3.8954305 14.8954305,3 16,3 Z"
                                                    fill="#000000"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span> Export
                                </button>

                                <!--begin::Dropdown Menu-->
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                    <!--begin::Navigation-->
                                    <ul class="navi flex-column navi-hover py-2">
                                        <li
                                            class="navi-header font-weight-bolder text-uppercase font-size-sm text-primary pb-2">
                                            Choose an option:
                                        </li>
                                        <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="la la-print"></i></span>
                                                <span class="navi-text">Print</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="la la-copy"></i></span>
                                                <span class="navi-text">Copy</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="la la-file-excel-o"></i></span>
                                                <span class="navi-text">Excel</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="la la-file-text-o"></i></span>
                                                <span class="navi-text">CSV</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="#" class="navi-link">
                                                <span class="navi-icon"><i class="la la-file-pdf-o"></i></span>
                                                <span class="navi-text">PDF</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <!--end::Navigation-->
                                </div>
                                <!--end::Dropdown Menu-->
                            </div>
                            <!--end::Dropdown-->


                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <x-pages.student.datatable-filter/>
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="student-table">
                        </table>
                    </div>
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->
        </div>



    </div>
    <!--end::Content-->



</x-app-layout>
       <!--begin::Subheader-->
       <div class="subheader py-2 py-lg-4  subheader-solid " id="kt_subheader">
          <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
             <!--begin::Details-->
             <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{$page_title}}</h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                   <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"> {{number_format(count($students))}} Total</span>
                </div>
                <!--end::Search Form-->
                <!--begin::Group Actions-->
             </div>
             <!--end::Details-->
             <!--begin::Toolbar-->
             <div class="d-flex align-items-center">
                <!--begin::Button-->
                <a href="#" class="">
                </a>
                <!--end::Button-->
                <!--begin::Button-->
                {{-- <a href="custom/apps/user/add-user.html" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2">
                Add User</a> --}}
                <button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="modal" data-target="#exampleModalSizeLg">
                    Add Student
                </button>
                <!--end::Button-->
             </div>
             <!--end::Toolbar-->
          </div>
       </div>
       <!--end::Subheader-->
       <div class="d-flex flex-column-fluid">
          <!--begin::Container-->
          <div class="container ">
             <div class="card card-custom">
                <!--begin::Header-->
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                   <div class="card-title">
                      <h3 class="card-label">
                         {{$page_title}} Management
                      </h3>
                   </div>
                   <div class="card-toolbar">
                      <!--begin::Dropdown-->
                      <div class="dropdown dropdown-inline mr-2">
                         <button type="button" class="btn btn-light-primary font-weight-bolder dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="svg-icon svg-icon-md">
                               <!--begin::Svg Icon | path:../assets/media/svg/icons/Design/PenAndRuller.svg-->
                               <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                  <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                     <rect x="0" y="0" width="24" height="24"></rect>
                                     <path d="M3,16 L5,16 C5.55228475,16 6,15.5522847 6,15 C6,14.4477153 5.55228475,14 5,14 L3,14 L3,12 L5,12 C5.55228475,12 6,11.5522847 6,11 C6,10.4477153 5.55228475,10 5,10 L3,10 L3,8 L5,8 C5.55228475,8 6,7.55228475 6,7 C6,6.44771525 5.55228475,6 5,6 L3,6 L3,4 C3,3.44771525 3.44771525,3 4,3 L10,3 C10.5522847,3 11,3.44771525 11,4 L11,19 C11,19.5522847 10.5522847,20 10,20 L4,20 C3.44771525,20 3,19.5522847 3,19 L3,16 Z" fill="#000000" opacity="0.3"></path>
                                     <path d="M16,3 L19,3 C20.1045695,3 21,3.8954305 21,5 L21,15.2485298 C21,15.7329761 20.8241635,16.200956 20.5051534,16.565539 L17.8762883,19.5699562 C17.6944473,19.7777745 17.378566,19.7988332 17.1707477,19.6169922 C17.1540423,19.602375 17.1383289,19.5866616 17.1237117,19.5699562 L14.4948466,16.565539 C14.1758365,16.200956 14,15.7329761 14,15.2485298 L14,5 C14,3.8954305 14.8954305,3 16,3 Z" fill="#000000"></path>
                                  </g>
                               </svg>
                               <!--end::Svg Icon-->
                            </span>
                            Export
                         </button>
                         <!--begin::Dropdown Menu-->
                         <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                            <!--begin::Navigation-->
                            <ul class="navi flex-column navi-hover py-2">
                               <li class="navi-header font-weight-bolder text-uppercase font-size-sm text-primary pb-2">
                                  Choose an option:
                               </li>
                               <li class="navi-item">
                                  <a href="#" class="navi-link">
                                  <span class="navi-icon"><i class="la la-print"></i></span>
                                  <span class="navi-text">Print</span>
                                  </a>
                               </li>
                               <li class="navi-item">
                                  <a href="#" class="navi-link">
                                  <span class="navi-icon"><i class="la la-copy"></i></span>
                                  <span class="navi-text">Copy</span>
                                  </a>
                               </li>
                               <li class="navi-item">
                                  <a href="#" class="navi-link">
                                  <span class="navi-icon"><i class="la la-file-excel-o"></i></span>
                                  <span class="navi-text">Excel</span>
                                  </a>
                               </li>
                               <li class="navi-item">
                                  <a href="#" class="navi-link">
                                  <span class="navi-icon"><i class="la la-file-text-o"></i></span>
                                  <span class="navi-text">CSV</span>
                                  </a>
                               </li>
                               <li class="navi-item">
                                  <a href="#" class="navi-link">
                                  <span class="navi-icon"><i class="la la-file-pdf-o"></i></span>
                                  <span class="navi-text">PDF</span>
                                  </a>
                               </li>
                            </ul>
                            <!--end::Navigation-->
                         </div>
                         <!--end::Dropdown Menu-->
                      </div>
                      <!--end::Dropdown-->
                   </div>
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body">
                   <!--begin: Datatable-->
                   <table class="table" id="student-table">
                   </table>
                </div>
                     <!--begin::Add New User Modal-->
                     <div class="modal fade" id="exampleModalSizeLg" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeLg" aria-hidden="true">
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
                                                    <label  class="col-2 col-form-label">First Name</label>
                                                    <div class="col-10">
                                                        <input class="form-control" type="text" id="fname"/>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label  class="col-2 col-form-label">Middle Name</label>
                                                    <div class="col-10">
                                                        <input class="form-control" type="text" id="mname"/>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label  class="col-2 col-form-label">Last Name</label>
                                                    <div class="col-10">
                                                        <input class="form-control" type="text" id="lname"/>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="example-email-input" class="col-2 col-form-label">Email</label>
                                                    <div class="col-10">
                                                        <input class="form-control" type="email"  id="email"/>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-2 col-form-label">Mobile <b>(+63)</b></label>
                                                    <div class="col-10">
                                                        <input class="form-control" type="tel"  id="mobile"/>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label  class="col-2 col-form-label">Gender</label>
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
                                                        <input class="form-control" type="date" value="2000-08-19" id="bdate"/>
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
                                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary font-weight-bold" id="addNewStudent">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Add New User Modal-->
                <!--end::Body-->
             </div>
          </div>
          <!--end::Container-->
       </div>
    </div>
    <!--end::Content-->
 </x-app-layout>
