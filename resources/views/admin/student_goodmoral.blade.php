<x-app-layout>
    <style>
        @page {
            size: A4 portrait; /* Set paper size, e.g., A4, letter, legal, etc. */
            margin: 20mm; /* Set margins, you can use px, cm, mm, in, etc. */
            margin-top: 5px;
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
                            <span class="card-label font-weight-bolder text-dark"> Honorable Dismissal of {{ $page_title }}</span>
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
                                        <div class="example mb-2" style="color:black">
                                            {{-- <div class="example-preview"> --}}
                                                <table id="table_TOR2">
                                                   <thead>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2 pictureHeader" >
                                                                <img src="{{ asset('assets/js/Header2.png') }}" style="max-width: 100%; height: auto;" />
                                                            </div>
                                                        </tr>
                                                        
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: center; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 20pt; font-family: 'Elephant', sans-serif;text-decoration: underline;">CERTIFICATION</p>
                                                                <p style="font-style: italic;margin-top: 30px; font-size: 13pt"></p>
                                                             
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <p style="font-weight: bold;font-size: 12pt; margin-left: 70px; margin-right: 70px">TO WHOM IT MAY CONCERN:</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <?php $call = ($gender == "Female" )? "Ms." : "Mr."; ?>
                                                                <p style="text-indent: 20px;font-size: 12pt; margin-left: 70px; margin-right: 70px">This is to certify that {{ $call }} {{ strtoupper($page_title) }} who was officially enrolled in this institution taking up {{ strtoupper($qualification) }} during SY {{ strtoupper($syenrolled) }}.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <?php $call3 = ($gender == "Female" )? "her" : "his"; ?>
                                                                <p style="text-indent: 20px;font-size: 12pt; margin-left: 70px; margin-right: 70px">The said student has been observed to possess GOOD MORAL CHARACTER and has not been subjected to any disciplinary action during {{ $call3 }} stay in this institution.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <?php $call3 = ($gender == "Female" )? "her" : "his"; ?>
                                                                <p style="text-indent: 20px;font-size: 12pt; margin-left: 70px; margin-right: 70px">This certification is being issued to <input type="text" style="width: 200px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center; font-weight:bold"/> for whatever legal purpose it may serve {{ $call3 }} best.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <?php $call3 = ($gender == "Female" )? "her" : "his"; ?>
                                                                <p style="text-indent: 20px;font-size: 12pt; margin-left: 70px; margin-right: 70px">Signed this <input type="text" style="width: 60px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center;d"/> day of <input type="text" style="width: 145px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center;"/> , at Davao Oriental Polytechnic Institute, Lupon, Davao Oriental.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr style="border-bottom: none;">
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; margin-right: 70px; "><input type="text" style="width: 160px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center; font-weight:bold"/></p>
                                                                <p style="margin-top: -12px; margin-right: 70px;"><input type="text" style="width: 160px; border-top: none;border-left: none;border-right: none;text-align:center; font-weight:bold"/></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt; "></p>
                                                                <p style="margin-top: -15px"></p>
                                                            </div>
                                                        </tr>


                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                
                                                                <p style="font-style: italic;font-size: 10pt; margin-left: 70px; ">School seal/</p>
                                                                <p style="font-style: italic;margin-top: -15px; font-size: 10pt;  margin-left: 70px; ">By ______________ </p>
                                                                <p style="font-style: italic;margin-top: -15px; font-size: 10pt;  margin-left: 70px; ">Date ____________</p>
                                                               
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2 pictureHeader" >
                                                                <img src="{{ asset('assets/js/hd_footer.png') }}" style="max-width: 100%; height: auto;" />
                                                            </div>
                                                        </tr>
                                                        
                                                    </thead> 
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


        
