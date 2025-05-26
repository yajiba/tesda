<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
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
                                {{ number_format(count($assessqualification)) }} TMC</span>
                        </h3>

                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
   <x-pages.student.datatable-filter/>
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="tmc-table">
                        </table>

                    </div>


                </div>
                </br>

                {{-- Qualification List--}}
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Accredited Qualifications</span>
                            <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                                {{ number_format(count($assessqualification)) }} Accredited Qualifications</span>
                        </h3>

                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <x-pages.student.datatable-filter/>
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="assessorqualifications-table">
                        </table>

                    </div>

                    <x-pages.assessorqualification.edit-assessor-qualification-modal />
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
                                {{ number_format(count($assessqualification)) }} Trainer Qualifications</span>
                        </h3>

                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <x-pages.student.datatable-filter/>
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="nttc-table">
                        </table>

                    </div>

                    {{-- <x-pages.trainerqualification.edit-trainer-nttc-qualification-modal /> --}}
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container-->{{--  --}}
        </div>



    </div>
    <!--end::Content-->



</x-app-layout>
