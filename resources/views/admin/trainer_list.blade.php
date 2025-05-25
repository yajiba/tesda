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
                            <span class="card-label font-weight-bolder text-dark"> {{ $page_title }} Management</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($trainer)) }} Trainer</span>
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
<<<<<<< HEAD
<<<<<<< HEAD
                                data-placement="left">
=======
                                data-placement="left" data-original-title="">
>>>>>>> 7459c4c935c13bc3a12842b1396f0ad7a2f8adcb
=======
                                data-placement="left" data-original-title="">
>>>>>>> 7459c4c935c13bc3a12842b1396f0ad7a2f8adcb
                                <!--begin::Trigger Modal-->
                                <a href="#" class="btn btn-success font-weight-bolder font-size-sm"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal"
                                    data-target="#addTrainerModal"><!--#updateStudentModal #exampleModalSizeLg-->
                                    New Trainer
                                </a>
                                <x-pages.trainer.add-trainer-modal />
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
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="trainer-table">
                        </table>

                    </div>
                    <x-pages.trainer.edit-trainer-modal />
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->
        </div>



    </div>
    <!--end::Content-->
</x-app-layout>

