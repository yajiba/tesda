<x-app-layout>
    <style>
        @page {
            size: A4 portrait; /* Set paper size, e.g., A4, letter, legal, etc. */
            margin: 20mm; /* Set margins, you can use px, cm, mm, in, etc. */
        }

        @media print {
            body * {
                visibility: hidden;
            }
            #divtopdf, #divtopdf * {
                visibility: visible;
            }
            #divtopdf {
                position: absolute;
                left: 0;
                top: 0;
            }
            
        }
    </style>
    
    <!--begin::Content-->
    <div class="content  d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Schedules of ' .$page_title" />
        <!--end::Subheader-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid ">
                <div class="card card-custom">
                    <!--begin::Header-->
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark"> Qualifications of {{ $page_title }}</span>
                            {{-- <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage over
                               {{--  {{ number_format(count($trainerqualificationschedule)) }}  Student Qualifications Schedules</span> --}}
                        </h3>
                        <div class="card-toolbar">
                            <!--begin::Dropdown-->
                            <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" title=""
                                data-placement="left" >
                                <!--begin::Trigger Modal-->
                            
                                <x-pages.schedule.add-trainer-qual-schedule-modal /> 
                                {{-- <x-pages.student.add-student-modal-neil /> --}}
                                <!--views compoment-->
                            </div>
                            <div class="dropdown dropdown-inline">
                                <button id="downloadButton" type="button" class="btn btn-light-primary font-weight-bolder"
                                     aria-expanded="false">
                                    <i class="la la-print"></i> Print
                                </button>

                            </div>
                            
                            <!--end::Dropdown-->
                        </div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="separator separator-solid"></div>
                        <div class="d-flex mb-9">
                            
                            <!--begin::Info-->
                            <div class="flex-grow-1" id="masker" >

                                <!--begin::Content-->

                                {{-- <!--begin::Card-->
                                <div class="card card-custom"> --}}
                                    
                                    <div class="card-body" id="divtopdf">
                                        <!--begin::Example-->
                                        <div class="example mb-2" >
                                            {{-- <div class="example-preview"> --}}
                                                <table id="table_TOR2">
                                                   <thead>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2 pictureHeader" >
                                                                <img src="{{ asset('assets/js/Header2.png') }}" style="max-width: 100%; height: auto;" />
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: center; margin-bottom: 5px">
                                                                <h5 class="text-dark font-weight-bold mt-2 mb-0 mr-2">OFFICE OF THE REGISTRAR</h5>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: center; margin-bottom: 10px">
                                                                <h3 class="text-dark font-weight-bold mt-2 mb-0 mr-2" style="padding-left: 5px"><span id="OTR" style="background:rgb(170, 156, 170) ; padding-top: 3px;padding-bottom: 3px; padding-left: 10px; padding-right: 10px">OFFICIAL TRANSCRIPT OF RECORDS</span></h3>
                                                            </div>
                                                        </tr>
                                                    </thead> 
                                                </table>
                                                <table id="table_TOR">
                                                    <tbody>
                                                        <tr>
                                                            <td class="one" >Name:</td>
                                                            <td class="two" id="tor_name"></td>
                                                            <td class="three" >Date of Birth:</td>
                                                            <td class="four" id="tor_birthdate"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="one" >Address:</td>
                                                            <td class="two" id="tor_address" ></td>
                                                            <td class="three">Place of Birth:</td>
                                                            <td class="four" >Prk. San Vicente, Poblacion, Banaybanay, Davao Oriental</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="one" >Parent/Guardian:</td>
                                                            <td class="two" id="tor_guardian"></td>
                                                            <td class="three" >Address:</td>
                                                            <td class="four" >Prk. San Vicente, Poblacion, Banaybanay, Davao Oriental</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="one" >Elementary:</td>
                                                            <td class="two" id="tor_elementary"><input type="text" id="elem_school" width="100%"/></td>
                                                            <td class="three" >Year Graduated:</td>
                                                            <td class="four" id="tor_elementary_year">2005-2006</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="one" >High School:</td>
                                                            <td class="two" id="tor_highschool">Alabel National High School</td>
                                                            <td class="three" >Year Graduated:</td>
                                                            <td class="four" id="tor_highschool_year">2010-2011</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="one" >Qualification:</td>
                                                            <td class="two"><span id="qualification3"></span></td>
                                                            <td class="three"></td>
                                                            <td class="four"></td>
                                                        </tr>
                                                       <tr >
                                                            <td class="one" scope="row" colspan="2">Date Graduated/Last Attended: <input type="text" style="width: 150px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;"/></td>
                                                            <td class="three" ></td>
                                                            <td class="four" ></td>
                                                        </tr>
                                                        <tr style="height: 5px">
                                                            <td class="one" scope="row" colspan="2"></td>
                                                            <td class="three" ></td>
                                                            <td class="four" ></td>
                                                        </tr>
                                                        <tr class="headerT">
                                                            <td class="one1" scope="row">TERM</td>
                                                            <td class="two1">COMPETENCY</td>
                                                            <td class="three1">FINAL GRADE</td>
                                                            <td class="four1">REMARKS</td>
                                                        </tr>
                                                        
                                                    </tbody>
                                                </table>
                                            {{-- </div> --}}
                                        
                                        </div>
                                        <!--end::Example-->
                                    </div>
                                {{-- </div>
                                <!--end::Card--> --}}

                                <!--end::Content-->
                            </div>
                            <!--end::Info-->
                        </div>
                         
                    </div>
                    <x-pages.schedule.edit-trainer-qual-schedule-modal /> 
                    <!--end::Body-->
                </div>
            </div>
            <!--end::Container--> 
        </div>

    </div>
    <!--end::Content-->
</x-app-layout>


        
