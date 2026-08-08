<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="$page_title" />
        <!--end::Subheader-->
        
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <!--begin::Row-->
<div class="row">
	<div class="col-lg-4">
		<!--begin::Mixed Widget 14-->
		<div class="card card-custom card-stretch gutter-b">
		    <!--begin::Header-->
		    <div class="card-header border-0 pt-5">
		        <h3 class="card-title font-weight-bolder ">Advising</h3>
		        <div class="card-toolbar">
		            <div class="dropdown dropdown-inline">

		            </div>
		        </div>
		    </div>
		    <!--end::Header-->

		    <!--begin::Body-->
		    <div class="card-body d-flex flex-column">
                <form style="margin-top: -50px" class="form pt-9" id="advisingForm">       
                    <div class="form-group">
                        <label class="col-form-label">Student Name</label>
                        <div>
                            <select id="listOfStudents" class="form-control selectpicker" data-size="5" data-live-search="true">
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-form-label">Diploma</label>
                        <div>
                            <select id="listOfDiploma" class="form-control selectpickerD" data-size="5" data-live-search="true">
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>
                
                    <div class="form-group">
                        <label class="col-form-label">Year Level</label>
                        <div>
                            <select class="form-control" id="year_level">
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="pt-5">
                        <a href="javascript:void(0)" id="advise" class="btn btn-success btn-shadow-hover font-weight-bolder w-100 py-3">Advise</a>
                    </div>
                    
                </form>

		    </div>
		    <!--end::Body-->
		</div>
		<!--end::Mixed Widget 14-->
	</div>
    <x-pages.subject.select-student-registration-modal />
    <x-pages.subject.select-subject-to-enroll-in-registration-modal />
    <x-pages.subject.select-section-to-enroll-to-block-modal />
    <x-pages.subject.select-section-to-remove-from-block-modal />
    
	<div class="col-lg-8">
		<!--begin::Advance Table Widget 4-->
		<div class="card card-custom card-stretch gutter-b">
		    <!--begin::Header-->
		    <div class="card-header border-0 py-5">
		        <h3 class="card-title align-items-start flex-column">
		            <span class="card-label font-weight-bolder text-dark">Registration</span>
		            <span class="mt-3 font-weight-bold font-size-lg" data-advising="" data-id="" id="studentReg">[ No Selected Student! ]</span>
                    <span class="mt-3 font-weight-bold font-size-sm" style="color: #3699FF " id="studentRegYear"></span> 
                    <span class="mt-3 font-weight-bold font-size-sm" style="color: #bb0909 " id="totalUnits"></span> 
                </h3>
		        <div class="card-toolbar">
		            <a href="javascript:void(0)" id="selectStudentRegistration" class="btn btn-info font-weight-bolder font-size-sm mr-3">Select Student</a>
		           {{--  <a href="javascript:void(0)" id="enrollNewSubjectOffering" class="btn btn-success btn-muted font-weight-bolder font-size-sm mr-2">Add Subject</a> --}}
		            <a href="javascript:void(0)" id="enrollToBlockButton" class="btn btn-primary font-weight-bolder font-size-sm mr-2" style="display: none;">Enroll to Block</a>
		            <a href="javascript:void(0)" id="removeToBlockButton" class="btn btn-danger font-weight-bolder font-size-sm" style="display: none;">Remove from Block</a>
		            <a href="javascript:void(0)" id="selectStudentRegistration" class="btn btn-info font-weight-bolder font-size-sm mr-3">Select Advised Student</a>
		            <a href="javascript:void(0)" id="enrollNewSubjectOffering" class="btn btn-success btn-muted font-weight-bolder font-size-sm">Add Subject</a>
                    <input type="hidden" id="advisingID" />
                    <input type="hidden" id="advisingDiplomaID" />
		        </div>
		    </div>
		    <!--end::Header-->

		    <!--begin::Body-->
		    <div class="card-body pt-0 pb-3">
		        <div class="tab-content">
		            <!--begin::Table-->
		            <div class="table-responsive">
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="student-enrolled-curriculum-subject-offering-table">
                        </table>
		            </div>
		            <!--end::Table-->
		        </div>
		    </div>
		    <!--end::Body-->
		</div>
		<!--end::Advance Table Widget 4-->
	</div>
</div>
<!--end::Row-->
            </div>
            <!--end::Container-->
        </div>



    </div>
    <!--end::Content-->
</x-app-layout>
      
