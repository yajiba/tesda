<div class="subheader py-2 py-lg-4  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5"> {{$pagetitle}}</h5>
            <!--end::Page Title-->

            <!--begin::Actions-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            <!--end::Actions-->
        </div>
        <!--end::Info-->

        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
       
        @if (Auth::user()->roles->name == 'student')
        <a href="#" class="btn btn-success font-weight-bolder font-size-sm mr-3"
                                    aria-haspopup="true" aria-expanded="false" data-toggle="modal"
                                    data-target="#requestDoc"><!--#updateStudentModal #exampleModalSizeLg-->
                                    Request Document
                                </a>
            
                               
                @endif
                <span class="text-muted font-size-base font-weight-bold mr-2"
                    id="kt_dashboard_daterangepicker_title">Today: <span id="current-time"></span></span>
                <span class="text-primary font-size-base font-weight-bolder"
                    id="kt_dashboard_daterangepicker_date"></span>
        </div>
        <!--end::Toolbar-->
    </div>
</div>{{--  --}}
<x-pages.student.request-document-modal /> 