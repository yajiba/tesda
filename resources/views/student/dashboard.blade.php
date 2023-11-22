<x-app-layout>
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard'" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <div class="row">
                    <div class="col-md-12">
                        <h1>Dashboard</h1>
                    </div>
                </div>
                <table class="table datatable  datatable-bordered table-hover datatable-head-custom" id="enrolled-table">
                </table>
            </div>
           
            <!--end::Container-->{{--  --}}
        </div>

       
    </div>
    <!--end::Content-->



</x-app-layout>
