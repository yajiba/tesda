<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <div class="card card-custom gutter-b">
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h1>{{$page_title}}</h1>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="hidden" value="{{$user}}" id="user" />
                                <table class="table datatable  datatable-bordered table-hover datatable-head-custom" id="requested-docs-table">
                                </table>
                                <x-pages.student.edit-request-document-modal />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
           
            <!--end::Container-->{{--  --}}
        </div>

       
    </div>
    <!--end::Content-->



</x-app-layout>
