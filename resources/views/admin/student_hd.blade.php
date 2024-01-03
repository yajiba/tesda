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
                                                                <img src="{{ asset('assets/js/Header2.png') }}" style="max-width: 100%; height: auto;margin-top: -10px" />
                                                            </div>
                                                        </tr>
                                                        
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"><?php $currentDate = date("F d, Y"); echo $currentDate; ?></p>
                                                                <p style="margin-top: -15px">Date&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: center; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 14pt">CERTIFICATE OF HONORABLE DISMISSAL</p>
                                                                <p style="font-style: italic;margin-top: -15px; font-size: 13pt">TRANSFER CREDENTIAL</p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <p style=" font-size: 12pt">TO WHOM IT MAY CONCERN:</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <?php $call = ($gender == "Female" )? "Ms." : "Mr."; ?>
                                                                <p style="text-indent: 20px;font-size: 12pt">THIS IS TO CERTIFY that {{ $call }} {{ strtoupper($page_title) }} who was officially enrolled in {{ strtoupper($qualification) }} during SY {{ strtoupper($syenrolled) }} of DAVAO ORIENTAL POLYTECHNIC INSTITUTE (Formerly LUPON SCHOOL OF FISHERIES) is hereby granted transfer/honorable dismissal this date.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <p style="text-indent: 20px;font-size: 12pt">A certified copy of his OFFICIAL TRANSCRIPT OF RECORDS will be forwarded only upon the receipt of the RETURN SLIP below.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold">NIMFA M. LIM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                                <p style="margin-top: -15px">Registrar II&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                            </div>
                                                        </tr>

                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <p style="font-style: italic;font-size: 10pt">Not Valid</p>
                                                                <p style="font-style: italic;margin-top: -15px; font-size: 10pt">Without</p>
                                                                <p style="font-style: italic;margin-top: -15px; font-size: 10pt">School Seal/</p>
                                                                <p style="font-style: italic;margin-top: -15px; font-size: 10pt; text-align:center">==========================================================================================</p>
                                                            </div>
                                                        </tr>
                                                        
                                                    </thead> 
                                                </table>

                                                <table id="table_TOR3">
                                                    <thead>
                                                         <tr>
                                                             <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: center; margin-bottom: 5px">
                                                                 <p style="font-weight: bold; font-size: 14pt">TRANSCRIPT REQUEST</p>
                                                                 
                                                             </div>
                                                         </tr>

                                                         <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold; font-size: 11pt"><?php $currentDate = date("F d, Y"); echo $currentDate; ?></p>
                                                                <p style="margin-top: -15px">Date&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                            </div>
                                                        </tr>
 
                                                         <tr>
                                                             <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                 <p style="font-weight: bold;font-size: 12pt">The Registrar</p>
                                                                 <p style="margin-top: -15px; font-size: 12pt">DAVAO ORIENTAL POLYTECHNIC INSTITUTE</p>
                                                                 <p style="margin-top: -15px; font-size: 12pt">Lupon, Davao Oriental</p>
                                                             </div>
                                                         </tr>

                                                         <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <p style="font-size: 12pt">Sir/Madam:</p>
                                                            </div>
                                                        </tr>
 
                                                         <tr>
                                                             <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                 <p style="text-indent: 20px;font-size: 12pt">Please furnish us a copy of the Official Transcript of Records of {{ $call }} {{ strtoupper($page_title) }}  who was a <input type="text" style="width: 80px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center"/> student in the Department of <input type="text" style="width: 150px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center"/> in your school during the school year <input type="text" style="width: 100px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center"/> .</p>
                                                                 <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                             </div>
                                                         </tr>

                                                         <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                <?php $call2 = ($gender == "Female" )? "She" : "He"; ?>
                                                                <?php $call3 = ($gender == "Female" )? "her" : "his"; ?>
                                                                <p style="text-indent: 20px;font-size: 12pt">{{ $call2 }} is temporarily enrolled in {{ strtoupper($qualification) }} upon presenting {{ $call3 }} Honorable Dismissal granted by your school.</p>
                                                                <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                            </div>
                                                        </tr>
 
                                                         <tr>
                                                             <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: left; margin-bottom: 5px">
                                                                 <p style="text-indent: 20px;font-size: 12pt">A certified copy of his OFFICIAL TRANSCRIPT OF RECORDS will be forwarded only upon the receipt of the RETURN SLIP below.</p>
                                                                 <p style="font-weight: bold;margin-top: -15px; font-size: 12pt"></p>
                                                             </div>
                                                         </tr>
 
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold">NIMFA A. LIM&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                                <p style="margin-top: -15px">Registering Officer&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                            </div>
                                                        </tr>

                                                        <tr style="border-bottom: none;">
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold"><input type="text" style="width: 160px; border-bottom: 1px solid black; border-top: none;border-left: none;border-right: none;text-align:center; font-weight:bold"/></p>
                                                                <p style="margin-top: -12px"><input type="text" style="width: 160px; border-top: none;border-left: none;border-right: none;text-align:center; font-weight:bold"/></p>
                                                            </div>
                                                        </tr>
                                                        <tr>
                                                            <div class="d-flex flex-column flex-grow-1 pr-2" style="text-align: right; margin-bottom: 5px">
                                                                <p style="font-weight: bold"></p>
                                                                <p style="margin-top: -15px"></p>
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


        
