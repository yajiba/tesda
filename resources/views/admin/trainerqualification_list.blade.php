<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Trainer Profile of ' .$page_title" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                {{-- TMC List--}}
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> Trainers Methodology Certificate {{--of  {{ $page_title }} --}}</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($trainertmc)) }} Trainers Methodology Certificate</span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" >
                                <!--begin::Trigger Modal-->
                                <a href="JavaScript:void(0);" id="addNewtrainerTMCQualification_" class="btn btn-success font-weight-bolder font-size-sm"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal"><!--#updateStudentModal #exampleModalSizeLg-->
                                    New TMC
                                </a>
                                <x-pages.trainer.add-tmc-qualification-modal /> 
                               
                                <!--views compoment-->
                            </div>

                            <!--end::Dropdown-->
                        </div>
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        {{-- <x-pages.student.datatable-filter/> --}}
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="tmc-table">
                        </table>
                        
                    </div>
                    
                    <x-pages.trainer.edit-tmc-qualification-modal />
                    <!--end::Body-->
                </div>
                </br>

                {{-- Qualification List--}}
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> Qualifications {{--of  {{ $page_title }} --}}</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($trainerqualification)) }} Trainer Qualifications</span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" >
                                <!--begin::Trigger Modal-->
                                <a href="JavaScript:void(0);" id="addNewtrainerQualification_" class="btn btn-success font-weight-bolder font-size-sm"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal"><!--#updateStudentModal #exampleModalSizeLg-->
                                    New Qualification
                                </a>
                                <x-pages.trainerqualification.add-trainer-qualification-modal /> 
                                {{-- <x-pages.student.add-student-modal-neil /> --}}
                                <!--views compoment-->
                            </div>
                        
                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        {{-- <x-pages.student.datatable-filter/> --}}
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="trainerqualifications-table">
                        </table>
                         
                    </div>
                    
                    <x-pages.trainerqualification.edit-trainer-qualification-modal />
                    <!--end::Body-->
                </div>
                </br>

                {{-- NTTC List--}}
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> National TVET Trainers Certificate {{--of  {{ $page_title }} --}}</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($trainernttc)) }} National TVET Trainers Certificate</span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" >
                                <!--begin::Trigger Modal-->
                                <a href="JavaScript:void(0);" id="addNewtrainerNTTC_" class="btn btn-success font-weight-bolder font-size-sm"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal"><!--#updateStudentModal #exampleModalSizeLg-->
                                    New NTTC
                                </a>
                                <x-pages.trainer.add-nttc-modal /> 
                                {{-- <x-pages.student.add-student-modal-neil /> --}}
                                <!--views compoment-->
                            </div>
                            <!--end::Dropdown-->
                        </div>
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        {{-- <x-pages.student.datatable-filter/> --}}
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="nttc-table">
                        </table>
                         
                    </div>
                    <x-pages.trainer.edit-nttc-modal />
                    {{-- <x-pages.trainerqualification.edit-trainer-nttc-qualification-modal /> --}}
                    <!--end::Body-->
                </div>
               

                
            </div>
            <!--end::Container--> 
        </div>

    </div>
    <!--end::Content-->
</x-app-layout>
      
