<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="$page_title" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> {{ $diploma_name }} <span style="color:rgb(7, 101, 155)"> {{ $pqf_level }} </span></span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($diploma)) }} Diploma Curriculum Subjects </span>
                        </h3>
                       
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div id="addCurriculumSubjectOffering" diploma-id="{{ $diploma_id }}" diploma-name="{{ $diploma_name }}" class="dropdown dropdown-inline mr-2" title=""  >
                                <!--begin::Trigger Modal-->
                                <a href="javascript:void(0);" class="btn btn-success font-weight-bolder font-size-sm"><!--#updateStudentModal #exampleModalSizeLg-->
                                    New Offering
                                </a>
                                {{-- <x-pages.student.add-student-modal-neil /> --}}
                                <!--views compoment-->
                            </div>
                            <x-pages.diploma.add-diploma-curriculum-subject-offering-modal /> 

                            <!--end::Dropdown-->


                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">

                        <input type="hidden" value="{{ $pqf_level }}" id="diplomaLevel" />
                        <!--begin: Datatable-->
                        {{-- <x-pages.student.datatable-filter/> --}}
                        
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="diploma-curriculum-subject-offering-table">
                        </table>
                         
                    </div>
                    <x-pages.diploma.edit-diploma-curriculum-subject-offering-modal /> 
                     
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->
        </div>



    </div>
    <!--end::Content-->
</x-app-layout>
      
